<?php

namespace App\Controllers\Scoreboard;

use App\Controllers\BaseController;
use App\Models\AOCabangModel;
use App\Models\PBranchModel;
use App\Models\TRScoreModel;

class Realisasi extends BaseController
{

  protected $tAo;
  protected $pBranch;
  protected $tRScore;
  protected $role;
  protected $title;
  protected $route;

  public function __construct()
  {
    $this->pBranch = new PBranchModel();
    $this->tAo = new AOCabangModel();
    $this->tRScore = new TRScoreModel();
    $this->title = "Realisasi scoreboard";
    $this->route = "realisasi-score";
    $this->role = session()->get('user_department');
  }

  public function index()
  {
    $data = [
      'branch' => $this->pBranch->getAllBranchName(),
      'ao' => $this->tAo->getAllAoName(),
      'title' => $this->title,
    ];
    return view('pages/scoreboard/realisasi', $data);
  }

  public function save()
  {
    $validation = $this->validate([
      'cabang' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Pilih cabang'
        ]
      ],
      'date' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Pilih tanggal'
        ]
      ],
      'kode_nama_ao' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Pilih AO'
        ]
      ],
      'booking' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Masukkan booking'
        ]
      ],
      'ia' => [
        'rules' =>  'required',
        'errors' => [
          'required' => 'Masukkan IA'
        ]
      ],
      'ia_p' => [
        'rules' =>  'required',
        'errors' => [
          'required' => 'Masukkan IA+'
        ]
      ],
    ]);

    if (!$validation) {
      $data = [
        'title' => $this->title,
        'validation' => $this->validator,
        'branch' => $this->pBranch->getAllBranchName(),
        'ao' => $this->tAo->getAllAoName(),
      ];
      return view('pages/scoreboard/realisasi', $data);
    } else {
      $separator = $this->request->getVar('booking');
      $var_date =  $this->request->getVar('date');
      $date = str_replace('/', '-', $var_date);

      $data = [
        'tr_branch' => $this->request->getVar('cabang'),
        'tr_ao' => $this->request->getVar('kode_nama_ao'),
        'tr_booking' => (int)str_replace(',', '', $separator),
        'tr_ia' => $this->request->getVar('ia'),
        'tr_ia_p' => $this->request->getVar('ia_p'),
        'tr_date' =>  date("Y-m-d", strtotime($date)),
      ];
      $this->tRScore->insert($data);
      session()->setFlashdata('message', 'Berhasil menambahkan realisasi scoreboard');
      return redirect()->to(base_url($this->route));
    }
  }
}
