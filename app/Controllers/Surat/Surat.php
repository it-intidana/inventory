<?php

namespace App\Controllers\Surat;

use App\Controllers\BaseController;
use App\Models\PCommonModel;
use App\Models\TLogPeminjamMobilModel;
use App\Models\TLogSuratEksternalModel;
use App\Models\TLogSuratInternalModel;
use App\Models\TMobilModel;
use App\Models\TPeminjamMobilModel;
use App\Models\TSuratEksternalModel;
use App\Models\TSuratInternalModel;

class Surat extends BaseController
{
  protected $tSuratInternal;
  protected $tSuratEksternal;
  protected $tLogSuratInternal;
  protected $tLogSuratEksternal;
  protected $tDepartment;
  protected $laporaninternal;
  protected $laporaneksternal;
  protected $userID;
  protected $title;
  protected $route;

  public function __construct()
  {
    $this->tSuratInternal = new TSuratInternalModel();
    $this->tSuratEksternal = new TSuratEksternalModel();
    $this->tLogSuratInternal = new TLogSuratInternalModel();
    $this->tLogSuratEksternal = new TLogSuratEksternalModel();
    $this->tDepartment = new PCommonModel();
    $this->userID = session()->get('user_id');
    $this->title = "Surat";
    $this->laporaninternal = "Laporan Surat Internal";
    $this->laporaneksternal = "Laporan Surat Eksternal";
    $this->route = "surat";
  }

  public function index()
  {
    $data = [
      'title' => $this->title,
    ];
    return view('pages/surat/index', $data);
  }

  public function laporanInternal()
  {
    $data = [
      'title' => $this->laporaninternal,
      'data' => $this->tSuratInternal->list(['1', '2']),
      'req_cancel' => $this->tSuratInternal->list(['3']),
      'cancels' => $this->tSuratInternal->list(['2']),  
    ];
    return view('pages/surat/laporanInternal', $data);
  }

  public function laporanEksternal()
  {
    $data = [
      'title' => $this->laporaneksternal,
      'data' => $this->tSuratEksternal->lapor(['1', '2']),
      'req_cancel' => $this->tSuratEksternal->list(['3']),
      'cancels' => $this->tSuratEksternal->list(['2']),
    ];
    return view('pages/surat/laporanEksternal', $data);
  }

  public function filterTanggal()
  {
      try {
          $startDate = $this->request->getVar('start_date');
          $endDate = $this->request->getVar('end_date');
          $status = $this->request->getVar('status');
  
          $convStart = date("Y-m-d", strtotime(str_replace('/', '-', $startDate)));
          $convEnd = date("Y-m-d 23:59:59", strtotime(str_replace('/', '-', $endDate)));
  
          if ($convStart >= $convEnd) {
              session()->setFlashdata('error', 'Tanggal akhir harus lebih besar dari tanggal mulai');
              return redirect()->back();
          }
  
          $suratInternals = $this->tSuratInternal->getSuratInternalByDateRange($convStart, $convEnd, $status);
  
          if (!$suratInternals) {
              session()->setFlashdata('error', 'Laporan tidak ditemukan');
              return redirect()->back();
          }
  
          $data = [
              'title' => $this->title,
              'data' => $suratInternals,
          ];
          return view('pages/surat/laporanInternal', $data);
      } catch (\Exception $e) {
          session()->setFlashdata('error', $e->getMessage());
          return redirect()->back();
      }
  }
  
  public function filterEksternal()
  {
    try {
        $startDate = $this->request->getVar('start_date');
        $endDate = $this->request->getVar('end_date');
        $status = $this->request->getVar('status');

        $convStart = date("Y-m-d", strtotime(str_replace('/', '-', $startDate)));
        $convEnd = date("Y-m-d 23:59:59", strtotime(str_replace('/', '-', $endDate)));

        if ($convStart >= $convEnd) {
            session()->setFlashdata('error', 'Tanggal akhir harus lebih besar dari tanggal mulai');
            return redirect()->back();
        }

        $suratEksternals = $this->tSuratEksternal->getSuratEksternalByDateRange($convStart, $convEnd, $status);

        if (!$suratEksternals) {
            session()->setFlashdata('error', 'Laporan tidak ditemukan');
            return redirect()->back();
        }

        $data = [
            'title' => $this->title,
            'data' => $suratEksternals,
        ];
        return view('pages/surat/laporanEksternal', $data);
    } catch (\Exception $e) {
        session()->setFlashdata('error', $e->getMessage());
        return redirect()->back();
    }
}
  public function request()
  {
    $data = [
      'title' => $this->title,
      'divisi' => $this->tDepartment->getAllDepartment(),
    ];
    return view('pages/surat/request', $data);
  }

  public function save()
  {
    helper(['form', 'url']);

    $validation = $this->validate([
      'tujuan' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Tujuan harus diisi.'
        ]
      ],
      'nama' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Diminta oleh harus diisi.'
        ]
      ],
      'perihal' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Perihal harus diisi.'
        ]
      ],
    ]);

    if (!$validation) {
      $data = [
        'title' => $this->title,
        'validation' => $this->validator,
        'divisi' => $this->tDepartment->getAllDepartment(),
      ];
      session()->setFlashdata('error', 'Gagal melakukan request nomor surat');
      return view('pages/surat/request', $data);
    }

    try {
      $tujuan = $this->request->getVar('tujuan');
      $db = \Config\Database::connect();
      if ($tujuan == '1') {
        $db->transBegin(); // init surat internal
        $data = [
          'tsi_diminta_oleh' => $this->request->getVar('nama'),
          'tsi_divisi' => $this->request->getVar('divisi'),
          'tsi_perihal' => $this->request->getVar('perihal'),
          'tsi_status' => 0,
        ];

        $tsiID = $this->tSuratInternal->insert($data);

        if (!$tsiID) {
          throw new \Exception('Failed to insert data into tSuratInternal.');
        }

        $log = [
          'tsi_id' => $tsiID,
          'tlsi_useride' => session()->get('user_name'),
          'tlsi_keterangan' => 'Request Penomoran Surat'
        ];
        $this->tLogSuratInternal->insert($log);

        $db->transCommit(); // Commit transaction
        session()->setFlashdata('message', 'Berhasil melakukan request penomoran surat');
        return redirect()->to(base_url('surat/internal'));
      } else {
        $db->transBegin(); // init surat internal
        $data = [
          'tse_diminta_oleh' => $this->request->getVar('nama'),
          'tse_divisi' => $this->request->getVar('divisi'),
          'tse_perihal' => $this->request->getVar('perihal'),
          'tse_status' => 0,
        ];

        $tseID = $this->tSuratEksternal->insert($data);

        if (!$tseID) {
          throw new \Exception('Failed to insert data into tSuratEksternal.');
        }

        $log = [
          'tse_id' => $tseID,
          'tlse_useride' => session()->get('user_name'),
          'tlse_keterangan' => 'Request Penomoran Surat'
        ];
        $this->tLogSuratEksternal->insert($log);

        $db->transCommit(); // Commit transaction
        session()->setFlashdata('message', 'Berhasil melakukan request penomoran surat');
        return redirect()->to(base_url('surat/eksternal'));
      }
    } catch (\Exception $e) {
      $db->transRollback(); // rollback data
      log_message('error', $e->getMessage()); // Log the error
      session()->setFlashdata('error', 'Terjadi kesalahan saat melakukan request penomoran surat');
      return redirect()->back();
    }
  }
}
