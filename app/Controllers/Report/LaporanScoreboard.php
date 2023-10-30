<?php

namespace App\Controllers\Report;

use App\Controllers\BaseController;
use App\Models\PBranchModel;
use App\Models\PCommonModel;
use App\Models\TIbiModel;
use App\Models\TUserModel;


class LaporanScoreboard extends BaseController
{

  protected $tUser;
  protected $tDepartment;
  protected $pBranch;
  protected $tIbi;
  protected $role;
  protected $title;
  protected $route;
  protected $userCabang;

  public function __construct()
  {
    $this->tUser = new TUserModel();
    $this->tDepartment = new PCommonModel();
    $this->pBranch = new PBranchModel();
    $this->tIbi = new TIbiModel();
    $this->title = "Laporan scoreboard";
    $this->route = "laporan-score";
    $this->role = session()->get('user_department');
    $this->userCabang = session()->get('user_cabang');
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
      helper('count_week');

      $var_cabang  = $this->userCabang;
      $month = date('m');
      $year = date('Y');
      $cabang =   $this->pBranch->findBranchTarget($var_cabang);
      $date = date('F Y', strtotime("$year-$month-01"));
      $num_of_work = getNumOfWorkWeeksInMonth($month, $year);

      $booking = $cabang['pb_target'];
      $year_booking = $booking * 12;
      $week_booking = $booking / $num_of_work;

      $ia = $cabang['pb_target_ia'];
      $year_ia = $ia * 12;
      $week_ia = $ia / $num_of_work;

      $ia_p = $cabang['pb_target_ia_p'];
      $year_ia_p = $ia_p * 12;
      $week_ia_p = $ia_p / $num_of_work;

      $data = [
        'title' => $this->title,
        'branch' => $this->pBranch->getAllBranchName(),
        'title' => $this->title,
        'date' => $date,
        'week' => $num_of_work,
        'cabang' => $cabang,
        'year_b' => $year_booking,
        'w_booking' => $week_booking,
        'w_ia' => $week_ia,
        'year_ia' => $year_ia,
        'w_ia_p' => $week_ia_p,
        'year_ia_p' => $year_ia_p,
        'nasabah_ia' => $this->tIbi->getTargetAcheivement($var_cabang, $month, $year, 'IA'),
        'nasabah_ia_p' => $this->tIbi->getTargetAcheivement($var_cabang, $month, $year, 'IA_P'),
        'ao_ia' => $this->tIbi->aoPitstop($var_cabang, $month, $year, 'IA'),
        'ao_ia_p' => $this->tIbi->aoPitstop($var_cabang, $month, $year, 'IA_P'),
      ];

      return view('pages/report/laporan_scoreboard/index', $data);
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
        'tahun' => [
          'rules' => 'required',
          'errors' => [
            'required' => 'Masukkan tahun'
          ]
        ],
        'bulan' => [
          'rules' => 'required',
          'errors' => [
            'required' => 'Pilih bulan'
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
        helper('count_week');
        $var_cabang  = $this->userCabang;
        $year = date('Y');
        $month = date('m');
        $cabang =   $this->pBranch->findBranchTarget($var_cabang);
        $date = date('F Y', strtotime("$year-$month-01"));
        $num_of_work = getNumOfWorkWeeksInMonth($month, $year);

        $booking = $cabang['pb_target'];
        $year_booking = $booking * 12;
        $week_booking = $booking / $num_of_work;

        $ia = $cabang['pb_target_ia'];
        $year_ia = $ia * 12;
        $week_ia = $ia / $num_of_work;


        $ia_p = $cabang['pb_target_ia_p'];
        $year_ia_p = $ia_p * 12;
        $week_ia_p = $ia_p / $num_of_work;
        $data = [
          'title' => $this->title,
          'branch' => $this->pBranch->getAllBranchName(),
          'title' => $this->title,
          'date' => $date,
          'week' => $num_of_work,
          'cabang' => $cabang,
          'year_b' => $year_booking,
          'w_booking' => $week_booking,
          'w_ia' => $week_ia,
          'year_ia' => $year_ia,
          'w_ia_p' => $week_ia_p,
          'year_ia_p' => $year_ia_p,
          'nasabah_ia' => $this->tIbi->getTargetAcheivement($var_cabang, $month, $year, 'IA'),
          'nasabah_ia_p' => $this->tIbi->getTargetAcheivement($var_cabang, $month, $year, 'IA_P'),
          'ao_ia' => $this->tIbi->aoPitstop($var_cabang, $month, $year, 'IA'),
          'ao_ia_p' => $this->tIbi->aoPitstop($var_cabang, $month, $year, 'IA_P'),
          'validation' => $this->validator,

        ];
        return view('pages/report/laporan_scoreboard/index', $data);
      } else {
        helper('count_week');
        $month = $this->request->getVar('bulan');
        $year = $this->request->getVar('tahun');
        if ($this->userCabang == '001') {
          $var_cabang  = $this->request->getVar('cabang');
        } else {
          $var_cabang  = $this->userCabang;
        }

        switch ($var_cabang) {
          case "00":;
            $date = date('F Y', strtotime("$year-$month-01"));
            $num_of_work = getNumOfWorkWeeksInMonth($month, $year);
            $cabang = $this->pBranch->pitstopAll();
            $booking = $cabang['pb_target'];
            $year_booking = $booking * 12;
            $week_booking = $booking / $num_of_work;

            $ia = $cabang['pb_target_ia'];
            $year_ia = $ia * 12;
            $week_ia = $ia / $num_of_work;

            $ia_p = $cabang['pb_target_ia_p'];
            $year_ia_p = $ia_p * 12;
            $week_ia_p = $ia_p / $num_of_work;
            $data = [
              'title' => $this->title,
              'date' => $date,
              'week' => $num_of_work,
              'cabang' => $cabang,
              'year_b' => $year_booking,
              'w_booking' => $week_booking,
              'w_ia' => $week_ia,
              'year_ia' => $year_ia,
              'w_ia_p' => $week_ia_p,
              'year_ia_p' => $year_ia_p,
              'nasabah_ia' => $this->tIbi->getTargetAcheivementAll($month, $year, 'IA'),
              'nasabah_ia_p' => $this->tIbi->getTargetAcheivementAll($month, $year, 'IA_P'),
              'ao_ia' => $this->tIbi->aoPitstopAll($month, $year, 'IA'),
              'ao_ia_p' => $this->tIbi->aoPitstopAll($month, $year, 'IA_P'),
            ];
            // dd($data);
            return view('pages/report/laporan_scoreboard/allbranch', $data);
            break;

          default:
            $cabang = $this->pBranch->findBranchTarget($var_cabang);
            $date = date('F Y', strtotime("$year-$month-01"));
            $num_of_work = getNumOfWorkWeeksInMonth($month, $year);
            $booking = $cabang['pb_target'];
            $year_booking = $booking * 12;
            $week_booking = $booking / $num_of_work;

            $ia = $cabang['pb_target_ia'];
            $year_ia = $ia * 12;
            $week_ia = $ia / $num_of_work;

            $ia_p = $cabang['pb_target_ia_p'];
            $year_ia_p = $ia_p * 12;
            $week_ia_p = $ia_p / $num_of_work;
            $data = [
              'title' => $this->title,
              'date' => $date,
              'week' => $num_of_work,
              'cabang' => $cabang,
              'year_b' => $year_booking,
              'w_booking' => $week_booking,
              'w_ia' => $week_ia,
              'year_ia' => $year_ia,
              'w_ia_p' => $week_ia_p,
              'year_ia_p' => $year_ia_p,
              'nasabah_ia' => $this->tIbi->getTargetAcheivement($var_cabang, $month, $year, 'IA'),
              'nasabah_ia_p' => $this->tIbi->getTargetAcheivement($var_cabang, $month, $year, 'IA_P'),
              'ao_ia' => $this->tIbi->aoPitstop($var_cabang, $month, $year, 'IA'),
              'ao_ia_p' => $this->tIbi->aoPitstop($var_cabang, $month, $year, 'IA_P'),
            ];
            return view('pages/report/laporan_scoreboard/result', $data);
            break;
        }
      }
    } else {
      return view('errors/html/error_404');
    }
  }
}
