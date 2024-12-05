<?php

namespace App\Controllers\Outgoing;

use App\Controllers\BaseController;
use App\Models\PCommonModel;
use App\Models\MBarang;
use App\Models\TBarangInventaris;
use App\Models\TBarangKeluar;
use App\Models\TLogBarangKeluar;
use App\Models\HInventaris;
use App\Models\TLogMintaBarang;
use App\Models\TLogPeminjamBarang;
use App\Models\TMintaBarang;
use App\Models\TUserModel;

class ATK extends BaseController
{
  protected $pCommon;
  protected $userID;
  protected $title;
  protected $department;
  protected $tUser;
  protected $mBarang;
  protected $tMintaBarang;
  protected $tLogMintaBarang;
  protected $tBarangKeluar;
  protected $tLogBarangKeluar;
  protected $tBarangInv;
  protected $level;
  protected $hInventaris;

  public function __construct()
  {
    $this->pCommon = new PCommonModel();
    $this->mBarang = new Mbarang();
    $this->tMintaBarang = new TMintaBarang();
    $this->tLogMintaBarang = new TLogMintaBarang();
    $this->tLogBarangKeluar = new TLogBarangKeluar();
    $this->tBarangInv = new TBarangInventaris();
    $this->tBarangKeluar = new TBarangKeluar();
    $this->hInventaris = new HInventaris();
    $this->tUser = new TUserModel();
    $this->userID = session()->get('user_id');
    $this->title = "Permintaan Barang";
    $this->department = session()->get('user_department');
    $this->level = session()->get('tu_level');
  }

  public function request()
  {
    $data = [
      'title' => $this->title,
      'category' => $this->mBarang->getAllBarangATK(),
    ];
    return view('pages/outgoing/atk/request', $data);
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
        'category' => $this->mBarang->getAllBarang(),
        'validation' => $this->validator,
      ];
      session()->setFlashdata('error', 'Gagal melakukan permintaan barang');
      return view('pages/outgoing/atk/request', $data);
    }

    $start_date = date("Y-m-d ", strtotime(str_replace('/', '-', $this->request->getVar('start_date'))));

    $selected_barang_id = $this->request->getVar('barang');

    $room = $this->mBarang->find($selected_barang_id);
    if (!$room) {
      session()->setFlashdata('error', 'Barang tidak dapat ditemukan');
      return redirect()->back();
    }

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
        return redirect()->to(base_url('atk/form'));
      }

      $data = [
        "tb_id" => $room['tb_id'],
        "tmb_start_date" => $start_date,
        'tmb_nama' => $this->request->getVar('nama'),
        'tmb_divisi' => $this->department,
        "tmb_jumlah" => $jumlah_keluar,
        "tmb_keperluan" => $this->request->getVar('keperluan'),
        "tmb_progress" => 0,
        "tmb_useride" => $this->userID,
        'tmb_status' => 'Menunggu',
        'tmb_active' => 1,
      ];

      $tmb_id = $this->tMintaBarang->insert($data);

      $log = [
        'tmb_id' => $tmb_id,
        'tlmb_username' => $this->request->getVar('nama'),
        'tlmb_keterangan' => 'Pembuatan Permintaan Barang',
      ];

      $logIns = $this->tLogMintaBarang->insert($log);

      if (!$logIns) {
        throw new \Exception('Failed to insert Log peminjam barang.');
      }

      $db->transCommit(); // Commit transaction
      session()->setFlashdata('message', 'Berhasil melakukan permintaan barang');
      return redirect()->to(base_url('atk/list'));
    } catch (\Exception $e) {
      $db->transRollback(); // rollback data
      log_message('error', $e->getMessage()); // Log the error
      session()->setFlashdata('error', 'Gagal melakukan permintaan barang');
      return redirect()->back();
    }
  }

  public function listPeminjaman()
  {
    $data = [
      'title' => $this->title,
      'peminjam' => $this->tMintaBarang->getAllPeminjamRoom($this->userID, $this->department, $this->level),
    ];

    return view('pages/outgoing/atk/listRequest', $data);
  }

  public function edit($id)
  {
    $peminjam = $this->tMintaBarang->findPeminjamRoom($id);
    $barang = $this->mBarang->find($peminjam['tb_id']);
    $data = [
      'title' => $this->title,
      'peminjam' => $peminjam,
      'barang' => $barang,
      'atk' => $this->mBarang->getAllBarangATK(),
      'histories' => $this->tLogMintaBarang->getAllLog($id),
    ];
    return view('pages/outgoing/atk/edit', $data);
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

    $peminjam = $this->tMintaBarang->findPeminjamRoom($id);

    if (!$peminjam) {
      session()->setFlashdata('error', 'Data tidak di temukan');
      return redirect()->back();
    }

    if (!$validation) {
      $peminjam = $this->tMintaBarang->findPeminjamRoom($id);
      $barang = $this->mBarang->find($peminjam['tb_id']);
      $data = [
        'title' => $this->title,
        'peminjam' => $peminjam,
        'barang' => $barang,
        'histories' => $this->tLogMintaBarang->getAllLog($id),
        'validation' => $this->validator,
      ];
      session()->setFlashdata('error', 'Gagal melakukan pembaruan request');
      return view('pages/outgoing/atk/edit', $data);
    }
    try {
      $db = \Config\Database::connect();
      $db->transBegin();

      $start_date = date("Y-m-d ", strtotime(str_replace('/', '-', $this->request->getVar('start_date'))));

      $barang = $this->mBarang->find($peminjam['tb_id']);
      $jumlah_keluar = $this->request->getVar('jumlah');
      $stok_sisa = $barang['tb_stok'] - $jumlah_keluar;
      if ($jumlah_keluar > $barang['tb_stok']) {
        session()->setFlashdata('error', 'Maaf stok barang tidak tercukupi.');
        return redirect()->back()->withInput();
      }
      if ($stok_sisa < $barang['tb_minstok']) {
        session()->setFlashdata('error', 'Maaf barang ini sudah mencapai stok minimum.');
        return redirect()->to(base_url('atk/form'));
      }
      if ($action == 'A') {
        $data = [
          "tb_id" => $this->request->getVar('barang'),
          "tmb_start_date" => $start_date,
          'tmb_nama' => $this->request->getVar('nama'),
          'tmb_jumlah' => $jumlah_keluar,
          "tmb_keperluan" => $this->request->getVar('keperluan'),
          "tmb_userupde" => $this->userID,
          "tmb_updated_at" => date('Y-m-d H:i:s')
        ];
        $this->tMintaBarang->update($id, $data);

        $log = [
          'tmb_id' => $id,
          'tlmb_username' => $this->request->getVar('nama'),
          'tlmb_keterangan' => 'Update Permintaan Barang',
        ];
        $this->tLogMintaBarang->insert($log);
        $db->transCommit(); // Commit transaction
        session()->setFlashdata('message', 'Berhasil melakukan perubahan permintaan barang');
        return redirect()->to(base_url('atk/edit/' . $peminjam['tmb_id']));
      } else {
        $data = [
          "tmb_progress" => 0,
          "tmb_status" => 'Dibatalkan',
          "tmb_active" => 0,
          "tmb_userupde" => $this->userID,
          "tmb_updated_at" => date('Y-m-d H:i:s')
        ];
        $this->tMintaBarang->update($id, $data);
        $log = [
          'tmb_id' => $id,
          'tlmb_username' => $this->request->getVar('nama'),
          'tlmb_keterangan' => 'Pembatalan Permintaan Barang',
        ];
        $this->tLogMintaBarang->insert($log);
        $db->transCommit(); // Commit transaction
        session()->setFlashdata('message', 'Berhasil melakukan pembatalan permintaan barang');
        return redirect()->to(base_url('atk/list'));
      }
    } catch (\Exception $e) {
      $db->transRollback(); // rollback data
      log_message('error', $e->getMessage()); // Log the error
      session()->setFlashdata('error', 'Gagal melakukan pembaruan permintaan barang');
      return redirect()->back();
    }
  }

  public function listApproval()
  {
    $data = [
      'title' => $this->title,
      'peminjam' => $this->tMintaBarang->list_approve(0)
    ];
    return view('pages/outgoing/atk/persetujuan/index', $data);
  }

  public function approvalGA($id)
  {
    $peminjam = $this->tMintaBarang->findPeminjamRoom($id);
    $barang = $this->mBarang->find($peminjam['tb_id']);

    $data = [
      'title' => $this->title,
      'peminjam' => $peminjam,
      'barang' => $barang,
      'histories' => $this->tLogMintaBarang->getAllLog($id),
      'inventaris' => $this->tBarangInv->getReadyInventaris($barang['tb_id']),
    ];
    return view('pages/outgoing/atk/persetujuan/setuju', $data);
  }

  public function setujuiGA($id)
  {
    helper(['form', 'url']);
    $action = $this->request->getVar('action');
    $peminjam = $this->tMintaBarang->findPeminjamRoom($id);
    $barang = $this->mBarang->find($peminjam['tb_id']);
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
        $peminjam = $this->tMintaBarang->findPeminjamRoom($id);
        $barang = $this->mBarang->find($peminjam['tb_id']);

        $data = [
          'title' => $this->title,
          'peminjam' => $peminjam,
          'barang' => $barang,
          'histories' => $this->tLogMintaBarang->getAllLog($id),
          'inventaris' => $this->tBarangInv->getReadyInventaris($barang['tb_id']),
          'validation' => $this->validator,
        ];
        session()->setFlashdata('error', 'Gagal melakukan approval permintaan barang');
        return view('pages/outgoing/atk/ga/setuju', $data);
      }
    }
    try {
      $db = \Config\Database::connect();
      $db->transBegin();
      $message = ($action == 'A') ? 'Menyetujui' : 'Menolak';
      if ($action == 'A') {
        $data = [
          "tmb_progress" => 2,
          "tmb_status" => "Disetujui",
          "tmb_active" => 1,
          "tmb_userupde" => $this->userID,
          "tmb_updated_at" => date('Y-m-d H:i:s')
        ];        
      } else {
        $data = [
          "tmb_progress" => 2,
          "tmb_status" => 'Ditolak',
          "tmb_active" => 0,
          "tmb_userupde" => $this->userID,
          "tmb_updated_at" => date('Y-m-d H:i:s')
        ];
      }
      $this->tMintaBarang->update($id, $data);
      $log = [
        'tmb_id' => $id,
        'tlmb_username' => session()->get('user_name'),
        'tlmb_keterangan' => $this->request->getVar('keterangan'),
      ];
      $this->tLogMintaBarang->insert($log);
      $db->transCommit(); // Commit transaction
      session()->setFlashdata('message', 'Berhasil melakukan ' . $message . ' permintaan barang');
      return redirect()->to(base_url('atk/setuju'));
    } catch (\Exception $e) {
      $db->transRollback(); // rollback data
      log_message('error', $e->getMessage()); // Log the error
      session()->setFlashdata('error', 'Gagal melakukan pemprosesan permintaan barang');
      return redirect()->back();
    }
  }

  public function formTerima($id)
  {
    $peminjam = $this->tMintaBarang->findPeminjamRoom($id);
    $barang = $this->mBarang->find($peminjam['tb_id']);
    $data = [
      'title' => $this->title,
      'peminjam' => $peminjam,
      'barang' => $barang,
      'atk' => $this->mBarang->getAllBarangATK(),
      'histories' => $this->tLogMintaBarang->getAllLog($id),
    ];
    return view('pages/outgoing/atk/terimaForm', $data);
  }

  public function terimaBarang($id)
  {
    helper(['form', 'url']);
    $action = $this->request->getVar('action');
    $peminjam = $this->tMintaBarang->findPeminjamRoom($id);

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
        $peminjam = $this->tMintaBarang->findPeminjamRoom($id);
        $barang = $this->mBarang->find($peminjam['tb_id']);
        $data = [
          'title' => $this->title,
          'peminjam' => $peminjam,
          'barang' => $barang,
          'atk' => $this->mBarang->getAllBarangATK(),
          'histories' => $this->tLogMintaBarang->getAllLog($id),
          'validation' => $this->validator,
        ];
        session()->setFlashdata('error', 'Gagal melakukan approval peminjaman barang');
        return view('pages/outgoing/atk/terimaForm', $data);
      }
    }
    try {
      $db = \Config\Database::connect();
      $db->transBegin();
      $barang = $this->mBarang->find($peminjam['tb_id']);
      $message = ($action == 'A') ? 'menyetujui' : 'menolak';
      $data = [
        "tmb_progress" => 3,
        "tmb_status" => "Selesai",
        "tmb_active" => 0,
        "tmb_userupde" => $this->userID,
        "tmb_updated_at" => date('Y-m-d H:i:s')
      ];
      $this->tMintaBarang->update($id, $data);
      $new_stok = $barang['tb_dipinjam'] + $peminjam['tmb_jumlah'];
      $stok = $barang['tb_stok'] - $peminjam['tmb_jumlah'];
      $stokBarang = [
        'tb_stok' => $stok,
        'tb_dipinjam' => $new_stok
      ];
      $this->mBarang->update($barang['tb_id'], $stokBarang);
      $log = [
        'tmb_id' => $id,
        'tlpb_username' => session()->get('user_name'),
        'tlpb_keterangan' => $this->request->getVar('keterangan'),
      ];
      $this->tLogMintaBarang->insert($log);
      $user = json_encode([$peminjam['tmb_useride']]);
      $barang_keluar = [
        'tb_id' => $barang['tb_id'],
        'tbi_id' => null,
        'tbk_date' => $peminjam['tmb_start_date'],
        'tbk_selesai' => null,
        'tbk_jumlahkeluar' => $peminjam['tmb_jumlah'],
        'tbk_keperluan' => $peminjam['tmb_keperluan'],
        'tbk_progress' => 2,
        'tbk_status' => 'Disetujui',
        'tbk_username' => $peminjam['tmb_nama'],
        'tbk_user' => $user,
        'tbk_useride' => session()->get('user_id'),
        'tbk_userupde' => $this->userID,
        'tbk_created_at' => date('Y-m-d H:i:s'),
        'tbk_updated_at' => date('Y-m-d H:i:s'),
      ];
      $barangKeluar = $this->tBarangKeluar->insert($barang_keluar);

      $log = [
        'tbk_id' => $barangKeluar,
        'tlbk_username' => $peminjam['tmb_nama'],
        'tlbk_keterangan' => $peminjam['tmb_keperluan'],
        'tlbk_status' => "Dipinjamkan",
      ];
      $this->tLogBarangKeluar->insert($log);
      $db->transCommit(); // Commit transaction
      session()->setFlashdata('message', 'Berhasil menerima permintaan barang');
      return redirect()->to(base_url('minta/laporan'));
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
      'category' => $this->mBarang->getLaporanATK(),
      'divisi' => $this->pCommon->getAllDepartment(),
      'peminjam' => $this->tMintaBarang->getLaporanPeminjamRoom($this->userID, $this->department, $this->level),
    ];
    return view('pages/outgoing/atk/laporan/index', $data);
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

      $laporan = $this->tMintaBarang->riwayatPinjam($convStart, $convEnd, $status, $barang, $divisi, $this->userID, $this->department, $this->level);

      if (!$laporan) {
        session()->setFlashdata('error', 'Laporan tidak ditemukan');
        return redirect()->back();
      }

      $data = [
        'title' => $this->title,
        'divisi' => $this->pCommon->getAllDepartment(),
        'category' => $this->mBarang->getAllBarang(),
        'peminjam' => $laporan,
      ];
      session()->setFlashdata('message', 'Berhasil laporan permintaan barang telah ditemukan');
      return view('pages/outgoing/atk/laporan/index', $data);
    } catch (\Exception $e) {
      session()->setFlashdata('error', $e->getMessage());
      return redirect()->back();
    }
  }

  public function detailLaporan($id)
  {
    $peminjam = $this->tMintaBarang->findPeminjamRoom($id);

    $data = [
      'title' => $this->title,
      'peminjam' => $peminjam,
      'barang' => $this->mBarang->find($peminjam['tb_id']),
      'histories' => $this->tLogMintaBarang->getAllLog($id),
    ];
    return view('pages/outgoing/atk/laporan/detail', $data);
  }
}
