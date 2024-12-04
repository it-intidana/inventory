<?php

namespace App\Models;

use CodeIgniter\Model;

class TPeminjamBarang extends Model
{
    protected $DBGroup = 'default';
    protected $table = 't_peminjam_barang';
    protected $primaryKey = 'tpb_id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'tpb_id',
        'tb_id',
        'tbi_id',
        'tpb_divisi',
        'tpb_nama',
        'tpb_jumlah',
        'tpb_keperluan',
        'tpb_start_date',
        'tpb_end_date',
        'tpb_useride',
        'tpb_userupde',
        'tpb_progress',
        'tpb_nip',
        'tpb_active',
        'tpb_status',
        'tpb_created_at',
        'tpb_updated_at'
    ];

    public function findPeminjamRoom($id)
    {
        return $this->db->table('t_peminjam_barang')
            ->where('tpb_id', $id)
            ->join('m_barang', 'm_barang.tb_id = t_peminjam_barang.tb_id')
            ->join('p_common', 'p_common.pc_fieldcd = t_peminjam_barang.tpb_divisi')
            ->join('p_common as pJenis', 'pJenis.pc_fieldcd = m_barang.tb_jenis')
            ->join('p_common as pKategori', 'pKategori.pc_fieldcd = m_barang.tb_category')
            ->join('t_users', 't_users.tu_id = t_peminjam_barang.tpb_useride')
            ->join('t_users as user', 'user.tu_id = t_peminjam_barang.tpb_userupde', 'left')
            ->select('t_peminjam_barang.*, p_common.*, m_barang.*, t_users.*, user.tu_nama as user_update, pJenis.pc_descrip as pc_jenis, pKategori.pc_descrip as pc_kategori')
            ->orderBy('tpb_id', 'DESC')
            ->get()
            ->getRowArray();
    }

    public function findATK($id)
    {
        return $this->db->table('t_peminjam_barang')
            ->where('m_barang.tb_id', $id)
            ->where('m_barang.tb_jenis', "ATK - ART")
            ->where('tpb_progress', 3)
            ->join('m_barang', 'm_barang.tb_id = t_peminjam_barang.tb_id')
            ->join('p_common', 'p_common.pc_fieldcd = t_peminjam_barang.tpb_divisi')
            ->join('t_users', 't_users.tu_id = t_peminjam_barang.tpb_useride')
            ->join('t_users as user', 'user.tu_id = t_peminjam_barang.tpb_userupde', 'left')
            ->select('t_peminjam_barang.*, p_common.*, m_barang.*, t_users.*, user.tu_nama as user_update')
            ->orderBy('tpb_id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getAllPeminjamRoom($id, $department, $level)
    {
        $pCommon = new PCommonModel();
        if ($pCommon->checkBarangAccess($department)) {
            return $this->db->table('t_peminjam_barang')
                ->orderBy('tpb_id', 'DESC')
                ->join('m_barang', 'm_barang.tb_id = t_peminjam_barang.tb_id')
                ->join('p_common', 'p_common.pc_fieldcd = t_peminjam_barang.tpb_divisi')
                ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
                ->join('t_users', 't_users.tu_id = t_peminjam_barang.tpb_useride')
                ->join('t_users as user', 'user.tu_id = t_peminjam_barang.tpb_userupde', 'left')
                ->select('t_peminjam_barang.*, p_common.*, m_barang.*, t_users.*, user.tu_nama as user_update, pCommon.pc_descrip as pc_jenis')
                ->where('tpb_active', 1)
                ->get()
                ->getResultArray();
        } else if ($pCommon->kadivAkses($level)) {
            return $this->db->table('t_peminjam_barang')
                ->orderBy('tpb_id', 'DESC')
                ->join('m_barang', 'm_barang.tb_id = t_peminjam_barang.tb_id')
                ->join('p_common', 'p_common.pc_fieldcd = t_peminjam_barang.tpb_divisi')
                ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
                ->join('t_users', 't_users.tu_id = t_peminjam_barang.tpb_useride')
                ->join('t_users as user', 'user.tu_id = t_peminjam_barang.tpb_userupde', 'left')
                ->select('t_peminjam_barang.*, p_common.*, m_barang.*, t_users.*, user.tu_nama as user_update, pCommon.pc_descrip as pc_jenis')
                ->where('tpb_active', 1)
                ->where('tpb_divisi', $department)
                ->get()
                ->getResultArray();
        } else {
            return $this->db->table('t_peminjam_barang')
                ->orderBy('tpb_id', 'DESC')
                ->join('m_barang', 'm_barang.tb_id = t_peminjam_barang.tb_id')
                ->join('p_common', 'p_common.pc_fieldcd = t_peminjam_barang.tpb_divisi')
                ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
                ->join('t_users', 't_users.tu_id = t_peminjam_barang.tpb_useride')
                ->join('t_users as user', 'user.tu_id = t_peminjam_barang.tpb_userupde', 'left')
                ->select('t_peminjam_barang.*, p_common.*, m_barang.*, t_users.*, user.tu_nama as user_update, pCommon.pc_descrip as pc_jenis')
                ->where('tpb_active', 1)
                ->where('tpb_useride', $id)
                ->get()
                ->getResultArray();
        }
    }

    public function list_approve($progress, $department)
    {
        $pCommon = new PCommonModel();
        $subquery = $this->db->table('t_barang_inventaris')
            ->select('tbi_tb_id')
            ->getCompiledSelect();

        if ($pCommon->checkBarangAccess($department)) {
            return $this->db->table('t_peminjam_barang')
                ->join('m_barang', 'm_barang.tb_id = t_peminjam_barang.tb_id')
                ->join('p_common', 'p_common.pc_fieldcd = t_peminjam_barang.tpb_divisi')
                ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
                ->join('t_users', 't_users.tu_id = t_peminjam_barang.tpb_useride')
                ->join('t_users as user', 'user.tu_id = t_peminjam_barang.tpb_userupde', 'left')
                ->select('t_peminjam_barang.*, p_common.*, m_barang.*, t_users.*, user.tu_nama as user_update, pCommon.pc_descrip as pc_jenis')
                ->orderBy('tpb_id', 'DESC')
                ->whereIn('tpb_progress', [$progress])
                ->where("m_barang.tb_id IN ($subquery)", null, false)
                ->where('tpb_active', 1)
                ->get()
                ->getResultArray();
        } else {
            return $this->db->table('t_peminjam_barang')
                ->join('m_barang', 'm_barang.tb_id = t_peminjam_barang.tb_id')
                ->join('p_common', 'p_common.pc_fieldcd = t_peminjam_barang.tpb_divisi')
                ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
                ->join('t_users', 't_users.tu_id = t_peminjam_barang.tpb_useride')
                ->join('t_users as user', 'user.tu_id = t_peminjam_barang.tpb_userupde', 'left')
                ->select('t_peminjam_barang.*, p_common.*, m_barang.*, t_users.*, user.tu_nama as user_update, pCommon.pc_descrip as pc_jenis')
                ->orderBy('tpb_id', 'DESC')
                ->where('tpb_divisi', $department)
                ->whereIn('tpb_progress', [$progress])
                ->where("m_barang.tb_id IN ($subquery)", null, false)
                ->where('tpb_active', 1)
                ->get()
                ->getResultArray();
        }
    }

    public function listga($department)
    {
        $pCommon = new PCommonModel();
        $subquery = $this->db->table('t_barang_inventaris')
            ->select('tbi_tb_id')
            ->getCompiledSelect();

        if ($pCommon->checkBarangAccess($department)) {
            return $this->db->table('t_peminjam_barang')
                ->join('m_barang', 'm_barang.tb_id = t_peminjam_barang.tb_id')
                ->join('p_common', 'p_common.pc_fieldcd = t_peminjam_barang.tpb_divisi')
                ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
                ->join('t_users', 't_users.tu_id = t_peminjam_barang.tpb_useride')
                ->where('tpb_active', 1)
                ->join('t_users as user', 'user.tu_id = t_peminjam_barang.tpb_userupde', 'left')
                ->select('t_peminjam_barang.*, p_common.*, m_barang.*, t_users.*, user.tu_nama as user_update, pCommon.pc_descrip as pc_jenis')
                ->orderBy('tpb_id', 'DESC')
                ->groupStart()
                ->groupStart()
                ->where("m_barang.tb_id NOT IN ($subquery)", null, false)
                ->where('tpb_progress', 0)
                ->where('tpb_active', 1)
                ->groupEnd()
                ->orGroupStart()
                ->where("m_barang.tb_id IN ($subquery)", null, false)
                ->where('tpb_progress', 1)
                ->orWhere('tpb_progress', 2)
                ->where('tpb_active', 1)
                ->groupEnd()
                ->groupEnd()
                ->get()
                ->getResultArray();
        }
    }

    public function getLaporanPeminjamRoom($id, $department, $level)
    {
        $pCommon = new PCommonModel();
        if ($pCommon->checkBarangAccess($department)) {
            return $this->db->table('t_peminjam_barang')
                ->join('m_barang', 'm_barang.tb_id = t_peminjam_barang.tb_id')
                ->join('p_common', 'p_common.pc_fieldcd = t_peminjam_barang.tpb_divisi')
                ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
                ->join('t_users', 't_users.tu_id = t_peminjam_barang.tpb_useride')
                ->join('t_users as user', 'user.tu_id = t_peminjam_barang.tpb_userupde', 'left')
                ->select('t_peminjam_barang.*, p_common.*, m_barang.*, t_users.*, user.tu_nama as user_update, pCommon.pc_descrip as pc_jenis')
                ->where('tpb_active', 0)
                ->orderBy('tpb_created_at', 'DESC')
                ->get()
                ->getResultArray();
        } else if ($pCommon->kadivAkses($level)) {
            return $this->db->table('t_peminjam_barang')
                ->join('m_barang', 'm_barang.tb_id = t_peminjam_barang.tb_id')
                ->join('p_common', 'p_common.pc_fieldcd = t_peminjam_barang.tpb_divisi')
                ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
                ->join('t_users', 't_users.tu_id = t_peminjam_barang.tpb_useride')
                ->join('t_users as user', 'user.tu_id = t_peminjam_barang.tpb_userupde', 'left')
                ->select('t_peminjam_barang.*, p_common.*, m_barang.*, t_users.*, user.tu_nama as user_update, pCommon.pc_descrip as pc_jenis')
                ->where('tpb_active', 0)
                ->where('tpb_divisi', $department)
                ->orderBy('tpb_created_at', 'DESC')
                ->get()
                ->getResultArray();
        } else {
            return $this->db->table('t_peminjam_barang')
                ->join('m_barang', 'm_barang.tb_id = t_peminjam_barang.tb_id')
                ->join('p_common', 'p_common.pc_fieldcd = t_peminjam_barang.tpb_divisi')
                ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
                ->join('t_users', 't_users.tu_id = t_peminjam_barang.tpb_useride')
                ->join('t_users as user', 'user.tu_id = t_peminjam_barang.tpb_userupde', 'left')
                ->select('t_peminjam_barang.*, p_common.*, m_barang.*, t_users.*, user.tu_nama as user_update, pCommon.pc_descrip as pc_jenis')
                ->where('tpb_useride', $id)
                ->where('tpb_active', 0)
                ->orderBy('tpb_created_at', 'DESC')
                ->get()
                ->getResultArray();
        }
    }

    public function riwayatPinjam($startDate, $endDate, $status, $barang, $divisi, $id, $department, $level)
    {
        $pCommon = new PCommonModel();
        if ($pCommon->checkBarangAccess($department)) {
            $query = $this->db->table('t_peminjam_barang')
                ->join('m_barang', 'm_barang.tb_id = t_peminjam_barang.tb_id')
                ->join('p_common', 'p_common.pc_fieldcd = t_peminjam_barang.tpb_divisi')
                ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
                ->join('t_users', 't_users.tu_id = t_peminjam_barang.tpb_useride')
                ->join('t_users as user', 'user.tu_id = t_peminjam_barang.tpb_userupde', 'left')
                ->select('t_peminjam_barang.*, p_common.*, m_barang.*, t_users.*, user.tu_nama as user_update, pCommon.pc_descrip as pc_jenis')
                ->where('tpb_active', 0)
                ->orderBy('tpb_created_at', 'DESC');

            if (!empty($startDate)) {
                $query->where('tpb_start_date >=', $startDate);
            }

            if (!empty($endDate)) {
                $query->where('tpb_start_date <=', $endDate);
            }

            if (!empty($status)) {
                if ($status === 'Semua') {
                    $query = $query->whereIn('tpb_status', ['Selesai', 'Dibatalkan', 'Reject']);
                } else {
                    $query->where('tpb_status', $status);
                }
            }

            if (!empty($barang) && $barang != '0') {
                $query->where('t_peminjam_barang.tb_id', $barang);
            }

            if (!empty($divisi) && $divisi != '0') {
                $query->where('t_peminjam_barang.tpb_divisi', $divisi);
            }

            $query->orderBy('t_peminjam_barang.tpb_updated_at', 'DESC');
            return $query->get()->getResultArray();
        } else if ($pCommon->kadivAkses($level)) {
            $query = $this->db->table('t_peminjam_barang')
                ->join('m_barang', 'm_barang.tb_id = t_peminjam_barang.tb_id')
                ->join('p_common', 'p_common.pc_fieldcd = t_peminjam_barang.tpb_divisi')
                ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
                ->join('t_users', 't_users.tu_id = t_peminjam_barang.tpb_useride')
                ->join('t_users as user', 'user.tu_id = t_peminjam_barang.tpb_userupde', 'left')
                ->select('t_peminjam_barang.*, p_common.*, m_barang.*, t_users.*, user.tu_nama as user_update, pCommon.pc_descrip as pc_jenis')
                ->where('tpb_active', 0)
                ->where('tpb_divisi', $department)
                ->orderBy('tpb_created_at', 'DESC');

            if (!empty($startDate)) {
                $query->where('tpb_start_date >=', $startDate);
            }

            if (!empty($endDate)) {
                $query->where('tpb_start_date <=', $endDate);
            }

            if (!empty($status)) {
                if ($status === 'Semua') {
                    $query = $query->whereIn('tpb_status', ['Selesai', 'Dibatalkan', 'Reject']);
                } else {
                    $query->where('tpb_status', $status);
                }
            }

            if (!empty($barang) && $barang != '0') {
                $query->where('t_peminjam_barang.tb_id', $barang);
            }

            if (!empty($divisi) && $divisi != '0') {
                $query->where('t_peminjam_barang.tpb_divisi', $divisi);
            }

            $query->orderBy('t_peminjam_barang.tpb_updated_at', 'DESC');
            return $query->get()->getResultArray();
        } else {
            $query = $this->db->table('t_peminjam_barang')
                ->join('m_barang', 'm_barang.tb_id = t_peminjam_barang.tb_id')
                ->join('p_common', 'p_common.pc_fieldcd = t_peminjam_barang.tpb_divisi')
                ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
                ->join('t_users', 't_users.tu_id = t_peminjam_barang.tpb_useride')
                ->join('t_users as user', 'user.tu_id = t_peminjam_barang.tpb_userupde', 'left')
                ->select('t_peminjam_barang.*, p_common.*, m_barang.*, t_users.*, user.tu_nama as user_update, pCommon.pc_descrip as pc_jenis')
                ->where('tpb_useride', $id)
                ->where('tpb_active', 0)
                ->orderBy('tpb_created_at', 'DESC');

            if (!empty($startDate)) {
                $query->where('tpb_start_date >=', $startDate);
            }

            if (!empty($endDate)) {
                $query->where('tpb_start_date <=', $endDate);
            }

            if (!empty($status)) {
                if ($status === 'Semua') {
                    $query = $query->whereIn('tpb_status', ['Selesai', 'Dibatalkan', 'Reject']);
                } else {
                    $query->where('tpb_status', $status);
                }
            }

            if (!empty($barang) && $barang != '0') {
                $query->where('t_peminjam_barang.tb_id', $barang);
            }

            if (!empty($divisi) && $divisi != '0') {
                $query->where('t_peminjam_barang.tpb_divisi', $divisi);
            }

            $query->orderBy('t_peminjam_barang.tpb_updated_at', 'DESC');
            return $query->get()->getResultArray();
        }
    }
}
