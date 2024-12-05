<?php

namespace App\Controllers\Outgoing;

use App\Controllers\BaseController;
use App\Models\PCommonModel;
use App\Models\MBarang;
use App\Models\TBarangInventaris;
use App\Models\TBarangKeluar;
use App\Models\TLogBarangKeluar;
use App\Models\HInventaris;
use App\Models\TLogPeminjamBarang;
use App\Models\TPeminjamBarang;
use App\Models\TUserModel;

class Pinjam extends BaseController
{
  protected $pCommon;
  protected $userID;
  protected $title;
  protected $department;
  protected $tUser;
  protected $mBarang;
  protected $tPeminjamBarang;
  protected $tLogPeminjamBarang;
  protected $tBarangKeluar;
  protected $tLogBarangKeluar;
  protected $tBarangInv;
  protected $level;
  protected $hInventaris;

  public function __construct()
  {
    $this->pCommon = new PCommonModel();
    $this->mBarang = new Mbarang();
    $this->tPeminjamBarang = new TPeminjamBarang();
    $this->tLogPeminjamBarang = new TLogPeminjamBarang();
    $this->tBarangKeluar = new TBarangKeluar();
    $this->tLogBarangKeluar = new TLogBarangKeluar();
    $this->tBarangInv = new TBarangInventaris();
    $this->hInventaris = new HInventaris();
    $this->tUser = new TUserModel();
    $this->userID = session()->get('user_id');
    $this->title = "Peminjaman Barang";
    $this->department = session()->get('user_department');
    $this->level = session()->get('tu_level');
  }

  public function listBarang()
  {
    $data = [
      'title' => $this->title,
      'barang' => $this->mBarang->getListStokBarang(),
    ];

    return view('pages/outgoing/pinjam/index', $data);
  }

  public function request()
  {
    $data = [
      'title' => $this->title,
      'category' => $this->mBarang->getAllBarangNONATK(),
    ];
    return view('pages/outgoing/pinjam/request', $data);
  }

  public function formRequest()
  {
    helper(['form', 'url']);

    $validation = $this->validate([
      'start_date' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Tanggal request harus diisi.'
        ]
      ],
      'nama' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Nama pengguna harus diisi.'
        ]
      ],
      'jumlah' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Jumlah barang harus diisi.'
        ]
      ],
      'keperluan' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Keperluan peminjaman harus diisi.'
        ]
      ],
    ]);

    if (!$validation) {
      $data = [
        'title' => $this->title,
        'category' => $this->mBarang->getAllBarangNONATK(),
        'validation' => $this->validator,
      ];
      session()->setFlashdata('error', 'Gagal melakukan peminjaman barang');
      return view('pages/outgoing/pinjam/request', $data);
    }

    $start_date = date("Y-m-d ", strtotime(str_replace('/', '-', $this->request->getVar('start_date'))));
    $end_date_input = $this->request->getVar('end_date');
    if (!empty($end_date_input)) {
      $end_date = date("Y-m-d", strtotime(str_replace('/', '-', $end_date_input)));
    } else {
      $end_date = null;
    }

    $selected_barang_id = $this->request->getVar('barang');

    $room = $this->mBarang->find($selected_barang_id);
    if (!$room) {
      session()->setFlashdata('error', 'Barang tidak dapat ditemukan');
      return redirect()->back();
    }
    $hasInventaris = $this->tBarangInv->where('tbi_tb_id', $selected_barang_id)->countAllResults() > 0;
    try {
      $db = \Config\Database::connect();
      $db->transBegin();
      $jumlah_keluar = $this->request->getVar('jumlah');
      $stok_sisa = $room['tb_stok'] - $jumlah_keluar;
      if ($jumlah_keluar > $room['tb_stok']) {
        session()->setFlashdata('error', 'Maaf stok barang tidak tercukupi.');
        return redirect()->back()->withInput();
      }
      if ($stok_sisa < $room['tb_minstok']) {
        session()->setFlashdata('error', 'Maaf barang ini sudah mencapai stok minimum.');
        return redirect()->to(base_url('pinjam/form'));
      }

      if ($hasInventaris) {
        $data = [
          "tb_id" => $room['tb_id'],
          "tpb_start_date" => $start_date,
          "tpb_end_date" => $end_date,
          'tpb_nama' => $this->request->getVar('nama'),
          'tpb_divisi' => $this->department,
          "tpb_nip" => $this->request->getVar('nip'),
          "tpb_jumlah" => $this->request->getVar('jumlahReadonly'),
          "tpb_keperluan" => $this->request->getVar('keperluan'),
          "tpb_progress" => 0,
          "tpb_useride" => $this->userID,
          'tpb_status' => 'Menunggu',
          'tpb_active' => 1,
        ];
      } else {
        $data = [
          "tb_id" => $room['tb_id'],
          "tpb_start_date" => $start_date,
          'tpb_nama' => $this->request->getVar('nama'),
          'tpb_divisi' => $this->department,
          "tpb_jumlah" => $jumlah_keluar,
          "tpb_keperluan" => $this->request->getVar('keperluan'),
          "tpb_progress" => 0,
          "tpb_useride" => $this->userID,
          'tpb_status' => 'Menunggu',
          'tpb_active' => 1,
        ];
      }

      $tpb_id = $this->tPeminjamBarang->insert($data);

      if (!$tpb_id) {
        throw new \Exception('Failed to insert peminjam room.');
      }

      $log = [
        'tpb_id' => $tpb_id,
        'tlpb_username' => $this->request->getVar('nama'),
        'tlpb_keterangan' => 'Request Peminjaman Barang',
      ];

      $logIns = $this->tLogPeminjamBarang->insert($log);

      if (!$logIns) {
        throw new \Exception('Failed to insert Log peminjam barang.');
      }

      $db->transCommit(); // Commit transaction
      session()->setFlashdata('message', 'Berhasil melakukan permintaan barang');
      return redirect()->to(base_url('pinjam/list'));
    } catch (\Exception $e) {
      $db->transRollback(); // rollback data
      log_message('error', $e->getMessage()); // Log the error
      session()->setFlashdata('error', 'Gagal menambahkan barang');
      return redirect()->back();
    }
  }

  public function listPeminjaman()
  {
    $data = [
      'title' => $this->title,
      'peminjam' => $this->tPeminjamBarang->getAllPeminjamRoom($this->userID, $this->department, $this->level),
    ];

    return view('pages/outgoing/pinjam/listRequest', $data);
  }

  public function edit($id)
  {
    $peminjam = $this->tPeminjamBarang->findPeminjamRoom($id);
    $barang = $this->mBarang->find($peminjam['tb_id']);
    $hasInventory = $this->tBarangInv->where('tbi_tb_id', $peminjam['tb_id'])->countAllResults() > 0;

    $data = [
      'title' => $this->title,
      'peminjam' => $peminjam,
      'barang' => $barang,
      'hasInventory' => $hasInventory,
      'category' => $this->mBarang->getAllBarangNONATK(),
      'histories' => $this->tLogPeminjamBarang->getAllLog($id),
    ];
    return view('pages/outgoing/pinjam/edit', $data);
  }

  public function update($id)
  {
    helper(['form', 'url']);
    $action = $this->request->getVar('action');
    $validation = $this->validate([
      'start_date' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Tanggal request harus diisi.'
        ]
      ],
      'nama' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Nama pengguna harus diisi.'
        ]
      ],
      'jumlah' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Jumlah barang harus diisi.'
        ]
      ],
      'keperluan' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Keperluan peminjaman harus diisi.'
        ]
      ],
    ]);

    $peminjam = $this->tPeminjamBarang->findPeminjamRoom($id);

    if (!$peminjam) {
      session()->setFlashdata('error', 'Data tidak di temukan');
      return redirect()->back();
    }

    if (!$validation) {
      $peminjam = $this->tPeminjamBarang->findPeminjamRoom($id);
      $barang = $this->mBarang->find($peminjam['tb_id']);
      $hasInventory = $this->tBarangInv->where('tbi_tb_id', $peminjam['tb_id'])->countAllResults() > 0;

      $data = [
        'title' => $this->title,
        'peminjam' => $peminjam,
        'barang' => $barang,
        'hasInventory' => $hasInventory,
        'histories' => $this->tLogPeminjamBarang->getAllLog($id),
        'validation' => $this->validator,
      ];
      session()->setFlashdata('error', 'Gagal melakukan pembaruan request');
      return view('pages/outgoing/pinjam/edit', $data);
    }
    try {
      $db = \Config\Database::connect();
      $db->transBegin();

      $start_date = date("Y-m-d ", strtotime(str_replace('/', '-', $this->request->getVar('start_date'))));
      $end_date_input = $this->request->getVar('end_date');
      if (!empty($end_date_input)) {
        $end_date = date("Y-m-d", strtotime(str_replace('/', '-', $end_date_input)));
      } else {
        $end_date = null;
      }
      // if ($start_date >= $end_date) {
      //   session()->setFlashdata('error', 'Tanggal akhir harus lebih besar dari tanggal mulai');
      //   return redirect()->back();
      // }
      $barang = $this->mBarang->find($peminjam['tb_id']);
      $jumlah_keluar = $this->request->getVar('jumlah');
      $stok_sisa = $barang['tb_stok'] - $jumlah_keluar;
      if ($jumlah_keluar > $barang['tb_stok']) {
        session()->setFlashdata('error', 'Maaf stok barang tidak tercukupi.');
        return redirect()->back()->withInput();
      }
      if ($stok_sisa < $barang['tb_minstok']) {
        session()->setFlashdata('error', 'Maaf barang ini sudah mencapai stok minimum.');
        return redirect()->to(base_url('pinjam/form'));
      }
      if ($action == 'A') {
        $data = [
          "tb_id" => $this->request->getVar('barang'),
          "tpb_start_date" => $start_date,
          "tpb_end_date" => $end_date,
          'tpb_nama' => $this->request->getVar('nama'),
          'tpb_jumlah' => $jumlah_keluar,
          "tpb_keperluan" => $this->request->getVar('keperluan'),
          "tpb_nip" => $this->request->getVar('nip'),
          "tpb_userupde" => $this->userID,
          "tpb_updated_at" => date('Y-m-d H:i:s')
        ];
        $this->tPeminjamBarang->update($id, $data);

        $log = [
          'tpb_id' => $id,
          'tlpb_username' => $this->request->getVar('nama'),
          'tlpb_keterangan' => 'Update Request Peminjaman Barang',
        ];
        $this->tLogPeminjamBarang->insert($log);
        $db->transCommit(); // Commit transaction
        session()->setFlashdata('message', 'Berhasil merubah permintaan peminjaman barang');
        return redirect()->to(base_url('pinjam/edit/' . $peminjam['tpb_id']));
      } else {
        $data = [
          "tpb_progress" => 0,
          "tpb_status" => 'Dibatalkan',
          "tpb_active" => 0,
          "tpb_userupde" => $this->userID,
          "tpb_updated_at" => date('Y-m-d H:i:s')
        ];
        $this->tPeminjamBarang->update($id, $data);
        $log = [
          'tpb_id' => $id,
          'tlpb_username' => $this->request->getVar('nama'),
          'tlpb_keterangan' => 'Pembatalan Peminjaman Barang',
        ];
        $this->tLogPeminjamBarang->insert($log);
        $db->transCommit(); // Commit transaction
        session()->setFlashdata('message', 'Berhasil melakukan pembatalan peminjaman barang');
        return redirect()->to(base_url('pinjam/list'));
      }
    } catch (\Exception $e) {
      $db->transRollback(); // rollback data
      log_message('error', $e->getMessage()); // Log the error
      session()->setFlashdata('error', 'Gagal melakukan pembaruan request');
      return redirect()->back();
    }
  }

  public function listApproval()
  {
    $data = [
      'title' => $this->title,
      'peminjam' => $this->tPeminjamBarang->list_approve(0, $this->department)
    ];
    return view('pages/outgoing/pinjam/kadiv/index', $data);
  }

  public function approvalKadiv($id)
  {
    $peminjam = $this->tPeminjamBarang->findPeminjamRoom($id);
    $data = [
      'title' => $this->title,
      'peminjam' => $peminjam,
      'barang' => $this->mBarang->find($peminjam['tb_id']),
      'histories' => $this->tLogPeminjamBarang->getAllLog($id),
    ];
    return view('pages/outgoing/pinjam/kadiv/setuju', $data);
  }

  public function setujuiKadiv($id)
  {
    helper(['form', 'url']);
    $action = $this->request->getVar('action');
    $peminjam = $this->tPeminjamBarang->findPeminjamRoom($id);
    if (!$peminjam) {
      session()->setFlashdata('error', 'Peminjam barang tidak ditemukan');
      return redirect()->back();
    }
    if ($action == 'A') {
      $validation = $this->validate([
        'keterangan' => [
          'rules' => 'required',
          'errors' => [
            'required' => 'Keterangan persetujuan harus diisi.'
          ]
        ],
      ]);
      if (!$validation) {
        $peminjam = $this->tPeminjamBarang->findPeminjamRoom($id);
        $data = [
          'title' => $this->title,
          'peminjam' => $peminjam,
          'barang' => $this->mBarang->find($peminjam['tb_id']),
          'histories' => $this->tLogPeminjamBarang->getAllLog($id),
          'validation' => $this->validator,
        ];
        session()->setFlashdata('error', 'Gagal melakukan approval peminjaman barang');
        return view('pages/outgoing/pinjam/kadiv/setuju', $data);
      }
    }
    try {
      $db = \Config\Database::connect();
      $db->transBegin();
      $message = ($action == 'A') ? 'menyetujui' : 'menolak';
      if ($action == 'A') {
        $data = [
          "tpb_progress" => 1,
          "tpb_status" => "Disetujui Atasan",
          "tpb_userupde" => $this->userID,
          "tpb_updated_at" => date('Y-m-d H:i:s')
        ];
      } else {
        $data = [
          "tpb_progress" => 1,
          "tpb_status" => 'Ditolak',
          "tpb_active" => 0,
          "tpb_userupde" => $this->userID,
          "tpb_updated_at" => date('Y-m-d H:i:s')
        ];
      }
      $this->tPeminjamBarang->update($id, $data);
      $log = [
        'tpb_id' => $id,
        'tlpb_username' => session()->get('user_name'),
        'tlpb_keterangan' => $this->request->getVar('keterangan'),
      ];
      $this->tLogPeminjamBarang->insert($log);
      $db->transCommit(); // Commit transaction
      session()->setFlashdata('message', 'Berhasil ' . $message . ' peminjaman barang');
      return redirect()->to(base_url('pinjam/setuju'));
    } catch (\Exception $e) {
      $db->transRollback(); // rollback data
      log_message('error', $e->getMessage()); // Log the error
      session()->setFlashdata('error', 'Gagal melakukan approve peminjaman barang');
      return redirect()->back();
    }
  }

  public function listApprovalGA()
  {
    $data = [
      'title' => $this->title,
      'peminjam' => $this->tPeminjamBarang->listga($this->department)
    ];
    return view('pages/outgoing/pinjam/ga/index', $data);
  }

  public function approvalGA($id)
  {
    $peminjam = $this->tPeminjamBarang->findPeminjamRoom($id);
    $barang = $this->mBarang->find($peminjam['tb_id']);
    $hasInventory = $this->tBarangInv->hasInventory($barang['tb_id']);

    $tbi_ids = json_decode($peminjam['tbi_id'], true);

    $inventaris = [];
    if (!empty($tbi_ids)) {
      $inventaris = $this->tBarangInv->whereIn('tbi_id', $tbi_ids)->findAll();
    }

    $data = [
      'title' => $this->title,
      'peminjam' => $peminjam,
      'barang' => $barang,
      'histories' => $this->tLogPeminjamBarang->getAllLog($id),
      'inventaris' => $this->tBarangInv->getReadyInventaris($barang['tb_id']),
      'invenbarang' => $inventaris,
      'hasInventory' => $hasInventory, // Menambahkan flag untuk view
    ];
    return view('pages/outgoing/pinjam/ga/setuju', $data);
  }

  public function setujuiGA($id)
  {
    helper(['form', 'url']);
    $action = $this->request->getVar('action');
    $peminjam = $this->tPeminjamBarang->findPeminjamRoom($id);
    $noinv = $this->request->getVar('noinv');
    $barang = $this->mBarang->find($peminjam['tb_id']);
    $hasInventory = $this->tBarangInv->hasInventory($barang['tb_id']);
    if (!$peminjam) {
      session()->setFlashdata('error', 'Peminjam barang tidak ditemukan');
      return redirect()->back();
    }
    if ($action == 'A') {
      $validation = $this->validate([
        'keterangan' => [
          'rules' => 'required',
          'errors' => [
            'required' => 'Keterangan persetujuan harus diisi.'
          ]
        ],
        'noinv' => [
          'rules' => 'required',
          'errors' => [
            'required' => 'Data inventaris harus dipilih.'
          ]
        ],
      ]);
      if (!$validation) {
        $peminjam = $this->tPeminjamBarang->findPeminjamRoom($id);
        $barang = $this->mBarang->find($peminjam['tb_id']);
        $hasInventory = $this->tBarangInv->hasInventory($barang['tb_id']);

        $tbi_ids = json_decode($peminjam['tbi_id'], true);

        $inventaris = [];
        if (!empty($tbi_ids)) {
          $inventaris = $this->tBarangInv->whereIn('tbi_id', $tbi_ids)->findAll();
        }

        $data = [
          'title' => $this->title,
          'peminjam' => $peminjam,
          'barang' => $barang,
          'histories' => $this->tLogPeminjamBarang->getAllLog($id),
          'inventaris' => $this->tBarangInv->getReadyInventaris($barang['tb_id']),
          'invenbarang' => $inventaris,
          'hasInventory' => $hasInventory,
          'validation' => $this->validator,
        ];
        session()->setFlashdata('error', 'Gagal melakukan approval peminjaman barang');
        return view('pages/outgoing/pinjam/ga/setuju', $data);
      }
    }
    try {
      $db = \Config\Database::connect();
      $db->transBegin();
      $message = ($action == 'A') ? 'menyetujui' : 'menolak';
      if ($action == 'A') {
        if ($hasInventory) {
          $data = [
            "tpb_progress" => 2,
            "tpb_status" => "Proses",
            "tpb_userupde" => $this->userID,
            "tpb_updated_at" => date('Y-m-d H:i:s')
          ];

          if (!empty($noinv)) {
            $data['tbi_id'] = json_encode($noinv);
          }

          foreach ($noinv as $tbi_id) {
            $this->tBarangInv->update($tbi_id, [
              'tbi_user_at' => $peminjam['tpb_useride'],
              'tbi_progress' => 4,
              'tbi_status' => 'Dipinjamkan'
            ]);
          }
        } else {
          $data = [
            "tpb_progress" => 3,
            "tpb_status" => "Selesai",
            "tpb_active" => 0,
            "tpb_userupde" => $this->userID,
            "tpb_updated_at" => date('Y-m-d H:i:s')
          ];
          $new_stok = $barang['tb_stok'] - $peminjam['tpb_jumlah'];
          $this->mBarang->update($barang['tb_id'], ['tb_stok' => $new_stok]);
          $tbk_selesai = is_null($peminjam['tpb_end_date']) ? null : $peminjam['tpb_end_date'];
          $user = json_encode([$peminjam['tpb_useride']]);
          $barang_keluar = [
            'tb_id' => $barang['tb_id'],
            'tbi_id' => $peminjam['tbi_id'],
            'tbk_date' => $peminjam['tpb_start_date'],
            'tbk_selesai' => $tbk_selesai,
            'tbk_jumlahkeluar' => $peminjam['tpb_jumlah'],
            'tbk_keperluan' => $peminjam['tpb_keperluan'],
            'tbk_progress' => 2,
            'tbk_status' => 'Disetujui',
            'tbk_user' => $user,
            'tbk_useride' => session()->get('user_id'),
            'tbk_created_at' => date('Y-m-d H:i:s'),
            'tbk_userupde' => $this->userID,
            'tbk_updated_at' => date('Y-m-d H:i:s'),
          ];
          $barangKeluar = $this->tBarangKeluar->insert($barang_keluar);
          $log = [
            'tbk_id' => $barangKeluar,
            'tlbk_username' => $peminjam['tpb_nama'],
            'tlbk_keterangan' => "Barang diminta dari request user sejumlah " . $peminjam['tpb_jumlah'] . " dengan keterangan " . $peminjam['tpb_keperluan'],
            'tlbk_status' => "Diminta",
          ];
          $this->tLogBarangKeluar->insert($log);
        }
      } else {
        $data = [
          "tpb_progress" => 2,
          "tpb_status" => 'Ditolak',
          "tpb_active" => 0,
          "tpb_userupde" => $this->userID,
          "tpb_updated_at" => date('Y-m-d H:i:s')
        ];
      }
      $this->tPeminjamBarang->update($id, $data);
      $log = [
        'tpb_id' => $id,
        'tlpb_username' => session()->get('user_name'),
        'tlpb_keterangan' => $this->request->getVar('keterangan'),
      ];
      $this->tLogPeminjamBarang->insert($log);
      $db->transCommit(); // Commit transaction
      session()->setFlashdata('message', 'Berhasil melakukan ' . $message . ' peminjaman barang');
      return redirect()->to(base_url('pinjam/setuju/ga'));
    } catch (\Exception $e) {
      $db->transRollback(); // rollback data
      log_message('error', $e->getMessage()); // Log the error
      session()->setFlashdata('error', 'Gagal melakukan pemprosesan peminjaman barang');
      return redirect()->back();
    }
  }

  public function formTerima($id)
  {
    $peminjam = $this->tPeminjamBarang->findPeminjamRoom($id);
    $tbi_ids = json_decode($peminjam['tbi_id'], true);

    $inventaris = [];
    if (!empty($tbi_ids)) {
      $inventaris = $this->tBarangInv->whereIn('tbi_id', $tbi_ids)->findAll();
    }

    $data = [
      'title' => $this->title,
      'peminjam' => $peminjam,
      'barang' => $this->mBarang->find($peminjam['tb_id']),
      'histories' => $this->tLogPeminjamBarang->getAllLog($id),
      'inventaris' => $inventaris,
    ];
    return view('pages/outgoing/pinjam/terimaForm', $data);
  }

  public function terimaBarang($id)
  {
    helper(['form', 'url']);
    $action = $this->request->getVar('action');
    $peminjam = $this->tPeminjamBarang->findPeminjamRoom($id);
    $tbi_ids = json_decode($peminjam['tbi_id'], true);
    if (!$peminjam) {
      session()->setFlashdata('error', 'Peminjam barang tidak ditemukan');
      return redirect()->back();
    }
    if ($action == 'A') {
      $validation = $this->validate([
        'keterangan' => [
          'rules' => 'required',
          'errors' => [
            'required' => 'Keterangan persetujuan harus diisi.'
          ]
        ],
      ]);
      if (!$validation) {
        $peminjam = $this->tPeminjamBarang->findPeminjamRoom($id);
        $tbi_ids = json_decode($peminjam['tbi_id'], true);

        $inventaris = [];
        if (!empty($tbi_ids)) {
          $inventaris = $this->tBarangInv->where('tbi_id', $tbi_ids)->findAll();
        }

        $data = [
          'title' => $this->title,
          'peminjam' => $peminjam,
          'barang' => $this->mBarang->find($peminjam['tb_id']),
          'histories' => $this->tLogPeminjamBarang->getAllLog($id),
          'inventaris' => $inventaris,
          'validation' => $this->validator,
        ];
        session()->setFlashdata('error', 'Gagal melakukan approval peminjaman barang');
        return view('pages/outgoing/pinjam/terimaForm', $data);
      }
    }
    try {
      $db = \Config\Database::connect();
      $db->transBegin();
      $barang = $this->mBarang->find($peminjam['tb_id']);
      $message = ($action == 'A') ? 'menyetujui' : 'menolak';
      $data = [
        "tpb_progress" => 3,
        "tpb_status" => "Selesai",
        "tpb_active" => 0,
        "tpb_userupde" => $this->userID,
        "tpb_updated_at" => date('Y-m-d H:i:s')
      ];
      $this->tPeminjamBarang->update($id, $data);
      $new_stok = $barang['tb_dipinjam'] + $peminjam['tpb_jumlah'];
      $stok = $barang['tb_stok'] - $peminjam['tpb_jumlah'];
      $stokBarang = [
        'tb_stok' => $stok,
        'tb_dipinjam' => $new_stok
      ];
      $this->mBarang->update($barang['tb_id'], $stokBarang);
      $log = [
        'tpb_id' => $id,
        'tlpb_username' => session()->get('user_name'),
        'tlpb_keterangan' => $this->request->getVar('keterangan'),
      ];
      $this->tLogPeminjamBarang->insert($log);
      $tbk_selesai = is_null($peminjam['tpb_end_date']) ? null : $peminjam['tpb_end_date'];
      $user = json_encode([$peminjam['tpb_useride']]);
      $barang_keluar = [
        'tb_id' => $barang['tb_id'],
        'tbi_id' => $peminjam['tbi_id'],
        'tbk_date' => $peminjam['tpb_start_date'],
        'tbk_selesai' => $tbk_selesai,
        'tbk_jumlahkeluar' => $peminjam['tpb_jumlah'],
        'tbk_keperluan' => $peminjam['tpb_keperluan'],
        'tbk_progress' => 2,
        'tbk_status' => 'Disetujui',
        'tbk_username' => $peminjam['tpb_nama'],
        'tbk_user' => $user,
        'tbk_useride' => session()->get('user_id'),
        'tbk_userupde' => $this->userID,
        'tbk_created_at' => date('Y-m-d H:i:s'),
        'tbk_updated_at' => date('Y-m-d H:i:s'),
      ];
      $barangKeluar = $this->tBarangKeluar->insert($barang_keluar);

      foreach ($tbi_ids as $tbi_id) {
        $this->tBarangInv->update($tbi_id, ['tbi_tbk_id' => $barangKeluar]);

        $logInventaris = [
          'tbi_id' => $tbi_id,
          'hi_username' => $peminjam['tpb_nama'],
          'hi_keterangan' => "Dipinjamkan",
        ];
        $this->hInventaris->insert($logInventaris);
      }

      $log = [
        'tbk_id' => $barangKeluar,
        'tlbk_username' => $peminjam['tpb_nama'],
        'tlbk_keterangan' => $peminjam['tpb_keperluan'],
        'tlbk_status' => "Dipinjamkan",
      ];
      $this->tLogBarangKeluar->insert($log);
      $db->transCommit(); // Commit transaction
      session()->setFlashdata('message', 'Berhasil melakukan ' . $message . ' peminjaman barang');
      return redirect()->to(base_url('pinjam/laporan'));
    } catch (\Exception $e) {
      $db->transRollback(); // rollback data
      log_message('error', $e->getMessage()); // Log the error
      session()->setFlashdata('error', 'Gagal melakukan pemprosesan peminjaman barang');
      return redirect()->back();
    }
  }

  public function laporanPeminjaman()
  {
    $data = [
      'title' => $this->title,
      'category' => $this->mBarang->getLaporanNONATK(),
      'divisi' => $this->pCommon->getAllDepartment(),
      'peminjam' => $this->tPeminjamBarang->getLaporanPeminjamRoom($this->userID, $this->department, $this->level),
    ];
    return view('pages/outgoing/pinjam/laporan/index', $data);
  }

  public function riwayatFind()
  {
    try {
      $startDate = $this->request->getVar('start_date');
      $endDate = $this->request->getVar('end_date');
      $status = $this->request->getVar('status');
      $barang = $this->request->getVar('nama');
      $divisi = $this->request->getVar('divisi');

      $convStart = date("Y-m-d", strtotime(str_replace('/', '-', $startDate)));
      $convEnd = date("Y-m-d", strtotime(str_replace('/', '-', $endDate)));

      if ($convStart >= $convEnd) {
        session()->setFlashdata('error', 'Tanggal akhir harus lebih besar dari tanggal mulai');
        return redirect()->back();
      }

      $laporan = $this->tPeminjamBarang->riwayatPinjam($convStart, $convEnd, $status, $barang, $divisi, $this->userID, $this->department, $this->level);

      if (!$laporan) {
        session()->setFlashdata('error', 'Laporan tidak ditemukan');
        return redirect()->back();
      }

      $data = [
        'title' => $this->title,
        'divisi' => $this->pCommon->getAllDepartment(),
        'category' => $this->mBarang->getLaporanNONATK(),
        'peminjam' => $laporan,
      ];
      session()->setFlashdata('message', 'Berhasil laporan peminjaman barang telah ditemukan');
      return view('pages/outgoing/pinjam/laporan/index', $data);
    } catch (\Exception $e) {
      session()->setFlashdata('error', $e->getMessage());
      return redirect()->back();
    }
  }

  public function detailLaporan($id)
  {
    $peminjam = $this->tPeminjamBarang->findPeminjamRoom($id);
    $tbi_ids = json_decode($peminjam['tbi_id'], true);

    $inventaris = [];
    if (!empty($tbi_ids)) {
      $inventaris = $this->tBarangInv->whereIn('tbi_id', $tbi_ids)->findAll();
    }
    $data = [
      'title' => $this->title,
      'peminjam' => $peminjam,
      'barang' => $this->mBarang->find($peminjam['tb_id']),
      'histories' => $this->tLogPeminjamBarang->getAllLog($id),
      'inventaris' => $inventaris,
    ];
    return view('pages/outgoing/pinjam/laporan/detail', $data);
  }

  public function getInventarisDetail()
  {
    if ($this->request->isAJAX()) {
      $noinv = $this->request->getVar('noinv');
      $inventaris = $this->tBarangInv->where('tbi_id', $noinv)->first();

      return $this->response->setJSON($inventaris);
    }
    return $this->response->setStatusCode(400, 'Invalid Request');
  }

  public function checkHasInventory($id)
  {
    $hasInventory = $this->tBarangInv->where('tbi_tb_id', $id)->countAllResults() > 0;
    return $this->response->setJSON(['hasInventory' => $hasInventory]);
  }


}
