<?php

namespace App\Models;

use CodeIgniter\Model;

class TMintaBarang extends Model
{
    protected $DBGroup = 'default';
    protected $table = 't_minta_barang';
    protected $primaryKey = 'tmb_id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'tmb_id',
        'tb_id',
        'tmb_divisi',
        'tmb_nama',
        'tmb_jumlah',
        'tmb_keperluan',
        'tmb_start_date',
        'tmb_useride',
        'tmb_userupde',
        'tmb_progress',
        'tmb_active',
        'tmb_status',
        'tmb_created_at',
        'tmb_updated_at'
    ];

    public function findPeminjamRoom($id)
    {
        return $this->db->table('t_minta_barang')
            ->where('tmb_id', $id)
            ->join('m_barang', 'm_barang.tb_id = t_minta_barang.tb_id')
            ->join('p_common', 'p_common.pc_fieldcd = t_minta_barang.tmb_divisi')
            ->join('p_common as pJenis', 'pJenis.pc_fieldcd = m_barang.tb_jenis')
            ->join('p_common as pKategori', 'pKategori.pc_fieldcd = m_barang.tb_category')
            ->join('t_users', 't_users.tu_id = t_minta_barang.tmb_useride')
            ->join('t_users as user', 'user.tu_id = t_minta_barang.tmb_userupde', 'left')
            ->select('t_minta_barang.*, p_common.*, m_barang.*, t_users.*, user.tu_nama as user_update, pJenis.pc_descrip as pc_jenis, pKategori.pc_descrip as pc_kategori')
            ->orderBy('tmb_id', 'DESC')
            ->get()
            ->getRowArray();
    }

    public function findATK($id)
    {
        return $this->db->table('t_minta_barang')
            ->where('m_barang.tb_id', $id)
            ->where('m_barang.tb_jenis', "ATK - ART")
            ->where('tmb_progress', 3)
            ->join('m_barang', 'm_barang.tb_id = t_minta_barang.tb_id')
            ->join('p_common', 'p_common.pc_fieldcd = t_minta_barang.tmb_divisi')
            ->join('t_users', 't_users.tu_id = t_minta_barang.tmb_useride')
            ->join('t_users as user', 'user.tu_id = t_minta_barang.tmb_userupde', 'left')
            ->select('t_minta_barang.*, p_common.*, m_barang.*, t_users.*, user.tu_nama as user_update')
            ->orderBy('tmb_id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getAllPeminjamRoom($id, $department, $level)
    {
        $pCommon = new PCommonModel();
        if ($pCommon->checkBarangAccess($department)) {
            return $this->db->table('t_minta_barang')
                ->orderBy('tmb_id', 'DESC')
                ->join('m_barang', 'm_barang.tb_id = t_minta_barang.tb_id')
                ->join('p_common', 'p_common.pc_fieldcd = t_minta_barang.tmb_divisi')
                ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
                ->join('t_users', 't_users.tu_id = t_minta_barang.tmb_useride')
                ->join('t_users as user', 'user.tu_id = t_minta_barang.tmb_userupde', 'left')
                ->select('t_minta_barang.*, p_common.*, m_barang.*, t_users.*, user.tu_nama as user_update, pCommon.pc_descrip as pc_jenis')
                ->where('tmb_active', 1)
                ->get()
                ->getResultArray();
        } else if ($pCommon->kadivAkses($level)) {
            return $this->db->table('t_minta_barang')
                ->orderBy('tmb_id', 'DESC')
                ->join('m_barang', 'm_barang.tb_id = t_minta_barang.tb_id')
                ->join('p_common', 'p_common.pc_fieldcd = t_minta_barang.tmb_divisi')
                ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
                ->join('t_users', 't_users.tu_id = t_minta_barang.tmb_useride')
                ->join('t_users as user', 'user.tu_id = t_minta_barang.tmb_userupde', 'left')
                ->select('t_minta_barang.*, p_common.*, m_barang.*, t_users.*, user.tu_nama as user_update, pCommon.pc_descrip as pc_jenis')
                ->where('tmb_active', 1)
                ->where('tmb_divisi', $department)
                ->get()
                ->getResultArray();
        } else {
            return $this->db->table('t_minta_barang')
                ->orderBy('tmb_id', 'DESC')
                ->join('m_barang', 'm_barang.tb_id = t_minta_barang.tb_id')
                ->join('p_common', 'p_common.pc_fieldcd = t_minta_barang.tmb_divisi')
                ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
                ->join('t_users', 't_users.tu_id = t_minta_barang.tmb_useride')
                ->join('t_users as user', 'user.tu_id = t_minta_barang.tmb_userupde', 'left')
                ->select('t_minta_barang.*, p_common.*, m_barang.*, t_users.*, user.tu_nama as user_update, pCommon.pc_descrip as pc_jenis')
                ->where('tmb_active', 1)
                ->where('tmb_useride', $id)
                ->get()
                ->getResultArray();
        }
    }

    public function list_approve($progress)
    {        
            return $this->db->table('t_minta_barang')
                ->join('m_barang', 'm_barang.tb_id = t_minta_barang.tb_id')
                ->join('p_common', 'p_common.pc_fieldcd = t_minta_barang.tmb_divisi')
                ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
                ->join('t_users', 't_users.tu_id = t_minta_barang.tmb_useride')
                ->join('t_users as user', 'user.tu_id = t_minta_barang.tmb_userupde', 'left')
                ->select('t_minta_barang.*, p_common.*, m_barang.*, t_users.*, user.tu_nama as user_update, pCommon.pc_descrip as pc_jenis')
                ->orderBy('tmb_id', 'DESC')
                ->whereIn('tmb_progress', [$progress])
                ->where('tmb_active', 1)
                ->get()
                ->getResultArray();        
    }

    public function listga($department)
    {
        $pCommon = new PCommonModel();
        $subquery = $this->db->table('t_barang_inventaris')
            ->select('tbi_tb_id')
            ->getCompiledSelect();

        if ($pCommon->checkBarangAccess($department)) {
            return $this->db->table('t_minta_barang')
                ->join('m_barang', 'm_barang.tb_id = t_minta_barang.tb_id')
                ->join('p_common', 'p_common.pc_fieldcd = t_minta_barang.tmb_divisi')
                ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
                ->join('t_users', 't_users.tu_id = t_minta_barang.tmb_useride')
                ->where('tmb_active', 1)
                ->join('t_users as user', 'user.tu_id = t_minta_barang.tmb_userupde', 'left')
                ->select('t_minta_barang.*, p_common.*, m_barang.*, t_users.*, user.tu_nama as user_update, pCommon.pc_descrip as pc_jenis')
                ->orderBy('tmb_id', 'DESC')
                ->groupStart()
                ->groupStart()
                ->where("m_barang.tb_id NOT IN ($subquery)", null, false)
                ->where('tmb_progress', 0)
                ->where('tmb_active', 1)
                ->groupEnd()
                ->orGroupStart()
                ->where("m_barang.tb_id IN ($subquery)", null, false)
                ->where('tmb_progress', 1)
                ->orWhere('tmb_progress', 2)
                ->where('tmb_active', 1)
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
            return $this->db->table('t_minta_barang')
                ->join('m_barang', 'm_barang.tb_id = t_minta_barang.tb_id')
                ->join('p_common', 'p_common.pc_fieldcd = t_minta_barang.tmb_divisi')
                ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
                ->join('t_users', 't_users.tu_id = t_minta_barang.tmb_useride')
                ->join('t_users as user', 'user.tu_id = t_minta_barang.tmb_userupde', 'left')
                ->select('t_minta_barang.*, p_common.*, m_barang.*, t_users.*, user.tu_nama as user_update, pCommon.pc_descrip as pc_jenis')
                ->where('tmb_active', 0)
                ->orderBy('tmb_created_at', 'DESC')
                ->get()
                ->getResultArray();
        } else if ($pCommon->kadivAkses($level)) {
            return $this->db->table('t_minta_barang')
                ->join('m_barang', 'm_barang.tb_id = t_minta_barang.tb_id')
                ->join('p_common', 'p_common.pc_fieldcd = t_minta_barang.tmb_divisi')
                ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
                ->join('t_users', 't_users.tu_id = t_minta_barang.tmb_useride')
                ->join('t_users as user', 'user.tu_id = t_minta_barang.tmb_userupde', 'left')
                ->select('t_minta_barang.*, p_common.*, m_barang.*, t_users.*, user.tu_nama as user_update, pCommon.pc_descrip as pc_jenis')
                ->where('tmb_active', 0)
                ->where('tmb_divisi', $department)
                ->orderBy('tmb_created_at', 'DESC')
                ->get()
                ->getResultArray();
        } else {
            return $this->db->table('t_minta_barang')
                ->join('m_barang', 'm_barang.tb_id = t_minta_barang.tb_id')
                ->join('p_common', 'p_common.pc_fieldcd = t_minta_barang.tmb_divisi')
                ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
                ->join('t_users', 't_users.tu_id = t_minta_barang.tmb_useride')
                ->join('t_users as user', 'user.tu_id = t_minta_barang.tmb_userupde', 'left')
                ->select('t_minta_barang.*, p_common.*, m_barang.*, t_users.*, user.tu_nama as user_update, pCommon.pc_descrip as pc_jenis')
                ->where('tmb_useride', $id)
                ->where('tmb_active', 0)
                ->orderBy('tmb_created_at', 'DESC')
                ->get()
                ->getResultArray();
        }
    }

    public function riwayatPinjam($startDate, $endDate, $status, $barang, $divisi, $id, $department, $level)
    {
        $pCommon = new PCommonModel();
        if ($pCommon->checkBarangAccess($department)) {
            $query = $this->db->table('t_minta_barang')
                ->join('m_barang', 'm_barang.tb_id = t_minta_barang.tb_id')
                ->join('p_common', 'p_common.pc_fieldcd = t_minta_barang.tmb_divisi')
                ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
                ->join('t_users', 't_users.tu_id = t_minta_barang.tmb_useride')
                ->join('t_users as user', 'user.tu_id = t_minta_barang.tmb_userupde', 'left')
                ->select('t_minta_barang.*, p_common.*, m_barang.*, t_users.*, user.tu_nama as user_update, pCommon.pc_descrip as pc_jenis')
                ->where('tmb_active', 0)
                ->orderBy('tmb_created_at', 'DESC');

            if (!empty($startDate)) {
                $query->where('tmb_start_date >=', $startDate);
            }

            if (!empty($endDate)) {
                $query->where('tmb_start_date <=', $endDate);
            }

            if (!empty($status)) {
                if ($status === 'Semua') {
                    $query = $query->whereIn('tmb_status', ['Selesai', 'Dibatalkan', 'Reject']);
                } else {
                    $query->where('tmb_status', $status);
                }
            }

            if (!empty($barang) && $barang != '0') {
                $query->where('t_minta_barang.tb_id', $barang);
            }

            if (!empty($divisi) && $divisi != '0') {
                $query->where('t_minta_barang.tmb_divisi', $divisi);
            }

            $query->orderBy('t_minta_barang.tmb_updated_at', 'DESC');
            return $query->get()->getResultArray();
        } else if ($pCommon->kadivAkses($level)) {
            $query = $this->db->table('t_minta_barang')
                ->join('m_barang', 'm_barang.tb_id = t_minta_barang.tb_id')
                ->join('p_common', 'p_common.pc_fieldcd = t_minta_barang.tmb_divisi')
                ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
                ->join('t_users', 't_users.tu_id = t_minta_barang.tmb_useride')
                ->join('t_users as user', 'user.tu_id = t_minta_barang.tmb_userupde', 'left')
                ->select('t_minta_barang.*, p_common.*, m_barang.*, t_users.*, user.tu_nama as user_update, pCommon.pc_descrip as pc_jenis')
                ->where('tmb_active', 0)
                ->where('tmb_divisi', $department)
                ->orderBy('tmb_created_at', 'DESC');

            if (!empty($startDate)) {
                $query->where('tmb_start_date >=', $startDate);
            }

            if (!empty($endDate)) {
                $query->where('tmb_start_date <=', $endDate);
            }

            if (!empty($status)) {
                if ($status === 'Semua') {
                    $query = $query->whereIn('tmb_status', ['Selesai', 'Dibatalkan', 'Reject']);
                } else {
                    $query->where('tmb_status', $status);
                }
            }

            if (!empty($barang) && $barang != '0') {
                $query->where('t_minta_barang.tb_id', $barang);
            }

            if (!empty($divisi) && $divisi != '0') {
                $query->where('t_minta_barang.tmb_divisi', $divisi);
            }

            $query->orderBy('t_minta_barang.tmb_updated_at', 'DESC');
            return $query->get()->getResultArray();
        } else {
            $query = $this->db->table('t_minta_barang')
                ->join('m_barang', 'm_barang.tb_id = t_minta_barang.tb_id')
                ->join('p_common', 'p_common.pc_fieldcd = t_minta_barang.tmb_divisi')
                ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
                ->join('t_users', 't_users.tu_id = t_minta_barang.tmb_useride')
                ->join('t_users as user', 'user.tu_id = t_minta_barang.tmb_userupde', 'left')
                ->select('t_minta_barang.*, p_common.*, m_barang.*, t_users.*, user.tu_nama as user_update, pCommon.pc_descrip as pc_jenis')
                ->where('tmb_useride', $id)
                ->where('tmb_active', 0)
                ->orderBy('tmb_created_at', 'DESC');

            if (!empty($startDate)) {
                $query->where('tmb_start_date >=', $startDate);
            }

            if (!empty($endDate)) {
                $query->where('tmb_start_date <=', $endDate);
            }

            if (!empty($status)) {
                if ($status === 'Semua') {
                    $query = $query->whereIn('tmb_status', ['Selesai', 'Dibatalkan', 'Reject']);
                } else {
                    $query->where('tmb_status', $status);
                }
            }

            if (!empty($barang) && $barang != '0') {
                $query->where('t_minta_barang.tb_id', $barang);
            }

            if (!empty($divisi) && $divisi != '0') {
                $query->where('t_minta_barang.tmb_divisi', $divisi);
            }

            $query->orderBy('t_minta_barang.tmb_updated_at', 'DESC');
            return $query->get()->getResultArray();
        }
    }
}
