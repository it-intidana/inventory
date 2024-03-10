<?php

namespace App\Controllers\Main;

use App\Controllers\BaseController;
use App\Models\HTransactionModel;
use App\Models\TAktivitasNasabahModel;
use App\Models\TMobileBankingModel;

class AktivitasNasabah extends BaseController
{
  protected $tAktivitasNasabah;
  protected $tMobileBanking;
  protected $hTransaction;
  protected $employeeID;
  protected $userName;
  protected $title;
  protected $route;

  public function __construct()
  {
    $this->tAktivitasNasabah = new TAktivitasNasabahModel();
    $this->tMobileBanking = new TMobileBankingModel();
    $this->hTransaction = new HTransactionModel();
    $this->employeeID = session()->get('employee_id');
    $this->userName = session()->get('user_name');
    $this->title = "Laporan FDS";
    $this->route = "aktivitas-nasabah";
  }


  public function index()
  {
    $data = [
      'route' => $this->route,
      'title' => $this->title,
    ];
    return view('pages/main/fds/index', $data);
  }

  public function result()
  {
    $data = [
      'route' => $this->route,
      'title' => $this->title,
      'nasabah' => $this->tAktivitasNasabah->findAll(),
    ];
    return view('pages/main/aktivitas_nasabah/result', $data);
  }


  public function import()
  {
    $data = [
      'route' => $this->route,
      'title' => $this->title,
    ];
    return view('pages/main/aktivitas_nasabah/import', $data);
  }

  public function save()
  {
    $validation = $this->validate([
      'aktivitas_nasabah' => [
        'rules' => 'uploaded[aktivitas_nasabah]|mime_in[aktivitas_nasabah,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,text/csv]|max_size[aktivitas_nasabah,5048]',
        'errors' => [
          'uploaded' => 'Masukkan dokumen aktivitas nasabah'
        ]
      ],
    ]);

    if (!$validation) {
      return view('pages/main/aktivitas_nasabah/import', [
        'title' => $this->title,
        'route' => $this->route,
        'validation' => $this->validator,
      ]);
    } else {
      $transaksi_file = $this->request->getFile('aktivitas_nasabah');
      $ext = $transaksi_file->getClientExtension();

      if ($ext == 'xls') {
        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
      } elseif ($ext == 'xlsx') {
        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
      } else {
        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Csv();
      }

      $spreadsheet = $reader->load($transaksi_file);

      $worksheet = $spreadsheet->getActiveSheet();
      $lastRow = $worksheet->getHighestRow();
      $range = 'A6:E' . $lastRow;
      $data = $worksheet->rangeToArray($range);


      $existingRecord = $this->tAktivitasNasabah->findAll();

      if ($existingRecord > 0) {
        // insert all existing record to h transaction
        $this->insertHTransactionData($existingRecord);
        // Truncate transaction data
        $this->tAktivitasNasabah->truncate();
      }
      foreach ($data as $x => $row) {
        if ($x == 0) {
          continue;
        }

        $user_id = trim($row[2 - 1]);
        $date = trim($row[3 - 1]);
        $type = trim($row[4 - 1]);
        $info = trim($row[5 - 1]);

        if ($user_id == null) {
          continue;
        }

        $data = [
          'tan_user_id' => $user_id,
          'tan_date' => $date,
          'tan_type' => $type,
          'tan_info' => $info,
          'tan_useride' => $this->userName,
          'tan_update_dte' => date('Y-m-d H:i:s'),
        ];
        $this->tAktivitasNasabah->insert($data);
      }

      session()->setFlashdata('message', 'Data berhasil diimport');
      return redirect()->to(base_url('fds/import'));
    }
  }

  private function insertHTransactionData($existingRecord)
  {
    foreach ($existingRecord as $record) {
      $htrData = [
        'htr_no_rekening' => $record['ttr_no_rekening'],
        'htr_user_id' => $record['ttr_user_id'],
        'htr_tujuan' => $record['ttr_tujuan'],
        'htr_nama_pelanggan' => $record['ttr_nama_pelanggan'],
        'htr_harga_pokok' => $record['ttr_harga_pokok'],
        'htr_biaya_admin' => $record['ttr_biaya_admin'],
        'htr_jumlah' =>  $record['ttr_jumlah'],
        'htr_no_reff' => $record['ttr_no_reff'],
        'htr_tgl_eksekusi' => $record['ttr_tgl_eksekusi'],
        'htr_tgl_transaksi' => $record['ttr_tgl_transaksi'],
        'htr_status' => $record['ttr_status'],
        'ttr_useride' => $record['ttr_useride'],
        'ttr_update_dte' => $record['ttr_update_dte'],
        'htr_update_dte' => date('Y-m-d H:i:s'),
      ];
      $this->hTransaction->insert($htrData);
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

  public function view_import_aktivitas()
  {
    $data = [
      'route' => $this->route,
      'title' => $this->title,
    ];
    return view('pages/main/fds/import_aktivitas', $data);
  }
}
