<?php

namespace App\Controllers\Booking;

use App\Controllers\BaseController;
use App\Models\PCommonModel;
use App\Models\TLogPeminjamRoomModel;
use App\Models\TMeetingRoomModel;
use App\Models\TPeminjamRoomModel;
use App\Models\TUserModel;

class MeetingRoom extends BaseController
{
  protected $tMeetingRoom;
  protected $tPeminjamRoom;
  protected $tLogPeminjamRoom;
  protected $pCommon;
  protected $userID;
  protected $title;
  protected $route;
  protected $department;
  protected $tUser;

  public function __construct()
  {
    $this->tMeetingRoom = new TMeetingRoomModel();
    $this->tPeminjamRoom = new TPeminjamRoomModel();
    $this->tLogPeminjamRoom = new TLogPeminjamRoomModel();
    $this->pCommon = new PCommonModel();
    $this->tUser = new TUserModel();
    $this->userID = session()->get('user_id');
    $this->title = "Ruangan Meeting";
    $this->route = "room/meeting";
    $this->department = session()->get('user_department');
  }

  public function index()
  {
    $data = [
      'title' => $this->title,
      'rooms' => $this->tMeetingRoom->findAll(),
      'used' => $this->tPeminjamRoom->getCurrentDipakai(),
    ];
    return view('pages/booking/meeting_room/index', $data);
  }

  public function request($id)
  {
    $data = [
      'title' => $this->title,
      'room' => $this->tMeetingRoom->find($id),
      'divisi' => $this->pCommon->getAllDepartment(),
      'peminjams' => $this->tPeminjamRoom->peminjamByRoom($id),
    ];
    return view('pages/booking/meeting_room/request', $data);
  }

  public function storeRequest($id)
  {
    helper(['form', 'url']);

    $validation = $this->validate([
      'start_date' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Dari Tanggal harus diisi.'
        ]
      ],
      'end_date' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Sampai Tanggal harus diisi.'
        ]
      ],
      'nama' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Nama peminjam harus diisi.'
        ]
      ],
      'posisi' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Posisi harus diisi.'
        ]
      ],
      'keperluan' => [
        'rules'  => 'required',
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

    $room = $this->tMeetingRoom->find($id); // init 

    if (!$room) {
      session()->setFlashdata('error', 'Room meeting tidak dapat ditemukan');
      return redirect()->back();
    }

    if (!$validation) {
      $data = [
        'title' => $this->title,
        'validation' => $this->validator,
        'room' => $room,
        'peminjams' => $this->tPeminjamRoom->peminjamByRoom($id),
      ];
      session()->setFlashdata('error', 'Gagal melakukan peminjaman ruangan');
      return view('pages/booking/meeting_room/request', $data);
    }

    try {
      $db = \Config\Database::connect();
      $db->transBegin();

      // Check car availability
      if ($this->isRoomAvailable($room['tmr_id'], $start_date, $end_date)) {
        // Car is available, proceed with the booking
        $data = [
          "tmr_id" => $room['tmr_id'],
          "tpr_start_date" => $start_date,
          "tpr_end_date" => $end_date,
          'tpr_nama' => $this->request->getVar('nama'),
          'tpr_divisi' => $this->request->getVar('divisi'),
          "tpr_posisi" => $this->request->getVar('posisi'),
          "tpr_keperluan" => $this->request->getVar('keperluan'),
          "tpr_progress" => 0,
          "tpr_user_id" =>  $this->userID,
          'tpr_status' => 'Menunggu',
          'tpr_is_active' => 1,
        ];

        $tpr_id = $this->tPeminjamRoom->insert($data);

        if (!$tpr_id) {
          throw new \Exception('Failed to insert peminjam room.');
        }

        $log = [
          'tpr_id' => $tpr_id,
          'tlpr_useride' => session()->get('user_name'),
          'tlpr_keterangan' => 'Request Pemakaian Ruangan'
        ];

        $logIns = $this->tLogPeminjamRoom->insert($log);

        if (!$logIns) {
          throw new \Exception('Failed to insert Log peminjam room.');
        }

        $db->transCommit(); // Commit transaction
        session()->setFlashdata('message', 'Berhasil melakukan request booking mobil');
        return redirect()->to(base_url('room/list'));
      } else {
        $db->transRollback(); // rollback data
        session()->setFlashdata('error', 'Ruangan tidak tersedia untuk rentang waktu yang dipilih.');
        return redirect()->back();
      }
    } catch (\Exception $e) {
      $db->transRollback(); // rollback data
      log_message('error', $e->getMessage()); // Log the error
      session()->setFlashdata('error', 'Gagal menambahkan mobil');
      return redirect()->back();
    }
  }

  public function listPeminjaman()
  {
    $data = [
      'title' => $this->title,
      'peminjams' => $this->tPeminjamRoom->getAllPeminjamRoom($this->userID, $this->department),
    ];

    return view('pages/booking/meeting_room/list_peminjam', $data);
  }

  public function edit($id)
  {
    $data = [
      'title' => $this->title,
      'room' => $this->tMeetingRoom->find($id),
      'validation' => $this->validator,
    ];
    return view('pages/master/meeting_room/edit', $data);
  }

  public function update($id)
  {
    helper(['form', 'url']);

    $validation = $this->validate([
      'nama' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Nama ruangan harus diisi.'
        ]
      ],
      'lantai' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Lantai harus diisi.'
        ]
      ],
      'seat' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Jumlah Seat harus diisi.'
        ]
      ],
      'fasilitas' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Fasilitas harus diisi.'
        ]
      ],
    ]);

    $room = $this->tMeetingRoom->find($id);

    if (!$room) {
      session()->setFlashdata('error', 'Ruangan meeting tidak di temukan');
      return redirect()->back();
    }

    if (!$validation) {
      $data = [
        'title' => $this->title,
        'validation' => $this->validator,
        'room' => $this->tMeetingRoom->find($id),
      ];
      session()->setFlashdata('error', 'Gagal melakukan update ruangan');
      return view('pages/master/meeting_room/edit', $data);
    }

    try {
      $data = [
        "tmr_nama" => $this->request->getVar('nama'),
        "tmr_lantai" => $this->request->getVar('lantai'),
        "tmr_seat" => $this->request->getVar('seat'),
        'tmr_fasilitas' => $this->request->getVar('fasilitas'),
      ];

      $room = $this->tMeetingRoom->update($id, $data);

      if (!$room) {
        throw new \Exception('Failed to update data meeting room.');
      }

      session()->setFlashdata('message', 'Berhasil melakukan penambahan ruangan');
      return redirect()->to(base_url('room'));
    } catch (\Exception $e) {
      log_message('error', $e->getMessage()); // Log the error
      session()->setFlashdata('error', 'Gagal menambahkan ruangan');
      return redirect()->back();
    }
  }

  public function detail($id)
  {
    $peminjam =  $this->tPeminjamRoom->findPeminjamRoom($id);
    $data = [
      'title' => $this->title,
      'peminjam' => $peminjam,
      'divisi' => $this->pCommon->getAllDepartment(),
      'room' => $this->tMeetingRoom->find($peminjam['tmr_id']),
      'histories' => $this->tLogPeminjamRoom->getAllLog($id),
    ];
    return view('pages/booking/meeting_room/detail', $data);
  }


  // approve($id){
  //   try {
  //     $tprUpdate = [ //ini di update
  //       tpr_progress => 1,
  //       tpr_statsus => 'Disetujui'
  //     ]

  //     $tprLog = [ //ini di insert
  //       'tpr_id' => $id,
  //       'tpr' => user_name login
  //       'keterangan' => Approve peminjman Ruangan meeting

  //     ]
  //   } catch (\Throwable $th) {
  //     //throw $th;
  //   }
  // }

  // reject($id){
  //   try {
  //     $tprUpdate = [ //ini di update
  //       tpr_progress => 1,
  //       tpr_statsus => 'Reject'
  //     ]

  //     $tprLog = [ //ini di insert
  //       'tpr_id' => $id,
  //       'tpr' => user_name login
  //       'keterangan' => Reject peminjman Ruangan meeting

  //     ]
  //   } catch (\Throwable $th) {
  //     //throw $th;
  //   }
  // }

  public function updateRequest($id)
  {
    helper(['form', 'url']);

    $validation = $this->validate([
      'start_date' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Dari Tanggal harus diisi.'
        ]
      ],
      'end_date' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Sampai Tanggal harus diisi.'
        ]
      ],
      'nama_peminjam' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Nama peminjam harus diisi.'
        ]
      ],
      'posisi' => [
        'rules'  => 'required',
        'errors' => [
          'required' => 'Posisi harus diisi.'
        ]
      ],
    ]);

    $peminjam = $this->tPeminjamRoom->findPeminjamRoom($id);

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
        'room' => $this->tMeetingRoom->find($peminjam['tmr_id']),
        'histories' => $this->tLogPeminjamRoom->getAllLog($id),
      ];
      session()->setFlashdata('error', 'Gagal melakukan pembaruan request');
      return view('pages/booking/meeting_room/detail', $data);
    }

    try {
      $db = \Config\Database::connect();
      $db->transBegin();
      $action = $this->request->getVar('action');

      if ($action == 'A') {
        $start_date = date("Y-m-d H:i:s", strtotime(str_replace('/', '-', $this->request->getVar('start_date'))));
        $end_date = date("Y-m-d H:i:s", strtotime(str_replace('/', '-', $this->request->getVar('end_date'))));

        if ($this->updateIsRoomAvailable($peminjam['tmr_id'], $peminjam['tpr_id'], $start_date, $end_date)) {
          // Car is available, proceed with the booking
          $data = [
            "tpr_start_date" => $start_date,
            "tpr_end_date" => $end_date,
            'tpr_nama' => $this->request->getVar('nama_peminjam'),
            "tpr_posisi" => $this->request->getVar('posisi'),
            "tpr_keperluan" => $this->request->getVar('keperluan'),
            "tpr_divisi" =>  $this->request->getVar('divisi'),
          ];

          $this->tPeminjamRoom->update($id, $data);

          $log = [
            'tpr_id' => $id,
            'tlpr_useride' => session()->get('user_name'),
            'tlpr_keterangan' => 'Update Pemakaian Ruangan'
          ];

          $this->tLogPeminjamRoom->insert($log);

          $db->transCommit(); // Commit transaction
          session()->setFlashdata('message', 'Berhasil melakukan perubahan booking ruangan');
          return redirect()->to(base_url('room/list'));
        } else {
          $db->transRollback(); // rollback data
          session()->setFlashdata('error', 'Ruangan tidak tersedia untuk rentang waktu yang dipilih.');
          return redirect()->back();
        }
      } else if ($action == 'B') {
        $data = [
          "tpr_is_active" => 0,
          "tpr_progress" => 0,
          'tpr_status' => 'Dibatalkan'
        ];

        $this->tPeminjamRoom->update($id, $data);

        $log = [
          'tpr_id' => $id,
          'tlpr_useride' => session()->get('user_name'),
          'tlpr_keterangan' => 'Batal Pemakaian Ruangan'
        ];

        $dataRoom = [
          'tmr_is_booked' => 0,
        ];

        $this->tMeetingRoom->update($peminjam['tmr_id'], $dataRoom);

        $this->tLogPeminjamRoom->insert($log);

        $db->transCommit(); // Commit transaction
        session()->setFlashdata('message', 'Berhasil melakukan perubahan booking ruangan');
        return redirect()->to(base_url('room/list'));
      } else if ($action == 'C') {
        $actual_end = date("Y-m-d H:i:s");
        $data = [
          "tpr_is_active" => 0,
          "tpr_progress" => 2,
          'tpr_status' => 'Selesai',
          "tpr_actual_end" => $actual_end,
        ];

        $this->tPeminjamRoom->update($id, $data);

        $log = [
          'tpr_id' => $id,
          'tlpr_useride' => session()->get('user_name'),
          'tlpr_keterangan' => 'Selesai Pemakaian Ruangan Secara Manual'
        ];

        $this->tLogPeminjamRoom->insert($log);

        $dataRoom = [
          'tmr_is_booked' => 0,
        ];

        $this->tMeetingRoom->update($peminjam['tmr_id'], $dataRoom);

        $db->transCommit(); // Commit transaction
        session()->setFlashdata('message', 'Berhasil melakukan perubahan booking ruangan');
        return redirect()->to(base_url('room/list'));
      } else if ($action == 'C') {
        $actual_end = date("Y-m-d H:i:s");
        $data = [
          "tpr_is_active" => 0,
          "tpr_progress" => 2,
          'tpr_status' => 'Selesai',
          "tpr_actual_end" => $actual_end,
        ];

        $this->tPeminjamRoom->update($id, $data);

        $log = [
          'tpr_id' => $id,
          'tlpr_useride' => session()->get('user_name'),
          'tlpr_keterangan' => 'Selesai Pemakaian Ruangan Secara Manual'
        ];

        $this->tLogPeminjamRoom->insert($log);

        $dataRoom = [
          'tmr_is_booked' => 0,
        ];

        $this->tMeetingRoom->update($peminjam['tmr_id'], $dataRoom);

        $db->transCommit(); // Commit transaction
        session()->setFlashdata('message', 'Berhasil melakukan perubahan booking ruangan');
        return redirect()->to(base_url('room/list'));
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

    if (!in_array($user['tu_department_id'], ['0000', '0029', '0030'])) {
      throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }
    $data = [
      'title' => $this->title,
      'peminjams' => $this->tPeminjamRoom->list_process(0),  //get data progress 1 dan is_active 1 ke t_peminjam
    ];
    return view('pages/booking/meeting_room/approval/index', $data);
  }

  public function formApproval($id)
  {
    $user = $this->tUser->find($this->userID);

    if (!in_array($user['tu_department_id'], ['0000', '0029', '0030'])) {
      throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }
    $data = [
      'title' => $this->title,
      'divisi' => $this->pCommon->getAllDepartment(),
      'histories' => $this->tLogPeminjamRoom->getAllLog($id),
      'peminjam' => $this->tPeminjamRoom->findPeminjamRoom($id),
    ];
    return view('pages/booking/meeting_room/approval/create', $data);
  }

  public function approvalBooking($id)
  {
    helper(['form', 'url']);
    $action = $this->request->getVar('action');


    $peminjam_room = $this->tPeminjamRoom->findPeminjamRoom($id);
    if (!$peminjam_room) {
      session()->setFlashdata('error', 'Peminjam ruangan meeting tidak ditemukan');
      return redirect()->back();
    }

    if ($action == 'A') {
      $validation = $this->validate([
        'actual_start' => [
          'rules'  => 'required',
          'errors' => [
            'required' => 'Dari Tanggal harus diisi.'
          ]
        ],
        "keperluan" => [
          "rules" => 'required',
          "errors" => [
            "required" => "Keperluan harus diisi."
          ]
        ]
      ]);


      if (!$validation) {
        $data = [
          'title' => $this->title,
          'validation' => $this->validator,
          'histories' => $this->tLogPeminjamRoom->getAllLog($id),
          'divisi' => $this->pCommon->getAllDepartment(),
          'peminjam' => $this->tPeminjamRoom->findPeminjamRoom($id),
        ];
        session()->setFlashdata('error', 'Gagal melakukan approval peminjaman ruangan meeting');
        return view('pages/booking/meeting_room/approval/create', $data);
      }
    }

    try {
      $db = \Config\Database::connect();
      $db->transBegin();
      $actual_start = date("Y-m-d H:i:s", strtotime(str_replace('/', '-', $this->request->getVar('actual_start'))));
      $message = ($action == 'A') ? 'Approve' : 'Reject';
      if ($action == 'A') {
        $data = [
          "tpr_actual_start" => $actual_start,
          "tpr_progress" => 1, // tpr progress 2
          "tpr_status" => 'Dipakai',
        ];

        $data_room = [
          'tmr_is_booked' => 1,
        ];

        $this->tMeetingRoom->update($peminjam_room['tmr_id'], $data_room);

        $this->tPeminjamRoom->update($id, $data);

        $log = [
          'tpr_id' => $id,
          'tlpr_useride' => session()->get('user_name'),
          'tlpr_keterangan' => $this->request->getVar('keperluan')
        ];

        $this->tLogPeminjamRoom->insert($log);
      } else { // reject tidak pakai
        $data = [
          "tpr_progress" => 1,
          "tpr_status" => 'Reject',
          "tpr_is_active" => 0,
        ];
        $this->tPeminjamRoom->update($id, $data);

        $log = [
          'tpr_id' => $id,
          'tlpr_useride' => session()->get('user_name'),
          'tlpr_keterangan' => $this->request->getVar('keperluan')
        ];

        $this->tLogPeminjamRoom->insert($log);
      }

      $db->transCommit(); // Commit transaction
      session()->setFlashdata('message', 'Berhasil melakukan ' . $message . ' peminjaman ruangan meeting');
      return redirect()->to(base_url('room/approval'));
    } catch (\Exception $e) {
      $db->transRollback(); // rollback data
      log_message('error', $e->getMessage()); // Log the error
      session()->setFlashdata('error', 'Gagal melakukan approve peminjaman ruangan meeting');
      return redirect()->back();
    }
  }

  public function konfirmasiSelesaiRoom()
  {
    $data = [
      'title' => $this->title,
      'peminjams' => $this->tPeminjamRoom->list_process(1),
    ];

    return view('pages/booking/meeting_room/konfirmasi_selesai/index', $data);
  }

  public function formKonfirmasiSelesai($id)
  {
    $data = [
      'title' => $this->title,
      'histories' => $this->tLogPeminjamRoom->getAllLog($id),
      'divisi' => $this->pCommon->getAllDepartment(),
      'peminjam' => $this->tPeminjamRoom->findPeminjamRoom($id),
    ];
    return view('pages/booking/meeting_room/konfirmasi_selesai/create', $data);
  }

  public function approvalSelesai($id)
  {
    helper(['form', 'url']);
    $action = $this->request->getVar('action');


    $peminjam_room = $this->tPeminjamRoom->findPeminjamRoom($id);
    if (!$peminjam_room) {
      session()->setFlashdata('error', 'Peminjam ruangan meeting tidak ditemukan');
      return redirect()->back();
    }

    if ($action == 'A') {
      $validation = $this->validate([
        'actual_end' => [
          'rules'  => 'required',
          'errors' => [
            'required' => 'Selesai Pemakaian harus diisi.'
          ]
        ],
        "keperluan" => [
          "rules" => 'required',
          "errors" => [
            "required" => "Keperluan harus diisi."
          ]
        ]
      ]);


      if (!$validation) {
        $data = [
          'title' => $this->title,
          'validation' => $this->validator,
          'histories' => $this->tLogPeminjamRoom->getAllLog($id),
          'divisi' => $this->pCommon->getAllDepartment(),
          'peminjam' => $this->tPeminjamRoom->findPeminjamRoom($id),
        ];
        session()->setFlashdata('error', 'Gagal melakukan approval selesai ruangan meeting');
        return view('pages/booking/meeting_room/konfirmasi_selesai/create', $data);
      }
    }

    try {
      $db = \Config\Database::connect();
      $db->transBegin();
      $actual_end = date("Y-m-d H:i:s", strtotime(str_replace('/', '-', $this->request->getVar('actual_end'))));

      $data = [
        "tpr_actual_end" => $actual_end,
        "tpr_progress" => 2, // ubah ke 3 tanda selesai pakai ruangan
        "tpr_status" => 'Selesai',
        "tpr_is_active" => 0,
      ];

      $data_room = [
        'tmr_is_booked' => 0,
      ];

      $this->tPeminjamRoom->update($id, $data);
      $this->tMeetingRoom->update($peminjam_room['tmr_id'], $data_room);

      $log = [
        'tpr_id' => $id,
        'tlpr_useride' => session()->get('user_name'),
        'tlpr_keterangan' => $this->request->getVar('keperluan')
      ];

      $this->tLogPeminjamRoom->insert($log);

      $db->transCommit(); // Commit transaction
      session()->setFlashdata('message', 'Berhasil melakukan approval selesai pemakaian ruangan meeting');
      return redirect()->to(base_url('room/konfirmasi-selesai'));
    } catch (\Exception $e) {
      $db->transRollback(); // rollback data
      log_message('error', $e->getMessage()); // Log the error
      session()->setFlashdata('error', 'Gagal melakukan approval selesai pemakaian ruangan meeting');
      return redirect()->back();
    }
  }

  public function laporanPeminjaman()
  {
    $data = [
      'title' => $this->title,
      'peminjams' => $this->tPeminjamRoom->getLaporanPeminjamRoom($this->userID, $this->department),
      'rooms' => $this->tMeetingRoom->findAll(),
    ];
    return view('pages/booking/meeting_room/laporan_peminjaman/index', $data);
  }

  public function riwayatFind()
  {
    try {
      $startDate = $this->request->getVar('start_date');
      $endDate = $this->request->getVar('end_date');
      $status = $this->request->getVar('status');
      $ruangan = $this->request->getVar('ruangan');

      $convStart = date("Y-m-d", strtotime(str_replace('/', '-', $startDate)));
      $convEnd = date("Y-m-d 23:59:59", strtotime(str_replace('/', '-', $endDate)));

      if ($convStart >= $convEnd) {
        session()->setFlashdata('error', 'Tanggal akhir harus lebih besar dari tanggal mulai');
        return redirect()->back();
      }

      $bookings = $this->tPeminjamRoom->riwayatRuangan($convStart, $convEnd, $status, $ruangan, $this->userID, $this->department);

      if (!$bookings) {
        session()->setFlashdata('error', 'Laporan tidak ditemukan');
        return redirect()->back();
      }

      $data = [
        'title' => $this->title,
        'rooms' => $this->tMeetingRoom->findAll(),
        'peminjams' => $bookings,
      ];
      return view('pages/booking/meeting_room/laporan_peminjaman/index', $data);
    } catch (\Exception $e) {
      session()->setFlashdata('error', $e->getMessage());
      return redirect()->back();
    }
  }

  private function isRoomAvailable($roomID, $newStartDate, $newEndDate)
  {
    // Query your database to get existing bookings for the specified car
    $existingBookings = $this->tPeminjamRoom->getBookingsForRoom($roomID);

    foreach ($existingBookings as $booking) {
      $startDatetime = strtotime($booking['tpr_start_date']);
      $endDatetime = strtotime($booking['tpr_end_date']);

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
    $existingBookings = $this->tPeminjamRoom->getUpdateBookingForRoom($roomID, $tprID);

    foreach ($existingBookings as $booking) {
      $startDatetime = strtotime($booking['tpr_start_date']);
      $endDatetime = strtotime($booking['tpr_end_date']);

      // Check for overlap
      if ((strtotime($newStartDate) < $endDatetime) && (strtotime($newEndDate) > $startDatetime)) {
        return false; // Overlap found, car not available
      }
    }

    return true; // No overlap found, car is available
  }
}
