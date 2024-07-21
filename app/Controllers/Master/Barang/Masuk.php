<?php

namespace App\Controllers\Master\Barang;

use App\Controllers\BaseController;
use App\Models\PBranchModel;
use App\Models\PCommonModel;
use App\Models\TBarangInventaris;
use App\Models\TBarangKeluar;
use App\Models\TBarangMasuk;
use App\Models\mBarang;
use App\Models\TLogBarang;
use App\Models\TLogBarangKeluar;
use App\Models\TLogBarangMasuk;
use App\Models\HInventaris;
use App\Models\TUserModel;

class Masuk extends BaseController
{
    protected $title;
    protected $route;
    protected $userName;
    protected $userID;
    protected $tUser;
    protected $pCommon;
    protected $pBranch;
    protected $mBarang;
    protected $tBarangMasuk;
    protected $tLogBarang;
    protected $tLogBarangMasuk;
    protected $tBarangKeluar;
    protected $tLogBarangKeluar;
    protected $tBarangInv;
    protected $hInventaris;

    public function __construct()
    {
        $this->pCommon = new PCommonModel();
        $this->pBranch = new PBranchModel();
        $this->mBarang = new Mbarang();
        $this->tBarangMasuk = new TBarangMasuk();
        $this->tLogBarang = new TLogBarang();
        $this->tLogBarangMasuk = new TLogBarangMasuk();
        $this->tBarangKeluar = new TBarangKeluar();
        $this->tLogBarangKeluar = new TLogBarangKeluar();
        $this->tBarangInv = new TBarangInventaris();
        $this->hInventaris = new HInventaris();
        $this->userID = session()->get('user_id');
        $this->userName = session()->get('user_name');
        $this->title = "Barang Masuk";
        $this->route = "barang";
        $this->tUser = new TUserModel();
    }

    public function index()
    {
        $data = [
            'title' => $this->title,
            'barang' => $this->tBarangMasuk->list_process(0),
        ];
        return view('pages/master/barang/masuk/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => $this->title,
            'category' => $this->mBarang->getAllBarang(),
            'merek' => $this->pCommon->getAllMerekBarang(),
            'vendor' => $this->pCommon->getAllVendor(),
            'kantor' => $this->pBranch->getAllBranchCode(),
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
            'kantor' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Kantor tujuan harus diisi.'
                ]
            ],
            'vendor' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Vendor barang harus diisi.'
                ]
            ],
            'merek' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Merek barang harus diisi.'
                ]
            ],
            'ref' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'No Memo barang harus diisi.'
                ]
            ],
            'date' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Tanggal masuk barang harus diisi.'
                ]
            ],
            'jumlah' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Jumlah masuk stok barang harus diisi.'
                ]
            ],
            'satuan' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Satuan harga barang harus diisi.'
                ]
            ],            
        ]);
        if (!$validation) {
            $data = [
                'title' => $this->title,
                'category' => $this->mBarang->getAllBarang(),
                'merek' => $this->pCommon->getAllMerekBarang(),
                'vendor' => $this->pCommon->getAllVendor(),
                'kantor' => $this->pBranch->getAllBranchCode(),
                'validation' => $this->validator,
            ];
            session()->setFlashdata('error', 'Gagal melakukan penambahan barang. Mohon mengisi form dengan penuh');
            return view('pages/master/barang/masuk/create', $data);
        }
        try {
            $tb_id = $this->request->getVar('nama');
            $tbm_jumlahmasuk = $this->request->getVar('jumlah');
            $tbm_satuan = $this->request->getVar('satuan');
            $tbm_merek = $this->request->getVar('merek');
            $tbm_kantor = $this->request->getVar('kantor');
            $tbm_vendor = $this->request->getVar('vendor');
            $tbm_keterangan = $this->request->getVar('desc');
            $tbm_date = $this->request->getVar('date');
            $tbm_noorder = $this->request->getVar('ref');
    
            $dataDocuments = [];
            foreach ($tb_id as $key => $id) {
                $jumlah = str_replace('.', '', $tbm_jumlahmasuk[$key]);
                $satuan = str_replace('.', '', $tbm_satuan[$key]);
                $jumlah_harga = $jumlah * $satuan;
    
                $dataDocuments[] = [
                    'tb_id' => $id,
                    'tbm_date' => $tbm_date,
                    'tbm_noorder' => $tbm_noorder,
                    'tbm_jumlahmasuk' => $jumlah,
                    'tbm_keterangan' => $tbm_keterangan[$key],
                    'tbm_merek' => $tbm_merek[$key],
                    'tbm_satuan' => $satuan,
                    'tbm_jumlahharga' => $jumlah_harga,
                    'tbm_kantor' => $tbm_kantor[$key],
                    'tbm_vendor' => $tbm_vendor[$key],
                    'tbm_useride' => $this->userID,
                    'tbm_status' => 'Menunggu',
                ];
            }
    
            $this->tBarangMasuk->insertBatch($dataDocuments);
    
            foreach ($dataDocuments as $document) {
                $dataLog = [
                    'tbm_id' => $document['tb_id'],
                    'tlbm_username' => $this->userName,
                    'tlbm_keterangan' => 'Berhasil menambahkan request barang masuk',
                ];
                $this->tLogBarangMasuk->insert($dataLog);
            }
    
            session()->setFlashdata('message', 'Berhasil menambahkan request barang masuk.');
            return redirect()->to(base_url('barang/masuk'));
        } catch (\Exception $e) {
            log_message('error', $e->getMessage());
            session()->setFlashdata('error', 'Error menambahkan request barang masuk.');
            return redirect()->back();
        }
    }

    public function edit($id)
    {
        $info = $this->tBarangMasuk->findBarangMasuk($id);
        $inventaris = $this->tBarangInv->where('tbi_tbm_id', $id)->findAll();
        $data = [
            'title' => $this->title,
            'barang' => $this->mBarang->getBarangInfoById($info['tb_id']),
            'histories' => $this->tLogBarangMasuk->getAllLog($id),
            'room' => $this->tBarangMasuk->findBarangMasuk($id),
            'merek' => $this->pCommon->getAllMerekBarang(),
            'atk' => $this->mBarang->getAllBarangATK(),
            'nonatk' => $this->mBarang->getAllBarangNONATK(),
            'category' => $this->mBarang->getAllBarang(),
            'kantor' => $this->pBranch->getAllBranchCode(),
            'vendor' => $this->pCommon->getAllVendor(),
            'inventaris' => $inventaris,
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
            'kantor' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Kantor tujuan harus diisi.'
                ]
            ],
            'vendor' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Vendor barang harus diisi.'
                ]
            ],
            'merek' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Merek barang harus diisi.'
                ]
            ],
            'ref' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'No Memo barang harus diisi.'
                ]
            ],
            'date' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Tanggal masuk barang harus diisi.'
                ]
            ],            
            'satuan' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Satuan harga barang harus diisi.'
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
            $info = $this->tBarangMasuk->findBarangMasuk($id);
            $data = [
                'title' => $this->title,
                'barang' => $this->mBarang->getBarangInfoById($info['tb_id']),
                'histories' => $this->tLogBarangMasuk->getAllLog($id),
                'room' => $this->tBarangMasuk->findBarangMasuk($id),
                'merek' => $this->pCommon->getAllMerekBarang(),
                'atk' => $this->mBarang->getAllBarangATK(),
                'nonatk' => $this->mBarang->getAllBarangNONATK(),
                'category' => $this->mBarang->getAllBarang(),
                'kantor' => $this->pBranch->getAllBranchCode(),
                'vendor' => $this->pCommon->getAllVendor(),
                'validation' => $this->validator,
            ];
            session()->setFlashdata('error', 'Gagal melakukan pembaruan barang.');
            return view('pages/master/barang/masuk/edit', $data);
        }
        try {
            $tbm_jumlahmasuk = $this->request->getVar('jumlah');
            $tbm_satuan = str_replace('.', '', $this->request->getVar('satuan'));
            $tbm_jumlahharga = $tbm_jumlahmasuk * $tbm_satuan;            
            $dataDocument = [
                "tb_id" => $this->request->getVar('nama'),
                "tbm_keterangan" => $this->request->getVar('desc'),
                "tbm_merek" => $this->request->getVar('merek'),
                "tbm_vendor" => $this->request->getVar('vendor'),
                "tbm_kantor" => $this->request->getVar('kantor'),
                "tbm_jumlahmasuk" => $tbm_jumlahmasuk,
                "tbm_jumlahharga" => $tbm_jumlahharga,
                "tbm_noorder" => $this->request->getVar('ref'),
                "tbm_date" => $this->request->getVar('date'),
                "tbm_satuan" => $tbm_satuan,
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
            return redirect()->to(base_url('barang/masuk/edit/' . $id));
        } catch (\Exception $e) {
            log_message('error', $e->getMessage());
            session()->setFlashdata('error', 'Gagal memperbarui barang.');
            redirect()->to(base_url('barang/masuk/edit/' . $id));
        }
    }

    public function listApprove()
    {
        $data = [
            'title' => $this->title,
            'barang' => $this->tBarangMasuk->list_process(0),
        ];
        return view('pages/master/barang/masuk/persetujuan/listSetuju', $data);
    }

    public function approval($id)
    {
        $info = $this->tBarangMasuk->findBarangMasuk($id);
        $inventaris = $this->tBarangInv->where('tbi_tbm_id', $id)->findAll();
        $data = [
            'title' => $this->title,
            'barang' => $this->mBarang->getBarangInfoById($info['tb_id']),
            'histories' => $this->tLogBarangMasuk->getAllLog($id),
            'room' => $this->tBarangMasuk->findBarangMasuk($id),
            'category' => $this->mBarang->getAllBarang(),
            'inventaris' => $inventaris,
        ];
        return view('pages/master/barang/masuk/persetujuan/setuju', $data);
    }

    public function approve($id)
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
                $info = $this->tBarangMasuk->findBarangMasuk($id);                
                $data = [
                    'title' => $this->title,
                    'barang' => $this->mBarang->getBarangInfoById($info['tb_id']),
                    'histories' => $this->tLogBarangMasuk->getAllLog($id),
                    'room' => $this->tBarangMasuk->findBarangMasuk($id),
                    'category' => $this->mBarang->getAllBarang(),                    
                    'validation' => $this->validator,
                ];
                session()->setFlashdata('error', 'Gagal melakukan penyutujuan barang masuk');
                return view('pages/master/barang/masuk/persetujuan/setuju', $data);
            }
            if ($action == 'A') {
                $barangMasuk = $this->tBarangMasuk->find($id);
                $barangId = $barangMasuk['tb_id'];
                $jumlahMasuk = $barangMasuk['tbm_jumlahmasuk'];
                $stokSaatIni = $this->mBarang->find($barangId)['tb_stok'];
                $stokBaru = $stokSaatIni + $jumlahMasuk;
                $barang = [
                    'tb_stok' => $stokBaru,
                ];
                $this->mBarang->update($barangId, $barang);
                if ($barangMasuk['tbm_jumlahharga'] >= 500000) {
                    $data = [
                        "tbm_status" => 'Butuh Penomoran',
                        "tbm_progress" => 2,
                        "tbm_userupde" => $this->userID,
                        "tbm_updated_at" => date('Y-m-d H:i:s'),
                    ];
                } else {
                    $data = [
                        "tbm_status" => 'Disetujui',
                        "tbm_progress" => 3,
                        "tbm_userupde" => $this->userID,
                        "tbm_updated_at" => date('Y-m-d H:i:s'),
                    ];
                }
                $this->tBarangMasuk->update($id, $data);
                $log = [
                    'tbm_id' => $id,
                    'tlbm_username' => $this->userName,
                    'tlbm_keterangan' => $this->request->getVar('keterangan'),
                ];
                $this->tLogBarangMasuk->insert($log);
                $logBarang = [
                    'tb_id' => $barangMasuk['tb_id'],
                    'tlb_username' => $this->userName,
                    'tlb_keterangan' => $this->request->getVar('keterangan'),
                    "tlb_status" => "Masuk",
                ];
                $this->tLogBarang->insert($logBarang);
                $this->tBarangMasuk->db->transCommit();
                session()->setFlashdata('message', 'Berhasil melakukan penyutujuan data barang masuk');
                return redirect()->to(base_url('barang/masuk/setuju'));
            } else if ($action == 'B') {
                $data = [
                    "tbm_progress" => 1,
                    "tbm_status" => 'Reject',
                    "tbm_userupde" => $this->userID,
                    "tbm_updated_at" => date('Y-m-d H:i:s'),
                ];
                $this->tBarangMasuk->update($id, $data);
                $log = [
                    'tbm_id' => $id,
                    'tlbm_username' => $this->userName,
                    'tlbm_keterangan' => $this->request->getVar('keterangan'),
                ];
                $this->tLogBarangMasuk->insert($log); 
                $this->tBarangMasuk->db->transCommit();
                session()->setFlashdata('message', 'Berhasil mereject data barang masuk');
                return redirect()->to(base_url('barang/masuk/setuju'));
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

    public function listPenomoran()
    {
        $data = [
            'title' => $this->title,
            'barang' => $this->tBarangMasuk->list_process(2),
        ];
        return view('pages/master/barang/masuk/penomoran/index', $data);
    }

    public function formPenomoran($id)
    {
        $info = $this->tBarangMasuk->findBarangMasuk($id);
        $data = [
            'title' => $this->title,
            'barang' => $this->mBarang->getBarangInfoById($info['tb_id']),
            'histories' => $this->tLogBarangMasuk->getAllLog($id),
            'room' => $this->tBarangMasuk->findBarangMasuk($id),
            'category' => $this->mBarang->getAllBarang(),
        ];
        return view('pages/master/barang/masuk/penomoran/detail', $data);
    }
    
    public function penomoran($id)
{
    helper(['form', 'url']);
    $validation = $this->validate([
        'namainv' => [
            'rules' => 'required',
            'errors' => [
                'required' => 'Nama Inventaris barang harus diisi.'
            ]
        ],
        'kondisi' => [
            'rules' => 'required',
            'errors' => [
                'required' => 'Kondisi barang harus diisi.'
            ]
        ],
    ]);

    if (!$validation) {
        $info = $this->tBarangMasuk->findBarangMasuk($id);        
        $data = [
            'title' => $this->title,
            'barang' => $this->mBarang->getBarangInfoById($info['tb_id']),
            'histories' => $this->tLogBarangMasuk->getAllLog($id),
            'room' => $this->tBarangMasuk->findBarangMasuk($id),
            'category' => $this->mBarang->getAllBarang(),
            'validation' => $this->validator,
        ];
        session()->setFlashdata('error', 'Gagal melakukan penomoran barang. Mohon mengisi form dengan penuh');
        return view('pages/master/barang/masuk/penomoran/detail', $data);
    }

    try {
        $info = $this->tBarangMasuk->findBarangMasuk($id);
        $barang_id = $info['tb_id'];
        $barang = $this->mBarang->getBarangInfoById($barang_id);
        if (!$barang) {
            throw new \Exception('Barang tidak ditemukan.');
        }
        $tb_kode = $barang['tb_kode'];
        
        $dataDocument = [                                
            "tbm_progress" => 3,
            "tbm_status" => "Disetujui",
            "tbm_userupde" => $this->userID,
            "tbm_updated_at" => date('Y-m-d H:i:s'),
        ];
        $this->tBarangMasuk->update($id, $dataDocument);

        $all_noinv = $this->request->getPost('noinv');
        $all_namainv = $this->request->getPost('namainv');
        $all_kondisi = $this->request->getPost('kondisi');
        $all_noseri = $this->request->getPost('noseri');

        if (!empty($all_noinv) && !empty($all_namainv) && !empty($all_kondisi) && !empty($all_noseri)) {
            foreach ($all_noinv as $index => $value) {                            
                if (!empty($value)) {
                    $newNumber = $this->extractNumberFromNoinv($value);
                } else {
                    $tbm_kantor = $this->request->getPost('kantor');
                    $tbm_date = $this->request->getPost('date');
                    $year = date('y', strtotime($tbm_date));

                    $newNumber = $this->generateNextNumber($tbm_date);
                    $value = "{$tbm_kantor}.{$tb_kode}.{$year}.{$newNumber}";
                }

                $dataInventaris = [
                    "tbi_tb_id" => $barang_id,
                    "tbi_tbm_id" => $id,
                    "tbi_noinv" => $value,
                    "tbi_namainv" => $all_namainv[$index],
                    "tbi_kondisi" => $all_kondisi[$index],
                    "tbi_noseri" => $all_noseri[$index],
                    "tbi_nomor" => $newNumber,
                    "tbi_progress" => 2,                    
                    "tbi_status" => "Tersedia"
                ];
                $this->tBarangInv->insert($dataInventaris);
            }                            
        } else {
            session()->setFlashdata('error', 'Data inventaris tidak lengkap.');
            session()->setFlashdata('form_data', $this->request->getPost());
            return redirect()->back()->withInput();
        }  
        
        $data = [
            'tbm_id' => $id,
            'tlbm_username' => $this->userName,
            'tlbm_keterangan' => 'Berhasil menambahkan request barang masuk',
        ];
        $log = $this->tLogBarangMasuk->insert($data);
        if (!$log) {
            throw new \Exception('Gagal menambahkan log barang baru.');
        }

        session()->setFlashdata('message', 'Berhasil menambahkan request barang masuk.');
        return redirect()->to(base_url('barang/masuk/laporan'));
    } catch (\Exception $e) {
        log_message('error', $e->getMessage());
        session()->setFlashdata('error', 'Error menambahkan penomoran inventaris.');
        return redirect()->back();
    }
}

    public function laporan()
    {
        $data = [
            'title' => $this->title,
            'barang' => $this->tBarangMasuk->list_process(3),
        ];
        return view('pages/master/barang/masuk/laporan/index', $data);
    }

    public function detailLaporan($id)
    {
        $info = $this->tBarangMasuk->findBarangMasuk($id);
        $inventaris = $this->tBarangInv->where('tbi_tbm_id', $id)->findAll();
        $data = [
            'title' => $this->title,
            'barang' => $this->mBarang->getBarangInfoById($info['tb_id']),
            'histories' => $this->tLogBarangMasuk->getAllLog($id),
            'room' => $this->tBarangMasuk->findBarangMasuk($id),
            'category' => $this->mBarang->getAllBarang(),
            'inventaris' => $inventaris,
        ];
        return view('pages/master/barang/masuk/laporan/detail', $data);
    }

    public function delete($id)
    {
        $document = $this->tBarangMasuk->find($id);
        if (!$document) {
            session()->setFlashdata('error', 'Data tidak ditemukan');
            return redirect()->to(base_url('barang/masuk'));
        }

        $this->tBarangInv->where('tbi_tbm_id', $id)->delete();
        $this->tBarangMasuk->delete($id);

        session()->setFlashdata('message', 'Request barang masuk berhasil dihapus');
        return redirect()->to(base_url('barang/masuk'));
    }

    public function getInvetarisById($id)
    {
        $documents = $this->tBarangInv->where('tbi_tbm_id', $id)->findAll();
        return $this->response->setJSON($documents);
    }

    public function listPengembalian()
    {
        $data = [
            'title' => $this->title,
            'inventaris' => $this->tBarangInv->getAllPakaiInventaris(),
        ];
        return view('pages/master/barang/masuk/pengembalian/index', $data);
    }

    public function pengembalian($id)
    {
        $info = $this->tBarangInv->getInventarisById($id);
        $data = [
            'title' => $this->title,
            'barang' => $this->mBarang->getBarangInfoById($info['tbi_tb_id']),
            'inventaris' => $this->tBarangInv->find($id),
            'info' => $info,
            'histories' => $this->tLogBarangKeluar->getAllLog($info['tbi_tbk_id']),
        ];
        return view('pages/master/barang/masuk/pengembalian/create', $data);
    }

    public function pengembalianSetuju($id)
    {
        helper(['form', 'url']);
        $action = $this->request->getVar('action');
        $peminjam = $this->tBarangInv->getInventarisById($id);
        $info = $this->tBarangInv->getInventarisById($id);
        $barang = $this->mBarang->getBarangInfoById($info['tbi_tb_id']);        
        $tbi_noinv = $info['tbi_noinv'];
        $nama_user_peminjam = $info['tu_nama'];        

        $keterangan = "Inventaris $tbi_noinv telah dikembalikan oleh $nama_user_peminjam";

        if (!$peminjam) {
            session()->setFlashdata('error', 'pengembalian barang tidak ditemukan');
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
                $info = $this->tBarangInv->getInventarisById($id);
                $data = [
                    'title' => $this->title,
                    'barang' => $this->mBarang->getBarangInfoById($info['tbi_tb_id']),
                    'info' => $info,
                    'histories' => $this->tLogBarangKeluar->getAllLog($info['tbi_tbk_id']),
                    'validation' => $this->validator,
                ];
                session()->setFlashdata('error', 'Gagal melakukan approval peminjaman barang');
                return view('pages/master/barang/masuk/pengembalian/create', $data);
            }
        }
        try {
            $db = \Config\Database::connect();
            $db->transBegin();
            $message = ($action == 'A') ? 'Approve' : 'Reject';
            if ($action == 'A') {
                $data = [
                    "tbi_progress" => 2,
                    "tbi_status" => "Tersedia",
                    "tbi_user_at" => null,
                    "tbi_tbk_id" => null,
                ];
            } else {
            }
            $this->tBarangInv->update($id, $data);
            $info = $this->tBarangInv->getInventarisById($id);
            $dipinjam = $barang['tb_dipinjam'] - 1;
            $stok = $barang['tb_stok'] + 1;
            $dataBarang = [
                'tb_stok' => $stok,
                'tb_dipinjam' => $dipinjam,
            ];
            $this->mBarang->update($barang, $dataBarang);
            $log = [
                "tb_id" => $info['tbi_tb_id'],
                "tlb_username" => $this->userName,
                "tlb_keterangan" => $this->request->getVar('keterangan'),
                "tlb_status" => "Pengembalian",
            ];
            $this->tLogBarang->insert($log);

            $logInventaris = [
                'tbi_id' => $id,
                'hi_username' =>  $this->userName,
                'hi_keterangan' => "Pengembalian",
            ];
            $this->hInventaris->insert($logInventaris);
            $db->transCommit(); // Commit transaction
            session()->setFlashdata('message', 'Berhasil melakukan ' . $message . ' pengembalian barang');
            return redirect()->to(base_url('barang/masuk/pengembalian'));
        } catch (\Exception $e) {
            $db->transRollback(); // rollback data
            log_message('error', $e->getMessage()); // Log the error
            session()->setFlashdata('error', 'Gagal melakukan penyetujuan pengembalian barang');
            return redirect()->back();
        }
    }

    private function generateNextNumber($tbm_date)
    {
        $year = date('Y', strtotime($tbm_date));

        $lastRecord = $this->tBarangInv
            ->select('t_barang_inventaris.*')
            ->join('t_barang_masuk', 't_barang_masuk.tbm_id = t_barang_inventaris.tbi_tbm_id')
            ->where('YEAR(t_barang_masuk.tbm_date)', $year)
            ->whereIn('t_barang_inventaris.tbi_progress', [0, 2])
            ->orderBy('t_barang_inventaris.tbi_nomor', 'DESC')
            ->first();

        if ($lastRecord) {
            $lastNumber = intval($lastRecord['tbi_nomor']);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return $newNumber;
    }

    private function extractNumberFromNoinv($noinv)
    {
        return substr($noinv, -4);
    }

    // save backup with inventaris
    // public function save()
    // {
    //     helper(['form', 'url']);
    //     $validation = $this->validate([
    //         'nama[]' => [
    //             'rules' => 'required',
    //             'errors' => [
    //                 'required' => 'Pemilihan barang harus diisi.'
    //             ]
    //         ],
    //         'vendor[]' => [
    //             'rules' => 'required',
    //             'errors' => [
    //                 'required' => 'Vendor barang harus diisi.'
    //             ]
    //         ],
    //         'merek[]' => [
    //             'rules' => 'required',
    //             'errors' => [
    //                 'required' => 'Pemilihan barang harus diisi.'
    //             ]
    //         ],
    //         'ref' => [
    //             'rules' => 'required',
    //             'errors' => [
    //                 'required' => 'No Memo barang harus diisi.'
    //             ]
    //         ],
    //         'date' => [
    //             'rules' => 'required',
    //             'errors' => [
    //                 'required' => 'Tanggal masuk barang harus diisi.'
    //             ]
    //         ],
    //         'jumlah[]' => [
    //             'rules' => 'required',
    //             'errors' => [
    //                 'required' => 'Jumlah masuk stok barang harus diisi.'
    //             ]
    //         ],
    //         'satuan[]' => [
    //             'rules' => 'required',
    //             'errors' => [
    //                 'required' => 'Satuan harga barang harus diisi.'
    //             ]
    //         ],            
    //     ]);
    //     if (!$validation) {
    //         $data = [
    //             'title' => $this->title,
    //             'category' => $this->mBarang->getAllBarang(),
    //             'merek' => $this->pCommon->getAllMerekBarang(),
    //             'vendor' => $this->pCommon->getAllVendor(),
    //             'validation' => $this->validator,
    //         ];
    //         session()->setFlashdata('error', 'Gagal melakukan penambahan barang. Mohon mengisi form dengan penuh');
    //         return view('pages/master/barang/masuk/create', $data);
    //     }
    //     try {
    //         $tbm_jumlahmasuk = $this->request->getVar('jumlah');
    //         $tbm_satuan = str_replace('.', '', $this->request->getVar('satuan'));
    //         $tbm_jumlahharga = $tbm_jumlahmasuk * $tbm_satuan;
    //         $tb_id = $this->request->getVar('nama');
    //         $barang = $this->mBarang->getBarangInfoById($tb_id);
    //         if (!$barang) {
    //             throw new \Exception('Barang tidak ditemukan.');
    //         }
    //         $tb_kode = $barang['tb_kode'];
    //         if ($barang['tb_jenis'] === 'NON - ATK') {
    //             $dataDocument = [
    //                 "tb_id" => $tb_id,
    //                 "tbm_keterangan" => $this->request->getVar('desc'),
    //                 "tbm_merek" => $this->request->getVar('merek'),
    //                 "tbm_kantor" => $this->request->getVar('kantor'),
    //                 "tbm_jumlahmasuk" => $tbm_jumlahmasuk,
    //                 "tbm_jumlahharga" => $tbm_jumlahharga,
    //                 "tbm_noorder" => $this->request->getVar('ref'),
    //                 "tbm_date" => $this->request->getVar('date'),
    //                 "tbm_satuan" => $tbm_satuan,
    //                 "tbm_useride" => $this->userID,
    //                 "tbm_status" => "Menunggu"
    //             ];
    //             $document = $this->tBarangMasuk->insert($dataDocument);
    //             if (!$document) {
    //                 throw new \Exception('Gagal menambahkan request barang masuk.');
    //             }

    //             $all_noinv = $this->request->getVar();
    //             $all_namainv = $this->request->getVar();
    //             $all_kondisi = $this->request->getVar();
    //             $all_noseri = $this->request->getVar();

    //             if (!empty($all_noinv) && !empty($all_namainv) && !empty($all_kondisi) && !empty($all_noseri)) {
    //                 $noinv = [];
    //                 $namainv = [];
    //                 $kondisi = [];
    //                 $noseri = [];
    //                 foreach ($all_noinv as $key => $value) {
    //                     if (strpos($key, 'noinv-') === 0) {
    //                         $noinv[] = $value;
    //                     }
    //                     if (strpos($key, 'namainv-') === 0) {
    //                         $namainv[] = $value;
    //                     }
    //                     if (strpos($key, 'kondisi-') === 0) {
    //                         $kondisi[] = $value;
    //                     }
    //                     if (strpos($key, 'noseri-') === 0) {
    //                         $noseri[] = $value;
    //                     }
    //                 }
    //                 if (count($noinv) == count($namainv) && count($namainv) == count($kondisi) && count($kondisi) == count($noseri)) {
    //                     foreach ($noinv as $index => $value) {                            
    //                         if (!empty($value)) {
    //                             $newNumber = $this->extractNumberFromNoinv($value);
    //                         } else {
    //                             $tbm_kantor = $this->request->getVar('kantor');
    //                             $tbm_date = $this->request->getVar('date');
    //                             $year = date('y', strtotime($tbm_date));

    //                             $newNumber = $this->generateNextNumber($tbm_date);
    //                             $value = "{$tbm_kantor}.{$tb_kode}.{$year}.{$newNumber}";
    //                         }

    //                         $dataInventaris = [
    //                             "tbi_tb_id" => $this->request->getVar('nama'),
    //                             "tbi_tbm_id" => $document,
    //                             "tbi_noinv" => $value,
    //                             "tbi_namainv" => $namainv[$index],
    //                             "tbi_kondisi" => $kondisi[$index],
    //                             "tbi_noseri" => $noseri[$index],
    //                             "tbi_nomor" => $newNumber,
    //                             "tbi_status" => "Tunggu Persetujuan"
    //                         ];
    //                         $this->tBarangInv->insert($dataInventaris);
    //                     }
    //                 } else {
    //                     session()->setFlashdata('error', 'Data inventaris tidak lengkap.');
    //                     session()->setFlashdata('form_data', $this->request->getPost());
    //                     return redirect()->back()->withInput();
    //                 }
    //             } else {
    //                 session()->setFlashdata('error', 'Data inventaris tidak tersedia.');
    //                 return redirect()->back();
    //             }
    //         } else {
    //             $dataDocument = [
    //                 "tb_id" => $tb_id,
    //                 "tbm_keterangan" => $this->request->getVar('desc'),
    //                 "tbm_merek" => $this->request->getVar('merek'),
    //                 "tbm_kantor" => "1.KP",
    //                 "tbm_jumlahmasuk" => $tbm_jumlahmasuk,
    //                 "tbm_jumlahharga" => $tbm_jumlahharga,
    //                 "tbm_noorder" => $this->request->getVar('ref'),
    //                 "tbm_date" => $this->request->getVar('date'),
    //                 "tbm_satuan" => $tbm_satuan,
    //                 "tbm_useride" => $this->userID,
    //                 "tbm_status" => "Menunggu"
    //             ];
    //             $document = $this->tBarangMasuk->insert($dataDocument);
    //             if (!$document) {
    //                 throw new \Exception('Gagal menambahkan request barang masuk.');
    //             }
    //         }
    //         $data = [
    //             'tbm_id' => $document,
    //             'tlbm_username' => $this->userName,
    //             'tlbm_keterangan' => 'Berhasil menambahkan request barang masuk',
    //         ];
    //         $log = $this->tLogBarangMasuk->insert($data);
    //         if (!$log) {
    //             throw new \Exception('Gagal menambahkan log barang baru.');
    //         }
    //         session()->setFlashdata('message', 'Berhasil menambahkan request barang masuk.');
    //         return redirect()->to(base_url('barang/masuk'));
    //     } catch (\Exception $e) {
    //         log_message('error', $e->getMessage());
    //         session()->setFlashdata('error', 'Error menambahkan request barang masuk.');
    //         return redirect()->back();
    //     }
    // }

    // update backup with inventaris
    // public function update($id)
    // {
    //     helper(['form', 'url']);
    //     $validation = $this->validate([
    //         'nama' => [
    //             'rules' => 'required',
    //             'errors' => [
    //                 'required' => 'Pemilihan barang harus diisi.'
    //             ]
    //         ],
    //         'ref' => [
    //             'rules' => 'required',
    //             'errors' => [
    //                 'required' => 'No Memo barang harus diisi.'
    //             ]
    //         ],
    //         'date' => [
    //             'rules' => 'required',
    //             'errors' => [
    //                 'required' => 'Tanggal masuk barang harus diisi.'
    //             ]
    //         ],            
    //         'satuan' => [
    //             'rules' => 'required',
    //             'errors' => [
    //                 'required' => 'Satuan harga barang harus diisi.'
    //             ]
    //         ],
    //         'jumlah' => [
    //             'rules' => 'required',
    //             'errors' => [
    //                 'required' => 'Jumlah masuk stok barang harus diisi.'
    //             ]
    //         ],
    //     ]);
    //     if (!$validation) {
    //         $info = $this->tBarangMasuk->findBarangMasuk($id);
    //         $inventaris = $this->tBarangInv->where('tbi_tbm_id', $id)->findAll();
    //         $data = [
    //             'title' => $this->title,
    //             'barang' => $this->mBarang->getBarangInfoById($info['tb_id']),
    //             'histories' => $this->tLogBarangMasuk->getAllLog($id),
    //             'room' => $this->tBarangMasuk->findBarangMasuk($id),
    //             'merek' => $this->pCommon->getAllMerekBarang(),
    //             'atk' => $this->mBarang->getAllBarangATK(),
    //             'nonatk' => $this->mBarang->getAllBarangNONATK(),
    //             'category' => $this->mBarang->getAllBarang(),
    //             'kantor' => $this->pBranch->getAllBranchCode(),
    //             'vendor' => $this->pCommon->getAllVendor(),
    //             'inventaris' => $inventaris,
    //             'validation' => $this->validator,
    //         ];
    //         session()->setFlashdata('error', 'Gagal melakukan pembaruan barang.');
    //         return view('pages/master/barang/masuk/edit', $data);
    //     }
    //     try {
    //         $tbm_jumlahmasuk = $this->request->getVar('jumlah');
    //         $tbm_satuan = str_replace('.', '', $this->request->getVar('satuan'));
    //         $tbm_jumlahharga = $tbm_jumlahmasuk * $tbm_satuan;
    //         $tbm_kantor = $this->request->getVar('kantor');
    //         $tbm_date = $this->request->getVar('date');
    //         $year = date('y', strtotime($tbm_date));
    //         $dataDocument = [
    //             "tb_id" => $this->request->getVar('nama'),
    //             "tbm_keterangan" => $this->request->getVar('desc'),
    //             "tbm_merek" => $this->request->getVar('merek'),
    //             "tbm_kantor" => $tbm_kantor,
    //             "tbm_jumlahmasuk" => $tbm_jumlahmasuk,
    //             "tbm_jumlahharga" => $tbm_jumlahharga,
    //             "tbm_noorder" => $this->request->getVar('ref'),
    //             "tbm_date" => $tbm_date,
    //             "tbm_satuan" => $tbm_satuan,
    //             "tbm_userupde" => $this->userID,
    //             "tbm_updated_at" => date('Y-m-d H:i:s'),
    //         ];
    //         $document = $this->tBarangMasuk->update($id, $dataDocument);
    //         if (!$document) {
    //             throw new \Exception('Gagal memperbarui barang masuk.');
    //         }
    //         $this->tBarangInv->where('tbi_tbm_id', $id)->delete();

    //         $all_noinv = $this->request->getVar();
    //         $all_namainv = $this->request->getVar();
    //         $all_kondisi = $this->request->getVar();
    //         $all_noseri = $this->request->getVar();

    //         
}