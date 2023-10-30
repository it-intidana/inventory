<?php

namespace App\Controllers\Report;

use App\Controllers\BaseController;
use App\Models\AOCabangModel;
use App\Models\PBranchModel;
use App\Models\TIbiModel;
use App\Models\TProgressModel;

class PipelineSummary extends BaseController
{
  protected $tAo;
  protected $tIbi;
  protected $tProgress;
  protected $userName;
  protected $title;
  protected $userCabang;
  protected $pBranch;
  protected $route;
  protected $pkDone;
  protected $pkHari;
  protected $sppk;
  protected $mak;
  protected $nasabah;

  public function __construct()
  {
    $this->pBranch = new PBranchModel();
    $this->tAo = new AOCabangModel();
    $this->tIbi = new TIbiModel();
    $this->tProgress = new TProgressModel();
    $this->userName = session()->get('user_name');
    $this->title =  "Laporan Pipeline Lending (Summary)";
    $this->userCabang = session()->get('user_cabang');

    $this->pkDone = '5';
    $this->pkHari = '4';
    $this->sppk = '3';
    $this->mak = '2';
    $this->nasabah = '1';
  }

  public function index()
  {
    if (
      session()->get('user_department') == "0000" || session()->get('user_department') == "0001" ||
      session()->get('user_department') == "0002" || session()->get('user_department') == "0003" ||
      session()->get('user_department') == "0021"  || session()->get('user_department') == "0024" ||
      session()->get('user_department') == "0025" || session()->get('user_department') == "0026" ||  
      session()->get('user_department') == "0027"
    ) {
      $data = [
        'title' => $this->title,
        'route' => $this->route,
        'pk_done' => $this->pBranch->getPipelineSummary($this->pkDone),
        'pkHari' => $this->pBranch->getPipelineSummary($this->pkHari),
        'kcu' => $this->pBranch->getPipelineSummaryBusinessCd($this->sppk, 'K'),
        'sme' => $this->pBranch->getPipelineSummaryBusinessCd($this->sppk, 'S'),
        'mak' => $this->pBranch->getPipelineSummary($this->mak),
        'ia_p' => $this->pBranch->getPipelineSummaryPlan($this->nasabah, 'IA_P'),
        'ia' => $this->pBranch->getPipelineSummaryPlan($this->nasabah, 'IA'),
      ];
      //   dd($data);
      return view('pages/report/pipeline_summary/index', $data);
    } else {
      return view('errors/html/error_404');
    }
  }
}
