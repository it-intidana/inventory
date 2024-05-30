<?php

namespace App\Controllers\Master\Barang;

use App\Controllers\BaseController;
use App\Models\PCommonModel;
use App\Models\TBarangMasuk;
use App\Models\tBarang;
use App\Models\TLogBarang;
use App\Models\TLogBarangMasuk;
use App\Models\TUserModel;

class Masuk extends BaseController
{
    protected $title;
    protected $route;
    protected $userName;
    protected $userID;
    protected $tUser;
    protected $pCommon;
    protected $tBarang;
    protected $tBarangMasuk;
    protected $tLogBarang;
    protected $tLogBarangMasuk;

    public function __construct()
    {
        $this->pCommon = new PCommonModel();
        $this->tBarang = new TBarang();
        $this->tBarangMasuk = new TBarangMasuk();
        $this->tLogBarang = new TLogBarang();
        $this->tLogBarangMasuk = new TLogBarangMasuk();
        $this->userID = session()->get('user_id');
        $this->userName = session()->get('user_name');
        $this->title = "Barang Masuk";
        $this->route = "barang";
        $this->tUser = new TUserModel();
        $this->userID = session('user_id');                
    }

    public function index()
    {
        $data = [
            'title' => $this->title,
            'barang' => $this->tBarangMasuk->list_process(),
        ];
        return view('pages/master/barang/masuk/index', $data);
    }

    public function detail($id)
    {
        $info = $this->tBarangMasuk->findBarangMasuk($id);
        $data = [
            'title' => $this->title,
            'category' => $this->tBarang->getAllBarang(),
            'barang' => $this->tBarang->getBarangInfoById($info['tb_id']),
            'room' => $this->tBarangMasuk->findBarangMasuk($id),
            'histories' => $this->tLogBarangMasuk->getAllLog($id),
        ];
        return view('pages/master/barang/masuk/detail', $data);
    }

    public function create()
    {
        $data = [
            'title' => $this->title,
            'category' => $this->tBarang->getAllBarang()
        ];
        return view('pages/master/barang/masuk/create', $data);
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
            'ref' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'No Order barang harus diisi.'
                ]
            ],
            'date' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Tanggal masuk barang harus diisi.'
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
                    'required' => 'Jumlah masuk stok barang harus diisi.'
                ]
            ],
        ]);
        if (!$validation) {
            $data = [
                'title' => $this->title,
                'category' => $this->tBarang->getAllBarang(),
                'validation' => $this->validator,
            ];
            session()->setFlashdata('error', 'Gagal melakukan penambahan barang.');
            return view('pages/master/barang/masuk/create', $data);
        }
        try {
            $dataDocument = [
                "tb_id" => $this->request->getVar('nama'),
                "tbm_note" => $this->request->getVar('desc'),
                "tbm_jumlahmasuk" => $this->request->getVar('jumlah'),
                "tbm_nopo" => $this->request->getVar('ref'),
                "tbm_date" => $this->request->getVar('date'),
                "tbm_useride" => $this->userID,
            ];
            $document = $this->tBarangMasuk->insert($dataDocument);
            if (!$document) {
                throw new \Exception('Gagal menambahkan request barang masuk.');
            }
            $data = [
                'tbm_id' => $document,
                'tlbm_username' => $this->userName,
                'tlbm_keterangan' => 'Berhasil menambahkan request barang masuk',
            ];
            $log = $this->tLogBarangMasuk->insert($data);
            if (!$log) {
                throw new \Exception('Gagal menambahkan log barang baru.');
            }
            session()->setFlashdata('message', 'Berhasil menambahkan request barang masuk.');
            return redirect()->to(base_url('master/barang/masuk/list'));
        } catch (\Exception $e) {
            log_message('error', $e->getMessage());
            session()->setFlashdata('error', 'Gagal menambahkan request barang masuk.');
            return redirect()->back();
        }
    }

    public function edit($id)
    {
        $info = $this->tBarangMasuk->findBarangMasuk($id);
        $data = [
            'title' => $this->title,
            'barang' => $this->tBarang->getBarangInfoById($info['tb_id']),
            'histories' => $this->tLogBarangMasuk->getAllLog($id),
            'room' => $this->tBarangMasuk->find($id),
            'category' => $this->tBarang->getAllBarang(),
        ];
        return view('pages/master/barang/masuk/edit', $data);
    }

    public function update($id)
    {
        helper(['form', 'url']);
        $validation = $this->validate([
            'nama' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Pemilihan barang harus diisi.'
                ]
            ],
            'ref' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'No Order barang harus diisi.'
                ]
            ],
            'date' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Tanggal masuk barang harus diisi.'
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
                    'required' => 'Jumlah masuk stok barang harus diisi.'
                ]
            ],
        ]);
        if (!$validation) {
            $room = $this->tBarang->find($id);
            $data = [
                'title' => $this->title,
                'room' => $room,
                'category' => $this->tBarang->getAllBarang(),
                'validation' => $this->validator,
            ];
            session()->setFlashdata('error', 'Gagal melakukan pembaruan barang.');
            return view('pages/master/barang/masuk/edit', $data);
        }
        try {
            $dataDocument = [
                "tb_id" => $this->request->getVar('nama'),
                "tbm_note" => $this->request->getVar('desc'),
                "tbm_jumlahmasuk" => $this->request->getVar('jumlah'),
                "tbm_nopo" => $this->request->getVar('ref'),
                "tbm_date" => $this->request->getVar('date'),
                "tbm_userupde" => $this->userID,
                "tbm_updated_at" => date('Y-m-d H:i:s'),
            ];
            $document = $this->tBarangMasuk->update($id, $dataDocument);
            if (!$document) {
                throw new \Exception('Gagal memperbarui barang masuk.');
            }
            $data = [
                'tbm_id' => $id,
                'tlbm_username' => $this->userName,
                'tlbm_keterangan' => 'Mengubah data request barang masuk',
            ];
            $log = $this->tLogBarangMasuk->insert($data);
            if (!$log) {
                throw new \Exception('Gagal menambahkan log barang baru.');
            }
            session()->setFlashdata('message', 'Berhasil memperbarui request barang masuk');
            return redirect()->to(base_url('master/barang/masuk/edit/' . $id));
        } catch (\Exception $e) {
            log_message('error', $e->getMessage());
            session()->setFlashdata('error', 'Gagal memperbarui barang.');
            return redirect()->back();
        }
    }

    public function listApprove()
    {
        $data = [
            'title' => $this->title,
            'barang' => $this->tBarangMasuk->list_process(),
        ];
        return view('pages/master/barang/masuk/approveList', $data);
    }

    public function approval($id)
    {
        $data = [
            'title' => $this->title,
            'room' => $this->tBarangMasuk->findBarangMasuk($id),
            'category' => $this->tBarang->getAllBarang(),
            'histories' => $this->tLogBarangMasuk->getAllLog($id),
        ];
        return view('pages/master/barang/masuk/approval', $data);
    }

    public function setuju($id)
    {
        helper(['form', 'url']);
        $room = $this->tBarangMasuk->findBarangMasuk($id);
        try {
            $this->tBarangMasuk->db->transBegin(); // init 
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
                session()->setFlashdata('error', 'Data barang masuk tidak ditemukan');
                return redirect()->back();
            }
            if (!$validation) {
                $data = [
                    'title' => $this->title,
                    'room' => $this->tBarangMasuk->find($room['tbm_id']),
                    'category' => $this->tBarang->getAllBarang(),
                    'histories' => $this->tLogBarangMasuk->getAllLog($id),
                ];
                session()->setFlashdata('error', 'Gagal melakukan penyutujuan barang masuk');
                return view('pages/master/barang/masuk/approval', $data);
            }
            if ($action == 'A') {
                $barangMasuk = $this->tBarangMasuk->find($id);
                $barangId = $barangMasuk['tb_id'];
                $jumlahMasuk = $barangMasuk['tbm_jumlahmasuk'];
                $stokSaatIni = $this->tBarang->find($barangId)['tb_stok'];
                $stokBaru = $stokSaatIni + $jumlahMasuk;
                $barang = [
                    'tb_stok' => $stokBaru,
                ];
                $this->tBarang->update($barangId, $barang);
                $data = [
                    "tbm_status" => 'Disetujui',
                    "tbm_progress" => 2,
                ];
                $this->tBarangMasuk->update($id, $data);
                $log = [
                    'tbm_id' => $id,
                    'tlbm_username' => session()->get('user_name'),
                    'tlbm_keterangan' => $this->request->getVar('keterangan'),
                ];
                $this->tLogBarangMasuk->insert($log);
                $logBarang = [
                    'tb_id' => $barangMasuk['tb_id'],
                    'tlb_username' => session()->get('user_name'),
                    'tlb_keterangan' => "Barang Berhasil dimasukkan sejumlah " . $jumlahMasuk,
                ];
                $this->tLogBarang->insert($logBarang);
                $this->tBarangMasuk->db->transCommit(); // Commit transaction
                session()->setFlashdata('message', 'Berhasil melakukan penyutujuan data barang masuk');
                return redirect()->to(base_url('master/barang/masuk/listApproval'));
            } else if ($action == 'B') {
                $data = [
                    "tbm_progress" => 1,
                    "tbm_status" => 'Reject',
                ];
                $this->tBarangMasuk->update($id, $data);
                $log = [
                    'tbm_id' => $id,
                    'tlbm_username' => session()->get('user_name'),
                    'tlbm_keterangan' => $this->request->getVar('keterangan'),
                ];
                $this->tLogBarangMasuk->insert($log);
                $this->tBarangMasuk->db->transCommit(); // Commit transaction
                session()->setFlashdata('message', 'Berhasil mereject data barang masuk');
                return redirect()->to(base_url('master/barang/masuk/listApproval'));
            } else {
                session()->setFlashdata('error', 'Aksi tidak ditemukan');
                return redirect()->back();
            }
        } catch (\Exception $e) {
            $this->tBarangMasuk->db->transRollback(); // rollback data
            log_message('error', $e->getMessage()); // Log the error
            session()->setFlashdata('error', 'Gagal memperbarui data barang masuk');
            return redirect()->back();
        }
    }

    public function laporan()
    {
        $data = [
            'title' => $this->title,
            'barang' => $this->tBarangMasuk->list_laporan(),
            'category' => $this->tBarangMasuk->list_laporan(),
        ];
        return view('pages/master/barang/masuk/laporan', $data);
    }

    public function riwayatFind()
    {
        try {
            $startDate = $this->request->getVar('start_date');
            $endDate = $this->request->getVar('end_date');
            $status = $this->request->getVar('status');
            $category = $this->request->getVar('category');
            $barang = $this->request->getVar('barang');

            $convStart = date("Y-m-d", strtotime(str_replace('/', '-', $startDate)));
            $convEnd = date("Y-m-d", strtotime(str_replace('/', '-', $endDate)));

            if ($convStart >= $convEnd) {
                session()->setFlashdata('error', 'Tanggal akhir harus lebih besar dari tanggal mulai');
                return redirect()->back();
            }

            $bookings = $this->tBarangMasuk->riwayatRuangan($convStart, $convEnd, $barang, $category, $status);

            if (!$bookings) {
                session()->setFlashdata('error', 'Laporan tidak ditemukan');
                return redirect()->back();
            }

            $data = [
                'title' => $this->title,
                'barang' => $bookings,
                'category' => $bookings,
            ];
            session()->setFlashdata('message', 'Berhasil laporan barang telah ditemukan');
            return view('pages/master/barang/masuk/laporan', $data);
        } catch (\Exception $e) {
            session()->setFlashdata('error', $e->getMessage());
            return redirect()->back();
        }
    }

    public function delete($id)
    {
        $document = $this->tBarangMasuk->find($id);
        if (!$document) {
            session()->setFlashdata('error', 'Data tidak ditemukan');
            return redirect()->to(base_url('barang/master/masuk/list'));
        }
        $this->tBarangMasuk->delete($id);
        session()->setFlashdata('message', 'Request barang masuk berhasil dihapus');
        return redirect()->to(base_url('master/barang/masuk/list'));
    }

}
