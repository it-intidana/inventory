<?php

namespace App\Controllers\Booking\Mobil;

use App\Controllers\BaseController;
use App\Models\TLogPeminjamMobilModel;
use App\Models\TMobilModel;
use App\Models\TPeminjamMobilModel;

class RiwayatPeminjamanMobil extends BaseController
{
  protected $tMobil;
  protected $tPeminjamMobil;
  protected $tLogPeminjamMobil;
  protected $userID;
  protected $title;
  protected $route;
  protected $department;

  public function __construct()
  {
    $this->tMobil = new TMobilModel();
    $this->tPeminjamMobil = new TPeminjamMobilModel();
    $this->tLogPeminjamMobil = new TLogPeminjamMobilModel();
    $this->userID = session()->get('user_id');
    $this->title = "Laporan Peminjaman Mobil";
    $this->route = "history";
    $this->department = session()->get('user_department');
  }

  public function index()
  {
    $data = [
      'title' => $this->title,
      'mobils' => $this->tMobil->findAll(),
      'bookings' => $this->tPeminjamMobil->riwayatPeminjamanMobil($this->userID, $this->department),
    ];
    return view('pages/booking/mobil/riwayat_peminjaman/index', $data);
  }

  public function riwayatFind()
  {
    try {
      $startDate = $this->request->getVar('start_date');
      $endDate = $this->request->getVar('end_date');
      $status = $this->request->getVar('status');
      $mobil = $this->request->getVar('mobil');

      $convStart = date("Y-m-d", strtotime(str_replace('/', '-', $startDate)));
      $convEnd = date("Y-m-d 23:59:59", strtotime(str_replace('/', '-', $endDate)));

      if ($convStart >= $convEnd) {
        session()->setFlashdata('error', 'Tanggal akhir harus lebih besar dari tanggal mulai');
        return redirect()->back();
      }

      $bookings = $this->tPeminjamMobil->riwayatMobil($convStart, $convEnd, $status, $mobil, $this->userID, $this->department);

      if (!$bookings) {
        session()->setFlashdata('error', 'Laporan tidak ditemukan');
        return redirect()->back();
      }

      $data = [
        'title' => $this->title,
        'mobils' => $this->tMobil->findAll(),
        'bookings' => $bookings,
      ];
      return view('pages/booking/mobil/riwayat_peminjaman/index', $data);
    } catch (\Exception $e) {
      session()->setFlashdata('error', $e->getMessage());
      return redirect()->back();
    }
  }

  public function detail($id)
  {
    $data = [
      'title' => $this->title,
      'peminjam' => $this->tPeminjamMobil->find_peminjam_mobil($id),
      'histories' => $this->tLogPeminjamMobil->get_all_log_peminjam($id),
      'list_peminjams' => $this->tPeminjamMobil->getAllListPeminjamanMobil($id),
    ];
    return view('pages/main/booking_mobil/detail', $data);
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
      return view('pages/main/booking_mobil/detail', $data);
    }

    try {
      $this->tPeminjamMobil->db->transBegin(); // init 
      $start_date = date("Y-m-d H:i:s", strtotime(str_replace('/', '-', $this->request->getVar('start_date'))));
      $end_date = date("Y-m-d H:i:s", strtotime(str_replace('/', '-', $this->request->getVar('end_date'))));
      // Check car availability
      if ($this->isCarAvailable($peminjam['tm_id'], $start_date, $end_date)) {
        // Car is available, proceed with the booking
        $data = [
          "tpm_start_date" => $start_date,
          "tpm_end_date" => $end_date,
          'tpm_nama' => $this->request->getVar('nama_peminjam'),
          "tpm_posisi" => $this->request->getVar('posisi'),
          "tpm_keperluan" => $this->request->getVar('keperluan'),
          "tpm_user_id" =>  $this->userID,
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
    } catch (\Exception $e) {
      $this->tMobil->db->transRollback(); // rollback data
      log_message('error', $e->getMessage()); // Log the error
      session()->setFlashdata('error', 'Gagal menambahkan mobil');
      return redirect()->back();
    }
  }

  public function request($id)
  {
    $data = [
      'title' => $this->title,
      'validation' => $this->validator,
      'mobil' =>  $this->tMobil->find($id),
      'requests' => $this->tPeminjamMobil->user_request($id),
    ];
    return view('pages/main/booking_mobil/request', $data);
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
      return view('pages/main/booking_mobil/request', $data);
    }

    try {
      $this->tPeminjamMobil->db->transBegin(); // init 
      $mobil = $this->tMobil->find($id); // init 

      // Check car availability
      if ($this->isCarAvailable($mobil['tm_id'], $start_date, $end_date)) {
        // Car is available, proceed with the booking
        $data = [
          "tm_id" => $mobil['tm_id'],
          "tpm_start_date" => $start_date,
          "tpm_end_date" => $end_date,
          'tpm_nama' => $this->request->getVar('nama_peminjam'),
          "tpm_posisi" => $this->request->getVar('posisi'),
          "tpm_keperluan" => $this->request->getVar('keperluan'),
          "tpm_progress" => 0,
          "tpm_user_id" =>  $this->userID,
          'tpm_status' => 'Menunggu',
          'tpm_is_active' => 1,
        ];

        $tpm_id = $this->tPeminjamMobil->insert($data);

        $log = [
          'tpm_id' => $tpm_id,
          'tlpm_useride' => session()->get('user_name'),
          'tlpm_message' => 'Request Pemakaian Mobil'
        ];

        $this->tLogPeminjamMobil->insert($log);

        $this->tPeminjamMobil->db->transCommit(); // Commit transaction
        session()->setFlashdata('message', 'Berhasil melakukan request booking mobil');
        return redirect()->to(base_url($this->route));
      } else {
        $this->tPeminjamMobil->db->transRollback(); // Rollback transaction
        session()->setFlashdata('error', 'Mobil tidak tersedia untuk rentang waktu yang dipilih.');
        return redirect()->back();
      }
    } catch (\Exception $e) {
      $this->tMobil->db->transRollback(); // rollback data
      log_message('error', $e->getMessage()); // Log the error
      session()->setFlashdata('error', 'Gagal menambahkan mobil');
      return redirect()->back();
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

  public function getBookedTimeRanges($carId)
  {
    // Replace this with your actual logic to fetch booked time ranges from the booking table
    $bookedTimeRanges = $this->tPeminjamMobil->getBookingsForCar($carId);

    // Return the booked time ranges as JSON
    return $this->response->setJSON($bookedTimeRanges);
  }
}
