<?php

namespace App\Controllers\Report;

use App\Controllers\BaseController;
use App\Models\RCompareModel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

class LaporanKomparasi extends BaseController
{
  protected $rCompare;
  protected $cabang;
  protected $title;
  protected $route;
  protected $userName;

  public function __construct()
  {
    $this->rCompare = new RCompareModel();
    $this->cabang = session()->get('user_cabang');
    $this->userName = session()->get('user_name');
    $this->title = "Laporan Komparasi";
    $this->route = "compare-report";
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
        'same' => $this->rCompare->getDataSame(),
        'not_same' => $this->rCompare->getDataNotSame(),
        'not_found' => $this->rCompare->getDataNotFound(),
      ];
      // dd($data);
      return view('pages/report/laporan_komparasi/index', $data);
    } else {
      return view('errors/html/error_404');
    }
  }


  public function import()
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
      ];
      return view('pages/report/laporan_komparasi/import', $data);
    } else {
      return view('errors/html/error_404');
    }
  }


  public function save()
  {
    if (strtolower($this->request->getMethod()) !== 'post') {
      return $this->response->setStatusCode(405)->setBody('Method Not Allowed');
    }

    helper(['form', 'url']);


    $validation = $this->validate([
      'tanggal_doc' => [
        'rules'  => [
          'required',
          'is_unique[r_cabang.rc_date]'
        ],
        'errors' => [
          'required' => 'Masukkan tanggal.',
          'is_unique' => 'Dokumen sudah di upload'
        ]
      ],
      'lampiran' => [
        'rules' => 'uploaded[lampiran]|mime_in[lampiran,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,text/csv]|max_size[lampiran,5048]',
        'errors' => [
          'uploaded' => 'Masukkan dokumen yang ingin di upload',
          'mime_in' => 'Mohon upload type file pdf'
        ]
      ],
    ]);

    if (!$validation) {

      return view('pages/report/laporan_cabang/upload', [
        'title' => $this->title,
        'route' => $this->route,
        'validation' => $this->validator,
      ]);
    } else {
      $file = $this->request->getFile('lampiran');
      $ext = $file->getClientExtension();
      if ($ext == 'xls') {
        $render = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
      } elseif ($ext == 'xlsx') {
        $render = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
      } else {
        $render = new \PhpOffice\PhpSpreadsheet\Reader\Csv();
      }
      $spreadsheet = $render->load($file);

      $worksheet = $spreadsheet->getActiveSheet();

      $range = 'A10:Q300';
      $tanggal_doc = str_replace('/', '-',  $this->request->getVar('tanggal_doc'));
      $date =  date("Y-m-d", strtotime($tanggal_doc));
      // Get the data within the specified range

      $data = $worksheet->rangeToArray($range);

      $existingRecord = $this->rCompare->countAllResults();

      if ($existingRecord > 0) {
        // Truncate data
        $this->rCompare->truncate();
      }

      foreach ($data as $x => $row) {
        if ($x == 0) {
          continue;
        }

        $cabang = trim($row[2 - 1]);
        $debitur = trim($row[7 - 1]);
        $progress = trim($row[15 - 1]);
        $status = trim($row[16 - 1]);
        if ($debitur == null) {
          continue;
        }

        // $allowedStatus = ["01. Proses", "04. Pending", "05. Done"];
        // if (!in_array($status, $allowedStatus)) {
        //   continue;
        // }

        switch ($cabang) {
          case "Komersil 1 (Rudi)":
            $cabang = "001_1";
            break;
          case "Komersil 2 (Jerry)":
            $cabang = "001_2";
            break;
          case "Komersil 3 (Armed)":
            $cabang = "001_3";
            break;
          case "Komersil 5 (Erwanto)";
            $cabang = "001_5";
            break;
          case "Komersil 7 (Sari)";
            $cabang = "007_1";
            break;
          case "Bekasi Ahmad Yani";
            $cabang = "008";
            break;
          case "Bekasi Kalimalang";
            $cabang = "006";
            break;
          case "Cibinong";
            $cabang = "005";
            break;
          case "Cimone";
            $cabang = "004_1";
            break;
          case "Cipulir";
            $cabang = "002_1";
            break;
          case "Fatmawati";
            $cabang = "002";
            break;
          case "Tangerang";
            $cabang = "004";
            break;
          default:
            $cabang = "-";
            break;
        }

        // $progressMap = [
        //   "01. IA" => "1",
        //   "03. IA Positif" => "1A",
        //   "IA Positif" => "1A",
        //   "02. SLIK" => "1A",
        //   "04. MAK" => "2",
        //   "MAK" => "2",
        //   "05. SPPK" => "3",
        //   "07. PK" => "4",
        //   "07. PK" => "5",
        //   "08. Cair" => "6",
        //   "cair" => "6",
        // ];

        $dataCompare = [
          "rcp_nama_calon_debitur" => $debitur,
          "rcp_cabang" => $cabang,
          "rcp_progress" => $progress,
          "rcp_date" => $date,
          "rcp_status" => $status,
        ];

        $this->rCompare->insert($dataCompare);
      }

      session()->setFlashdata('message', 'data berhasil diimport');
      return redirect()->to(base_url($this->route));
    }
  }
}
