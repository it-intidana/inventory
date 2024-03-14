<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\PBranchModel;
use App\Models\TMobilModel;
use App\Models\TPeminjamMobilModel;
use App\Models\TUserModel;

class Mobil extends BaseController
{

  protected $tMobil;
  protected $tPeminjamMobil;
  protected $title;
  protected $route;
  protected $userID;
  protected $tUser;

  public function __construct()
  {
    $this->tMobil = new TMobilModel();
    $this->tPeminjamMobil = new TPeminjamMobilModel();
    $this->tUser = new TUserModel();
    $this->title = "Mobil";
    $this->route = "mobil";
    $this->userID = session('user_id');

    $user = $this->tUser->find($this->userID);

    if (!in_array($user['tu_department_id'], ['0000', '0029'])) {
      throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }
  }

  public function index()
  {
    $data = [
      'title' => $this->title,
      'mobils' => $this->tMobil->findAll(),
    ];
    return view('pages/master/mobil/index', $data);
  }

  public function create()
  {
    $data = [
      'title' => $this->title,
      'validation' => $this->validator,
    ];
    return view('pages/master/mobil/create', $data);
  }

  public function save()
  {
    helper(['form', 'url']);

    $validation = $this->validate([
      'merk' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Merk harus diisi.'
        ]
      ],
      'model' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Model harus diisi.'
        ]
      ],
      'nomor_polisi' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Nomor polisi harus diisi.'
        ]
      ],
      'odometer' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Odometer harus diisi.'
        ]
      ],
      'bensin' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Bensin level harus diisi.'
        ]
      ],
    ]);
    if (!$validation) {
      $data = [
        'title' => $this->title,
        'validation' => $this->validator,
      ];
      session()->setFlashdata('error', 'Gagal menambahkan mobil');
      return view('pages/master/mobil/create', $data);
    } else {
      try {
        $db = \Config\Database::connect();
        $db->transBegin();
        $nomor_polisi = $this->request->getVar('nomor_polisi');
        $numericPart = preg_replace('/[^0-9]/', '', $nomor_polisi);

        $lastDigit = intval(substr($numericPart, -1));
        $ganjil_genap = null;

        if ($lastDigit % 2 == 0) {
          $ganjil_genap = 2; // genap
        } else {
          $ganjil_genap = 1; // ganjil
        }

        $data = [
          "tm_merk" => $this->request->getVar('merk'),
          'tm_model' => $this->request->getVar('model'),
          "tm_nomor_polisi" => $nomor_polisi,
          "tm_km" => $this->request->getVar('odometer'),
          "tm_bbm" => $this->request->getVar('bensin'),
          'tm_ganjil_genap' => $ganjil_genap,
          "tm_is_booked" => 0,
        ];

        $mobil = $this->tMobil->insert($data);

        if (!$mobil) {
          throw new \Exception('Failed to insert data mobil.');
        }
        $db->transCommit(); // Commit transaction
        session()->setFlashdata('message', 'Berhasil menambahkan mobil');
        return redirect()->to(base_url($this->route));
      } catch (\Exception $e) {
        $db->transRollback(); // rollback data
        log_message('error', $e->getMessage()); // Log the error
        session()->setFlashdata('error', 'Gagal menambahkan mobil');
        return redirect()->back();
      }
    }
  }

  public function edit($id)
  {
    $data = [
      'title' => $this->title,
      'mobil' => $this->tMobil->find($id),
      'validation' => $this->validator,
    ];
    return view('pages/master/mobil/edit', $data);
  }

  public function update($id)
  {
    helper(['form', 'url']);

    $validation = $this->validate([
      'merk' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Merk harus diisi.'
        ]
      ],
      'model' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Model harus diisi.'
        ]
      ],
      'nomor_polisi' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Nomor polisi harus diisi.'
        ]
      ],
      'odometer' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Odometer harus diisi.'
        ]
      ],
    ]);
    if (!$validation) {
      $data = [
        'title' => $this->title,
        'validation' => $this->validator,
      ];
      session()->setFlashdata('error', 'Gagal mengedit mobil');
      return view('pages/master/mobil/edit', $data);
    } else {
      try {
        $db = \Config\Database::connect();
        $db->transBegin();
        $data = [
          "tm_merk" => $this->request->getVar('merk'),
          'tm_model' => $this->request->getVar('model'),
          "tm_nomor_polisi" => $this->request->getVar('nomor_polisi'),
          "tm_km" => $this->request->getVar('odometer'),
          "tm_bbm" => $this->request->getVar('bensin'),
        ];
        $this->tMobil->update($id, $data);
        $db->transCommit(); // Commit transaction
        session()->setFlashdata('message', 'Berhasil memperbarui mobil');
        return redirect()->back();
      } catch (\Exception $e) {
        $db->transRollback(); // rollback data
        log_message('error', $e->getMessage()); // Log the error
        session()->setFlashdata('error', 'Gagal memperbarui mobil');
        return redirect()->back();
      }
    }
  }

  public function detail($id)
  {
    $data = [
      'title' => $this->title,
      'mobil' => $this->tMobil->find($id),
      'peminjam' => $this->tPeminjamMobil->getSuccessPeminjamanMobil($id),
      'validation' => $this->validator,
    ];
    return view('pages/master/mobil/detail', $data);
  }

  public function delete($id)
  {
    $this->tMobil->delete($id);
    session()->setFlashdata('message', 'Data berhasil di hapus');
    return redirect()->to(base_url($this->route));
  }
}
