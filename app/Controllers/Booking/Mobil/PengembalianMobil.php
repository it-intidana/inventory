<?php

namespace App\Controllers\Booking\Mobil;

use App\Controllers\BaseController;
use App\Models\PCommonModel;
use App\Models\TLogPeminjamMobilModel;
use App\Models\TMobilModel;
use App\Models\TPeminjamMobilModel;
use App\Models\TUserModel;

class PengembalianMobil extends BaseController
{
  protected $tMobil;
  protected $tPeminjamMobil;
  protected $tLogPeminjamMobil;
  protected $tUser;
  protected $pCommon;
  protected $userID;
  protected $title;
  protected $route;

  public function __construct()
  {
    $this->tMobil = new TMobilModel();
    $this->tPeminjamMobil = new TPeminjamMobilModel();
    $this->tLogPeminjamMobil = new TLogPeminjamMobilModel();
    $this->tUser = new TUserModel();
    $this->pCommon = new PCommonModel();
    $this->title = "Pengembalian Mobil";
    $this->route = "pengembalian-mobil";

    $this->userID = session('user_id');

    $user = $this->tUser->find($this->userID);

    // if (!in_array($user['tu_department_id'], ['0000', '0029', '0030'])) {
    //   throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    // }
  }

  public function index()
  {

    $data = [
      'title' => $this->title,
      'peminjams' => $this->tPeminjamMobil->list_dipakai(),
    ];

    return view('pages/booking/mobil/pengembalian_mobil/index', $data);
  }

  public function create($id)
  {
    $data = [
      'title' => $this->title,
      'validation' => $this->validator,
      'divisi' => $this->pCommon->getAllDepartment(),
      'peminjam' => $this->tPeminjamMobil->find_peminjam_mobil($id)
    ];

    return view('pages/booking/mobil/pengembalian_mobil/create', $data);
  }

  public function approval_pengembalian($id)
  {
    helper(['form', 'url']);

    $validation = $this->validate([
      'actual_end' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Pengembalian kunci harus diisi.'
        ]
      ],
      'keterangan' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Keterangan harus diisi.'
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

    $peminjam_mobil = $this->tPeminjamMobil->find($id);
    if (!$peminjam_mobil) {
      session()->setFlashdata('error', 'Peminjam mobil tidak ditemukan');
      return redirect()->back();
    }

    if (!$validation) {
      $data = [
        'title' => $this->title,
        'peminjam' => $this->tPeminjamMobil->find_peminjam_mobil($id),
        'validation' => $this->validator,
      ];
      session()->setFlashdata('error', 'Gagal melakukan approval peminjaman mobil');
      return view('pages/booking/mobil/approval_booking_mobil/create', $data);
    } else {
      try {
        $this->tPeminjamMobil->db->transBegin(); // init 

        $actual_end = date("Y-m-d H:i:s", strtotime(str_replace('/', '-', $this->request->getVar('actual_end'))));
        $file_indikator = $this->request->getFile('bensin_img');

        if ($file_indikator->getError() == 4) {
          $indikator = null;
        } else {
          $indikator = $file_indikator->getRandomName();
          $file_indikator->move('bbm/', $indikator);
        }
        $data = [
          "tpm_actual_end" => $actual_end,
          "tpm_end_km" => $this->request->getVar('odometer'),
          "tpm_end_bbm" => $this->request->getVar('bensin'),
          "tpm_end_bbm_path" => $indikator,
          "tpm_progress" => 3,
          "tpm_status" => 'Selesai',
          "tpm_is_active" => 0,
        ];
        $this->tPeminjamMobil->update($id, $data);

        $log = [
          'tpm_id' => $id,
          'tlpm_useride' => session()->get('user_name'),
          'tlpm_message' => $this->request->getVar('keterangan'),
        ];

        $this->tLogPeminjamMobil->insert($log);

        $data_mobil = [
          'tm_is_booked' => 0,
          'tm_km' => $this->request->getVar('odometer'),
          'tm_bbm' => $this->request->getVar('bensin'),
        ];
        $this->tMobil->update($peminjam_mobil['tm_id'], $data_mobil);
        $this->tPeminjamMobil->db->transCommit(); // Commit transaction
        session()->setFlashdata('message', 'Berhasil melakukan approval pengembalian mobil');
        return redirect()->to(base_url($this->route));
      } catch (\Exception $e) {
        $this->tMobil->db->transRollback(); // rollback data
        log_message('error', $e->getMessage()); // Log the error
        session()->setFlashdata('error', 'Gagal melakukan pengembalian mobil');
        return redirect()->back();
      }
    }
  }
}
