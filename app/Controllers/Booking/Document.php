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
    $this->title = "Document";
    $this->department = session()->get('user_department');
    ;
  }

  public function index()
  {
    $data = [
      'title' => $this->title,
      'rooms' => $this->tDocument->getDocumentInfo($this->department),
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

    $start_date = date("Y-m-d H:i:s", strtotime(str_replace('/', '-', $this->request->getVar('start_date'))));
    $end_date = date("Y-m-d H:i:s", strtotime(str_replace('/', '-', $this->request->getVar('end_date'))));

    if ($start_date >= $end_date) {
      session()->setFlashdata('error', 'Tanggal akhir harus lebih besar dari tanggal mulai');
      return redirect()->back();
    }

    // if ($start_date <= date('Y-m-d H:i:s')) {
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
        "tpd_end_date" => $end_date,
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
      if ($this->isRoomAvailable($room['td_id'], $start_date, $end_date)) {
        // Car is available, proceed with the booking

      } else {
        $db->transRollback(); // rollback data
        session()->setFlashdata('error', 'Dokumen sedang dipakai');
        return redirect()->back();
      }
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

  public function update($id)
  {
    helper(['form', 'url']);

    $validation = $this->validate([
      'name' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Nama dokumen harus diisi.'
        ]
      ],
      'desc' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Deskripsi dokumen harus diisi.'
        ]
      ],
      'category' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Category dokumen harus diisi.'
        ]
      ],
      'ref' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'No Referensi dokumen harus diisi.'
        ]
      ],
      'file' => [
        'rules' => 'uploaded[file]|max_size[file,10240]|mime_in[file,application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,text/csv,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation]',
        'errors' => [
          'uploaded' => 'File dokumen harus diupload.',
          'max_size' => 'Ukuran file tidak boleh lebih dari 10MB.',
          'mime_in' => 'Tipe file harus PDF, Excel, Word, CSV, PowerPoint.'
        ]
      ],
    ]);

    if (!$validation) {
      $data = [
        'title' => $this->title,
        'validation' => $this->validator,
      ];
      session()->setFlashdata('error', 'Gagal melakukan update dokumen.');
      return view('pages/master/document/edit', $data);
    }

    try {
      // Get existing document data
      $existingDocument = $this->tDocument->find($id);
      if (!$existingDocument) {
        throw new \Exception('Dokumen tidak ditemukan.');
      }

      // Delete old file
      $oldFileName = $existingDocument['td_file_name_1'];
      unlink(ROOTPATH . 'public/files/' . $oldFileName);

      // Upload new file
      $file = $this->request->getFile('file');
      $department = session()->get('user_department');
      $newName = $file->getName();
      $file->move(ROOTPATH . 'public/files', $newName);
      $fileType = $this->convertFileType($file->getClientMimeType());

      // Update document data
      $data = [
        "td_name" => $this->request->getVar('name'),
        "td_size" => $file->getSize(),
        "td_type" => $fileType,
        "td_file_name_1" => $newName,
        "td_description" => $this->request->getVar('desc'),
        "td_category" => $this->request->getVar('category'),
        "td_referensi" => $this->request->getVar('ref'),
        "td_user_id" => $this->userID,
        "td_divisi" => $department,
      ];
      $document = $this->tDocument->update($id, $data);
      if (!$document) {
        throw new \Exception('Gagal mengupdate dokumen.');
      }
      session()->setFlashdata('message', 'Berhasil mengupdate dokumen.');
      return redirect()->to(base_url('document/management-dokumen'));
    } catch (\Exception $e) {
      log_message('error', $e->getMessage());
      session()->setFlashdata('error', 'Gagal mengupdate dokumen.');
      return redirect()->back();
    }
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
    ];
    return view('pages/booking/document/detail', $data);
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
        $start_date = date("Y-m-d H:i:s", strtotime(str_replace('/', '-', $this->request->getVar('start_date'))));
        $end_date = date("Y-m-d H:i:s", strtotime(str_replace('/', '-', $this->request->getVar('end_date'))));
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
        $end_date = date("Y-m-d H:i:s");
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
        $data = [          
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
      $actual_start = date("Y-m-d H:i:s", strtotime(str_replace('/', '-', $this->request->getVar('actual_start'))));
      $message = ($action == 'A') ? 'Approve' : 'Reject';
      $tpd_end_date = date("Y-m-d H:i:s", strtotime($peminjam_room['tpd_end_date']));
      $data = [
        "tpd_actual_start" => $actual_start,
        "tpd_actual_end" => $tpd_end_date,
        "tpd_progress" => ($actual_start <= $tpd_end_date) ? 1 : 2,
        "tpd_status" => ($actual_start <= $tpd_end_date) ? 'Dipakai' : 'Selesai',
        "tpd_is_active" => ($actual_start <= $tpd_end_date) ? 1 : 0,
      ];
      if ($actual_start <= $tpd_end_date) {
        $data_room = [
          'td_is_booked' => 1,
        ];
        $this->tDocument->update($peminjam_room['tpd_id'], $data_room);
      } else {
        $data = [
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
      $actual_end = date("Y-m-d H:i:s", strtotime(str_replace('/', '-', $this->request->getVar('actual_end'))));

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

  public function managementDokumen()
  {
    $data = [
      'title' => $this->title,
      'peminjams' => $this->tPeminjamDocument->getLaporanPeminjamRoom($this->userID, $this->department),
      'rooms' => $this->tDocument->getDocumentDepart($this->department),
    ];
    return view('pages/booking/document/management_dokumen/index', $data);
  }

  public function laporanPeminjaman()
  {
    $data = [
      'title' => $this->title,
      'peminjams' => $this->tPeminjamDocument->getLaporanPeminjamRoom($this->userID, $this->department),
      'rooms' => $this->tDocument->findAll(),
    ];
    return view('pages/booking/document/laporan_peminjaman/index', $data);
  }

  public function riwayatFind()
  {
    try {
      $startDate = $this->request->getVar('start_date');
      $endDate = $this->request->getVar('end_date');
      $category = $this->request->getVar('category');
      $divisi = $this->request->getVar('divisi');
      $referensi = $this->request->getVar('referensi');

      $convStart = date("Y-m-d", strtotime(str_replace('/', '-', $startDate)));
      $convEnd = date("Y-m-d 23:59:59", strtotime(str_replace('/', '-', $endDate)));

      if ($convStart >= $convEnd) {
        session()->setFlashdata('error', 'Tanggal akhir harus lebih besar dari tanggal mulai');
        return redirect()->back();
      }

      $bookings = $this->tPeminjamDocument->riwayatRuangan($convStart, $convEnd, $category, $divisi, $referensi, $this->userID, $this->department);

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

  public function docFind()
  {
    try {
      $startDate = $this->request->getVar('start_date');
      $endDate = $this->request->getVar('end_date');    
      $referensi = $this->request->getVar('ref');
      $category = $this->request->getVar('category');

      $convStart = date("Y-m-d", strtotime(str_replace('/', '-', $startDate)));
      $convEnd = date("Y-m-d 23:59:59", strtotime(str_replace('/', '-', $endDate)));

      $bookings = $this->tPeminjamDocument->riwayatDokumen($convStart, $convEnd, $referensi, $category, $this->userID, $this->department);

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
      return view('pages/booking/document/management_dokumen/index', $data);
    } catch (\Exception $e) {
      session()->setFlashdata('error', $e->getMessage());
      return redirect()->back();
    }
  }

  private function isRoomAvailable($roomID, $newStartDate, $newEndDate)
  {
    // Query your database to get existing bookings for the specified car
    $existingBookings = $this->tPeminjamDocument->getBookingsForRoom($roomID);

    foreach ($existingBookings as $booking) {
      $startDatetime = strtotime($booking['tpd_start_date']);
      $endDatetime = strtotime($booking['tpd_end_date']);

      // Check for overlap
      if ((strtotime($newStartDate) < $endDatetime) && (strtotime($newEndDate) > $startDatetime)) {
        return false; // Overlap found, car not available
      }
    }

    return true; // No overlap found, car is available
  }

  private function updateIsRoomAvailable($roomID, $tprID, $newStartDate, $newEndDate)
  {
    // Query your database to get existing bookings for the specified car
    $existingBookings = $this->tPeminjamDocument->getUpdateBookingForRoom($roomID, $tprID);

    foreach ($existingBookings as $booking) {
      $startDatetime = strtotime($booking['tpd_start_date']);
      $endDatetime = strtotime($booking['tpd_end_date']);

      // Check for overlap
      if ((strtotime($newStartDate) < $endDatetime) && (strtotime($newEndDate) > $startDatetime)) {
        return false; // Overlap found, car not available
      }
    }

    return true; // No overlap found, car is available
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
