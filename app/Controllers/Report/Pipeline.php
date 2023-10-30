<?php

namespace App\Controllers\Report;

use App\Controllers\BaseController;
use App\Models\AOCabangModel;
use App\Models\PBranchModel;
use App\Models\PCommonModel;
use App\Models\TIbiModel;
use App\Models\TProgressModel;

class Pipeline extends BaseController
{
  protected $tAo;
  protected $tIbi;
  protected $tProgress;
  protected $tCommon;
  protected $userName;
  protected $title;
  protected $userCabang;
  protected $pBranch;
  protected $route;
  protected $pkCair;
  protected $pkDone;
  protected $pkHari;
  protected $sppk;
  protected $mak;
  protected $dokumenLengkap;
  protected $nasabahIA_P;
  protected $slik;
  protected $nasabahIA;

  public function __construct()
  {
    $this->pBranch = new PBranchModel();
    $this->tAo = new AOCabangModel();
    $this->tIbi = new TIbiModel();
    $this->tProgress = new TProgressModel();
    $this->tCommon = new PCommonModel();
    $this->userName = session()->get('user_name');
    $this->title =  "Pipeline Lending";
    $this->userCabang = session()->get('user_cabang');
    $this->route = "pipeline";
    $this->pkCair = '6';
    $this->pkDone = '5';
    $this->pkHari = '4';
    $this->sppk = '3';
    $this->mak = '2';
    $this->dokumenLengkap = '1B';
    $this->nasabahIA_P = '1A';
    $this->slik = '1S';
    $this->nasabahIA = '1';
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
      $start_date = date('01' . '/m/Y');
      $end_date = date('t/m/Y');
      if ($this->userCabang == '001') {
        $data = [
          'title' => $this->title,
          'route' => $this->route,
          'branch' => $this->pBranch->getAllBranchName(),
          'start_date' => $start_date,
          'end_date' => $end_date,
          'pkCair' => $this->tIbi->where('ti_progress_id', $this->pkCair)->pipeline(),
          'pkDone' => $this->tIbi->where('ti_progress_id', $this->pkDone)->pipeline(),
          'pkHari' => $this->tIbi->where('ti_progress_id', $this->pkHari)->pipeline(),
          'kcu' => $this->tIbi->where('ti_progress_id', $this->sppk)->where('ti_businesscd', 'K')->pipeline(),
          'sme' => $this->tIbi->where('ti_progress_id', $this->sppk)->where('ti_businesscd', 'S')->pipeline(),
          'mak' => $this->tIbi->where('ti_progress_id', $this->mak)->pipeline(),
          'doc' => $this->tIbi->where('ti_progress_id', $this->dokumenLengkap)->pipeline(),
          'ia_p' => $this->tIbi->where('ti_progress_id', $this->nasabahIA_P)->pipeline(),
          'slik' => $this->tIbi->where('ti_progress_id', $this->slik)->pipeline(),
          'ia' => $this->tIbi->where('ti_progress_id', $this->nasabahIA)->pipeline(),
        ];
      } else {
        $data = [
          'title' => $this->title,
          'route' => $this->route,
          'branch' => $this->pBranch->getAllBranchName(),
          'start_date' => $start_date,
          'end_date' => $end_date,
          'pkCair' => $this->tIbi->where('pb_brncd', $this->userCabang)->where('ti_progress_id', $this->pkCair)->pipeline(),
          'pkDone' => $this->tIbi->where('pb_brncd', $this->userCabang)->where('ti_progress_id', $this->pkDone)->pipeline(),
          'pkHari' => $this->tIbi->where('pb_brncd', $this->userCabang)->where('ti_progress_id', $this->pkHari)->pipeline(),
          'kcu' => $this->tIbi->where('pb_brncd', $this->userCabang)->where('ti_progress_id', $this->sppk)->where('ti_businesscd', 'K')->pipeline(),
          'sme' => $this->tIbi->where('pb_brncd', $this->userCabang)->where('ti_progress_id', $this->sppk)->where('ti_businesscd', 'S')->pipeline(),
          'mak' => $this->tIbi->where('pb_brncd', $this->userCabang)->where('ti_progress_id', $this->mak)->pipeline(),
          'doc' => $this->tIbi->where('pb_brncd', $this->userCabang)->where('ti_progress_id', $this->dokumenLengkap)->pipeline(),
          'ia_p' => $this->tIbi->where('pb_brncd', $this->userCabang)->where('ti_progress_id', $this->nasabahIA_P)->pipeline(),
          'slik' => $this->tIbi->where('pb_brncd', $this->userCabang)->where('ti_progress_id', $this->slik)->pipeline(),
          'ia' => $this->tIbi->where('pb_brncd', $this->userCabang)->where('ti_progress_id', $this->nasabahIA)->pipeline(),
        ];
      }

      return view('pages/report/pipeline/index', $data);
    } else {
      return view('errors/html/error_404');
    }
  }

  public function find()
  {
    if (
      session()->get('user_department') == "0000" || session()->get('user_department') == "0001" ||
      session()->get('user_department') == "0002" || session()->get('user_department') == "0003" ||
      session()->get('user_department') == "0021"  || session()->get('user_department') == "0024" ||
      session()->get('user_department') == "0025" || session()->get('user_department') == "0026" ||
      session()->get('user_department') == "0027"
    ) {
      $common_rules = [
        'start_date' => [
          'rules' => 'required',
          'errors' => [
            'required' => 'Masukkan tanggal awal '
          ]
        ],
        'end_date' => [
          'rules' => 'required',
          'errors' => [
            'required' => 'Masukkan tanggal akhir'
          ]
        ],
      ];

      if ($this->userCabang == '001') {
        $validation = $this->validate(array_merge($common_rules, [
          'cabang' => [
            'rules'  => 'required',
            'errors' => [
              'required' => 'Masukkan Cabang.'
            ]
          ]
        ]));
      } else {
        $validation = $this->validate($common_rules);
      }
      if (!$validation) {
        $start_date = date('01' . '/m/Y');
        $end_date = date('t/m/Y');
        if ($this->userCabang == '001') {
          $data = [
            'title' => $this->title,
            'route' => $this->route,
            'branch' => $this->pBranch->getAllBranchName(),
            'validation' => $this->validator,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'pkCair' => $this->tIbi->where('ti_progress_id', $this->pkCair)->pipeline(),
            'pkDone' => $this->tIbi->where('ti_progress_id', $this->pkDone)->pipeline(),
            'pkHari' => $this->tIbi->where('ti_progress_id', $this->pkHari)->pipeline(),
            'kcu' => $this->tIbi->where('ti_progress_id', $this->sppk)->where('ti_businesscd', 'K')->pipeline(),
            'sme' => $this->tIbi->where('ti_progress_id', $this->sppk)->where('ti_businesscd', 'S')->pipeline(),
            'mak' => $this->tIbi->where('ti_progress_id', $this->mak)->pipeline(),
            'doc' => $this->tIbi->where('ti_progress_id', $this->dokumenLengkap)->pipeline(),
            'ia_p' => $this->tIbi->where('ti_progress_id', $this->nasabahIA_P)->pipeline(),
            'slik' => $this->tIbi->where('ti_progress_id', $this->slik)->pipeline(),
            'ia' => $this->tIbi->where('ti_progress_id', $this->nasabahIA)->pipeline(),
          ];
        } else {
          $data = [
            'title' => $this->title,
            'route' => $this->route,
            'branch' => $this->pBranch->getAllBranchName(),
            'validation' => $this->validator,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'pkCair' => $this->tIbi->where('pb_brncd', $this->userCabang)->where('ti_progress_id', $this->pkCair)->pipeline(),
            'pkDone' => $this->tIbi->where('pb_brncd', $this->userCabang)->where('ti_progress_id', $this->pkDone)->pipeline(),
            'pkHari' => $this->tIbi->where('pb_brncd', $this->userCabang)->where('ti_progress_id', $this->pkHari)->pipeline(),
            'kcu' => $this->tIbi->where('pb_brncd', $this->userCabang)->where('ti_progress_id', $this->sppk)->where('ti_businesscd', 'K')->pipeline(),
            'sme' => $this->tIbi->where('pb_brncd', $this->userCabang)->where('ti_progress_id', $this->sppk)->where('ti_businesscd', 'S')->pipeline(),
            'mak' => $this->tIbi->where('pb_brncd', $this->userCabang)->where('ti_progress_id', $this->mak)->pipeline(),
            'doc' => $this->tIbi->where('pb_brncd', $this->userCabang)->where('ti_progress_id', $this->dokumenLengkap)->where('ti_plan', 'IA_P')->pipeline(),
            'ia_p' => $this->tIbi->where('pb_brncd', $this->userCabang)->where('ti_progress_id', $this->nasabahIA_P)->where('ti_plan', 'IA_P')->pipeline(),
            'slik' => $this->tIbi->where('pb_brncd', $this->userCabang)->where('ti_progress_id', $this->slik)->where('ti_plan', 'IA_P')->pipeline(),
            'ia' => $this->tIbi->where('pb_brncd', $this->userCabang)->where('ti_progress_id', $this->nasabahIA)->where('ti_plan', 'IA')->pipeline(),
          ];
        }

        return view('pages/report/pipeline/index', $data);
      } else {
        if ($this->userCabang == '001') {
          $branch = $this->request->getVar('cabang');
        } else {
          $branch = $this->userCabang;
        }
        $var_start_date = $this->request->getVar('start_date');
        $var_end_date = $this->request->getVar('end_date');
        $start_date = date_create_from_format('d/m/Y', $var_start_date)->format('Y-m-d');
        $end_date = date_create_from_format('d/m/Y', $var_end_date)->format('Y-m-d');

        if ($branch !== "SME" && $branch !== "UMKM") {
          $data = [
            'title' => $this->title,
            'route' => $this->route,
            'branch' => $this->pBranch->findBranchTarget($branch),
            'start_date' => $var_start_date,
            'end_date' => $var_end_date,
            'pkCair' => $this->tIbi->where('ti_progress_id', $this->pkCair)->pipelineFind($branch, $start_date, $end_date),
            'pkDone' => $this->tIbi->where('ti_progress_id', $this->pkDone)->pipelineFind($branch, $start_date, $end_date),
            'pkHari' => $this->tIbi->where('ti_progress_id', $this->pkHari)->pipelineFind($branch, $start_date, $end_date),
            'kcu' => $this->tIbi->where('ti_progress_id', $this->sppk)->where('ti_businesscd', 'K')->pipelineFind($branch, $start_date, $end_date),
            'sme' => $this->tIbi->where('ti_progress_id', $this->sppk)->where('ti_businesscd', 'S')->pipelineFind($branch, $start_date, $end_date),
            'mak' => $this->tIbi->where('ti_progress_id', $this->mak)->pipelineFind($branch, $start_date, $end_date),
            'doc' => $this->tIbi->where('ti_progress_id', $this->dokumenLengkap)->pipelineFind($branch, $start_date, $end_date),
            'ia_p' => $this->tIbi->where('ti_progress_id', $this->nasabahIA_P)->pipelineFind($branch, $start_date, $end_date),
            'slik' => $this->tIbi->where('ti_progress_id', $this->slik)->pipelineFind($branch, $start_date, $end_date),
            'ia' => $this->tIbi->where('ti_progress_id', $this->nasabahIA)->pipelineFind($branch, $start_date, $end_date),
          ];
        } else {
          $data = [
            'title' => $this->title,
            'route' => $this->route,
            'branch' => $branch,
            'start_date' => $var_start_date,
            'end_date' => $var_end_date,
            'pkCair' => $this->tIbi->where('ti_progress_id', $this->pkCair)->pipelineFindCtrlBrnch($branch, $start_date, $end_date),
            'pkDone' => $this->tIbi->where('ti_progress_id', $this->pkDone)->pipelineFindCtrlBrnch($branch, $start_date, $end_date),
            'pkHari' => $this->tIbi->where('ti_progress_id', $this->pkHari)->pipelineFindCtrlBrnch($branch, $start_date, $end_date),
            'kcu' => $this->tIbi->where('ti_progress_id', $this->sppk)->where('ti_businesscd', 'K')->pipelineFindCtrlBrnch($branch, $start_date, $end_date),
            'sme' => $this->tIbi->where('ti_progress_id', $this->sppk)->where('ti_businesscd', 'S')->pipelineFindCtrlBrnch($branch, $start_date, $end_date),
            'mak' => $this->tIbi->where('ti_progress_id', $this->mak)->pipelineFindCtrlBrnch($branch, $start_date, $end_date),
            'doc' => $this->tIbi->where('ti_progress_id', $this->dokumenLengkap)->pipelineFindCtrlBrnch($branch, $start_date, $end_date),
            'ia_p' => $this->tIbi->where('ti_progress_id', $this->nasabahIA_P)->pipelineFindCtrlBrnch($branch, $start_date, $end_date),
            'slik' => $this->tIbi->where('ti_progress_id', $this->slik)->pipelineFindCtrlBrnch($branch, $start_date, $end_date),
            'ia' => $this->tIbi->where('ti_progress_id', $this->nasabahIA)->pipelineFindCtrlBrnch($branch, $start_date, $end_date),
          ];
        }

        return view('pages/report/pipeline/result', $data);
      }
    } else {
      return view('errors/html/error_404');
    }
  }


  public function detail($id)
  {
    if (
      session()->get('user_department') == "0000" || session()->get('user_department') == "0001" ||
      session()->get('user_department') == "0002" || session()->get('user_department') == "0003" ||
      session()->get('user_department') == "0021"  || session()->get('user_department') == "0024" ||
      session()->get('user_department') == "0025" || session()->get('user_department') == "0026" ||
      session()->get('user_department') == "0027"
    ) {
      $nasabah = $this->tIbi->find($id);
      $progress = $nasabah['ti_progress_id'];

      if ($progress == '1' || $progress == '1A') {
        $data = [
          'nasabah' => $this->tProgress->reportPipelineNasabah($id),
          'title' => $this->title,
        ];
        // dd($data);
        return view('pages/report/pipeline/detail_nasabah', $data);
      } else {
        $data = [
          'nasabah' => $this->tIbi->findNasabah($id),
          'title' => $this->title,
          'progress' => $this->tProgress->reportPipeline($id),
          'history' => $this->tProgress->getHistory($id),
          'route' => $this->route,
        ];
        return view('pages/report/pipeline/detail', $data);
      }
    } else {
      return view('errors/html/error_404');
    }
  }
}
