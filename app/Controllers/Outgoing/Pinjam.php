<?php

namespace App\Controllers\Outgoing;

use App\Controllers\BaseController;
use App\Models\PCommonModel;
use App\Models\TBarang;
use App\Models\TBarangInventaris;
use App\Models\TLogBarang;
use App\Models\TLogBarangKeluar;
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
  protected $tBarang;
  protected $tLogBarang;
  protected $tPeminjamBarang;
  protected $tLogPeminjamBarang;
  protected $tBarangKeluar;
  protected $tLogBarangKeluar;

  public function __construct()
  {
    $this->pCommon = new PCommonModel();    
    $this->tBarang = new TBarang();
    $this->tLogBarang = new TLogBarang();
    $this->tPeminjamBarang = new TPeminjamBarang();
    $this->tLogPeminjamBarang = new TLogPeminjamBarang();
    $this->tBarangKeluar = new TLogBarangKeluar();
    $this->tLogBarangKeluar = new TLogBarangKeluar();
    $this->tBarangInv = new TBarangInventaris();
    $this->tUser = new TUserModel();
    $this->userID = session()->get('user_id');
    $this->title = "Peminjaman Barang";
    $this->department = session()->get('user_department');
  } 

  public function listBarang()
  {
    $data = [
      'title' => $this->title,
      'barang' => $this->tBarang->findAll(),
    ];

    return view('pages/outgoing/pinjam/index', $data);
  }  

  public function request($id)
  {
    $data = [
      'title' => $this->title,
      'room' => $this->tBarang->getBarangInfoById($id),      
    ];
    return view('pages/outgoing/pinjam/request', $data);
  }  

  public function formRequest($id)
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
      'posisi' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Posisi pengguna harus diisi.'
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
          'room' => $this->tBarang->getBarangInfoById($id),   
          'validation' => $this->validator,
        ];
        session()->setFlashdata('error', 'Gagal melakukan peminjaman dokumen');
        return view('pages/outgoing/pinjam/request', $data);
      }

    $start_date = date("Y-m-d ", strtotime(str_replace('/', '-', $this->request->getVar('start_date'))));
    $end_date = date("Y-m-d ", strtotime(str_replace('/', '-', $this->request->getVar('end_date'))));
    // if ($start_date >= $end_date) {
    //   session()->setFlashdata('error', 'Tanggal akhir harus lebih besar dari tanggal mulai');
    //   return redirect()->back();
    // }

    $room = $this->tBarang->find($id);
    if (!$room) {
      session()->setFlashdata('error', 'Barang tidak dapat ditemukan');
      return redirect()->back();
    }
    try {
      $db = \Config\Database::connect();
      $db->transBegin();
      $data = [
        "tb_id" => $room['tb_id'],
        "tpb_start_date" => $start_date,
        "tpb_end_date" => $end_date,
        'tpb_nama' => $this->request->getVar('nama'),
        'tpb_divisi' => $this->department,
        "tpb_nip" => $this->request->getVar('nip'),
        "tpb_jumlah" => $this->request->getVar('jumlah'),
        "tpb_posisi" => $this->request->getVar('posisi'),
        "tpb_keperluan" => $this->request->getVar('keperluan'),
        "tpb_progress" => 0,
        "tpb_useride" => $this->userID,
        'tpb_status' => 'Menunggu',
        'tpb_active' => 1,
      ];

      $tpb_id = $this->tPeminjamBarang->insert($data);

      if (!$tpb_id) {
        throw new \Exception('Failed to insert peminjam room.');
      }

      $log = [
        'tpb_id' => $tpb_id,
        'tlpb_username' => session()->get('user_name'),
        'tlpb_keterangan' => 'Request Peminjaman Barang',
      ];

      $logIns = $this->tLogPeminjamBarang->insert($log);

      if (!$logIns) {
        throw new \Exception('Failed to insert Log peminjam barang.');
      }

      $db->transCommit(); // Commit transaction
      session()->setFlashdata('message', 'Berhasil melakukan request dokumen');
      return redirect()->to(base_url('pinjam/list'));      
    } catch (\Exception $e) {
      $db->transRollback(); // rollback data
      log_message('error', $e->getMessage()); // Log the error
      session()->setFlashdata('error', 'Gagal menambahkan dokumen');
      return redirect()->back();
    }
  }

  public function listPeminjaman()
  {
    $data = [
      'title' => $this->title,
      'peminjam' => $this->tPeminjamBarang->getAllPeminjamRoom($this->department),
    ];

    return view('pages/outgoing/pinjam/listRequest', $data);
  }

  public function edit($id)
  {
    $peminjam = $this->tPeminjamBarang->findPeminjamRoom($id);
    $data = [
        'title' => $this->title,
        'peminjam' => $peminjam,
        'barang' =>  $this->tBarang->find($peminjam['tb_id']),
        'histories' => $this->tLogPeminjamBarang->getAllLog($id),
      ];
      return view('pages/outgoing/pinjam/edit', $data);
  } 

  public function update($id)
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
      'posisi' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Posisi pengguna harus diisi.'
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
      $data = [
        'title' => $this->title,
        'peminjam' => $peminjam,
        'barang' =>  $this->tBarang->find($peminjam['tb_id']),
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
        $end_date = date("Y-m-d ", strtotime(str_replace('/', '-', $this->request->getVar('end_date'))));
        // if ($start_date >= $end_date) {
        //   session()->setFlashdata('error', 'Tanggal akhir harus lebih besar dari tanggal mulai');
        //   return redirect()->back();
        // }
        $data = [
          "tpb_start_date" => $start_date,
          "tpb_end_date" => $end_date,
          'tpb_nama' => $this->request->getVar('nama'),
          'tpb_jumlah' => $this->request->getVar('jumlah'),
          "tpb_posisi" => $this->request->getVar('posisi'),
          "tpb_keperluan" => $this->request->getVar('keperluan'),
          "tpb_nip" => $this->request->getVar('nip'),
        ];
        $this->tPeminjamBarang->update($id, $data);

        $log = [
          'tpb_id' => $id,
          'tlpb_username' => session()->get('user_name'),
          'tlpb_keterangan' => 'Update Request Peminjaman Barang',
        ];
        $this->tLogPeminjamBarang->insert($log);

        $db->transCommit(); // Commit transaction
        session()->setFlashdata('message', 'Berhasil melakukan perubahan request peminjaman barang');
        return redirect()->to(base_url('pinjam/edit/' . $peminjam['tpb_id']));
      } catch (\Exception $e) {
      $db->transRollback(); // rollback data
      log_message('error', $e->getMessage()); // Log the error
      session()->setFlashdata('error', 'Gagal melakukan pembaruan request');
      return redirect()->back();
    }
  }

  public function updateRequest($id)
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
      'posisi' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Posisi pengguna harus diisi.'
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
      $data = [
        'title' => $this->title,
        'peminjam' => $peminjam,
        'barang' =>  $this->tBarang->find($peminjam['tb_id']),
        'histories' => $this->tLogPeminjamBarang->getAllLog($id),
        'validation' => $this->validator,        
      ];
      session()->setFlashdata('error', 'Gagal melakukan pembaruan request');
      return view('pages/outgoing/pinjam/edit', $data);
    }

    try {
      $db = \Config\Database::connect();
      $db->transBegin();
      $action = $this->request->getVar('action');

      if ($action == 'A') {
        $start_date = date("Y-m-d ", strtotime(str_replace('/', '-', $this->request->getVar('start_date'))));
        $end_date = date("Y-m-d ", strtotime(str_replace('/', '-', $this->request->getVar('end_date'))));
        // if ($start_date >= $end_date) {
        //   session()->setFlashdata('error', 'Tanggal akhir harus lebih besar dari tanggal mulai');
        //   return redirect()->back();
        // }
        $data = [
          "tpb_start_date" => $start_date,
          "tpb_end_date" => $end_date,
          'tpb_nama' => $this->request->getVar('nama_peminjam'),
          "tpb_posisi" => $this->request->getVar('posisi'),
          "tpb_keperluan" => $this->request->getVar('keperluan'),
          'tpb_divisi' => $this->department,
        ];

        $this->tPeminjamBarang->update($id, $data);

        $log = [
          'tpb_id' => $id,
          'tlpb_username' => session()->get('user_name'),
          'tlpb_keterangan' => 'Update Pemakaian Barang',
        ];

        $this->tLogPeminjamBarang->insert($log);

        $db->transCommit(); // Commit transaction
        session()->setFlashdata('message', 'Berhasil melakukan perubahan booking dokumen');
        return redirect()->to(base_url('document/list'));
      } else if ($action == 'B') {
        $end_date = date("Y-m-d ");
        $data = [
          "tpb_actual_end" => $end_date,
          "tpb_end_date" => $end_date,
          "tpb_is_active" => 0,
          "tpb_progress" => 2,
          'tpb_status' => 'Selesai'
        ];

        $this->tPeminjamBarang->update($id, $data);

        $log = [
          'tpb_id' => $id,
          'tlpb_username' => session()->get('user_name'),
          'tlpb_keterangan' => 'Selesai Pemakaian Barang',
        ];

        $dataRoom = [
          'tb_is_booked' => 0,
        ];

        $this->tBarang->update($peminjam['tpb_id'], $dataRoom);

        $this->tLogPeminjamBarang->insert($log);

        $db->transCommit(); // Commit transaction
        session()->setFlashdata('message', 'Berhasil melakukan penyelesaian booking dokumen');
        return redirect()->to(base_url('document/list'));
      } else if ($action == 'C') {
        $end_date = date("Y-m-d ");
        $data = [
          "tpb_actual_end" => $end_date,
          "tpb_end_date" => $end_date,
          "tpb_is_active" => 0,
          "tpb_progress" => 0,
          'tpb_status' => 'Dibatalkan'
        ];

        $this->tPeminjamBarang->update($id, $data);

        $log = [
          'tpb_id' => $id,
          'tlpb_username' => session()->get('user_name'),
          'tlpb_keterangan' => 'Batal Pemakaian Barang',
        ];

        $dataRoom = [
          'tb_is_booked' => 0,
        ];

        $this->tBarang->update($peminjam['tpb_id'], $dataRoom);

        $this->tLogPeminjamBarang->insert($log);

        $db->transCommit(); // Commit transaction
        session()->setFlashdata('message', 'Berhasil melakukan pembatalan booking dokumen');
        return redirect()->to(base_url('document/list'));
      } else {
        $db->transRollback(); // rollback data
        session()->setFlashdata('error', 'Aksi tidak di temukan');
        return redirect()->back();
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
      'peminjam' => $this->tPeminjamBarang->getAllPeminjamRoom($this->department)          
    ];

    return view('pages/outgoing/pinjam/kadiv/index', $data);
  }

  public function approvalKadiv()
  {
    $data = [
        'title' => $this->title,
      ];
      return view('pages/outgoing/pinjam/kadiv/setuju', $data);
  }

  public function approvalPeminjaman()
  {
    $user = $this->tUser->find($this->userID);    
    $data = [
      'title' => $this->title,
      'peminjams' => $this->tPeminjamBarang->list_approve(0, $this->department),
    ];
    return view('pages/booking/document/approval/index', $data);
  }

  public function formApproval($id)
  {
    $user = $this->tUser->find($this->userID);    
    $peminjam = $this->tPeminjamBarang->findPeminjamRoom($id);
    $data = [
      'title' => $this->title,
      'peminjam' => $this->tPeminjamBarang->findPeminjamRoom($id),
      'room' => $this->tBarang->find($peminjam['tb_id']),
      'histories' => $this->tLogPeminjamBarang->getAllLog($id),
      'doc' => $this->tBarang->getDocumentInfoById($peminjam['tb_id']),
    ];
    return view('pages/booking/document/approval/create', $data);
  }

  public function approvalBooking($id)
  {
    helper(['form', 'url']);
    $action = $this->request->getVar('action');
    $peminjam_room = $this->tPeminjamBarang->findPeminjamRoom($id);
    if (!$peminjam_room) {
      session()->setFlashdata('error', 'Peminjam dokumen tidak ditemukan');
      return redirect()->back();
    }
    if ($action == 'A') {
      $validation = $this->validate([
        'actual_start' => [
          'rules' => 'required',
          'errors' => [
            'required' => 'Dari Tanggal harus diisi.'
          ]
        ],
      ]);
      if (!$validation) {
        $data = [
          'title' => $this->title,
          'validation' => $this->validator,
          'peminjam' => $this->tPeminjamBarang->findPeminjamRoom($id),
        ];
        session()->setFlashdata('error', 'Gagal melakukan approval peminjaman dokumen');
        return view('pages/booking/document/approval/create', $data);
      }
    }
    try {
      $db = \Config\Database::connect();
      $db->transBegin();
      $actual_start = date("Y-m-d ", strtotime(str_replace('/', '-', $this->request->getVar('actual_start'))));
      $message = ($action == 'A') ? 'Approve' : 'Reject';
      if ($action == 'A') {
        $data = [
          "tpb_actual_start" => $actual_start,
          "tpb_progress" => 1,
          "tpb_status" => "Dipakai",
          "tpb_is_active" => 1
        ];
        $data_room = [
          'tb_is_booked' => 1,
        ];
        $this->tBarang->update($peminjam_room['tpb_id'], $data_room);
      } else {
        $end_date = date("Y-m-d ");
        $data = [
          "tpb_actual_end" => $end_date,
          "tpb_end_date" => $end_date,
          "tpb_progress" => 1,
          "tpb_status" => 'Reject',
          "tpb_is_active" => 0,
        ];
      }
      $this->tPeminjamBarang->update($id, $data);
      $log = [
        'tpb_id' => $id,
        'tlpb_username' => session()->get('user_name'),
        'tlpb_keterangan' => $message . ' Peminjaman Barang',
      ];
      $this->tLogPeminjamBarang->insert($log);
      $db->transCommit(); // Commit transaction
      session()->setFlashdata('message', 'Berhasil melakukan ' . $message . ' peminjaman dokumen');
      return redirect()->to(base_url('document/approval'));
    } catch (\Exception $e) {
      $db->transRollback(); // rollback data
      log_message('error', $e->getMessage()); // Log the error
      session()->setFlashdata('error', 'Gagal melakukan approve peminjaman dokumen');
      return redirect()->back();
    }
  }

  public function listApprovalGA()
  {
    $data = [
        'title' => $this->title,
      ];
      return view('pages/outgoing/pinjam/ga/index', $data);
  }

  public function approvalGA()
  {
    $data = [
        'title' => $this->title,
      ];
      return view('pages/outgoing/pinjam/ga/setuju', $data);
  }

  public function listTerima()
  {
    $data = [
        'title' => $this->title,
      ];
      return view('pages/outgoing/pinjam/listTerima', $data);
  }

  public function formTerima()
  {
    $data = [
        'title' => $this->title,
      ];
      return view('pages/outgoing/pinjam/terimaForm', $data);
  }

  public function laporanPeminjamans()
  {
    $data = [
        'title' => $this->title,
      ];
      return view('pages/outgoing/pinjam/laporan/index', $data);
  }

  public function laporanPeminjaman()
  {
    $data = [
      'title' => $this->title,
      // 'peminjams' => $this->tPeminjamBarang->getLaporanPeminjamRoom(['Selesai', 'Dibatalkan', 'Reject', 'Semua'], $this->userID, $this->department),
      'rooms' => $this->tBarang->getDepartment(),
    ];
    return view('pages/booking/document/laporan_peminjaman/index', $data);
  }

  public function riwayatFind()
  {
    try {
      $startDate = $this->request->getVar('start_date');
      $endDate = $this->request->getVar('end_date');      
      $status = $this->request->getVar('status');
      $category = $this->request->getVar('category');
      $divisi = $this->request->getVar('divisi');

      $convStart = date("Y-m-d", strtotime(str_replace('/', '-', $startDate)));
      $convEnd = date("Y-m-d", strtotime(str_replace('/', '-', $endDate)));

      if ($convStart >= $convEnd) {
        session()->setFlashdata('error', 'Tanggal akhir harus lebih besar dari tanggal mulai');
        return redirect()->back();
      }

      $bookings = $this->tPeminjamBarang->riwayatRuangan($convStart, $convEnd, $divisi, $category, $status, $this->userID, $this->department);

      if (!$bookings) {
        session()->setFlashdata('error', 'Laporan tidak ditemukan');
        return redirect()->back();
      }

      $data = [
        'title' => $this->title,
        'rooms' => $this->tBarang->findAll(),             
        'peminjams' => $bookings,
      ];
      session()->setFlashdata('message', 'Berhasil dokumen telah ditemukan');
      return view('pages/booking/document/laporan_peminjaman/index', $data);
    } catch (\Exception $e) {
      session()->setFlashdata('error', $e->getMessage());
      return redirect()->back();
    }
  }

  public function detailLaporan($id)
  {
    $peminjam = $this->tPeminjamBarang->findPeminjamRoom($id);
    $data = [
      'title' => $this->title,
      'peminjam' => $peminjam,
      'divisi' => $this->pCommon->getAllDepartment(),
      'room' => $this->tBarang->find($peminjam['tb_id']),
      'doc' => $this->tBarang->getDocumentInfoById($peminjam['tb_id']),
      'histories' => $this->tLogPeminjamBarang->getAllLog($id),
    ];
    return view('pages/booking/document/detailSelesai', $data);
  }

  public function detailLaporans()
  {
    $data = [
        'title' => $this->title,
      ];
      return view('pages/outgoing/pinjam/laporan/detail', $data);
  }

}
