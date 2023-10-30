<?php

namespace App\Controllers\Main;

use App\Controllers\BaseController;
use App\Models\TCoreBankingModel;
use App\Models\TMobileBankingModel;

class Rekonsiliasi extends BaseController
{
  protected $tCoreBanking;
  protected $tMobileBanking;
  protected $title;
  protected $route;

  public function __construct()
  {
    $this->tCoreBanking = new TCoreBankingModel();
    $this->tMobileBanking = new TMobileBankingModel();
    $this->title = "Data Core Banking & Data Mobile Banking";
    $this->route = "rekonsiliasi";
  }

  public function index()
  {

    $data = [
      'route' => $this->route,
      'title' => $this->title,
    ];
    return view('pages/main/rekonsiliasi/index', $data);
  }

  public function find()
  {
    $validation = $this->validate([
      'tanggal_transaksi' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Masukkan tanggal transaksi'
        ],
      ]
    ]);

    if (!$validation) {
      $data = [
        'route' => $this->route,
        'title' => $this->title,
      ];
      return view('pages/main/rekonsiliasi/index', $data);
    } else {
      $var_date = $this->request->getVar('tanggal_transaksi');
      $date = str_replace('/', '-', $var_date);
      $conv = date("Y-m-d", strtotime($date));

      $check_cb = $this->tCoreBanking->getDate($conv);
      $check_mb = $this->tMobileBanking->getDate($conv);

      if ($check_cb && $check_mb) {
        $data = [
          'same' => $this->tCoreBanking->getDataSame($conv),
          'na_cb' => $this->tCoreBanking->getDataNotFoundInCB($conv),
          'na_mb' => $this->tCoreBanking->getDataNotFoundInMB($conv),
          'route' => $this->route,
          'title' => $this->title,
        ];
        return view('pages/main/rekonsiliasi/result', $data);
      }else{
        session()->setFlashdata('error', 'Tidak dapat menemukan data tanggal transaksi');
        return redirect()->to(base_url($this->route));
      }
    }
  }


  public function import()
  {
    $data = [
      'route' => $this->route,
      'title' => $this->title,
    ];
    return view('pages/main/rekonsiliasi/import', $data);
  }

  public function save()
  {
    $validation = $this->validate([
      'core_banking' => [
        'rules' => 'uploaded[core_banking]|mime_in[core_banking,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,text/csv]|max_size[core_banking,5048]',
        'errors' => [
          'uploaded' => 'Masukkan dokumen core banking',
        ]
      ],
      'mobile_banking' => [
        'rules' => 'uploaded[mobile_banking]|mime_in[mobile_banking,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,text/csv]|max_size[mobile_banking,5048]',
        'errors' => [
          'uploaded' => 'Masukkan dokumen mobile banking'
        ]
      ],
      'tanggal_transaksi' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Masukkan tanggal transaksi'
        ],
      ]
    ]);

    if (!$validation) {
      return view('pages/main/rekonsiliasi/import', [
        'title' => $this->title,
        'route' => $this->route,
        'validation' => $this->validator,
      ]);
    } else {
      $cb_file = $this->request->getFile('core_banking');
      $mb_file = $this->request->getFile('mobile_banking');
      $var_date = $this->request->getVar('tanggal_transaksi');
      $date = str_replace('/', '-', $var_date);
      $conv = date("Y-m-d", strtotime($date));

      $this->readAndInsertData($cb_file, $conv, $this->tCoreBanking, "cb_noref", "cb_tgl_transaksi");
      $this->readAndInsertData($mb_file, $conv, $this->tMobileBanking, "mb_noref", "mb_tgl_transaksi");

      session()->setFlashdata('message', 'Data berhasil diimport');
      return redirect()->to(base_url('rekonsiliasi/import'));
    }
  }

  private function readAndInsertData($file, $date, $table, $column, $column_date)
  {
    $ext = $file->getClientExtension();
    if ($ext == 'xls') {
      $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
    } elseif ($ext == 'xlsx') {
      $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
    } else {
      $reader = new \PhpOffice\PhpSpreadsheet\Reader\Csv();
    }

    $spreadsheet = $reader->load($file);
    $worksheet = $spreadsheet->getActiveSheet();
    $data = $worksheet->toArray();

    foreach ($data as $x => $row) {
      if ($x == 0) {
        continue;
      }

      $noref = trim($row[0]);

      $dataCompare = [
        $column => $noref,
        $column_date => $date,
      ];

      $table->insert($dataCompare);
    }
  }
}
