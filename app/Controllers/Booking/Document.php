<?php

namespace App\Controllers\Booking;

use App\Controllers\BaseController;
use App\Models\PCommonModel;
use App\Models\TLogPeminjamDocument;
use App\Models\tDocument;
use App\Models\TpeminjamDocument;
use App\Models\TUserModel;

class Document extends BaseController
{
  protected $pCommon;
  protected $userID;
  protected $title;
  protected $department;
  protected $tUser;
  protected $tDocument;
  protected $tPeminjamDocument;
  protected $tLogPeminjamDocument;

  public function __construct()
  {
    $this->pCommon = new PCommonModel();
    $this->tDocument = new TDocument();
    $this->tPeminjamDocument = new TpeminjamDocument();
    $this->tLogPeminjamDocument = new TLogPeminjamDocument();
    $this->tUser = new TUserModel();
    $this->userID = session()->get('user_id');
    $this->title = "Dokumen";
    $this->department = session()->get('user_department');
  }

  public function index()
  {
    $data = [
      'title' => $this->title,
      'rooms' => $this->tDocument->getDocumentInfo($this->department),
      // 'used' => $this->tPeminjamDocument->getCurrentDipakai($this->department),
      'used' => $this->tPeminjamDocument->getCurrentDipakai(),
    ];
    return view('pages/booking/document/index', $data);
  }

  public function request($id)
  {
    $data = [
      'title' => $this->title,
      'room' => $this->tDocument->getDocumentInfoById($id),
      'divisi' => $this->pCommon->getAllDepartment(),
      'peminjams' => $this->tPeminjamDocument->peminjamByRoom($id),
    ];
    return view('pages/booking/document/request', $data);
  }

  public function storeRequest($id)
  {
    helper(['form', 'url']);

    $validation = $this->validate([
      'start_date' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Tanggal harus diisi.'
        ]
      ],
      'nama' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Nama peminjam harus diisi.'
        ]
      ],
      'posisi' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Posisi harus diisi.'
        ]
      ],
      'keperluan' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Keperluan harus diisi.'
        ]
      ],
    ]);

    $start_date = date("Y-m-d ", strtotime(str_replace('/', '-', $this->request->getVar('start_date'))));
    // $end_date = date("Y-m-d ", strtotime(str_replace('/', '-', $this->request->getVar('end_date'))));

    // if ($start_date >= $end_date) {
    //   session()->setFlashdata('error', 'Tanggal akhir harus lebih besar dari tanggal mulai');
    //   return redirect()->back();
    // }

    // if ($start_date <= date('Y-m-d ')) {
    //   session()->setFlashdata('error', 'Tanggal tidak boleh mundur');
    //   return redirect()->back();
    // }

    $room = $this->tDocument->find($id);

    if (!$room) {
      session()->setFlashdata('error', 'Dokumen tidak dapat ditemukan');
      return redirect()->back();
    }

    if (!$validation) {
      $data = [
        'title' => $this->title,
        'validation' => $this->validator,
        'room' => $room,
        'peminjams' => $this->tPeminjamDocument->peminjamByRoom($id),
      ];
      session()->setFlashdata('error', 'Gagal melakukan peminjaman dokumen');
      return view('pages/booking/document/request', $data);
    }

    try {
      $db = \Config\Database::connect();
      $db->transBegin();
      $data = [
        "td_id" => $room['td_id'],
        "tpd_start_date" => $start_date,
        // "tpd_end_date" => $end_date,
        'tpd_nama' => $this->request->getVar('nama'),
        'tpd_divisi' => $this->request->getVar('divisi'),
        "tpd_posisi" => $this->request->getVar('posisi'),
        "tpd_keperluan" => $this->request->getVar('keperluan'),
        "tpd_progress" => 0,
        "tpd_user_id" => $this->userID,
        'tpd_status' => 'Menunggu',
        'tpd_is_active' => 1,
      ];

      $tpd_id = $this->tPeminjamDocument->insert($data);

      if (!$tpd_id) {
        throw new \Exception('Failed to insert peminjam room.');
      }

      $log = [
        'tpd_id' => $tpd_id,
        'tlpd_useride' => session()->get('user_name'),
        'tlpd_keterangan' => 'Request Pemakaian Dokumen'
      ];

      $logIns = $this->tLogPeminjamDocument->insert($log);

      if (!$logIns) {
        throw new \Exception('Failed to insert Log peminjam document.');
      }

      $db->transCommit(); // Commit transaction
      session()->setFlashdata('message', 'Berhasil melakukan request dokumen');
      return redirect()->to(base_url('document/list'));
      // Check car availability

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
      'peminjams' => $this->tPeminjamDocument->getAllPeminjamRoom($this->userID, $this->department),
      'rooms' => $this->tDocument->getDocumentDepart($this->department),
    ];

    return view('pages/booking/document/list_peminjam', $data);
  }

  public function edit($id)
  {
    $data = [
      'title' => $this->title,
      'room' => $this->tDocument->find($id),
      'validation' => $this->validator,
    ];
    return view('pages/master/document/edit', $data);
  }

  public function detail($id)
  {
    $peminjam = $this->tPeminjamDocument->findPeminjamRoom($id);
    $data = [
      'title' => $this->title,
      'peminjam' => $peminjam,
      'divisi' => $this->pCommon->getAllDepartment(),
      'room' => $this->tDocument->find($peminjam['td_id']),
      'histories' => $this->tLogPeminjamDocument->getAllLog($id),
      'doc' => $this->tDocument->getDocumentInfoById($peminjam['td_id']),
    ];
    return view('pages/booking/document/detail', $data);
  }

  public function detailDokumen($id)
  {
    // $peminjam = $this->tPeminjamDocument->findPeminjamRoom($id);
    $data = [
      'title' => $this->title,
      // 'peminjam' => $peminjam,
      'divisi' => $this->pCommon->getAllDepartment(),
      'room' => $this->tDocument->getDocumentInfoById($id),
      'histories' => $this->tLogPeminjamDocument->getAllLog($id),
      'peminjams' => $this->tPeminjamDocument->peminjamByRoom($id),
    ];
    return view('pages/booking/document/detailDoc', $data);
  }

  public function detailLaporan($id)
  {
    $peminjam = $this->tPeminjamDocument->findPeminjamRoom($id);
    $data = [
      'title' => $this->title,
      'peminjam' => $peminjam,
      'divisi' => $this->pCommon->getAllDepartment(),
      'room' => $this->tDocument->find($peminjam['td_id']),
      'doc' => $this->tDocument->getDocumentInfoById($id),
      'histories' => $this->tLogPeminjamDocument->getAllLog($id),
    ];
    return view('pages/booking/document/detailSelesai', $data);
  }

  public function updateRequest($id)
  {
    helper(['form', 'url']);

    $validation = $this->validate([
      'start_date' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Dari Tanggal harus diisi.'
        ]
      ],
      'nama_peminjam' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Nama peminjam harus diisi.'
        ]
      ],
      'posisi' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Posisi harus diisi.'
        ]
      ],
    ]);

    $peminjam = $this->tPeminjamDocument->findPeminjamRoom($id);

    if (!$peminjam) {
      session()->setFlashdata('error', 'Data tidak di temukan');
      return redirect()->back();
    }

    if (!$validation) {
      $data = [
        'title' => $this->title,
        'validation' => $this->validator,
        'peminjam' => $peminjam,
        'divisi' => $this->pCommon->getAllDepartment(),
        'room' => $this->tDocument->find($peminjam['tpd_id']),
        'histories' => $this->tLogPeminjamDocument->getAllLog($id),
      ];
      session()->setFlashdata('error', 'Gagal melakukan pembaruan request');
      return view('pages/booking/document/detail', $data);
    }

    try {
      $db = \Config\Database::connect();
      $db->transBegin();
      $action = $this->request->getVar('action');

      if ($action == 'A') {
        $start_date = date("Y-m-d ", strtotime(str_replace('/', '-', $this->request->getVar('start_date'))));
        $end_date = date("Y-m-d ", strtotime(str_replace('/', '-', $this->request->getVar('end_date'))));
        $data = [
          "tpd_start_date" => $start_date,
          "tpd_end_date" => $end_date,
          'tpd_nama' => $this->request->getVar('nama_peminjam'),
          "tpd_posisi" => $this->request->getVar('posisi'),
          "tpd_keperluan" => $this->request->getVar('keperluan'),
          "tpd_divisi" => $this->request->getVar('divisi'),
        ];

        $this->tPeminjamDocument->update($id, $data);

        $log = [
          'tpd_id' => $id,
          'tlpd_useride' => session()->get('user_name'),
          'tlpd_keterangan' => 'Update Pemakaian Dokumen'
        ];

        $this->tLogPeminjamDocument->insert($log);

        $db->transCommit(); // Commit transaction
        session()->setFlashdata('message', 'Berhasil melakukan perubahan booking dokumen');
        return redirect()->to(base_url('document/list'));
      } else if ($action == 'B') {
        $end_date = date("Y-m-d ");
        $data = [
          "tpd_actual_end" => $end_date,
          "tpd_is_active" => 0,
          "tpd_progress" => 2,
          'tpd_status' => 'Selesai'
        ];

        $this->tPeminjamDocument->update($id, $data);

        $log = [
          'tpd_id' => $id,
          'tlpd_useride' => session()->get('user_name'),
          'tlpd_keterangan' => 'Selesai Pemakaian Dokumen'
        ];

        $dataRoom = [
          'td_is_booked' => 0,
        ];

        $this->tDocument->update($peminjam['tpd_id'], $dataRoom);

        $this->tLogPeminjamDocument->insert($log);

        $db->transCommit(); // Commit transaction
        session()->setFlashdata('message', 'Berhasil melakukan penyelesaian booking dokumen');
        return redirect()->to(base_url('document/list'));
      } else if ($action == 'C') {
        $end_date = date("Y-m-d ");
        $data = [
          "tpd_actual_end" => $end_date,
          "tpd_is_active" => 0,
          "tpd_progress" => 0,
          'tpd_status' => 'Dibatalkan'
        ];

        $this->tPeminjamDocument->update($id, $data);

        $log = [
          'tpd_id' => $id,
          'tlpd_useride' => session()->get('user_name'),
          'tlpd_keterangan' => 'Batal Pemakaian Dokumen'
        ];

        $dataRoom = [
          'td_is_booked' => 0,
        ];

        $this->tDocument->update($peminjam['tpd_id'], $dataRoom);

        $this->tLogPeminjamDocument->insert($log);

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

  public function approvalPeminjaman()
  {
    $user = $this->tUser->find($this->userID);

    // if (!in_array($user['tu_department_id'], ['0000', '0029', '0030'])) {
    //   throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    // }
    $data = [
      'title' => $this->title,
      'peminjams' => $this->tPeminjamDocument->list_approve(0, $this->department),
    ];
    return view('pages/booking/document/approval/index', $data);
  }

  public function formApproval($id)
  {
    $user = $this->tUser->find($this->userID);

    // if (!in_array($user['tu_department_id'], ['0000', '0029', '0030'])) {
    //   throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    // }
    $peminjam = $this->tPeminjamDocument->findPeminjamRoom($id);
    $data = [
      'title' => $this->title,
      'peminjam' => $this->tPeminjamDocument->findPeminjamRoom($id),
      'room' => $this->tDocument->find($peminjam['td_id']),
      'histories' => $this->tLogPeminjamDocument->getAllLog($id),
      'doc' => $this->tDocument->getDocumentInfoById($peminjam['td_id']),
    ];
    return view('pages/booking/document/approval/create', $data);
  }

  public function approvalBooking($id)
  {
    helper(['form', 'url']);
    $action = $this->request->getVar('action');
    $peminjam_room = $this->tPeminjamDocument->findPeminjamRoom($id);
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
          'peminjam' => $this->tPeminjamDocument->findPeminjamRoom($id),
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
          "tpd_actual_start" => $actual_start,
          "tpd_progress" => 1,
          "tpd_status" => "Dipakai",
          "tpd_is_active" => 1
        ];
        $data_room = [
          'td_is_booked' => 1,
        ];
        $this->tDocument->update($peminjam_room['tpd_id'], $data_room);
      } else {
        $end_date = date("Y-m-d ");
        $data = [
          "tpd_actual_end" => $end_date,
          "tpd_progress" => 1,
          "tpd_status" => 'Reject',
          "tpd_is_active" => 0,
        ];
      }
      $this->tPeminjamDocument->update($id, $data);
      $log = [
        'tpd_id' => $id,
        'tlpd_useride' => session()->get('user_name'),
        'tlpd_keterangan' => $message . ' Peminjaman Dokumen'
      ];
      $this->tLogPeminjamDocument->insert($log);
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

  public function konfirmasiSelesaiRoom()
  {
    $user = $this->tUser->find($this->userID);

    // if (!in_array($user['tu_department_id'], ['0000', '0029', '0030'])) {
    //   throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    // }
    $data = [
      'title' => $this->title,
      'peminjams' => $this->tPeminjamDocument->list_process(1),
    ];

    return view('pages/booking/document/konfirmasi_selesai/index', $data);
  }

  public function formKonfirmasiSelesai($id)
  {
    $user = $this->tUser->find($this->userID);

    // if (!in_array($user['tu_department_id'], ['0000', '0029', '0030'])) {
    //   throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    // }
    $data = [
      'title' => $this->title,
      'peminjam' => $this->tPeminjamDocument->findPeminjamRoom($id),
    ];
    return view('pages/booking/document/konfirmasi_selesai/create', $data);
  }

  public function approvalSelesai($id)
  {
    helper(['form', 'url']);
    $action = $this->request->getVar('action');


    $peminjam_room = $this->tPeminjamDocument->findPeminjamRoom($id);
    if (!$peminjam_room) {
      session()->setFlashdata('error', 'Peminjam dokumen tidak ditemukan');
      return redirect()->back();
    }

    if ($action == 'A') {
      $validation = $this->validate([
        'actual_end' => [
          'rules' => 'required',
          'errors' => [
            'required' => 'Selesai Pemakaian harus diisi.'
          ]
        ],
      ]);


      if (!$validation) {
        $data = [
          'title' => $this->title,
          'validation' => $this->validator,
          'peminjam' => $this->tPeminjamDocument->findPeminjamRoom($id),
        ];
        session()->setFlashdata('error', 'Gagal melakukan approval selesai dokumen');
        return view('pages/booking/document/konfirmasi_selesai/create', $data);
      }
    }

    try {
      $db = \Config\Database::connect();
      $db->transBegin();
      $actual_end = date("Y-m-d ", strtotime(str_replace('/', '-', $this->request->getVar('actual_end'))));

      $data = [
        "tpd_actual_end" => $actual_end,
        "tpd_progress" => 2,
        "tpd_status" => 'Selesai',
        "tpd_is_active" => 0,
      ];

      $data_room = [
        'td_is_booked' => 0,
      ];

      $this->tPeminjamDocument->update($id, $data);
      $this->tDocument->update($peminjam_room['tpd_id'], $data_room);

      $log = [
        'tpd_id' => $id,
        'tlpd_useride' => session()->get('user_name'),
        'tlpd_keterangan' => 'Approval Selesai Pemakaian Dokumen'
      ];

      $this->tLogPeminjamDocument->insert($log);

      $db->transCommit(); // Commit transaction
      session()->setFlashdata('message', 'Berhasil melakukan approval selesai pemakaian dokumen');
      return redirect()->to(base_url('document/konfirmasi-selesai'));
    } catch (\Exception $e) {
      $db->transRollback(); // rollback data
      log_message('error', $e->getMessage()); // Log the error
      session()->setFlashdata('error', 'Gagal melakukan approval selesai pemakaian dokumen');
      return redirect()->back();
    }
  }  

  public function laporanPeminjaman()
  {
    $data = [
      'title' => $this->title,
      'peminjams' => $this->tPeminjamDocument->getLaporanPeminjamRoom(['Selesai', 'Dibatalkan', 'Reject', 'Semua'], $this->userID, $this->department),
      'rooms' => $this->tDocument->getDepartment(),
    ];
    return view('pages/booking/document/laporan_peminjaman/index', $data);
  }

  public function riwayatFind()
  {
    try {
      $startDate = $this->request->getVar('start_date');
      $endDate = $this->request->getVar('end_date');      
      $status = $this->request->getVar('status');

      $convStart = date("Y-m-d", strtotime(str_replace('/', '-', $startDate)));
      $convEnd = date("Y-m-d", strtotime(str_replace('/', '-', $endDate)));

      if ($convStart >= $convEnd) {
        session()->setFlashdata('error', 'Tanggal akhir harus lebih besar dari tanggal mulai');
        return redirect()->back();
      }

      $bookings = $this->tPeminjamDocument->riwayatRuangan($convStart, $convEnd,  $status, $this->userID, $this->department);

      if (!$bookings) {
        session()->setFlashdata('error', 'Laporan tidak ditemukan');
        return redirect()->back();
      }

      $data = [
        'title' => $this->title,
        'rooms' => $this->tDocument->findAll(),
        'peminjams' => $bookings,
      ];
      session()->setFlashdata('message', 'Berhasil dokumen telah ditemukan');
      return view('pages/booking/document/laporan_peminjaman/index', $data);
    } catch (\Exception $e) {
      session()->setFlashdata('error', $e->getMessage());
      return redirect()->back();
    }
  }

  public function managementDokumen()
  {
    $data = [
      'title' => $this->title,      
      'rooms' => $this->tDocument->getDocumentDepart($this->department),      
    ];
    return view('pages/booking/document/management_dokumen/index', $data);
  }

  public function docFind()
  {
    try {
      $startDate = $this->request->getVar('start_date');
      $endDate = $this->request->getVar('end_date');
      $category = $this->request->getVar('category');
      $referensi = $this->request->getVar('referensi');

      $convStart = date("Y-m-d", strtotime(str_replace('/', '-', $startDate)));
      $convEnd = date("Y-m-d", strtotime(str_replace('/', '-', $endDate)));

      if ($convStart >= $convEnd) {
        session()->setFlashdata('error', 'Tanggal akhir harus lebih besar dari tanggal mulai');
        return redirect()->back();
      }

      $bookings = $this->tDocument->riwayatDokumen($convStart, $convEnd, $category, $referensi, $this->department);

      if (!$bookings) {
        session()->setFlashdata('error', 'Dokumen tidak ditemukan');
        return redirect()->back();
      }

      $data = [
        'title' => $this->title,        
        // 'rooms' => $this->tDocument->getDocumentDepart($this->department),
        'rooms' => $bookings 
      ];
      session()->setFlashdata('message', 'Berhasil dokumen telah ditemukan');
      return view('pages/booking/document/management_dokumen/index', $data);
    } catch (\Exception $e) {
      session()->setFlashdata('error', $e->getMessage());
      return redirect()->back();
    }
  }

  public function view($fileName)
  {
    $filePath = ROOTPATH . 'public/files/' . $fileName;

    if (file_exists($filePath)) {
      $mime = mime_content_type($filePath);

      header('Content-Type: ' . $mime);
      header('Content-Disposition: inline; filename="' . $fileName . '"');
      header('Content-Transfer-Encoding: binary');
      header('Content-Length: ' . filesize($filePath));
      header('Accept-Ranges: bytes');

      readfile($filePath);
      exit();
    } else {
      throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }
  }
}
