<?php

namespace App\Controllers\Main;

use App\Controllers\BaseController;
use App\Models\AOCabangModel;
use App\Models\PBranchModel;
use App\Models\TIbiModel;
use App\Models\TProgressModel;

class Kcu extends BaseController
{
  protected $tAo;
  protected $tIbi;
  protected $tProgress;
  protected $prevProg;
  protected $startProg;
  protected $endProg;
  protected $userName;
  protected $title;
  protected $userCabang;
  protected $pBranch;
  protected $route;

  public function __construct()
  {
    $this->pBranch = new PBranchModel();
    $this->tAo = new AOCabangModel();
    $this->tIbi = new TIbiModel();
    $this->tProgress = new TProgressModel();
    $this->userName = session()->get('user_name');
    $this->title =  "SPPK KCU";
    $this->route = "kcu";
    $this->prevProg = "1";
    $this->startProg = "2";
    $this->endProg = "3";
    $this->userCabang = session()->get('user_cabang');
  }

  public function index()
  {
    if (
      session()->get('user_department') == "0018" ||
      session()->get('user_department') == "0000"
    ) {
      if ($this->userCabang == "001") {
        $nasabah = $this->tIbi->getAll2($this->startProg, $this->endProg, 'K');
        $data = [
          'nasabah' => $nasabah,
          'title' => $this->title,
          'route' => $this->route,
        ];
      } else {
        $nasabah = $this->tIbi->getAllCabang2($this->startProg, $this->endProg, $this->userCabang, 'K');
        $data = [
          'nasabah' => $nasabah,
          'title' => $this->title,
          'route' => $this->route,
        ];
      }
      return view('pages/main/sppk/index', $data);
    } else {
      return view('errors/html/error_404');
    }
  }

  public function create($id)
  {
    if (
      session()->get('user_department') == "0018" ||
      session()->get('user_department') == "0000"
    ) {
      $data = [
        'nasabah' => $this->tIbi->findNasabah($id),
        'title' => $this->title,
        'route' => $this->route,
        'history' => $this->tProgress->getHistory($id),
      ];
      return view('pages/main/sppk/create', $data);
    } else {
      return view('errors/html/error_404');
    }
  }

  public function save($id)
  {
    if (strtolower($this->request->getMethod()) !== 'post') {
      return $this->response->setStatusCode(405)->setBody('Method Not Allowed');
    }

    helper(['form', 'url']);

    $validation = $this->validate([
      'document_in' => [
        'rules'  => 'required|date_not_future',
        'errors' => [
          'date_not_future' => 'Masukkan tanggal saat ini atau sebelumnya',
          'required' => 'Masukkan Tanggal Document In.'
        ]
      ],
      'tanggal' => [
        'rules'  => 'required|date_not_future',
        'errors' => [
          'date_not_future' => 'Masukkan tanggal saat ini atau sebelumnya',
          'required' => 'Masukkan Tanggal SPPK KCU.'
        ]
      ],
      'plafond' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Masukkan Rekomendasi Plafond.'
        ]
      ],
      'keterangan' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Masukkan Keterangan.'
        ]
      ],
      'lampiran_1' => [
        'rules' => 'mime_in[lampiran_1,application/pdf]|max_size[lampiran_1,5048]',
        'errors' => [
          'mime_in' => 'Lampiran harus berupa file PDF'
        ]
      ],
      'lampiran_2' => [
        'rules' => 'mime_in[lampiran_2,application/pdf]|max_size[lampiran_2,5048]',
        'errors' => [
          'mime_in' => 'Lampiran harus berupa file PDF'
        ]
      ],
      'lampiran_3' => [
        'rules' => 'mime_in[lampiran_3,application/pdf]|max_size[lampiran_3,5048]',
        'errors' => [
          'mime_in' => 'Lampiran harus berupa file PDF'
        ]
      ],
    ]);

    if (!$validation) {
      return view('pages/main/sppk/create', [
        'nasabah' => $this->tIbi->findNasabah($id),
        'title' => $this->title,
        'route' => $this->route,
        'history' => $this->tProgress->getHistory($id),
        'validation' => $this->validator,
      ]);
    } else {
      $file1 = $this->request->getFile('lampiran_1');
      $file2 = $this->request->getFile('lampiran_2');
      $file3 = $this->request->getFile('lampiran_3');

      if ($file1->getError() == 4) {
        $fileName1 = null;
      } else {
        $fileName1 = $file1->getName();
        $file1->move('doc/', $fileName1);
      }

      if ($file2->getError() == 4) {
        $fileName2 = null;
      } else {
        $fileName2 = $file2->getName();
        $file2->move('doc/', $fileName2);
      }

      if ($file3->getError() == 4) {
        $fileName3 = null;
      } else {
        $fileName3 = $file3->getName();
        $file3->move('doc/', $fileName3);
      }
      $var_in = $this->request->getVar('document_in');
      $var_tanggal = $this->request->getVar('tanggal');
      $date_in = str_replace('/', '-', $var_in);
      $tanggal = str_replace('/', '-', $var_tanggal);
      $nasabah = $this->tIbi->find($id);
      $separator =  $this->request->getVar('plafond');
      $status = $this->request->getVar('status');
      if ($status == "A") {
        $dataTP = [
          "ti_id" => $id,
          "tp_businesscd" => $nasabah['ti_businesscd'],
          "tp_progress_id" =>  $this->endProg,
          "tp_useride" => ucwords($this->userName),
          "tp_status" => $this->request->getVar('status'),
          "tp_document_in" => date("Y-m-d", strtotime($date_in)),
          "tp_date" =>  date("Y-m-d", strtotime($tanggal)),
          "tp_keterangan" => $this->request->getVar('keterangan'),
          "tp_plafond" => (int)str_replace(',', '', $separator),
          "tp_attachment_1" => $fileName1,
          "tp_attachment_2" => $fileName2,
          "tp_attachment_3" => $fileName3,
        ];

        $this->tProgress->insert($dataTP);
        $dataTL = [
          "ti_useridu" => ucwords($this->userName),
          "ti_date" =>  date("Y-m-d", strtotime($tanggal)),
          "ti_progress_id" =>   $this->endProg,
          "ti_status" => $status,
        ];
        $this->tIbi->update($id, $dataTL);

        session()->setFlashdata('message', 'Data berhasil di-approve');
        return redirect()->to(base_url($this->route));
      } elseif ($status == "B") {
        $dataTP = [
          "ti_id" => $id,
          "tp_businesscd" => $nasabah['ti_businesscd'],
          "tp_progress_id" =>  $this->endProg,
          "tp_useride" => ucwords($this->userName),
          "tp_status" => $this->request->getVar('status'),
          "tp_document_in" => date("Y-m-d", strtotime($date_in)),
          "tp_date" =>  date("Y-m-d", strtotime($tanggal)),
          "tp_keterangan" => $this->request->getVar('keterangan'),
          "tp_plafond" => (int)str_replace(',', '', $separator),
          "tp_attachment_1" => $fileName1,
          "tp_attachment_2" => $fileName2,
          "tp_attachment_3" => $fileName3,
        ];

        $this->tProgress->insert($dataTP);
        $dataTL = [
          "ti_useridu" => ucwords($this->userName),
          "ti_date" =>  date("Y-m-d", strtotime($tanggal)),
          "ti_progress_id" =>   $this->prevProg,
          "ti_status" => $status,
        ];
        $this->tIbi->update($id, $dataTL);

        session()->setFlashdata('message', 'Data berhasil kembali step sebelumnya');
        return redirect()->to(base_url($this->route));
      } else {
        $dataTP = [
          "ti_id" => $id,
          "tp_businesscd" => $nasabah['ti_businesscd'],
          "tp_progress_id" =>    $this->endProg,
          "tp_useride" => ucwords($this->userName),
          "tp_status" => $this->request->getVar('status'),
          "tp_document_in" => date("Y-m-d", strtotime($date_in)),
          "tp_date" =>  date("Y-m-d", strtotime($tanggal)),
          "tp_keterangan" => $this->request->getVar('keterangan'),
          "tp_plafond" => (int)str_replace(',', '', $separator),
          "tp_attachment_1" => $fileName1,
          "tp_attachment_2" => $fileName2,
          "tp_attachment_3" => $fileName3,
        ];
        $this->tProgress->insert($dataTP);
        $dataTL = [
          "ti_useridu" => ucwords($this->userName),
          "ti_date" =>  date("Y-m-d", strtotime($tanggal)),
          "ti_progress_id" => $this->startProg,
          "ti_status" => $status,
          "ti_delete_at" => date('Y-m-d H:i:s'),
        ];
        $this->tIbi->update($id, $dataTL);
        session()->setFlashdata('message', 'Data berhasil di-reject');
        return redirect()->to(base_url($this->route));
      }
    }
  }

  public function detail($id, $stat)
  {
    if (
      session()->get('user_department') == "0018" ||
      session()->get('user_department') == "0000"
    ) {
      $data = [
        'nasabah' => $this->tIbi->findNasabah($id),
        'title' => $this->title,
        'progress' => $this->tProgress->getDetailFlow($id, $stat, $this->endProg),
        'history' => $this->tProgress->getHistory($id),
        'route' => $this->route,
      ];
      return view('pages/main/sppk/detail', $data);
    } else {
      return view('errors/html/error_404');
    }
  }
  public function update($id, $tlID)
  {
    if (strtolower($this->request->getMethod()) !== 'post') {
      return $this->response->setStatusCode(405)->setBody('Method Not Allowed');
    }

    helper(['form', 'url']);

    $validation = $this->validate([
      'document_in' => [
        'rules'  => 'required|date_not_future',
        'errors' => [
          'date_not_future' => 'Masukkan tanggal saat ini atau sebelumnya',
          'required' => 'Masukkan Tanggal Document In.'
        ]
      ],
      'tanggal' => [
        'rules'  => 'required|date_not_future',
        'errors' => [
          'date_not_future' => 'Masukkan tanggal saat ini atau sebelumnya',
          'required' => 'Masukkan Tanggal SPPK KCU.'
        ]
      ],
      'plafond' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Masukkan Rekomendasi Plafond.'
        ]
      ],
      'keterangan' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Masukkan Keterangan.'
        ]
      ],
      'lampiran_1' => [
        'rules' => 'mime_in[lampiran_1,application/pdf]|max_size[lampiran_1,5048]',
        'errors' => [
          'mime_in' => 'Lampiran harus berupa file PDF'
        ]
      ],
      'lampiran_2' => [
        'rules' => 'mime_in[lampiran_2,application/pdf]|max_size[lampiran_2,5048]',
        'errors' => [
          'mime_in' => 'Lampiran harus berupa file PDF'
        ]
      ],
      'lampiran_3' => [
        'rules' => 'mime_in[lampiran_3,application/pdf]|max_size[lampiran_3,5048]',
        'errors' => [
          'mime_in' => 'Lampiran harus berupa file PDF'
        ]
      ],
    ]);

    if (!$validation) {
      return view('pages/main/mk/detail', [
        'nasabah' => $this->tIbi->findNasabah($tlID),
        'title' => $this->title,
        'progress' => $this->tProgress->detailValidation($tlID, $this->endProg),
        'history' => $this->tProgress->getHistory($tlID),
        'route' => $this->route,
        'validation' => $this->validator,
      ]);
    } else {
      $file1 = $this->request->getFile('lampiran_1');
      $file2 = $this->request->getFile('lampiran_2');
      $file3 = $this->request->getFile('lampiran_3');

      $oldFile1 = $this->request->getVar('o_file1');
      $oldFile2 = $this->request->getVar('o_file2');
      $oldFile3 = $this->request->getVar('o_file3');

      if ($file1->getError() == 4) {
        $fileName1 = $oldFile1;
      } else {
        if ($oldFile1 != null || $oldFile1 != '') {
          unlink('doc/' . $oldFile1);
        }
        $fileName1 = $file1->getName();
        $file1->move('doc/', $fileName1);
      }

      if ($file2->getError() == 4) {
        $fileName2 = $oldFile2;
      } else {
        if ($oldFile2  != null || $oldFile2 != '') {
          unlink('doc/' . $oldFile2);
        }
        $fileName2 = $file2->getName();
        $file2->move('doc/', $fileName2);
      }

      if ($file3->getError() == 4) {
        $fileName3 = $this->request->getVar('o_file3');
      } else {
        if ($oldFile3  != null || $oldFile3 != '') {
          unlink('doc/' . $oldFile3, null);
        }
        $fileName3 = $file3->getName();
        $file3->move('doc/', $fileName3);
      }

      $separator =  $this->request->getVar('plafond');
      $status = $this->request->getVar('status');
      $var_in = $this->request->getVar('document_in');
      $var_tanggal = $this->request->getVar('tanggal');
      $date_in = str_replace('/', '-', $var_in);
      $tanggal = str_replace('/', '-', $var_tanggal);

      if ($status == "A") {
        $dataTP = [
          "tp_useridu" =>  ucwords($this->userName),
          "tp_progress_id" => $this->endProg,
          "tp_status" => $status,
          "tp_document_in" => date("Y-m-d", strtotime($date_in)),
          "tp_date" => date("Y-m-d", strtotime($tanggal)),
          "tp_keterangan" => $this->request->getVar('keterangan'),
          "tp_plafond" => (int)str_replace(',', '', $separator),
          "tp_attachment_1" => $fileName1,
          "tp_attachment_2" => $fileName2,
          "tp_attachment_3" => $fileName3,
        ];

        $this->tProgress->update($id, $dataTP);
        $dataTL = [
          "ti_useridu" => ucwords($this->userName),
          "ti_date" =>  date("Y-m-d", strtotime($tanggal)),
          "ti_progress_id" => $this->endProg,
          "ti_status" => $status,
          "ti_keterangan" => $this->request->getVar('keterangan'),
        ];
        $this->tIbi->update($tlID, $dataTL);
        session()->setFlashdata('message', 'Data berhasil di ubah menjadi "Approve"');
        return redirect()->to(base_url($this->route));
      } elseif ($status == "B") {
        $dataTP = [
          "tp_useridu" =>  ucwords($this->userName),
          "tp_progress_id" => $this->endProg,
          "tp_status" => $status,
          "tp_document_in" => date("Y-m-d", strtotime($date_in)),
          "tp_date" =>  date("Y-m-d", strtotime($tanggal)),
          "tp_keterangan" => $this->request->getVar('keterangan'),
          "tp_plafond" => (int)str_replace(',', '', $separator),
          "tp_attachment_1" => $fileName1,
          "tp_attachment_2" => $fileName2,
          "tp_attachment_3" => $fileName3,
        ];
        $this->tProgress->update($id, $dataTP);
        $dataTL = [
          "ti_useridu" => ucwords($this->userName),
          "ti_date" =>  date("Y-m-d", strtotime($tanggal)),
          "ti_progress_id" => $this->prevProg,
          "ti_status" => $status,
          "ti_keterangan" => $this->request->getVar('keterangan'),
        ];
        $this->tIbi->update($tlID, $dataTL);
        session()->setFlashdata('message', 'Data berhasil di ubah menjadi "Need more info"');
        return redirect()->to(base_url($this->route));
      } else {
        $dataTP = [
          "ti_useridu" => ucwords($this->userName),
          "tp_useridu" =>  ucwords($this->userName),
          "tp_progress_id" => $this->endProg,
          "tp_status" => $status,
          "tp_document_in" => date("Y-m-d", strtotime($date_in)),
          "tp_date" =>  date("Y-m-d", strtotime($tanggal)),
          "tp_keterangan" => $this->request->getVar('keterangan'),
          "tp_plafond" => (int)str_replace(',', '', $separator),
          "tp_attachment_1" => $fileName1,
          "tp_attachment_2" => $fileName2,
          "tp_attachment_3" => $fileName3,
        ];
        $this->tProgress->update($id, $dataTP);
        $dataTL = [
          "ti_useridu" => ucwords($this->userName),
          "ti_date" =>  date("Y-m-d", strtotime($tanggal)),
          "ti_progress_id" => $this->startProg,
          "ti_status" => $status,
          "ti_keterangan" => $this->request->getVar('keterangan'),
          "ti_delete_at" => date('Y-m-d H:i:s'),
        ];
        $this->tIbi->update($tlID, $dataTL);
        session()->setFlashdata('message', 'Data berhasil di ubah menjadi "Reject"');
        return redirect()->to(base_url($this->route));
      }
    }
  }
}
