<?php

namespace App\Controllers\Report;

use App\Controllers\BaseController;
use App\Models\AOCabangModel;
use App\Models\PBranchModel;
use App\Models\TIbiModel;
use App\Models\TProgressModel;

class Pencairan extends BaseController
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

  public function __construct()
  {
    $this->pBranch = new PBranchModel();
    $this->tAo = new AOCabangModel();
    $this->tIbi = new TIbiModel();
    $this->tProgress = new TProgressModel();
    $this->userName = session()->get('user_name');
    $this->title =  "Laporan Pencairan";
    $this->userCabang = session()->get('user_cabang');

    $this->pkDone = '5';
    $this->pkHari = '4';
    $this->sppk = '3';
    $this->mak = '2';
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
          'start_date' => $start_date,
          'end_date' => $end_date,
          'pencairan' => $this->tAo->getNasabahCabang(),
        ];
        return view('pages/report/pencairan/index', $data);
      } else {
        $data = [
          'title' => $this->title,
          'route' => $this->route,
          'start_date' => $start_date,
          'end_date' => $end_date,
          'pencairan' => $this->tAo->getNasabahSingleCabang($this->userCabang),
        ];
      }
      return view('pages/report/pencairan/cabang', $data);
    } else {
      return view('errors/html/error_404');
    }
  }

  public function find()
  {
    helper('count_week');
    if (
      session()->get('user_department') == "0000" || session()->get('user_department') == "0001" ||
      session()->get('user_department') == "0002" || session()->get('user_department') == "0003" ||
      session()->get('user_department') == "0021"  || session()->get('user_department') == "0024" ||
      session()->get('user_department') == "0025" || session()->get('user_department') == "0026" ||
      session()->get('user_department') == "0027"
    ) {
      $validation = $this->validate([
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
      ]);

      if (!$validation) {
        $start_date = date('01' . '/m/Y');
        $end_date = date('t/m/Y');

        if ($this->userCabang == '001') {
          $data = [
            'title' => $this->title,
            'route' => $this->route,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'validation' => $this->validator,
            'pencairan' => $this->tAo->getNasabahCabang(),
          ];
          return view('pages/report/pencairan/index', $data);
        } else {
          $data = [
            'title' => $this->title,
            'route' => $this->route,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'validation' => $this->validator,
            'pencairan' => $this->tAo->getNasabahSingleCabang($this->userCabang),
          ];
        }
        return view('pages/report/pencairan/cabang', $data);
      } else {
        $var_start_date = $this->request->getVar('start_date');
        $var_end_date = $this->request->getVar('end_date');
        $start_date = date_create_from_format('d/m/Y', $var_start_date)->format('Y-m-d');
        $end_date = date_create_from_format('d/m/Y', $var_end_date)->format('Y-m-d');

        $date_diff = getMonth($start_date, $end_date);
        if ($this->userCabang == '001') {
          $data = [
            'title' => $this->title,
            'route' => $this->route,
            'start_date' => $var_start_date,
            'end_date' => $var_end_date,
            'pencairan' => $this->tAo->getNasabahCabangFind($start_date, $end_date, $date_diff),
          ];
          return view('pages/report/pencairan/result', $data);
        } else {
          $data = [
            'title' => $this->title,
            'route' => $this->route,
            'start_date' => $var_start_date,
            'end_date' => $var_end_date,
            'pencairan' => $this->tAo->getNasabahSingleCabangFind($this->userCabang, $start_date, $end_date, $date_diff),
          ];
          return view('pages/report/pencairan/result_cabang', $data);
        }
      }
    } else {
      return view('errors/html/error_404');
    }
  }
}
