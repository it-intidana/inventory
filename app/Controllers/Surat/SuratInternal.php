<?php

namespace App\Controllers\Surat;

use App\Controllers\BaseController;
use App\Models\PCommonModel;
use App\Models\TLogSuratInternalModel;
use App\Models\TSuratInternalModel;

class SuratInternal extends BaseController
{
  protected $tSuratInternal;
  protected $tSuratEksternal;
  protected $tLogSuratInternal;
  protected $tLogSuratEksternal;
  protected $tDepartment;
  protected $userID;
  protected $title;
  protected $route;

  public function __construct()
  {
    $this->tSuratInternal = new TSuratInternalModel();
    $this->tLogSuratInternal = new TLogSuratInternalModel();
    $this->tDepartment = new PCommonModel();
    $this->userID = session()->get('user_id');
    $this->title = "Surat Internal";
    $this->route = "surat/internal";
  }

  public function index()
  {
    $data = [
      'title' => $this->title,
      'data' => $this->tSuratInternal->list(['0', '1']),
      'req_cancel' => $this->tSuratInternal->list(['3']),
      'cancels' => $this->tSuratInternal->reqBatal(['2']),
    ];
    return view('pages/surat/internal/index', $data);
  }


  public function edit($id)
  {
    $data = [
      'title' => $this->title,
      'divisi' => $this->tDepartment->getAllDepartment(),
      'surat' => $this->tSuratInternal->find($id),
    ];
    return view('pages/surat/internal/edit', $data);
  }


  public function update($id)
  {
    $validation = $this->validate([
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
        'surat' => $this->tSuratInternal->find($id),
      ];
      session()->setFlashdata('error', 'Gagal melakukan perubahan request penomoran surat');
      return view('pages/surat/internal/edit', $data);
    }

    try {
      $db = \Config\Database::connect();
      $db->transBegin(); // init surat internal

      $action = $this->request->getVar('action');

      if ($action == 'A') {
        $data = [
          'tsi_diminta_oleh' => $this->request->getVar('nama'),
          'tsi_divisi' => $this->request->getVar('divisi'),
          'tsi_perihal' => $this->request->getVar('perihal'),
        ];

        $tsiID = $this->tSuratInternal->update($id, $data);

        if (!$tsiID) {
          throw new \Exception('Failed to update data tSuratInternal.');
        }

        $log = [
          'tsi_id' => $id,
          'tlsi_useride' => session()->get('user_name'),
          'tlsi_keterangan' => 'Update Request Penomoran Surat'
        ];

        $this->tLogSuratInternal->insert($log);
        session()->setFlashdata('message', 'Berhasil melakukan update request penomoran surat');
      } else if ($action == 'B') {
        $data = [
          'tsi_status' => 3,
        ];

        $tsiID = $this->tSuratInternal->update($id, $data);

        if (!$tsiID) {
          throw new \Exception('Failed to update batalkan data tSuratInternal.');
        }

        $log = [
          'tsi_id' => $id,
          'tlsi_useride' => session()->get('user_name'),
          'tlsi_keterangan' => 'Request Batalkan Penomoran Surat'
        ];

        $this->tLogSuratInternal->insert($log);
        session()->setFlashdata('message', 'Berhasil membatalkan request penomoran surat');
      } else {
        $db->transRollback(); // rollback data
        session()->setFlashdata('error', 'Terjadi kesalahan saat melakukan perubahan request penomoran surat');
        return redirect()->back();
      }

      $db->transCommit(); // Commit transaction
      return redirect()->to(base_url($this->route));
    } catch (\Exception $e) {
      $db->transRollback(); // rollback data
      log_message('error', $e->getMessage()); // Log the error
      session()->setFlashdata('error', 'Terjadi kesalahan saat melakukan perubahan request penomoran surat');
      return redirect()->back();
    }
  }

  public function detail($id)
  {
    $data = [
      'title' => $this->title,
      'divisi' => $this->tDepartment->getAllDepartment(),
      'nomor_surat' => $this->tSuratInternal->lastNomorSurat(),
      'surat' => $this->tSuratInternal->divisiRequest($id),
      'logs' => $this->tLogSuratInternal->findLogInternal($id),
    ];

    return view('pages/surat/internal/detail', $data);
  }

  public function approval($id)
  {
    $validation = $this->validate([
      'nomor' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Diminta oleh harus diisi.'
        ]
      ],
      'initial' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Perihal harus diisi.'
        ]
      ],
    ]);

    $surat = $this->tSuratInternal->find($id);

    if (!$surat) {
      throw new \Exception('Surat Tidak Ditemukan');
    }

    if (!$validation) {
      $data = [
        'title' => $this->title,
        'validation' => $this->validator,
        'divisi' => $this->tDepartment->getAllDepartment(),
        'surat' => $surat,
      ];
      session()->setFlashdata('error', 'Gagal melakukan pemmberian nomor surat');
      return view('pages/surat/internal/edit', $data);
    }
    try {
      $db = \Config\Database::connect();
      $db->transBegin(); // init surat internal
      $data = [
        'tsi_nomor' => $this->request->getVar('nomor'),
        'tsi_req_initial' => $this->request->getVar('initial'),
        'tsi_disetujui_oleh' => $this->request->getVar('disetujui'),
        'tsi_bulan' => $this->request->getVar('bulan'),
        'tsi_tahun' => $this->request->getVar('tahun'),
        'tsi_status' => 1,
      ];

      $tsiID = $this->tSuratInternal->update($id, $data);

      if (!$tsiID) {
        throw new \Exception('Failed to approve data tSuratInternal.');
      }

      if ($surat['tsi_status'] == 0) {
        $keterangan = 'Pemberian Request Penomoran Surat';
      } else {
        $keterangan = 'Update Pemberian Request Penomoran Surat';
      }

      $log = [
        'tsi_id' => $id,
        'tlsi_useride' => session()->get('user_name'),
        'tlsi_keterangan' => $keterangan,
      ];

      $this->tLogSuratInternal->insert($log);

      $db->transCommit(); // Commit transaction
      session()->setFlashdata('message', 'Berhasil melakukan pemberian nomor surat');
      return redirect()->to(base_url($this->route));
    } catch (\Exception $e) {
      $db->transRollback(); // rollback data
      log_message('error', $e->getMessage()); // Log the error
      session()->setFlashdata('error', 'Terjadi kesalahan saat melakukan pemberian nomor surat');
      return redirect()->back();
    }
  }

  public function approvalCancel($id)
  {
    try {
      $db = \Config\Database::connect();
      $db->transBegin(); // init surat internal
      $suratInternal = $this->tSuratInternal->find($id);

      if (!$suratInternal) {
        throw new \Exception('Data tidak ditemukan.');
      }

      $data = [
        'tsi_status' => 2,
      ];

      $tsiID = $this->tSuratInternal->update($id, $data);

      if (!$tsiID) {
        throw new \Exception('Failed to update batalkan data tSuratInternal.');
      }

      $log = [
        'tsi_id' => $id,
        'tlsi_useride' => session()->get('user_name'),
        'tlsi_keterangan' => 'Approval Batalkan Penomoran Surat'
      ];

      $this->tLogSuratInternal->insert($log);

      $db->transCommit(); // Commit transaction
      session()->setFlashdata('message', 'Berhasil membatalkan penomoran surat');
      return redirect()->back();
    } catch (\Exception $e) {
      $db->transRollback(); // rollback data
      log_message('error', $e->getMessage()); // Log the error
      session()->setFlashdata('error', 'Terjadi kesalahan saat melakukan approval batalkan nomor surat');
      return redirect()->back();
    }
  }

  public function delete($id)
  {
    $this->tSuratInternal->delete($id);
    session()->setFlashdata('message', 'Data berhasil di hapus');
    return redirect()->to(base_url($this->route));
  }
}
