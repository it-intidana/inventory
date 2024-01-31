<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\TMeetingRoomModel;

class MeetingRoom extends BaseController
{
    protected $tMeetingRoom;
    protected $tPeminjamMobil;
    protected $tLogPeminjamMobil;
    protected $userID;
    protected $title;
    protected $route;

    public function __construct()
    {
        $this->tMeetingRoom = new TMeetingRoomModel();
        $this->userID = session()->get('user_id');
        $this->title = "Ruangan Meeting";
        $this->route = "room";
    }

    public function index()
    {
        $data = [
            'title' => $this->title,
            'rooms' => $this->tMeetingRoom->findAll()
        ];
        return view('pages/master/meeting_room/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => $this->title,
        ];
        return view('pages/master/meeting_room/create', $data);
    }

    public function save()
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
        if (!$validation) {
            $data = [
                'title' => $this->title,
                'validation' => $this->validator,
            ];
            session()->setFlashdata('error', 'Gagal melakukan penambahan ruangan');
            return view('pages/master/meeting_room/create', $data);
        }
        try {
            $data = [
                "tmr_nama" => $this->request->getVar('nama'),
                "tmr_lantai" => $this->request->getVar('lantai'),
                "tmr_seat" => $this->request->getVar('seat'),
                'tmr_fasilitas' => $this->request->getVar('fasilitas'),
                'tmr_is_booked' => 0,
            ];

            $room =  $this->tMeetingRoom->insert($data);

            if (!$room) {
                throw new \Exception('Failed to add new meeting room.');
            }

            session()->setFlashdata('message', 'Berhasil melakukan penambahan ruangan');
            return redirect()->to(base_url('room'));
        } catch (\Exception $e) {
            log_message('error', $e->getMessage()); // Log the error
            session()->setFlashdata('error', 'Gagal menambahkan ruangan');
            return redirect()->back();
        }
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
}
