<?php

namespace App\Controllers\Booking\Mobil;

use App\Controllers\BaseController;
use App\Models\PCommonModel;
use App\Models\TLogPeminjamMobilModel;
use App\Models\TMobilModel;
use App\Models\TPeminjamMobilModel;

class BookingMobil extends BaseController
{
  protected $tMobil;
  protected $tPeminjamMobil;
  protected $tLogPeminjamMobil;
  protected $pCommon;
  protected $userID;
  protected $title;
  protected $route;

  public function __construct()
  {
    $this->tMobil = new TMobilModel();
    $this->tPeminjamMobil = new TPeminjamMobilModel();
    $this->tLogPeminjamMobil = new TLogPeminjamMobilModel();
    $this->pCommon = new PCommonModel();
    $this->userID = session()->get('user_id');
    $this->title = "Request Pemakaian Mobil";
    $this->route = "booking-mobil";
  }

  public function findForm()
  {
    $data = [
      'title' => $this->title,
      'mobils' => $this->tMobil->findAll(),
    ];
    return view('pages/booking/mobil/booking_mobil/find', $data);
  }

  public function findAvailable()
  {
    $start_date = date("Y-m-d H:i:s", strtotime(str_replace('/', '-', $this->request->getVar('start_date'))));
    $end_date = date("Y-m-d H:i:s", strtotime(str_replace('/', '-', $this->request->getVar('end_date'))));
    $ganjil_genap = $this->request->getVar('ganjil_genap');

    if ($start_date >= $end_date) {
      session()->setFlashdata('error', 'Tanggal awal pengambilan harus lebih kecil dari tanggal akhir');
      return redirect()->back();
    }

    $peminjam = $this->tMobil->findAvailableCars($start_date, $end_date, $ganjil_genap);

    if (!$peminjam) {
      session()->setFlashdata('error', 'Tidak ada mobil yang tersedia');
      return redirect()->back();
    }

    $data = [
      'title' => $this->title,
      'mobils' => $peminjam,
      'start_date' => $start_date,
      'end_date' => $end_date,
    ];
    return view('pages/booking/mobil/booking_mobil/index', $data);
  }

  public function index()
  {
    $data = [
      'title' => $this->title,
      'mobils' => $this->tMobil->findAll(),
    ];
    return view('pages/booking/mobil/booking_mobil/index', $data);
  }

  public function booked_list()
  {
    $department = session()->get('user_department');
    $data = [
      'title' => $this->title,
      'bookings' => $this->tPeminjamMobil->my_booking($this->userID, $department),
    ];
    return view('pages/booking/mobil/booking_mobil/booking_list', $data);
  }

  public function detail($id)
  {
    $peminjam = $this->tPeminjamMobil->find_peminjam_mobil($id);
    $data = [
      'title' => $this->title,
      'peminjam' => $peminjam,
      'requests' => $this->tPeminjamMobil->user_request($peminjam['tm_id']),
      'divisi' => $this->pCommon->getAllDepartment(),
      'histories' => $this->tLogPeminjamMobil->get_all_log_peminjam($id),
    ];
    return view('pages/booking/mobil/booking_mobil/detail', $data);
  }

  public function update($id)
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
      'nama_peminjam' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Nama pmeinjam harus diisi.'
        ]
      ],
      'posisi' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Posisi harus diisi.'
        ]
      ],
    ]);

    $peminjam = $this->tPeminjamMobil->find_peminjam_mobil($id);

    if (!$peminjam) {
      session()->setFlashdata('error', 'Peminjam mobil tidak di temukan');
      return redirect()->back();
    }

    if (!$validation) {
      $data = [
        'title' => $this->title,
        'validation' => $this->validator,
        'peminjam' => $peminjam,
        'histories' => $this->tLogPeminjamMobil->get_all_log_peminjam($id),
      ];
      session()->setFlashdata('error', 'Gagal melakukan booking mobil');
      return view('pages/booking/mobil/booking_mobil/detail', $data);
    }

    try {
      $this->tPeminjamMobil->db->transBegin(); // init 
      $action = $this->request->getVar('action');

      if ($action == 'A') {
        $start_date = date("Y-m-d H:i:s", strtotime(str_replace('/', '-', $this->request->getVar('start_date'))));
        $end_date = date("Y-m-d H:i:s", strtotime(str_replace('/', '-', $this->request->getVar('end_date'))));

        if ($this->updateIsCarAvailable($peminjam['tm_id'], $peminjam['tpm_id'], $start_date, $end_date)) {
          // Car is available, proceed with the booking
          $data = [
            "tpm_start_date" => $start_date,
            "tpm_end_date" => $end_date,
            'tpm_nama' => $this->request->getVar('nama_peminjam'),
            "tpm_posisi" => $this->request->getVar('posisi'),
            "tpm_keperluan" => $this->request->getVar('keperluan'),
            "tpm_divisi" =>  $this->request->getVar('divisi'),
          ];

          $this->tPeminjamMobil->update($id, $data);

          $log = [
            'tpm_id' => $id,
            'tlpm_useride' => session()->get('user_name'),
            'tlpm_message' => 'Update Pemakaian Mobil'
          ];

          $this->tLogPeminjamMobil->insert($log);

          $this->tPeminjamMobil->db->transCommit(); // Commit transaction
          session()->setFlashdata('message', 'Berhasil melakukan perubahan booking mobil');
          return redirect()->to(base_url('booking-mobil/list'));
        } else {
          $this->tPeminjamMobil->db->transRollback(); // Rollback transaction
          session()->setFlashdata('error', 'Mobil tidak tersedia untuk rentang waktu yang dipilih.');
          return redirect()->back();
        }
      } else if ($action == 'B') {
        $mobil = [
          'tm_is_booked' => 0,
        ];

        $this->tMobil->update($peminjam['tm_id'], $mobil);

        $data = [
          "tpm_is_active" => 0,
          'tpm_status' => 'Dibatalkan'
        ];

        $this->tPeminjamMobil->update($id, $data);

        $log = [
          'tpm_id' => $id,
          'tlpm_useride' => session()->get('user_name'),
          'tlpm_message' => 'Batal Pemakaian Mobil'
        ];

        $this->tLogPeminjamMobil->insert($log);

        $this->tPeminjamMobil->db->transCommit(); // Commit transaction
        session()->setFlashdata('message', 'Berhasil melakukan perubahan booking mobil');
        return redirect()->to(base_url('booking-mobil/list'));
      } else {
        session()->setFlashdata('error', 'Aksi tidak di temukan');
        return redirect()->back();
      }
    } catch (\Exception $e) {
      $this->tMobil->db->transRollback(); // rollback data
      log_message('error', $e->getMessage()); // Log the error
      session()->setFlashdata('error', 'Gagal memperbarui mobil');
      return redirect()->back();
    }
  }

  public function request($id)
  {
    $start_date = date("Y-m-d H:i", strtotime($this->request->getVar('start_date')));
    $end_date = date("Y-m-d H:i", strtotime($this->request->getVar('end_date')));
    $data = [
      'title' => $this->title,
      'validation' => $this->validator,
      'mobil' =>  $this->tMobil->find($id),
      'requests' => $this->tPeminjamMobil->user_request($id),
      'start_date' => $start_date,
      'end_date' => $end_date,
      'divisi' => $this->pCommon->getAllDepartment(),
    ];
    return view('pages/booking/mobil/booking_mobil/request', $data);
  }

  public function save($id)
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
      'nama_peminjam' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Nama pmeinjam harus diisi.'
        ]
      ],
      'posisi' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Posisi harus diisi.'
        ]
      ],
    ]);

    $start_date = date("Y-m-d H:i:s", strtotime(str_replace('/', '-', $this->request->getVar('start_date'))));
    $end_date = date("Y-m-d H:i:s", strtotime(str_replace('/', '-', $this->request->getVar('end_date'))));

    if ($start_date >= $end_date) {
      session()->setFlashdata('error', 'Tanggal akhir harus lebih besar dari tanggal mulai');
      return redirect()->back();
    }

    if (!$validation) {
      $data = [
        'title' => $this->title,
        'validation' => $this->validator,
        'mobil' =>  $this->tMobil->find($id),
        'requests' => $this->tPeminjamMobil->user_request($id),
      ];
      session()->setFlashdata('error', 'Gagal melakukan booking mobil');
      return view('pages/booking/mobil/booking_mobil/request', $data);
    }

    try {
      $db = \Config\Database::connect();
      $db->transBegin();

      $mobil = $this->tMobil->find($id);

      if (!$mobil) {
        session()->setFlashdata('error', 'Tanggal akhir harus lebih besar dari tanggal mulai');
        return redirect()->to(base_url('booking-mobil/find-form'));
      }

      $data = [
        "tm_id" => $mobil['tm_id'],
        "tpm_start_date" => $start_date,
        "tpm_end_date" => $end_date,
        'tpm_nama' => $this->request->getVar('nama_peminjam'),
        "tpm_posisi" => $this->request->getVar('posisi'),
        "tpm_keperluan" => $this->request->getVar('keperluan'),
        "tpm_progress" => 0,
        "tpm_divisi" =>  $this->request->getVar('divisi'),
        "tpm_user_id" =>  $this->userID,
        'tpm_status' => 'Menunggu',
        'tpm_is_active' => 1,
      ];

      $tpm_id = $this->tPeminjamMobil->insert($data);

      if (!$tpm_id) {
        throw new \Exception('Gagal melakukan request peminjaman mobil.');
      }

      $log = [
        'tpm_id' => $tpm_id,
        'tlpm_useride' => session()->get('user_name'),
        'tlpm_message' => 'Request Pemakaian Mobil'
      ];

      $this->tLogPeminjamMobil->insert($log);

      $db->transCommit(); // Commit transaction
      session()->setFlashdata('message', 'Berhasil melakukan request booking mobil');
      return redirect()->to(base_url('booking-mobil/list'));
    } catch (\Exception $e) {
      $db->transRollback(); // rollback data
      log_message('error', $e->getMessage()); // Log the error
      session()->setFlashdata('error', 'Gagal melakukan request peminjaman mobil.');
      return redirect()->to(base_url('booking-mobil/find-form'));
    }
  }

  private function isCarAvailable($carId, $newStartDate, $newEndDate)
  {
    // Query your database to get existing bookings for the specified car
    $existingBookings = $this->tPeminjamMobil->getBookingsForCar($carId);

    foreach ($existingBookings as $booking) {
      $startDatetime = strtotime($booking['tpm_start_date']);
      $endDatetime = strtotime($booking['tpm_end_date']);

      // Check for overlap
      if ((strtotime($newStartDate) < $endDatetime) && (strtotime($newEndDate) > $startDatetime)) {
        return false; // Overlap found, car not available
      }
    }

    return true; // No overlap found, car is available
  }

  private function updateIsCarAvailable($carId, $tpm_id, $newStartDate, $newEndDate)
  {
    // Query your database to get existing bookings for the specified car
    $existingBookings = $this->tPeminjamMobil->getUpdateBookingsForCar($carId, $tpm_id);

    foreach ($existingBookings as $booking) {
      $startDatetime = strtotime($booking['tpm_start_date']);
      $endDatetime = strtotime($booking['tpm_end_date']);

      // Check for overlap
      if ((strtotime($newStartDate) < $endDatetime) && (strtotime($newEndDate) > $startDatetime)) {
        return false; // Overlap found, car not available
      }
    }

    return true; // No overlap found, car is available
  }

  public function getBookedTimeRanges($carId)
  {
    // Replace this with your actual logic to fetch booked time ranges from the booking table
    $bookedTimeRanges = $this->tPeminjamMobil->getBookingsForCar($carId);

    // Return the booked time ranges as JSON
    return $this->response->setJSON($bookedTimeRanges);
  }
}
