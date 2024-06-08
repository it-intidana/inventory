<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\PCommonModel;
use App\Models\TBarangInventaris;
use App\Models\TBarangKeluar;
use App\Models\TBarangMasuk;
use App\Models\tBarang;
use App\Models\TLogBarang;
use App\Models\TPeminjamBarang;
use App\Models\TUserModel;

class Barang extends BaseController
{
    protected $title;
    protected $route;
    protected $userName;
    protected $userID;
    protected $tUser;
    protected $pCommon;
    protected $tBarang;
    protected $tBarangMasuk;
    protected $tBarangKeluar;
    protected $tLogBarang;
    protected $tPeminjamBarang;
    protected $tBarangInv;

    public function __construct()
    {
        $this->pCommon = new PCommonModel();
        $this->tBarang = new TBarang();
        $this->tBarangMasuk = new TBarangMasuk();
        $this->tBarangKeluar = new TBarangKeluar();
        $this->tLogBarang = new TLogBarang();
        $this->tPeminjamBarang = new TPeminjamBarang();
        $this->tBarangInv = new TBarangInventaris();
        $this->userID = session()->get('user_id');
        $this->userName = session()->get('user_name');
        $this->title = "Barang";
        $this->route = "barang";
        $this->tUser = new TUserModel();
        $this->userID = session('user_id');

        $user = $this->tUser->find($this->userID);
    }

    public function index()
    {
        $data = [
            'title' => $this->title,
            'barang' => $this->tBarang->listBarang(),
        ];
        return view('pages/master/barang/index', $data);
    }

    public function detail($id)
    {
        $inventaris = $this->tBarangInv->where('tbi_tb_id', $id)->findAll();
        $data = [
            'title' => $this->title,
            'room' => $this->tBarang->getBarangInfoById($id),
            'histories' => $this->tLogBarang->getAllLog($id),
            'inventaris' => $inventaris,
        ];
        return view('pages/master/barang/detail', $data);
    }

    public function create()
    {
        $data = [
            'title' => $this->title,
            'category' => $this->pCommon->getAllCategoryBarang()
        ];
        return view('pages/master/barang/create', $data);
    }

    public function save()
    {
        helper(['form', 'url']);
        $validation = $this->validate([
            'name' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama barang harus diisi.'
                ]
            ],
            'jenis' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Jenis barang harus diisi.'
                ]
            ],
            'category' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Category barang harus diisi.'
                ]
            ],
            'desc' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Deskripsi barang harus diisi.'
                ]
            ],
            'stok' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Stok barang saat ini harus diisi.'
                ]
            ],
            'minstok' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Minimal stok barang harus diisi.'
                ]
            ],
        ]);
        if (!$validation) {
            $data = [
                'title' => $this->title,
                'category' => $this->pCommon->getAllCategoryBarang(),
                'validation' => $this->validator,
            ];
            session()->setFlashdata('error', 'Gagal melakukan penambahan barang.');
            return view('pages/master/barang/create', $data);
        }
        try {
            $dataDocument = [
                "tb_name" => $this->request->getVar('name'),
                "tb_desc" => $this->request->getVar('desc'),
                "tb_category" => $this->request->getVar('category'),
                "tb_jenis" => $this->request->getVar('jenis'),
                "tb_stok" => $this->request->getVar('stok'),
                "tb_minstok" => $this->request->getVar('minstok'),
                "tb_useride" => $this->userID,
            ];
            $document = $this->tBarang->insert($dataDocument);
            if (!$document) {
                throw new \Exception('Gagal menambahkan barang baru.');
            }
            $data = [
                'tb_id' => $document,
                'tlb_username' => $this->userName,
                'tlb_keterangan' => 'Barang baru telah ditambahkan'
            ];
            $log = $this->tLogBarang->insert($data);
            if (!$log) {
                throw new \Exception('Gagal menambahkan log barang baru.');
            }
            session()->setFlashdata('message', 'Berhasil menambahkan barang.');
            return redirect()->to(base_url('barang'));
        } catch (\Exception $e) {
            log_message('error', $e->getMessage());
            session()->setFlashdata('error', 'Gagal menambahkan barang.');
            return redirect()->back();
        }
    }

    public function edit($id)
    {
        $room = $this->tBarang->find($id);
        $data = [
            'title' => $this->title,
            'room' => $room,
            'category' => $this->pCommon->getAllCategoryBarang()
        ];
        return view('pages/master/barang/edit', $data);
    }

    public function update($id)
    {
        helper(['form', 'url']);
        $validation = $this->validate([
            'name' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama barang harus diisi.'
                ]
            ],
            'jenis' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Jenis barang harus diisi.'
                ]
            ],
            'category' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Category barang harus diisi.'
                ]
            ],
            'desc' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Deskripsi barang harus diisi.'
                ]
            ],
            'minstok' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Minimal stok barang harus diisi.'
                ]
            ],
        ]);
        if (!$validation) {
            $room = $this->tBarang->find($id);
            $data = [
                'title' => $this->title,
                'room' => $room,
                'category' => $this->pCommon->getAllCategoryBarang()
            ];
            session()->setFlashdata('error', 'Gagal melakukan pembaruan barang.');
            return view('pages/master/barang/edit', $data);
        }
        try {
            $dataDocument = [
                "tb_name" => $this->request->getVar('name'),
                "tb_desc" => $this->request->getVar('desc'),
                "tb_category" => $this->request->getVar('category'),
                "tb_jenis" => $this->request->getVar('jenis'),
                "tb_minstok" => $this->request->getVar('minstok'),
                "tb_userupde" => $this->userID,
                "tb_updated_at" => date('Y-m-d H:i:s'),
            ];
            $document = $this->tBarang->update($id, $dataDocument);
            if (!$document) {
                throw new \Exception('Gagal mengubah barang baru.');
            }
            $data = [
                'tb_id' => $id,
                'tlb_username' => $this->userName,
                'tlb_keterangan' => 'Berhasil mengubah data barang'
            ];
            $log = $this->tLogBarang->insert($data);
            if (!$log) {
                throw new \Exception('Gagal mengubah log barang baru.');
            }
            session()->setFlashdata('message', 'Berhasil memperbarui barang.');
            return redirect()->to(base_url('barang/edit/' . $id));
        } catch (\Exception $e) {
            log_message('error', $e->getMessage());
            session()->setFlashdata('error', 'Gagal memperbarui barang.');
            return redirect()->back();
        }
    }

    public function delete($id)
    {
        $document = $this->tBarang->find($id);
        if (!$document) {
            session()->setFlashdata('error', 'Data tidak ditemukan');
            return redirect()->to(base_url('barang'));
        }
        $this->tBarangInv->where('tbi_tb_id', $id)->delete();
        $deletedDate = date('Y-m-d H:i:s');
        $this->tBarang->update($id, ['tb_deleted_at' => $deletedDate]);

        session()->setFlashdata('message', 'Data barang berhasil dihapus');
        return redirect()->to(base_url('barang'));
    }

    public function riwayatFind()
    {
        try {
            $category = $this->request->getVar('category');
            $barang = $this->request->getVar('barang');

            $bookings = $this->tBarang->riwayatRuangan($barang, $category);

            if (!$bookings) {
                session()->setFlashdata('error', 'Laporan tidak ditemukan');
                return redirect()->back();
            }

            $progressPeminjaman = [0, 1, 2, 3, 4];
            $barang = $this->tBarang
                ->select('t_barang.*')
                ->join('t_peminjam_barang', 't_barang.tb_id = t_peminjam_barang.tb_id')
                ->whereIn('t_peminjam_barang.tpb_status', $progressPeminjaman)
                ->groupBy('t_barang.tb_id')
                ->get()
                ->getResultArray();
            if (empty($barang)) {
                return view('pages/master/barang/laporan', ['title' => $this->title, 'barang' => []]);
            }
            $data = [
                'title' => $this->title,
                'barang' => $barang,
                'category' => $barang,
            ];
            session()->setFlashdata('message', 'Berhasil laporan barang telah ditemukan');
            return view('pages/master/barang/laporan', $data);
        } catch (\Exception $e) {
            session()->setFlashdata('error', $e->getMessage());
            return redirect()->back();
        }
    }

    public function laporan()
    {
        $progressPeminjaman = [0, 1, 2, 3, 4];
        $barang = $this->tBarang
            ->select('t_barang.*')
            ->join('t_peminjam_barang', 't_barang.tb_id = t_peminjam_barang.tb_id')
            ->whereIn('t_peminjam_barang.tpb_status', $progressPeminjaman)
            ->groupBy('t_barang.tb_id')
            ->get()
            ->getResultArray();
        if (empty($barang)) {
            return view('pages/master/barang/laporan', ['title' => $this->title, 'barang' => []]);
        }
        $data = [
            'title' => $this->title,
            'barang' => $barang,
            'category' => $barang,
        ];
        return view('pages/master/barang/laporan', $data);
    }

    public function detailLaporan($id)
    {
        $data = [
            'title' => $this->title,
            'room' => $this->tBarang->getBarangInfoById($id),
            'histories' => $this->tPeminjamBarang->peminjamByRoom($id),
        ];
        return view('pages/master/barang/detailLaporan', $data);
    }

    public function findDetail($id)
    {
        try {
            $startDate = $this->request->getVar('start_date');
            $endDate = $this->request->getVar('end_date');

            $convStart = date("Y-m-d", strtotime(str_replace('/', '-', $startDate)));
            $convEnd = date("Y-m-d", strtotime(str_replace('/', '-', $endDate)));

            if ($convStart >= $convEnd) {
                session()->setFlashdata('error', 'Tanggal akhir harus lebih besar dari tanggal mulai');
                return redirect()->back();
            }

            $bookings = $this->tPeminjamBarang->riwayatBarang($convStart, $convEnd);

            if (!$bookings) {
                session()->setFlashdata('error', 'Laporan tidak ditemukan');
                return redirect()->back();
            }

            $data = [
                'title' => $this->title,
                'room' => $this->tBarang->getBarangInfoById($id),
                'histories' => $this->tPeminjamBarang->peminjamByRoom($id),
            ];
            session()->setFlashdata('message', 'Berhasil barang telah ditemukan');
            return view('pages/master/barang/detailLaporan', $data);
        } catch (\Exception $e) {
            session()->setFlashdata('error', $e->getMessage());
            return redirect()->back();
        }
    }

    public function getInvetarisBarang($id)
    {
        $documents = $this->tBarangInv->where('tbi_tb_id', $id)->findAll();
        return $this->response->setJSON($documents);
    }

    public function listBarang()
    {
        $data = [
            'title' => $this->title,
            'barang' => $this->tBarang->listBarangInventaris(),
        ];
        return view('pages/master/barang/listInventaris', $data);
    }

    public function listInventaris($id)
    {
        $inventaris = $this->tBarangInv->where('tbi_tb_id', $id)->findAll();
        $data = [
            'title' => $this->title,
            'room' => $this->tBarang->getBarangInfoById($id),
            'histories' => $this->tLogBarang->getAllLog($id),
            'inventaris' => $inventaris,
        ];
        return view('pages/master/barang/inventaris', $data);
    }

    public function editInventaris($id)
    {
        $barang = $this->tBarangInv->find($id);
        $data = [
            'title' => $this->title,
            'room' => $barang,
            'barang' => $this->tBarang->getBarangInfoById($barang['tbi_tb_id']),
            'category' => $this->pCommon->getAllCategoryBarang()
        ];
        return view('pages/master/barang/editInventaris', $data);
    }

    public function updateInventaris($id)
    {
        helper(['form', 'url']);
        $validation = $this->validate([
            'name' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama inventaris harus diisi.'
                ]
            ],
            'nomor' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nomor inventaris harus diisi.'
                ]
            ],
            'kondisi' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Kondisi barang harus diisi.'
                ]
            ],
            'seri' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'No Seri barang harus diisi.'
                ]
            ],
        ]);
        if (!$validation) {
            $barang = $this->tBarangInv->find($id);
            $data = [
                'title' => $this->title,
                'room' => $barang,
                'barang' => $this->tBarang->getBarangInfoById($barang['tbi_tb_id']),
                'category' => $this->pCommon->getAllCategoryBarang()
            ];
            session()->setFlashdata('error', 'Gagal melakukan pembaruan data inventaris barang.');
            return view('pages/master/barang/editInventaris', $data);            
        }
        try {
            $dataDocument = [
                "tbi_namainv" => $this->request->getVar('name'),
                "tbi_noinv" => $this->request->getVar('nomor'),
                "tbi_kondisi" => $this->request->getVar('kondisi'),
                "tbi_noseri" => $this->request->getVar('seri'),                
                "tb_userupde" => $this->userID,
                "tb_updated_at" => date('Y-m-d H:i:s'),
            ];
            $document = $this->tBarangInv->update($id, $dataDocument);            
            $data = [
                'tb_id' => $id,
                'tlb_username' => $this->userName,
                'tlb_keterangan' => 'Berhasil mengubah data inventaris barang ' . $this->request->getVar('name'),
            ];
            $log = $this->tLogBarang->insert($data);
            if (!$log) {
                throw new \Exception('Gagal mengubah log barang baru.');
            }
            session()->setFlashdata('message', 'Berhasil memperbarui barang.');
            return redirect()->to(base_url('barang/inventaris/edit/' . $id));
        } catch (\Exception $e) {
            log_message('error', $e->getMessage());
            session()->setFlashdata('error', 'Gagal memperbarui barang.');
            return redirect()->back();
        }
    }

}
