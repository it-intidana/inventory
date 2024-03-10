<?php

namespace App\Controllers\Main;

use App\Controllers\BaseController;
use App\Models\HTransactionModel;
use App\Models\TMobileBankingModel;
use App\Models\TTransactionModel;

class Fds extends BaseController
{
  protected $tTransaction;
  protected $tMobileBanking;
  protected $hTransaction;
  protected $employeeID;
  protected $title;
  protected $route;

  public function __construct()
  {
    $this->tTransaction = new TTransactionModel();
    $this->tMobileBanking = new TMobileBankingModel();
    $this->hTransaction = new HTransactionModel();
    $this->employeeID = session()->get('employee_id');
    $this->title = "Laporan FDS";
    $this->route = "fds";
  }


  public function index()
  {
    $data = [
      'route' => $this->route,
      'title' => $this->title,
    ];
    return view('pages/main/fds/index', $data);
  }

  public function find()
  {
    $validation = $this->validate([
      'start_date' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Masukkan tanggal awal'
        ],
      ],
      'end_date' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Masukkan tanggal akhir'
        ],
      ]
    ]);

    if (!$validation) {
      $data = [
        'route' => $this->route,
        'title' => $this->title,
        'validation' => $this->validator,
      ];
      return view('pages/main/fds/index', $data);
    } else {
      $var_s_date = $this->request->getVar('start_date');
      $var_e_date = $this->request->getVar('end_date');

      $start_date = date_create_from_format('d/m/Y',  $var_s_date)->format('Y-m-d 00:00:00');
      $end_date = date_create_from_format('d/m/Y', $var_e_date)->format('Y-m-d 23:59:59');

      // Check if the start date is greater than the end date
      if ($start_date > $end_date) {
        session()->setFlashdata('error', 'Silakan periksa kembali rentang waktu yang Anda masukkan. Pastikan tanggal awal lebih kecil daripada tanggal akhir.');
        return redirect()->to(base_url($this->route));
      }

      // Check if data exists for the given date range
      $check_date = $this->tTransaction->check_date($start_date, $end_date);

      if ($check_date) {
        $data = [
          'route' => $this->route,
          'title' => $this->title,
          'start_date' => $var_s_date,
          'end_date' => $var_e_date,
          'max_off_us' => $this->tTransaction->max_off_us_date($start_date, $end_date),
          'max_on_us' => $this->tTransaction->max_on_us_date($start_date, $end_date),
          'max_purchase' => $this->tTransaction->max_purchase_date($start_date, $end_date),
          'max_payment' => $this->tTransaction->max_payment_date($start_date, $end_date),
          'anomalies' => $this->tTransaction->detect_anomalies_date($start_date, $end_date),
          'entry' => $this->tTransaction->user_entry_date($start_date, $end_date),
        ];
        return view('pages/main/fds/result', $data);
      } else {
        session()->setFlashdata('error', 'Tidak ada data yang sesuai dengan rentang waktu dari ' .  $var_s_date . ' hingga ' . $var_e_date . '.');
        return redirect()->to(base_url($this->route));
      }
    }
  }

  public function result()
  {
    $data = [
      'route' => $this->route,
      'title' => $this->title,
      'max_off_us' => $this->tTransaction->max_off_us(),
    ];
    return view('pages/main/fds/result', $data);
  }


  public function import()
  {
    $data = [
      'route' => $this->route,
      'title' => $this->title,
    ];
    return view('pages/main/fds/import', $data);
  }

  public function save()
  {
    $validation = $this->validate([
      'laporan_transaksi' => [
        'rules' => 'uploaded[laporan_transaksi]|mime_in[laporan_transaksi,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,text/csv]|max_size[laporan_transaksi,5048]',
        'errors' => [
          'uploaded' => 'Masukkan dokumen mobile banking'
        ]
      ],
    ]);

    if (!$validation) {
      return view('pages/main/fds/import', [
        'title' => $this->title,
        'route' => $this->route,
        'validation' => $this->validator,
      ]);
    } else {
      $transaksi_file = $this->request->getFile('laporan_transaksi');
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
      $range = 'A6:K' . $lastRow;
      $data = $worksheet->rangeToArray($range);

      // $tanggal_transaksi = str_replace('/', '-',  $this->request->getVar('tanggal_transaksi'));
      // $date =  date("Y-m-d", strtotime($tanggal_transaksi));


      $existingRecord = $this->tTransaction->findAll();

      if ($existingRecord > 0) {
        // insert all existing record to h transaction
        $this->insertHTransactionData($existingRecord);
        // Truncate transaction data
        $this->tTransaction->truncate();
      }
      foreach ($data as $x => $row) {
        if ($x == 0) {
          continue;
        }

        $no_rekening = trim($row[2 - 1]);
        $user_id = trim($row[3 - 1]);
        $tujuan = trim($row[4 - 1]);
        $nama_pelanggan = trim($row[5 - 1]);
        $harga_pokok = trim($row[6 - 1]);
        $biaya_admin = trim($row[7 - 1]);
        $jumlah = trim($row[8 - 1]);
        $no_reff = trim($row[9 - 1]);
        $tgl_eksekusi = trim($row[10 - 1]);
        $status = trim($row[11 - 1]);

        if ($no_rekening == null) {
          continue;
        }

        $data = [
          'ttr_no_rekening' => $no_rekening,
          'ttr_user_id' => $user_id,
          'ttr_tujuan' => $tujuan,
          'ttr_nama_pelanggan' => $nama_pelanggan,
          'ttr_harga_pokok' => str_replace(',', '', $harga_pokok),
          'ttr_biaya_admin' => str_replace(',', '', $biaya_admin),
          'ttr_jumlah' => str_replace(',', '', $jumlah),
          'ttr_no_reff' => $no_reff,
          'ttr_tgl_eksekusi' => $tgl_eksekusi,
          // 'ttr_tgl_transaksi' => $date,
          'ttr_status' => $status,
          'ttr_useride' => $this->employeeID,
          'ttr_update_dte' => date('Y-m-d H:i:s'),
        ];
        $this->tTransaction->insert($data);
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
}
