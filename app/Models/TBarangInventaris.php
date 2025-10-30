<?php

namespace App\Models;

use CodeIgniter\Model;

class TBarangInventaris extends Model
{
    protected $DBGroup = 'default';
    protected $table = 't_barang_inventaris';
    protected $primaryKey = 'tbi_id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['tbi_id', 'tbi_tb_id', 'tbi_tbm_id', 'tbi_tbk_id', 'tbi_user_at', 'tbi_noinv', 'tbi_namainv', 'tbi_kondisi', 'tbi_noseri', 'tbi_nomor', 'tbi_progress', 'tbi_active', 'tbi_status'];

    public function getAllInventaris()
    {
        return $this->db->table('t_barang_inventaris')
            ->select('t_barang_inventaris.*, t_users.tu_nama, m_barang.tb_name, t_barang_masuk.tbm_merek')
            ->join('t_users', 't_users.tu_id = t_barang_inventaris.tbi_user_at', 'left')
            ->join('t_barang_masuk', 't_barang_masuk.tbm_id = t_barang_inventaris.tbi_tbm_id', 'left')
            ->join('m_barang', 'm_barang.tb_id = t_barang_inventaris.tbi_tb_id', 'left')
            ->groupStart()
            ->where('tbi_progress', 2)
            ->orWhere('tbi_progress', 3)
            ->orWhere('tbi_progress', 4)
            ->groupEnd()
            ->orderBy('tbi_noinv', 'asc')
            ->get()
            ->getResultArray();
    }

    public function getInvetarisBarang($id)
    {
        return $this->db->table('t_barang_inventaris')
            ->join('t_users', 't_users.tu_id = t_barang_inventaris.tbi_user_at', 'left')
            ->join('t_barang_keluar', 't_barang_keluar.tbk_id = t_barang_inventaris.tbi_tbk_id', 'left')
            ->groupStart()
            ->where('tbi_progress', 2)
            ->Orwhere('tbi_progress', 4)
            ->groupEnd()
            ->where('tbi_tb_id', $id)
            ->get()
            ->getResultArray();
    }

    public function getInventarisDetail($id)
    {
        return $this->db->table('t_barang_inventaris')
            ->join('t_users', 't_users.tu_id = t_barang_inventaris.tbi_user_at', 'left')
            ->join('t_barang_keluar', 't_barang_keluar.tbk_id = t_barang_inventaris.tbi_tbk_id', 'left')            
            ->where('tbi_tb_id', $id)
            ->select('t_barang_inventaris.*, t_users.*, t_barang_keluar.tbk_username')
            ->get()
            ->getResultArray();
    }

    public function getInventaris($id)
    {
        return $this->db->table('t_barang_inventaris')
            ->select('t_barang_inventaris.*, t_users.tu_nama')
            ->join('t_users', 't_users.tu_id = t_barang_inventaris.tbi_user_at', 'left')
            ->join('t_barang_masuk', 't_barang_masuk.tbm_id = t_barang_inventaris.tbi_tbm_id', 'left')
            ->join('m_barang', 'm_barang.tb_id = t_barang_masuk.tb_id', 'left')
            ->where('tbm_progress', 2)
            ->where('tbi_tb_id', $id)
            ->groupStart()
            ->where('tbi_progress', 2)
            ->Orwhere('tbi_progress', 3)
            ->Orwhere('tbi_progress', 4)
            ->groupEnd()
            ->orderBy('tbi_noinv', 'asc')
            ->get()
            ->getResultArray();
    }

    public function getInventarisUser($id)
    {
        return $this->db->table('t_barang_inventaris')
            ->join('t_users', 't_users.tu_id = t_barang_inventaris.tbi_user_at')
            ->join('p_common', 'p_common.pc_fieldcd = t_users.tu_department_id', 'left')
            ->where('tbi_tbk_id', $id)
            ->get()
            ->getResultArray();
    }

    public function getInventarisByIds($tbiIds)
    {
        return $this->db->table('t_barang_inventaris')
            ->join('t_users', 't_users.tu_id = t_barang_inventaris.tbi_user_at', 'left')
            ->whereIn('tbi_id', $tbiIds)
            ->get()
            ->getResultArray();
    }

    public function getInventarisKeluar($id)
    {
        return $this->db->table('t_barang_inventaris')
            ->select('t_barang_inventaris.*, t_users.tu_nama, t_barang_keluar.tbk_user')
            ->join('t_users', 't_users.tu_id = t_barang_inventaris.tbi_user_at', 'left')
            ->join('t_barang_keluar', 't_barang_keluar.tbk_id = t_barang_inventaris.tbi_tbk_id')
            ->where('t_barang_keluar.tbk_id', $id)
            ->get()
            ->getResultArray();
    }

    public function getReadyInventaris($id)
    {
        return $this->db->table('t_barang_inventaris')
            ->select('t_barang_inventaris.*, t_users.tu_nama')
            ->join('t_users', 't_users.tu_id = t_barang_inventaris.tbi_user_at', 'left')
            ->where('tbi_tb_id', $id)
            ->where('tbi_progress', 2)
            ->where('tbi_status', "Tersedia")
            ->get()
            ->getResultArray();
    }

    public function getAllPakaiInventaris()
    {
        return $this->db->table('t_barang_inventaris')
            ->join('m_barang', 'm_barang.tb_id = t_barang_inventaris.tbi_tb_id')
            ->join('t_users', 't_users.tu_id = t_barang_inventaris.tbi_user_at', 'left')
            ->join('t_barang_keluar', 't_barang_keluar.tbk_id = t_barang_inventaris.tbi_tbk_id', 'left')
            ->join('p_common as dept', 'dept.pc_fieldcd = t_users.tu_department_id', 'left')
            ->join('p_common as level', 'level.pc_fieldcd = t_users.tu_level', 'left')
            ->where('tbi_progress', 4)
            ->select('t_barang_inventaris.*, t_barang_inventaris.tbi_id AS barang_id, m_barang.*, t_users.*, t_barang_keluar.*, dept.pc_descrip as department_name, level.pc_descrip as level_name')
            ->get()
            ->getResultArray();
    }

    public function getInventarisById($id)
    {
        $result = $this->db->table('t_barang_inventaris')
            ->join('m_barang', 'm_barang.tb_id = t_barang_inventaris.tbi_tb_id')
            ->join('t_users', 't_users.tu_id = t_barang_inventaris.tbi_user_at', 'left')
            ->join('t_barang_keluar', 't_barang_keluar.tbk_id = t_barang_inventaris.tbi_tbk_id', 'left')
            ->join('p_common as dept', 'dept.pc_fieldcd = t_users.tu_department_id', 'left')
            ->join('p_common as level', 'level.pc_fieldcd = t_users.tu_level', 'left')
            ->where('t_barang_inventaris.tbi_id', $id)
            ->select('t_barang_inventaris.*, m_barang.*, t_users.*, t_barang_keluar.*, dept.pc_descrip as department_name, level.pc_descrip as level_name')
            ->get()
            ->getRowArray();
        return $result;
    }

    public function getInventarisByTbmId($id)
    {
        return $this->db->table('t_barang_inventaris')
            ->join('t_barang_masuk', 't_barang_masuk.tbm_id = t_barang_inventaris.tbi_tbm_id', 'left')
            ->whereIn('tbi_tbm_id', $id)
            ->orderBy('tbi_noinv', 'asc')
            ->get()
            ->getResultArray();
    }

    public function hasInventory($tb_id)
    {
        return $this->db->table('t_barang_inventaris')
            ->where('tbi_tb_id', $tb_id)
            ->countAllResults() > 0;
    }
}
