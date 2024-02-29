<?php

namespace App\Controllers\Booking\Mobil;

use App\Controllers\BaseController;
use App\Models\TLogPeminjamMobilModel;
use App\Models\TMobilModel;
use App\Models\TPeminjamMobilModel;
use App\Models\TUserModel;

class ApprovalBookingMobil extends BaseController
{
  protected $tMobil;
  protected $tPeminjamMobil;
  protected $tLogPeminjamMobil;
  protected $tUser;
  protected $title;
  protected $route;
  protected $userID;

  public function __construct()
  {
    $this->tMobil = new TMobilModel();
    $this->tPeminjamMobil = new TPeminjamMobilModel();
    $this->tLogPeminjamMobil = new TLogPeminjamMobilModel();
    $this->tUser = new TUserModel();
    $this->title = "Approval Peminjaman Mobil";
    $this->route = "approval-mobil";
    $this->userID = session('user_id');

    $user = $this->tUser->find($this->userID);

    if (!in_array($user['tu_department_id'], ['0000', '0029', '0030'])) {
      throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }
  }

  public function index()
  {

    $data = [
      'title' => $this->title,
      'peminjams' => $this->tPeminjamMobil->list_process(0),
    ];
    return view('pages/booking/mobil/approval_booking_mobil/index', $data);
  }

  public function create($id)
  {
    $data = [
      'title' => $this->title,
      'validation' => $this->validator,
      'peminjam' => $this->tPeminjamMobil->find_peminjam_mobil($id)
    ];

    return view('pages/booking/mobil/approval_booking_mobil/create', $data);
  }

  public function approval_booking($id)
  {
    helper(['form', 'url']);
    $action = $this->request->getVar('action');


    $peminjam_mobil = $this->tPeminjamMobil->find_peminjam_mobil($id);

    if (!$peminjam_mobil) {
      session()->setFlashdata('error', 'Peminjam mobil tidak ditemukan');
      return redirect()->back();
    }

    if ($action == 'A') {
      $validation = $this->validate([
        'actual_start' => [
          'rules'  => 'required',
          'errors' => [
            'required' => 'Dari Tanggal harus diisi.'
          ]
        ],
        'odometer' => [
          'rules'  => 'required',
          'errors' => [
            'required' => 'Odometer saat ini harus diisi.'
          ]
        ],
        'bensin_img' => [
          'rules'  => 'mime_in[bensin_img,image/png,image/jpeg,image/jpg]',
          'errors' => [
            'mime_in' => 'File harus berupa image'
          ]
        ],
      ]);


      if (!$validation) {
        $data = [
          'title' => $this->title,
          'validation' => $this->validator,
          'peminjam' => $this->tPeminjamMobil->find_peminjam_mobil($id)
        ];
        session()->setFlashdata('error', 'Gagal melakukan approval peminjaman mobil');
        return view('pages/booking/mobil/approval_booking_mobil/create', $data);
      }
    }

    try {
      $this->tPeminjamMobil->db->transBegin(); // init 
      $actual_start = date("Y-m-d H:i:s", strtotime(str_replace('/', '-', $this->request->getVar('actual_start'))));
      $message = ($action == 'A') ? 'Approve' : 'Reject';

      $file_indikator = $this->request->getFile('bensin_img');

      if ($file_indikator->getError() == 4) {
        $indikator = null;
      } else {
        $indikator = $file_indikator->getRandomName();

        // Move the uploaded file to the desired directory with the unique filename
        $file_indikator->move('bbm/', $indikator);
      }

      if ($action == 'A') {
        $data = [
          "tpm_actual_start" => $actual_start,
          "tpm_start_km" =>  $this->request->getVar('odometer'),
          "tpm_start_bbm" => $this->request->getVar('bensin'),
          "tpm_progress" => 1,
          'tpm_start_bbm_path' => $indikator,
          "tpm_status" => 'Dipakai',
        ];

        $data_mobil = [
          'tm_is_booked' => 1,
          'tm_km' => $this->request->getVar('odometer'),
          'tm_bbm' => $this->request->getVar('bensin'),
        ];

        $this->tMobil->update($peminjam_mobil['tm_id'], $data_mobil);
      } else {
        $data = [
          "tpm_progress" => 1,
          "tpm_status" => 'Reject',
          "tpm_is_active" => 0,
        ];
      }

      $this->tPeminjamMobil->update($id, $data);

      $log = [
        'tpm_id' => $id,
        'tlpm_useride' => session()->get('user_name'),
        'tlpm_message' => $message . ' Peminjaman Mobil'
      ];

      $this->tLogPeminjamMobil->insert($log);

      $this->tPeminjamMobil->db->transCommit(); // Commit transaction
      session()->setFlashdata('message', 'Berhasil melakukan ' . $message . ' peminjaman mobil');
      return redirect()->to(base_url($this->route));
    } catch (\Exception $e) {
      $this->tMobil->db->transRollback(); // rollback data
      log_message('error', $e->getMessage()); // Log the error
      session()->setFlashdata('error', 'Gagal menambahkan mobil');
      return redirect()->back();
    }
  }
}
