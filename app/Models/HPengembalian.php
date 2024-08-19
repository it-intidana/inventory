<?php

namespace App\Models;

use CodeIgniter\Model;

class HPengembalian extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'h_pengembalian';
    protected $primaryKey = 'hp_id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['hp_id', 'tbi_id', 'tb_id', 'tbk_id', 'hp_username', 'hp_keterangan', 'hp_divisi', 'hp_start_date', 'hp_end_date', 'hp_approve', 'hp_created_at'];
    public function getAllLog()
    {
        return $this->db->table('h_pengembalian')
            ->join('m_barang', 'm_barang.tb_id = h_pengembalian.tb_id', 'left')
            ->join('t_barang_inventaris', 't_barang_inventaris.tbi_id = h_pengembalian.tbi_id', 'left')
            ->join('t_users', 't_users.tu_id = h_pengembalian.hp_approve', 'left')
            ->join('t_users AS user', 'user.tu_id = h_pengembalian.hp_username', 'left')
            ->join('p_common', 'p_common.pc_fieldcd = h_pengembalian.hp_divisi', 'left')
            ->select('h_pengembalian.*, m_barang.*, t_barang_inventaris.*, t_users.*, user.tu_nama as username, p_common.*')
            ->orderBy('hp_created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getLogById($id)
    {
        return $this->db->table('h_pengembalian')
            ->join('m_barang', 'm_barang.tb_id = h_pengembalian.tb_id', 'left')
            ->join('t_barang_keluar', 't_barang_keluar.tbk_id = h_pengembalian.tbk_id', 'left')
            ->join('t_barang_inventaris', 't_barang_inventaris.tbi_id = h_pengembalian.tbi_id', 'left')
            ->join('t_users', 't_users.tu_id = h_pengembalian.hp_approve', 'left')
            ->join('t_users AS user', 'user.tu_id = h_pengembalian.hp_username', 'left')
            ->join('p_common', 'p_common.pc_fieldcd = h_pengembalian.hp_divisi', 'left')
            ->select('h_pengembalian.*, m_barang.*, t_barang_inventaris.*, t_barang_keluar.*, t_users.*, user.tu_nama as username, p_common.*')
            ->orderBy('hp_created_at', 'DESC')
            ->where('hp_id', $id)
            ->get()
            ->getRowArray();
    }
}
