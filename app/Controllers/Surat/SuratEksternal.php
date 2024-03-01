<?php

namespace App\Controllers\Surat;

use App\Controllers\BaseController;
use App\Models\PCommonModel;
use App\Models\TLogSuratEksternalModel;
use App\Models\TSuratEksternalModel;
use App\Models\TUserModel;

class SuratEksternal extends BaseController
{
  protected $tSuratEksternal;
  protected $tLogSuratEksternal;
  protected $tDepartment;
  protected $userID;
  protected $title;
  protected $route;
  protected $department;
  protected $tUser;

  public function __construct()
  {
    $this->tSuratEksternal = new TSuratEksternalModel();
    $this->tLogSuratEksternal = new TLogSuratEksternalModel();
    $this->tDepartment = new PCommonModel();
    $this->tUser = new TUserModel();
    $this->userID = session()->get('user_id');
    $this->title = "Surat Eksternal";
    $this->route = "surat/eksternal";
    $this->department = session()->get('user_department');;
  }

  public function index()
  {
    if (in_array($this->department, ['0000', '0006'])) {
      $data = [
        'title' => $this->title,
        'data' => $this->tSuratEksternal->list(['0', '1']),
        'req_cancel' => $this->tSuratEksternal->list(['3']),
        'cancels' => $this->tSuratEksternal->list(['2']),
      ];
    } else {
      $data = [
        'title' => $this->title,
        'data' => $this->tSuratEksternal->listPeminjamUser(['0', '1'], $this->userID),
      ];
    }
    return view('pages/surat/eksternal/index', $data);
  }


  public function edit($id)
  {
    $data = [
      'title' => $this->title,
      'divisi' => $this->tDepartment->getAllDepartment(),
      'surat' => $this->tSuratEksternal->find($id),
    ];
    return view('pages/surat/eksternal/edit', $data);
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
        'surat' => $this->tSuratEksternal->find($id),
      ];
      session()->setFlashdata('error', 'Gagal melakukan perubahan request penomoran surat');
      return view('pages/surat/eksternal/edit', $data);
    }

    try {
      $db = \Config\Database::connect();

      $db->transBegin(); // init surat internal
      $action = $this->request->getVar('action');
      if ($action == 'A') {
        $data = [
          'tse_diminta_oleh' => $this->request->getVar('nama'),
          'tse_divisi' => $this->request->getVar('divisi'),
          'tse_perihal' => $this->request->getVar('perihal'),
        ];

        $tseID = $this->tSuratEksternal->update($id, $data);

        if (!$tseID) {
          throw new \Exception('Failed to update data tSuratEksternal.');
        }

        $log = [
          'tse_id' => $id,
          'tlse_useride' => session()->get('user_name'),
          'tlse_keterangan' => 'Update Request Penomoran Surat'
        ];

        $this->tLogSuratEksternal->insert($log);
        session()->setFlashdata('message', 'Berhasil melakukan update request penomoran surat');
      } else if ($action == 'B') {
        $data = [
          'tse_status' => 3,
        ];

        $tseID = $this->tSuratEksternal->update($id, $data);

        if (!$tseID) {
          throw new \Exception('Failed to update batalkan data tSuratEksternal.');
        }

        $log = [
          'tse_id' => $id,
          'tlse_useride' => session()->get('user_name'),
          'tlse_keterangan' => 'Request Batalkan Penomoran Surat'
        ];

        $this->tLogSuratEksternal->insert($log);
        session()->setFlashdata('message', 'Berhasil membatalkan request penomoran surat');
      } else {
        $db->transRollback(); // rollback data
        session()->setFlashdata('error', 'Terjadi kesalahan saat melakukan perubahan request penomoran surat');
        return redirect()->back();
      }

      $db->transCommit(); // Commit transaction
      session()->setFlashdata('message', 'Berhasil melakukan request penomoran surat');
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
    $user = $this->tUser->find($this->userID);
    if (!in_array($user['tu_department_id'], ['0000', '0006'])) {
      throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    $data = [
      'title' => $this->title,
      'divisi' => $this->tDepartment->getAllDepartment(),
      'nomor_surat' => $this->tSuratEksternal->lastNomorSurat(),
      'surat' => $this->tSuratEksternal->divisiRequest($id),
      'request' => $this->tSuratEksternal->find($id),
      'logs' => $this->tLogSuratEksternal->findLogEksternal($id),
    ];

    return view('pages/surat/eksternal/detail', $data);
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
    ]);

    $surat = $this->tSuratEksternal->find($id);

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
      return view('pages/surat/eksternal/edit', $data);
    }
    try {
      $db = \Config\Database::connect();
      $db->transBegin(); // init surat internal
      $data = [
        'tse_nomor' => $this->request->getVar('nomor'),
        'tse_status' => 1,
      ];

      $tseID = $this->tSuratEksternal->update($id, $data);

      if (!$tseID) {
        throw new \Exception('Failed to approve data tSuratEksternal.');
      }

      if ($surat['tse_status'] == 0) {
        $keterangan = 'Pemberian Request Penomoran Surat';
      } else {
        $keterangan = 'Update Pemberian Request Penomoran Surat';
      }

      $log = [
        'tse_id' => $id,
        'tlse_useride' => session()->get('user_name'),
        'tlse_keterangan' => $keterangan,
      ];

      $this->tLogSuratEksternal->insert($log);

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
      $suratEksternal = $this->tSuratEksternal->find($id);

      if (!$suratEksternal) {
        throw new \Exception('Data tidak ditemukan.');
      }

      $data = [
        'tse_status' => 2,
      ];

      $tseID = $this->tSuratEksternal->update($id, $data);

      if (!$tseID) {
        throw new \Exception('Failed to update batalkan data tSuratEksternal.');
      }

      $log = [
        'tse_id' => $id,
        'tlse_useride' => session()->get('user_name'),
        'tlse_keterangan' => 'Approval Batalkan Penomoran Surat'
      ];

      $this->tLogSuratEksternal->insert($log);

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
    $this->tSuratEksternal->delete($id);
    session()->setFlashdata('message', 'Data berhasil di hapus');
    return redirect()->to(base_url($this->route));
  }
}
