<?php

namespace App\Controllers\Booking;

use App\Controllers\BaseController;
use App\Models\TLogPeminjamRoomModel;
use App\Models\TMeetingRoomModel;
use App\Models\TPeminjamRoomModel;

class MeetingRoom extends BaseController
{
  protected $tMeetingRoom;
  protected $tPeminjamRoom;
  protected $tLogPeminjamRoom;
  protected $userID;
  protected $title;
  protected $route;

  public function __construct()
  {
    $this->tMeetingRoom = new TMeetingRoomModel();
    $this->tPeminjamRoom = new TPeminjamRoomModel();
    $this->tLogPeminjamRoom = new TLogPeminjamRoomModel();
    $this->userID = session()->get('user_id');
    $this->title = "Ruangan Meeting";
    $this->route = "room/meeting";
  }

  public function index()
  {
    $data = [
      'title' => $this->title,
      'rooms' => $this->tMeetingRoom->findAll()
    ];
    return view('pages/booking/meeting_room/index', $data);
  }

  public function request($id)
  {
    $data = [
      'title' => $this->title,
      'room' => $this->tMeetingRoom->find($id),
      'peminjams' => $this->tPeminjamRoom->peminjamByRoom($id),
    ];
    return view('pages/booking/meeting_room/request', $data);
  }

  public function storeRequest($id)
  {
    helper(['form', 'url']);

    $validation = $this->validate([
      'start_date' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Dari Tanggal harus diisi.'
        ]
      ],
      'end_date' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Sampai Tanggal harus diisi.'
        ]
      ],
      'nama' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Nama peminjam harus diisi.'
        ]
      ],
      'posisi' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Posisi harus diisi.'
        ]
      ],
      'keperluan' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Keperluan harus diisi.'
        ]
      ],
    ]);

    $start_date = date("Y-m-d H:i:s", strtotime(str_replace('/', '-', $this->request->getVar('start_date'))));
    $end_date = date("Y-m-d H:i:s", strtotime(str_replace('/', '-', $this->request->getVar('end_date'))));

    if ($start_date >= $end_date) {
      session()->setFlashdata('error', 'Tanggal akhir harus lebih besar dari tanggal mulai');
      return redirect()->back();
    }

    $room = $this->tMeetingRoom->find($id); // init 

    if (!$room) {
      session()->setFlashdata('error', 'Room meeting tidak dapat ditemukan');
      return redirect()->back();
    }

    if (!$validation) {
      $data = [
        'title' => $this->title,
        'validation' => $this->validator,
        'room' => $room,
        'peminjams' => $this->tPeminjamRoom->peminjamByRoom($id),
      ];
      session()->setFlashdata('error', 'Gagal melakukan peminjaman ruangan');
      return view('pages/booking/meeting_room/request', $data);
    }

    try {
      $db = \Config\Database::connect();
      $db->transBegin();

      // Check car availability
      if ($this->isRoomAvailable($room['tmr_id'], $start_date, $end_date)) {
        // Car is available, proceed with the booking
        $data = [
          "tmr_id" => $room['tmr_id'],
          "tpr_start_date" => $start_date,
          "tpr_end_date" => $end_date,
          'tpr_nama' => $this->request->getVar('nama'),
          "tpr_posisi" => $this->request->getVar('posisi'),
          "tpr_keperluan" => $this->request->getVar('keperluan'),
          "tpr_progress" => 0,
          "tpr_user_id" =>  $this->userID,
          'tpr_status' => 'Menunggu',
          'tpr_is_active' => 1,
        ];

        $tpr_id = $this->tPeminjamRoom->insert($data);

        if (!$tpr_id) {
          throw new \Exception('Failed to insert peminjam room.');
        }

        $log = [
          'tpm_id' => $tpr_id,
          'tlpr_useride' => session()->get('user_name'),
          'tlpr_keterangan' => 'Request Pemakaian Ruangan'
        ];

        $logIns = $this->tLogPeminjamRoom->insert($log);

        if (!$logIns) {
          throw new \Exception('Failed to insert Log peminjam room.');
        }

        $db->transCommit(); // Commit transaction
        session()->setFlashdata('message', 'Berhasil melakukan request booking mobil');
        return redirect()->to(base_url($this->route));
      } else {
        $db->transRollback(); // rollback data
        session()->setFlashdata('error', 'Ruangan tidak tersedia untuk rentang waktu yang dipilih.');
        return redirect()->back();
      }
    } catch (\Exception $e) {
      $db->transRollback(); // rollback data
      log_message('error', $e->getMessage()); // Log the error
      session()->setFlashdata('error', 'Gagal menambahkan mobil');
      return redirect()->back();
    }
  }

  public function listPeminjaman()
  {
    $data = [
      'title' => $this->title,
      'peminjams' => $this->tPeminjamRoom->getAllPeminjamRoom(),
    ];
    return view('pages/booking/meeting_room/list_peminjam', $data);
  }

  public function edit($id)
  {
    $data = [
      'title' => $this->title,
      'room' => $this->tMeetingRoom->find($id),
      'validation' => $this->validator,
    ];
    return view('pages/master/meeting_room/edit', $data);
  }

  public function update($id)
  {
    helper(['form', 'url']);

    $validation = $this->validate([
      'nama' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Nama ruangan harus diisi.'
        ]
      ],
      'lantai' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Lantai harus diisi.'
        ]
      ],
      'seat' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Jumlah Seat harus diisi.'
        ]
      ],
      'fasilitas' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Fasilitas harus diisi.'
        ]
      ],
    ]);

    $room = $this->tMeetingRoom->find($id);

    if (!$room) {
      session()->setFlashdata('error', 'Ruangan meeting tidak di temukan');
      return redirect()->back();
    }

    if (!$validation) {
      $data = [
        'title' => $this->title,
        'validation' => $this->validator,
        'room' => $this->tMeetingRoom->find($id),
      ];
      session()->setFlashdata('error', 'Gagal melakukan update ruangan');
      return view('pages/master/meeting_room/edit', $data);
    }

    try {
      $data = [
        "tmr_nama" => $this->request->getVar('nama'),
        "tmr_lantai" => $this->request->getVar('lantai'),
        "tmr_seat" => $this->request->getVar('seat'),
        'tmr_fasilitas' => $this->request->getVar('fasilitas'),
      ];

      $room = $this->tMeetingRoom->update($id, $data);

      if (!$room) {
        throw new \Exception('Failed to update data meeting room.');
      }

      session()->setFlashdata('message', 'Berhasil melakukan penambahan ruangan');
      return redirect()->to(base_url('room'));
    } catch (\Exception $e) {
      log_message('error', $e->getMessage()); // Log the error
      session()->setFlashdata('error', 'Gagal menambahkan ruangan');
      return redirect()->back();
    }
  }

  private function isRoomAvailable($roomID, $newStartDate, $newEndDate)
  {
    // Query your database to get existing bookings for the specified car
    $existingBookings = $this->tPeminjamRoom->getBookingsForRoom($roomID);

    foreach ($existingBookings as $booking) {
      $startDatetime = strtotime($booking['tpr_start_date']);
      $endDatetime = strtotime($booking['tpr_end_date']);

      // Check for overlap
      if ((strtotime($newStartDate) < $endDatetime) && (strtotime($newEndDate) > $startDatetime)) {
        return false; // Overlap found, car not available
      }
    }

    return true; // No overlap found, car is available
  }
}
