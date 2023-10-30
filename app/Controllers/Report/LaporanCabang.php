<?php

namespace App\Controllers\Report;

use App\Controllers\BaseController;
use App\Models\RCabang;


class LaporanCabang extends BaseController
{
  protected $rCabang;
  protected $cabang;
  protected $title;
  protected $route;
  protected $userName;

  public function __construct()
  {
    $this->rCabang = new RCabang();
    $this->cabang = session()->get('user_cabang');
    $this->userName = session()->get('user_name');
    $this->title = "Laporan Aktivitas Cabang";
    $this->route = "laporan-cab";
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
      ];
      return view('pages/report/laporan_cabang/index', $data);
    } else {
      return view('errors/html/error_404');
    }
  }

  public function find()
  {
    $var_date = $this->request->getVar('tanggal_doc');
    $date = str_replace('/', '-', $var_date);
    $conv = date("Y-m-d", strtotime($date));
    $item = $this->rCabang->getAllLaporan($conv);
    if ($item) {
      $data = [
        'item' => $item,
        'title' => $this->title,
        'route' => $this->route,
      ];
      return view('pages/report/laporan_cabang/result', $data);
    } else {
      session()->setFlashdata('error', 'Tidak dapat menemukan history');
      return redirect()->to(base_url($this->route));
    }
  }

  public function upload()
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
      return view('pages/report/laporan_cabang/upload', $data);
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
        'rules' => 'uploaded[lampiran]|mime_in[lampiran,application/pdf]|max_size[lampiran,5048]',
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

      if ($file->getError() == 4) {
        $fileName = null;
      } else {
        $fileName = $file->getName();
        $file->move('rc_doc/', $fileName);
      }

      $var_date = $this->request->getVar('tanggal_doc');
      $date = str_replace('/', '-', $var_date);
      $conv = date("Y-m-d", strtotime($date));
      // $item = $this->rCabang->uniqueDate($conv);

      // if (!$item) {
      $data = [
        "rc_kode_cabang" => $this->cabang,
        "rc_attachment" => $fileName,
        "rc_date" => $conv,
        'rc_useride' =>  $this->userName,
      ];
      $this->rCabang->insert($data);
      session()->setFlashdata('message', 'Dokumen berhasil di upload');
      return redirect()->to(base_url($this->route));
      // }

      // session()->setFlashdata('error', 'Dokumen sudah di upload');
      // return redirect()->to(base_url('laporanCab/upload'));
    }
  }

  public function download($id)
  {
    $report =  $this->rCabang->find($id);

    $data = $report['rc_attachment'];
    if ($report) {
      return $this->response->download('rc_doc/' . $data, null);
    }
  }
}
