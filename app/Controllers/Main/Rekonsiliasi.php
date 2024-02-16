<?php

namespace App\Controllers\Main;

use App\Controllers\BaseController;
use App\Models\TAksesModel;
use App\Models\TCoreBankingModel;
use App\Models\TMobileBankingModel;

class Rekonsiliasi extends BaseController
{
  protected $tCoreBanking;
  protected $tMobileBanking;
  protected $employeeID;

  protected $tAkses;
  protected $userLevel;
  protected $title;
  protected $route;

  public function __construct()
  {
    $this->tCoreBanking = new TCoreBankingModel();
    $this->tMobileBanking = new TMobileBankingModel();
    $this->tAkses = new TAksesModel();
    $this->employeeID = session()->get('employee_id');
    $this->title = "Core Banking & Mobile Banking";
    $this->route = "rekonsiliasi";
    $this->userLevel = session()->get('tu_level');    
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
    $level = $this->userLevel;    
    $validation = $this->validate([
      'tanggal_transaksi' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Masukkan tanggal transaksi'
        ],
      ]
    ]);
    // kasih akses
    if($level == 507 || $level == 0) {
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

      if ($check_mb ) {
        $data = [
          'same' => $this->tCoreBanking->getDataSame($conv),
          'na_cb' => $this->tCoreBanking->getDataNotFoundInCB($conv),
          'na_mb' => $this->tCoreBanking->getDataNotFoundInMB($conv),
          'route' => $this->route,
          'title' => $this->title,
        ];
      // dd($data);

        return view('pages/main/rekonsiliasi/result', $data);
      } else {
        session()->setFlashdata('error', 'Tidak dapat menemukan data tanggal transaksi');
        return redirect()->to(base_url($this->route));
      }
    }
    } else {
      return view('errors/html/error_404');
    }
    
  }

  public function import()
  {
    $level = $this->userLevel;
    // kasih akses 
    if ($level == 505 || $level == 0) {
      $data = [
      'route' => $this->route,
      'title' => $this->title,
    ];
      return view('pages/main/rekonsiliasi/import', $data);
  } else {
      return view('errors/html/error_404');
  }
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

    $level = $this->userLevel;
    // kasih akses 
    if ($level == 506 || $level == 0) {
 if (!$validation) {
      return view('pages/main/rekonsiliasi/import', [
        'title' => $this->title,
        'route' => $this->route,
        'validation' => $this->validator,
      ]);
    } else {
      $cb_file = $this->request->getFile('core_banking');
      $mb_file = $this->request->getFile('mobile_banking');

      $tanggal_transaksi = str_replace('/', '-',  $this->request->getVar('tanggal_transaksi'));
      $date =  date("Y-m-d", strtotime($tanggal_transaksi));

      $ext = $mb_file->getClientExtension();

      if ($ext == 'xls') {
        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
      } elseif ($ext == 'xlsx') {
        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
      } else {
        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Csv();
      }

      //mb initial
      $mb_spreadsheet = $reader->load($mb_file);

      $mb_worksheet = $mb_spreadsheet->getActiveSheet();
      $mb_range = 'A6:K300';
      $mb_data = $mb_worksheet->rangeToArray($mb_range);

      $cb_spreadsheet = $reader->load($cb_file);

      $cb_worksheet = $cb_spreadsheet->getActiveSheet();
      $lastRow = $cb_worksheet->getHighestRow();
      $cb_range = 'A1:Q'.$lastRow;
      $cb_data = $cb_worksheet->rangeToArray($cb_range);


      $mb_record = $this->tMobileBanking->countAllResults();
      $cb_record = $this->tCoreBanking->countAllResults();

      if ($mb_record > 0) {
        // Truncate Mobile Banking data
        $this->tMobileBanking->truncate();
      }

      if ($cb_record > 0) {
        // Truncate Core Banking data
        $this->tCoreBanking->truncate();
      }

      foreach ($mb_data as $x => $row) {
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
          'mb_no_rekening' => $no_rekening,
          'mb_user_id' => $user_id,
          'mb_tujuan' => $tujuan,
          'mb_nama_pelanggan' => $nama_pelanggan,
          'mb_harga_pokok' => str_replace(',', '', $harga_pokok),
          'mb_biaya_admin' => str_replace(',', '', $biaya_admin),
          'mb_jumlah' => str_replace(',', '', $jumlah),
          'mb_no_reff' => $no_reff,
          'mb_tgl_eksekusi' => $tgl_eksekusi,
          'mb_tgl_transaksi' => $date,
          'mb_status' => $status,
          'mb_useride' => $this->employeeID,
          'mb_update_dte' => date('Y-m-d H:i:s'),
        ];
        $this->tMobileBanking->insert($data);
      }

      foreach ($cb_data as $y => $row) {
        if ($y == 0) {
          continue;
        }

        $cb_ghstat = trim($row[1 - 1]);
        $cb_ghseqn = trim($row[2 - 1]);
        $cb_ghwico = trim($row[3 - 1]);
        $cb_ghbrco = trim($row[4 - 1]);
        $cb_ghglco = trim($row[5 - 1]);
        $cb_ghcyco = trim($row[6 - 1]);
        $cb_ghcost = trim($row[7 - 1]);
        $cb_ghdtpo = trim($row[8 - 1]);
        $cb_ghdtvl = trim($row[9 - 1]);
        $cb_ghrefn = trim($row[10 - 1]);
        $cb_ghdesc = trim($row[11 - 1]);
        $cb_ghdept = trim($row[12 - 1]);
        $cb_ghamnt = trim($row[13 - 1]);
        $cb_ghameq = trim($row[14 - 1]);
        $cb_ghprog = trim($row[15 - 1]);
        $cb_ghmodu = trim($row[16 - 1]);
        $cb_ghuser = trim($row[17 - 1]);


        if ($cb_ghrefn == null) {
          continue;
        }

        $data = [
          'cb_tgl_transaksi' => $date,
          'cb_ghstat' => $cb_ghstat,
          'cb_ghseqn' => $cb_ghseqn,
          'cb_ghwico' => $cb_ghwico,
          'cb_ghbrco' => $cb_ghbrco,
          'cb_ghglco' => $cb_ghglco,
          'cb_ghcyco' => $cb_ghcyco,
          'cb_ghcost' => $cb_ghcost,
          'cb_ghdtpo' => date("Y-m-d", strtotime($cb_ghdtpo)),
          'cb_ghdtvl' => date("Y-m-d", strtotime($cb_ghdtvl)),
          'cb_ghrefn' => $cb_ghrefn,
          'cb_no_reff' => $cb_ghrefn,
          'cb_ghdesc' => $cb_ghdesc,
          'cb_ghdept' => $cb_ghdept,
          'cb_ghamnt' => $cb_ghamnt,
          'cb_ghameq' => $cb_ghameq,
          'cb_ghprog' => $cb_ghprog,
          'cb_ghmodu' => $cb_ghmodu,
          'cb_ghuser' => $cb_ghuser,
        ];
        $this->tCoreBanking->insert($data);
      }

      session()->setFlashdata('message', 'Data berhasil diimport');
      return redirect()->to(base_url('rekonsiliasi/import'));
    }
    } else {
      return view('errors/html/error_404');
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
