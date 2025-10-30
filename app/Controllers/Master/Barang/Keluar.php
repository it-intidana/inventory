<?php

namespace App\Controllers\Master\Barang;

use App\Controllers\BaseController;
use App\Models\PCommonModel;
use App\Models\TBarangInventaris;
use App\Models\TBarangKeluar;
use App\Models\mBarang;
use App\Models\TBarangMasuk;
use App\Models\TLogBarangKeluar;
use App\Models\HInventaris;
use App\Models\TUserModel;

class Keluar extends BaseController
{
    protected $title;
    protected $route;
    protected $userName;
    protected $userID;
    protected $tUser;
    protected $pCommon;
    protected $mBarang;
    protected $tBarangMasuk;
    protected $tBarangKeluar;
    protected $tLogBarangKeluar;
    protected $tBarangInv;
    protected $hInventaris;

    public function __construct()
    {
        $this->pCommon = new PCommonModel();
        $this->mBarang = new Mbarang();
        $this->tBarangMasuk = new TBarangMasuk();
        $this->tBarangKeluar = new TBarangKeluar();
        $this->tLogBarangKeluar = new TLogBarangKeluar();
        $this->tBarangInv = new TBarangInventaris();
        $this->hInventaris = new HInventaris();
        $this->userID = session()->get('user_id');
        $this->userName = session()->get('user_name');
        $this->title = "Barang Keluar";
        $this->route = "barang";
        $this->tUser = new TUserModel();
        $this->userID = session('user_id');
    }

    public function index()
    {
        $data = [
            'title' => $this->title,
            'barang' => $this->tBarangKeluar->list_process(),
        ];
        return view('pages/master/barang/keluar/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => $this->title,
            'category' => $this->mBarang->getAllBarangStok(),
            'user' => $this->tUser->getAllUser(),
        ];
        return view('pages/master/barang/keluar/create', $data);
    }

    public function save()
    {
        helper(['form', 'url']);
        $validation = $this->validate([
            'nama' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Pemilihan barang harus diisi.'
                ]
            ],
            'date' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Tanggal keluar barang harus diisi.'
                ]
            ],
            'jumlah' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Jumlah barang keluar harus diisi.'
                ]
            ],
            'desc' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Keperluan barang harus diisi.'
                ]
            ],
        ]);
        if (!$validation) {

            $data = [
                'title' => $this->title,
                'category' => $this->mBarang->getAllBarangStok(),
                'user' => $this->tUser->getAllUser(),
                'validation' => $this->validator,
            ];
            session()->setFlashdata('error', 'Gagal melakukan pengeluaran barang. Mohon mengisi form dengan penuh');
            return view('pages/master/barang/keluar/create', $data);
        }
        try {
            $tb_id = $this->request->getVar('nama');
            $jumlah_keluar = $this->request->getVar('jumlah');
            $barang = $this->mBarang->find($tb_id);
            $pengguna = $this->request->getVar('pengguna');
            $penggunaJSON = json_encode([$pengguna]);
            $stok_sisa = $barang['tb_stok'] - $jumlah_keluar;

            if (!$barang) {
                throw new \Exception('Barang tidak ditemukan.');
            }
            if ($jumlah_keluar > $barang['tb_stok']) {
                session()->setFlashdata('error', 'Maaf stok barang tidak tercukupi.');
                return redirect()->to(base_url('barang/keluar/create'));
            }
            if ($stok_sisa < $barang['tb_minstok']) {
                session()->setFlashdata('error', 'Maaf barang ini sudah mencapai stok minimum.');
                return redirect()->to(base_url('barang/keluar/create'));
            }

            $is_inventaris = $this->tBarangInv->where('tbi_tb_id', $tb_id)->countAllResults() > 0;

            if ($is_inventaris) {
                $dataDocument = [
                    "tb_id" => $tb_id,
                    "tbk_keperluan" => $this->request->getVar('desc'),
                    "tbk_date" => $this->request->getVar('date'),
                    "tbk_selesai" => $this->request->getVar('dateselesai') ? $this->request->getVar('dateselesai') : null,
                    "tbk_jumlahkeluar" => $jumlah_keluar,
                    "tbk_useride" => $this->userID,
                    "tbk_status" => "Menunggu"
                ];
                $document = $this->tBarangKeluar->insert($dataDocument);
                if (!$document) {
                    throw new \Exception('Gagal menambahkan request barang keluar.');
                }

                $users = [];
                for ($i = 1; $i <= $jumlah_keluar; $i++) {
                    $no_inventaris = $this->request->getVar("no_inventaris_$i");
                    $user = $this->request->getVar("user_$i");
                    $users[] = $user;
                    $this->tBarangInv->where('tbi_id', $no_inventaris)
                        ->set([
                            'tbi_user_at' => $user,
                            'tbi_tbk_id' => $document,
                            'tbi_progress' => 3,
                            'tbi_status' => "Proses"
                        ])
                        ->update();
                }
                $usersJson = json_encode($users);
                $this->tBarangKeluar->update($document, ['tbk_user' => $usersJson]);
            } else {
                $dataDocument = [
                    "tb_id" => $tb_id,
                    "tbk_keperluan" => $this->request->getVar('desc'),
                    "tbk_date" => $this->request->getVar('date'),
                    "tbk_jumlahkeluar" => $jumlah_keluar,
                    "tbk_user" => $penggunaJSON,
                    "tbk_useride" => $this->userID,
                    "tbk_status" => "Menunggu"
                ];
                $document = $this->tBarangKeluar->insert($dataDocument);
                if (!$document) {
                    throw new \Exception('Gagal menambahkan request barang keluar.');
                }
            }

            $data = [
                'tbk_id' => $document,
                'tlbk_username' => $this->userName,
                'tlbk_keterangan' => 'Request Barang Keluar',
            ];
            $log = $this->tLogBarangKeluar->insert($data);
            if (!$log) {
                throw new \Exception('Gagal menambahkan log barang baru.');
            }

            session()->setFlashdata('message', 'Berhasil menambahkan request barang keluar.');
            return redirect()->to(base_url('barang/keluar'));
        } catch (\Exception $e) {
            log_message('error', $e->getMessage());
            session()->setFlashdata('error', 'Error menambahkan request barang keluar.');
            return redirect()->back();
        }
    }

    public function edit($id)
    {
        $barang = $this->tBarangKeluar->findBarangKeluar($id);
        $hasInventaris = !empty($this->tBarangInv->where('tbi_tb_id', $barang['tb_id'])->findAll());
        $tbk_users = json_decode($barang['tbk_user'], true);
        $allInventaris = $this->tBarangInv->findAll();

        $data = [
            'title' => $this->title,
            'histories' => $this->tLogBarangKeluar->getAllLog($id),
            'room' => $this->tBarangKeluar->findBarangKeluar($id),
            'barang' => $this->mBarang->find($barang['tb_id']),
            'merek' => $this->tBarangMasuk->getBarangMasuk(),
            'category' => $this->mBarang->getAllBarang(),
            'atk' => $this->mBarang->getAllBarangATK(),
            'nonatk' => $this->mBarang->getAllBarangNONATK(),
            'user' => $this->tUser->getAllUser(),
            'inventaris' => $this->tBarangInv->where('tbi_tbk_id', $id)->findAll(),
            'hasInventaris' => $hasInventaris,
            'tbk_users' => $tbk_users,
            'isATK_ART' => $barang['tb_jenis'] == "ATK - ART",
            'allInventaris' => $allInventaris,
        ];
        return view('pages/master/barang/keluar/edit', $data);
    }

    public function update($id)
    {
        helper(['form', 'url']);
        $validation = $this->validate([
            'date' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Tanggal keluar barang harus diisi.'
                ]
            ],
            'desc' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Notes barang harus diisi.'
                ]
            ],
            'jumlah' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Jumlah keluar stok barang harus diisi.'
                ]
            ],
        ]);
        if (!$validation) {
            $info = $this->tBarangKeluar->findBarangKeluar($id);
            $inventaris = $this->tBarangInv->where('tbi_tbk_id', $id)->findAll();
            $data = [
                'title' => $this->title,
                'barang' => $this->mBarang->getBarangInfoById($info['tb_id']),
                'histories' => $this->tLogBarangKeluar->getAllLog($id),
                'room' => $this->tBarangKeluar->find($id),
                'merek' => $this->tBarangMasuk->getBarangMasuk(),
                'category' => $this->mBarang->getAllBarang(),
                'user' => $this->tUser->getAllUser(),
                'inventaris' => $inventaris,
                'validation' => $this->validator,
            ];
            session()->setFlashdata('error', 'Gagal melakukan pembaruan barang.');
            return view('pages/master/barang/keluar/edit', $data);
        }
        try {
            $tbkeluar = $this->tBarangKeluar->find($id);
            $tb_id = $tbkeluar['tb_id'];
            $jumlah_keluar = $this->request->getVar('jumlah');
            $pengguna = $this->request->getVar('pengguna');
            $penggunaArray = [];
            $penggunaJSON = json_encode([$pengguna]);
            $barang = $this->mBarang->find($tb_id);
            $stok_sisa = $barang['tb_stok'] - $jumlah_keluar;
            if (!$barang) {
                throw new \Exception('Barang tidak ditemukan.');
            }

            if ($jumlah_keluar > $barang['tb_stok']) {
                session()->setFlashdata('error', 'Maaf stok barang tidak tercukupi.');
                return redirect()->back()->withInput();
            }

            if ($stok_sisa < $barang['tb_minstok']) {
                session()->setFlashdata('error', 'Maaf barang ini sudah mencapai stok minimum.');
                return redirect()->to(base_url('barang/keluar/create'));
            }
            $is_inventaris = $this->tBarangInv->where('tbi_tb_id', $tb_id)->countAllResults() > 0;

            if ($is_inventaris) {
                $dataDocument = [
                    "tbk_keperluan" => $this->request->getVar('desc'),
                    "tbk_jumlahkeluar" => $jumlah_keluar,
                    "tbk_date" => $this->request->getVar('date'),
                    "tbk_selesai" => $this->request->getVar('dateselesai') ? $this->request->getVar('dateselesai') : null,
                    "tbk_userupde" => $this->userID,
                    "tbk_updated_at" => date('Y-m-d H:i:s'),
                ];
                $document = $this->tBarangKeluar->update($id, $dataDocument);
                if (!$document) {
                    throw new \Exception('Gagal memperbarui barang keluar.');
                }

                $existingInventarisList = $this->tBarangInv->where('tbi_tbk_id', $id)->findAll();
                $existingInventarisMap = [];
                foreach ($existingInventarisList as $existingInventaris) {
                    $existingInventarisMap[$existingInventaris['tbi_id']] = $existingInventaris;
                }

                $usedInventaris = [];

                for ($i = 1; $i <= $jumlah_keluar; $i++) {
                    $no_inventaris = $this->request->getVar("noinv-$i");
                    $user = $this->request->getVar("user-$i");
                    $penggunaArray[] = $user;

                    $existingInventaris = $this->tBarangInv->where('tbi_id', $no_inventaris)->first();
                    if ($existingInventaris) {
                        $this->tBarangInv->where('tbi_id', $no_inventaris)
                            ->set([
                                'tbi_user_at' => $user,
                                'tbi_tbk_id' => $id,
                                'tbi_progress' => 3,
                                'tbi_status' => 'Proses',
                            ])
                            ->update();
                    } else {
                        $dataInventaris = [
                            'tbi_id' => $no_inventaris,
                            'tbi_user_at' => $user,
                            'tbi_tbk_id' => $id,
                            'tbi_progress' => 3,
                            'tbi_status' => 'Proses',
                        ];
                        $this->tBarangInv->insert($dataInventaris);
                    }

                    $usedInventaris[] = $no_inventaris;
                }

                foreach ($existingInventarisMap as $oldInventaris) {
                    if (!in_array($oldInventaris['tbi_id'], $usedInventaris)) {
                        $this->tBarangInv->where('tbi_id', $oldInventaris['tbi_id'])
                            ->set([
                                'tbi_tbk_id' => null,
                                'tbi_user_at' => null,
                                'tbi_progress' => 2,
                                'tbi_status' => 'Tersedia',
                            ])
                            ->update();
                    }
                }

                $penggunaJSON = json_encode($penggunaArray);
                $this->tBarangKeluar->where('tbk_id', $id)
                    ->set([
                        'tbk_user' => $penggunaJSON,
                    ])
                    ->update();
            } else {
                $dataDocument = [
                    "tbk_keperluan" => $this->request->getVar('desc'),
                    "tbk_jumlahkeluar" => $jumlah_keluar,
                    "tbk_date" => $this->request->getVar('date'),
                    "tbk_user" => $penggunaJSON,
                    "tbk_selesai" => $this->request->getVar('dateselesai') ? $this->request->getVar('dateselesai') : null,
                    "tbk_userupde" => $this->userID,
                    "tbk_updated_at" => date('Y-m-d H:i:s'),
                ];
                $document = $this->tBarangKeluar->update($id, $dataDocument);
                if (!$document) {
                    throw new \Exception('Gagal memperbarui barang keluar.');
                }
            }
            $data = [
                'tbk_id' => $id,
                'tlbk_username' => $this->userName,
                'tlbk_keterangan' => 'Mengubah data request barang keluar',
            ];
            $log = $this->tLogBarangKeluar->insert($data);
            if (!$log) {
                throw new \Exception('Gagal menambahkan log barang baru.');
            }
            session()->setFlashdata('message', 'Berhasil memperbarui request barang keluar');
            return redirect()->to(base_url('barang/keluar/edit/' . $id));
        } catch (\Exception $e) {
            log_message('error', $e->getMessage());
            session()->setFlashdata('error', 'Gagal memperbarui barang.');
            redirect()->to(base_url('barang/keluar/edit/' . $id));
        }
    }

    public function listApprove()
    {
        $data = [
            'title' => $this->title,
            'barang' => $this->tBarangKeluar->list_process(),
        ];
        return view('pages/master/barang/keluar/listSetuju', $data);
    }

    public function approval($id)
    {
        $info = $this->tBarangKeluar->findBarangKeluar($id);
        $tbkPenerima = $this->getUserNames($info['tbk_user']);
        $hasInventaris = $this->tBarangInv->where('tbi_tb_id', $info['tb_id'])->findAll();

        $data = [
            'title' => $this->title,
            'barang' => $this->mBarang->getBarangInfoById($info['tb_id']),
            'histories' => $this->tLogBarangKeluar->getAllLog($id),
            'room' => $this->tBarangKeluar->find($id),
            'tbk_penerima' => $tbkPenerima,
            'hasInventaris' => !empty($hasInventaris)
        ];
        return view('pages/master/barang/keluar/setuju', $data);
    }

    public function approve($id)
    {
        helper(['form', 'url']);
        $room = $this->tBarangKeluar->find($id);
        try {
            $this->tBarangKeluar->db->transBegin(); // init 
            $action = $this->request->getVar('action');
            $validation = $this->validate([
                'keterangan' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Keterangan harus diisi.'
                    ]
                ],
            ]);
            if (!$room) {
                session()->setFlashdata('error', 'Data barang keluar tidak ditemukan');
                return redirect()->back();
            }
            if (!$validation) {
                $info = $this->tBarangKeluar->findBarangKeluar($id);
                $tbkPenerima = $this->getUserNames($info['tbk_user']);
                $hasInventaris = $this->tBarangInv->where('tbi_tb_id', $info['tb_id'])->findAll();

                $data = [
                    'title' => $this->title,
                    'barang' => $this->mBarang->getBarangInfoById($info['tb_id']),
                    'histories' => $this->tLogBarangKeluar->getAllLog($id),
                    'room' => $info,
                    'tbk_penerima' => $tbkPenerima,
                    'hasInventaris' => !empty($hasInventaris),
                    'validation' => $this->validator,
                ];
                session()->setFlashdata('error', 'Gagal melakukan penyutujuan barang keluar');
                return view('pages/master/barang/keluar/setuju', $data);
            }
            $barangMasuk = $this->tBarangKeluar->find($id);
            $barangId = $barangMasuk['tb_id'];
            $jumlahMasuk = $barangMasuk['tbk_jumlahkeluar'];
            $barangInfo = $this->mBarang->find($barangId);

            $stokSaatIni = $barangInfo['tb_stok'];
            $tbDipinjamSaatIni = $barangInfo['tb_dipinjam'];
            $stokBaru = $stokSaatIni - $jumlahMasuk;
            $tbDipinjamBaru = $tbDipinjamSaatIni + $jumlahMasuk;
            $is_inventaris = $this->tBarangInv->where('tbi_tb_id', $barangId)->countAllResults() > 0;
            if ($action == 'A') {
                if ($is_inventaris) {
                    $barang = [
                        'tb_stok' => $stokBaru,
                        'tb_dipinjam' => $tbDipinjamBaru,
                    ];
                    $this->mBarang->update($barangId, $barang);
                    $inventaris = $this->tBarangInv->where('tbi_tbk_id', $id)->findAll();
                    $tbiIds = array_column($inventaris, 'tbi_id');
                    $tbiIdValue = json_encode($tbiIds);

                    $data = [
                        "tbk_status" => 'Disetujui',
                        "tbk_progress" => 2,
                        "tbi_id" => $tbiIdValue,
                        "tbk_userupde" => $this->userID,
                        "tbk_updated_at" => date('Y-m-d H:i:s'),
                    ];
                    $this->tBarangKeluar->update($id, $data);
                    $updateData = [
                        'tbi_progress' => 4,
                        'tbi_status' => "Dipinjamkan"
                    ];
                    $this->tBarangInv->where('tbi_tbk_id', $id)->set($updateData)->update();
                    $log = [
                        'tbk_id' => $id,
                        'tlbk_username' => session()->get('user_name'),
                        'tlbk_keterangan' => $this->request->getVar('keterangan'),
                        'tlbk_status' => "Dipinjamkan"
                    ];
                    $this->tLogBarangKeluar->insert($log);
                    foreach ($tbiIds as $tbiId) {
                        $logInventaris = [
                            'tbi_id' => $tbiId,
                            'hi_username' => session()->get('user_name'),
                            'hi_keterangan' => "Dipinjamkan",
                        ];
                        $this->hInventaris->insert($logInventaris);
                    }
                } else {
                    $barang = [
                        'tb_stok' => $stokBaru,
                    ];
                    $this->mBarang->update($barangId, $barang);
                    $data = [
                        "tbk_status" => 'Disetujui',
                        "tbk_progress" => 2,
                        "tbk_userupde" => $this->userID,
                        "tbk_updated_at" => date('Y-m-d H:i:s'),
                    ];
                    $this->tBarangKeluar->update($id, $data);
                    $log = [
                        'tbk_id' => $id,
                        'tlbk_username' => session()->get('user_name'),
                        'tlbk_keterangan' => $this->request->getVar('keterangan'),
                        'tlbk_status' => "Diminta",
                    ];
                    $this->tLogBarangKeluar->insert($log);
                }
                $this->tBarangKeluar->db->transCommit();
                session()->setFlashdata('message', 'Berhasil melakukan penyutujuan data barang keluar');
                return redirect()->to(base_url('barang/keluar/setuju'));
            } else if ($action == 'B') {
                if ($is_inventaris) {
                    $inventaris = $this->tBarangInv->where('tbi_tbk_id', $id)->findAll();
                    $tbiIds = array_column($inventaris, 'tbi_id');
                    $tbiIdValue = json_encode($tbiIds);
                    $data = [
                        "tbk_progress" => 1,
                        "tbk_status" => 'Ditolak',
                        "tbi_id" => $tbiIdValue,
                        "tbk_userupde" => $this->userID,
                        "tbk_updated_at" => date('Y-m-d H:i:s'),
                    ];
                    $this->tBarangKeluar->update($id, $data);
                    $updateData = [
                        'tbi_tbk_id' => null,
                        'tbi_user_at' => null,
                        'tbi_progress' => 2,
                        'tbi_status' => 'Tersedia'
                    ];
                    $this->tBarangInv->where('tbi_tbk_id', $id)->set($updateData)->update();
                } else {
                    $data = [
                        "tbk_progress" => 1,
                        "tbk_status" => 'Ditolak',
                        "tbk_userupde" => $this->userID,
                        "tbk_updated_at" => date('Y-m-d H:i:s'),
                    ];
                    $this->tBarangKeluar->update($id, $data);
                }
                $log = [
                    'tbk_id' => $id,
                    'tlbk_username' => session()->get('user_name'),
                    'tlbk_keterangan' => $this->request->getVar('keterangan'),
                ];
                $this->tLogBarangKeluar->insert($log);
                $this->tBarangKeluar->db->transCommit();
                session()->setFlashdata('message', 'Berhasil mereject data barang keluar');
                return redirect()->to(base_url('barang/keluar/setuju'));
            } else {
                session()->setFlashdata('error', 'Aksi tidak ditemukan');
                return redirect()->back();
            }
        } catch (\Exception $e) {
            $this->tBarangKeluar->db->transRollback(); // rollback data
            log_message('error', $e->getMessage()); // Log the error
            session()->setFlashdata('error', 'Gagal memperbarui data barang keluar');
            return redirect()->back();
        }
    }

    public function laporan()
    {
        $data = [
            'title' => $this->title,
            'barang' => $this->tBarangKeluar->list_laporan(),
            'category' => $this->mBarang->getAllBarang(),
        ];
        return view('pages/master/barang/keluar/laporan', $data);
    }

    public function riwayatFind()
    {
        try {
            $startDate = $this->request->getVar('start_date');
            $endDate = $this->request->getVar('end_date');
            $barang = $this->request->getVar('nama');
            $status = $this->request->getVar('status');

            $convStart = date("Y-m-d", strtotime(str_replace('/', '-', $startDate)));
            $convEnd = date("Y-m-d", strtotime(str_replace('/', '-', $endDate)));

            if ($convStart >= $convEnd) {
                session()->setFlashdata('error', 'Tanggal akhir harus lebih besar dari tanggal mulai');
                return redirect()->back();
            }

            $laporan = $this->tBarangKeluar->riwayatRuangan($convStart, $convEnd, $barang, $status, );

            if (!$laporan) {
                session()->setFlashdata('error', 'Laporan tidak ditemukan');
                return redirect()->back();
            }

            $data = [
                'title' => $this->title,
                'barang' => $laporan,
                'category' => $this->mBarang->getAllBarang(),
            ];
            session()->setFlashdata('message', 'Berhasil laporan barang keluar telah ditemukan');
            return view('pages/master/barang/keluar/laporan', $data);
        } catch (\Exception $e) {
            session()->setFlashdata('error', $e->getMessage());
            return redirect()->back();
        }
    }

    public function detailLaporan($id)
    {
        $info = $this->tBarangKeluar->findBarangKeluar($id);
        $tbi_ids = json_decode($info['tbi_id'], true);
        $tbkPenerima = $this->getUserNames($info['tbk_user']);

        $inventaris = [];
        if (!empty($tbi_ids)) {
            $inventaris = $this->tBarangInv->whereIn('tbi_id', $tbi_ids)->findAll();
        }

        $tu_ids = json_decode($info['tbk_user'], true);

        $user = [];
        if (!empty($tu_ids)) {
            foreach ($tu_ids as $tu_id) {
                $userData = $this->tUser->find($tu_id);
                if ($userData) {
                    $user[] = $userData;
                }
            }
        }

        $data = [
            'title' => $this->title,
            'barang' => $this->mBarang->getBarangInfoById($info['tb_id']),
            'histories' => $this->tLogBarangKeluar->getAllLog($id),
            'room' => $this->tBarangKeluar->find($id),
            'category' => $this->mBarang->getAllBarang(),
            'tbk_penerima' => $tbkPenerima,
            'inventaris' => $inventaris,
            'user' => $user,
        ];
        return view('pages/master/barang/keluar/detailLaporan', $data);
    }

    public function delete($id)
    {
        $document = $this->tBarangKeluar->find($id);
        if (!$document) {
            session()->setFlashdata('error', 'Data tidak ditemukan');
            return redirect()->to(base_url('barang/keluar'));
        }
        $this->tBarangInv->where('tbi_tbk_id', $id)
            ->set([
                'tbi_tbk_id' => null,
                'tbi_user_at' => null,
                'tbi_progress' => 2,
                'tbi_status' => 'Tersedia'
            ])
            ->update();
        $this->tBarangKeluar->delete($id);
        session()->setFlashdata('message', 'Request barang keluar berhasil dihapus');
        return redirect()->to(base_url('barang/keluar'));
    }

    public function getInvetarisById($id)
    {
        $documents = $this->tBarangInv->getInventarisUser($id);
        return $this->response->setJSON($documents);
    }

    public function getBarangInventarisKeluar($id)
    {
        $barangKeluar = $this->tBarangKeluar->find($id);
        if (!$barangKeluar) {
            return $this->response->setJSON(['error' => 'Data tidak ditemukan'])->setStatusCode(404);
        }
        $tbiId = $barangKeluar['tbi_id'];
        $tbiIds = is_string($tbiId) && $this->isJson($tbiId) ? json_decode($tbiId, true) : [$tbiId];
        $documents = $this->tBarangInv->getInventarisByIds($tbiIds);
        return $this->response->setJSON($documents);
    }

    private function isJson($string)
    {
        json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE);
    }

    public function getNoInventarisOptions()
    {
        if ($this->request->isAJAX()) {
            $tb_id = $this->request->getVar('tb_id');
            $no_inventaris = $this->tBarangInv
                ->where('tbi_tb_id', $tb_id)
                ->where('tbi_progress', 2)
                ->findAll();

            return $this->response->setJSON($no_inventaris);
        }
    }

    public function getNoInventarisOptionsEdit()
    {
        if ($this->request->isAJAX()) {
            $tb_id = $this->request->getVar('tb_id');
            $no_inventaris = $this->tBarangInv
                ->where('tbi_tb_id', $tb_id)
                ->whereIn('tbi_progress', [2, 3])
                ->findAll();

            return $this->response->setJSON($no_inventaris);
        }
    }

    public function getUserKeluar($tbk_id)
    {
        $barangKeluar = $this->tBarangKeluar->find($tbk_id);
        if (!$barangKeluar) {
            return $this->response->setJSON([]);
        }

        $userIds = json_decode($barangKeluar['tbk_user'], true);
        $tbiIds = json_decode($barangKeluar['tbi_id'], true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return $this->response->setJSON([]);
        }

        $users = $this->tUser->getUsersByIds($userIds);
        $inventaris = $this->tBarangInv->getInventarisByIds($tbiIds);

        $result = [];
        $count = min(count($users), count($inventaris));
        for ($i = 0; $i < $count; $i++) {
            $result[] = array_merge($users[$i], ['tbi_noinv' => $inventaris[$i]['tbi_noinv']]);
        }

        return $this->response->setJSON($result);
    }

    public function getUserInfoKeluar($tbk_id)
    {
        $barangKeluar = $this->tBarangKeluar->find($tbk_id);
        if (!$barangKeluar) {
            return $this->response->setJSON(['error' => 'Data tidak ditemukan.']);
        }

        $userIds = json_decode($barangKeluar['tbk_user'], true);

        if (json_last_error() !== JSON_ERROR_NONE || empty($userIds)) {
            return $this->response->setJSON(['error' => 'Format data pengguna tidak valid.']);
        }

        $users = $this->tUser->getUsersByIds($userIds);
        $result = array_map(function ($user) {
            return [
                'tu_nama' => $user['tu_nama'],
                'department_name' => $user['department_name'],
            ];
        }, $users);

        return $this->response->setJSON($result);
    }

    public function checkTbIdInInventaris()
    {
        $tb_id = $this->request->getPost('tb_id');
        $exists = $this->tBarangInv->where('tbi_tb_id', $tb_id)->countAllResults() > 0;

        return $this->response->setJSON(['exists' => $exists]);
    }

    public function getUserNames($userJson)
    {
        $userIds = json_decode($userJson, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($userIds)) {
            return 'Data tidak valid';
        }
 
        $userData = $this->tUser->getUserNamesByIds($userIds);

        $names = array_map(function ($user) {
            return "{$user['tu_nama']} - {$user['department_name']}";
        }, $userData);

        return implode(', ', $names);
    }
}
