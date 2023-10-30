<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\AOCabangModel;
use App\Models\PBranchModel;

class AoCabang extends BaseController
{

  protected $aoCabang;
  protected $pBranch;
  protected $title;
  protected $route;

  public function __construct()
  {
    $this->pBranch = new PBranchModel();
    $this->aoCabang = new AOCabangModel();
    $this->title = "Account Officer";
    $this->route = "ao-cabang";
  }

  public function index()
  {

    $data = [
      'title' => $this->title,
      'cabang' => $this->aoCabang->getAll(),
    ];
    return view('pages/master/ao_cabang/index', $data);
  }

  public function create()
  {
    $data = [
      'title' => $this->title,
      'validation' => $this->validator,
      'branch' => $this->pBranch->getAllBranchName(),
    ];
    return view('pages/master/ao_cabang/create', $data);
  }

  public function save()
  {
    helper(['form', 'url']);

    $validation = $this->validate([
      'cabang' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Pilih Cabang.'
        ]
      ],
      'nama_ao' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Masukkan Nama AO.'
        ]
      ],
      'employee_id' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Masukkan employee id.'
        ]
      ],
      'business' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Pilih business code.'
        ]
      ],
    ]);
    if (!$validation) {
      $data = [
        'title' => $this->title,
        'validation' => $this->validator,
        'branch' => $this->pBranch->getAllBranchName(),
      ];
      return view('pages/master/ao_cabang/create', $data);
    } else {
      $data = [
        "ac_kode_cabang" => $this->request->getVar('cabang'),
        'ac_employee_id' => $this->request->getVar('employee_id'),
        "ac_nama_ao" => $this->request->getVar('nama_ao'),
        "ac_businesscd" => $this->request->getVar('business'),
      ];
      $this->aoCabang->insert($data);
      session()->setFlashdata('message', 'Berhasil menambahkan AO Cabang');
      return redirect()->to(base_url($this->route));
    }
  }

  public function edit($id)
  {
    $data = [
      'title' => $this->title,
      'ao_cabang' => $this->aoCabang->find($id),
      'validation' => $this->validator,
      'branch' => $this->pBranch->findAll(),
    ];
    return view('pages/master/ao_cabang/edit', $data);
  }

  public function update($id)
  {
    helper(['form', 'url']);

    $validation = $this->validate([
      'cabang' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Pilih Cabang.'
        ]
      ],
      'nama_ao' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Masukkan Nama AO.'
        ]
      ],
      'employee_id' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Masukkan employee id.'
        ]
      ],
      'business' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Pilih business code.'
        ]
      ],
    ]);

    if (!$validation) {
      $data = [
        'title' => $this->title,
        'ao_cabang' => $this->aoCabang->find($id),
        'validation' => $this->validator,
        'branch' => $this->pBranch->findAll(),

      ];
      return view('pages/master/ao_cabang/edit', $data);
    } else {
      $data =  [
        "ac_kode_cabang" => $this->request->getVar('cabang'),
        'ac_employee_id' => $this->request->getVar('employee_id'),
        "ac_nama_ao" => $this->request->getVar('nama_ao'),
        "ac_businesscd" => $this->request->getVar('business'),
      ];
      $this->aoCabang->update($id, $data);
      session()->setFlashdata('message', 'Berhasil update data AO Cabang');
      return redirect()->to(base_url($this->route));
    }
  }

  public function delete($id)
  {
    $this->aoCabang->delete($id);
    session()->setFlashdata('message', 'Data berhasil di hapus');
    return redirect()->to(base_url($this->route));
  }
}
