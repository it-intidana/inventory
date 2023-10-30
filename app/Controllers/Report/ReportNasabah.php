<?php

namespace App\Controllers\Report;

use App\Controllers\BaseController;
use App\Models\AOCabangModel;
use App\Models\PBranchModel;
use App\Models\PCommonModel;
use App\Models\TIbiModel;
use App\Models\TProgressModel;

class ReportNasabah extends BaseController
{
  protected $pBranch;
  protected $aoCabang;
  protected $tProgress;
  protected $tIbi;
  protected $tCabang;
  protected $tCommon;
  protected $userName;
  protected $userCabang;
  protected $employeeId;
  protected $title;
  protected $route;

  public function __construct()
  {
    $this->aoCabang = new AOCabangModel();
    $this->pBranch = new PBranchModel();
    $this->tProgress = new TProgressModel();
    $this->tIbi = new TIbiModel();
    $this->tCabang = new PBranchModel();
    $this->tCommon = new PCommonModel();
    $this->userName =  session()->get('user_name');
    $this->userCabang =  session()->get('user_cabang');
    $this->employeeId =  session()->get('employee_id');
    $this->title = "Laporan Nasabah";
    $this->route = "laporan-nasabah";
  }

  public function index()
  {
      if ($this->userCabang == "001") {
        $data = [
          'branch' => $this->pBranch->getAllBranchName(),
          'ao' => $this->aoCabang->getAll(),
          'title' => $this->title,
        ];
      } else {
        $data = [
          'branch' => $this->pBranch->find($this->userCabang),
          'ao' => $this->aoCabang->getAllAoCabang($this->userCabang),
          'title' => $this->title,
        ];
      }
      return view('pages/report/nasabah/index', $data);
  }

  public function report()
  {
    if ($this->userCabang == "001") {
    $cabang = $this->request->getVar('cabang');
    $ao = $this->request->getVar('ao');
    $noID = $this->request->getVar('nomor_id');
    $nama = $this->request->getVar('nama');
    }else{
      $cabang = $this->userCabang;
      $ao = $this->request->getVar('ao');
      $noID = $this->request->getVar('nomor_id');
      $nama = $this->request->getVar('nama');
    }
    $item = $this->tProgress->search($cabang, $ao, $noID, $nama);
    if ($item) {
      $data = [
        'history' => $item,
        'title' => $this->title,
        'route' => $this->route,
      ];
      return view('pages/report/nasabah/report', $data);
    } else {
      session()->setFlashdata('error', 'Tidak dapat menemukan history');
      return redirect()->to(base_url($this->route));
    }
  }

  public function detail($id)
  {
    $data = [
      'nasabah' => $this->tIbi->findNasabah($id),
      'title' => $this->title,
      'history' => $this->tProgress->getHistory($id),
      'route' => $this->route,
    ];

    return view('pages/report/nasabah/detail', $data);
  }

  public function formDetail($id)
  {
    $progress = $this->tProgress->getFormDetail($id);
    $progress_id = $progress['tp_progress_id'];

    $ti_id = $progress['ti_id'];
    if ($progress_id == '1') {
      $data = array(
        'nasabah' => $this->tIbi->find($ti_id),
        'title' => $this->title,
        'branch' => $this->tCabang->getAllBranchName(),
        'ao' => $this->aoCabang->getAllAoName(),
        'usaha' => $this->tCommon->getAllJenisUsaha(),
        'status' => $this->tCommon->getAllStatusCredit(),
        'kota' => $this->tCommon->getAllKota(),
        'gender' => $this->tCommon->getAllGender(),
        'jenis' => $this->tCommon->getAllJenisNasabah(),
        'plan' => $this->tCommon->getAllPlan(),
      );

      return view('pages/report/nasabah/nasabah_detail', $data);
    } else {
      $data = [
        'progress' => $progress,
        'title' => $this->title,
        'route' => $this->route,
      ];

      return view('pages/report/nasabah/form_detail', $data);
    }
  }
}
