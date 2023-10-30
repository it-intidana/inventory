<?php

namespace App\Controllers\Scoreboard;

use App\Controllers\BaseController;
use App\Models\MScoreModel;
use App\Models\PBranchModel;
use App\Models\PCommonModel;
use App\Models\TUserModel;


class Master extends BaseController
{

  protected $tUser;
  protected $tDepartment;
  protected $mScore;
  protected $pBranch;
  protected $role;
  protected $title;
  protected $route;

  public function __construct()
  {
    $this->tUser = new TUserModel();
    $this->tDepartment = new PCommonModel();
    $this->pBranch = new PBranchModel();
    $this->mScore = new MScoreModel();
    $this->title = "Master scoreboard";
    $this->route = "master-score";
    $this->role = session()->get('user_department');
  }

  public function index()
  {
    $data = [
      'title' => $this->title,
      'branch' => $this->pBranch->getAllBranchName()
    ];
    return view('pages/scoreboard/master', $data);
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
      'bulan' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Pilih bulan'
        ]
      ],
      'tahun' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Masukkan tahun'
        ]
      ],
      'booking' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Masukkan booking'
        ]
      ],
      'ia' => [
        'rules' => 'required',
        'errors' =>[
          'required' => 'Masukkan IA'
        ]
      ],
      'ia_p' => [
        'rules' => 'required',
        'errors' =>[
          'required' => 'Masukkan IA+'
        ]
      ],
    ]);

    if (!$validation) {
      $data = [
        'title' => $this->title,
        'validation' => $this->validator,
        'branch' => $this->pBranch->getAllBranchName()
      ];
      return view('pages/scoreboard/master', $data);
    } else {
      $booking = $this->request->getVar('booking');
      $data = [
        'msc_branch' => $this->request->getVar('cabang'),
        'msc_ia' => $this->request->getVar('ia_p'),
        'msc_month' => $this->request->getVar('bulan'),
        'msc_year' => $this->request->getVar('tahun'),
        'msc_booking' => (int)str_replace(',', '', $booking),
        'msc_ia_p' => $this->request->getVar('ia_p')
      ];      
      // dd($data);
      $this->mScore->insert($data);
      session()->setFlashdata('message', 'Berhasil menambahkan data master scoreboard');
      return redirect()->to(base_url($this->route));
    }
  }
}
