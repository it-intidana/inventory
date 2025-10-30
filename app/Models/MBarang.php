<?php

namespace App\Models;

use CodeIgniter\Model;

class MBarang extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'm_barang';
    protected $primaryKey = 'tb_id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'tb_id',
        'tb_name',
        'tb_desc',
        'tb_category',
        'tb_jenis',
        'tb_kode',
        'tb_minstok',
        'tb_stok',
        'tb_dipinjam',
        'tb_useride',
        'tb_userupde',
        'tb_created_at',
        'tb_updated_at',
        'tb_deleted_at'
    ];

    public function listBarang()
    {
        return $this->db->table('m_barang')
            ->join('t_users', 't_users.tu_id = m_barang.tb_useride')
            ->join('t_users as t_users2', 't_users2.tu_id = m_barang.tb_userupde', 'left')
            ->join('p_common', 'p_common.pc_fieldcd = m_barang.tb_category')
            ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
            ->where('tb_deleted_at', null)
            ->select('tb_id, tb_name, tb_desc, tb_category, tb_kode, tb_jenis, tb_minstok, tb_stok, tb_dipinjam, tb_created_at, tb_updated_at, t_users.tu_nama AS tb_user, t_users2.tu_nama AS td_user_update, tb_deleted_at, p_common.pc_descrip as pc_category, pCommon.pc_descrip as pc_jenis')
            ->orderBy('tb_stok', 'DESC')
            ->get()->getResultArray();
    }

    public function getAllBarang()
    {
        return $this->db->table('m_barang')
            ->where('tb_deleted_at', null)
            ->join('p_common', 'p_common.pc_fieldcd = m_barang.tb_category')
            ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
            ->select('m_barang.*, p_common.pc_descrip as pc_category, pCommon.pc_descrip as pc_jenis')
            ->get()->getResultArray();
    }

    public function getAllBarangATK()
    {
        return $this->db->table('m_barang')
            ->where('tb_stok >', 0)
            ->where('tb_stok != tb_minstok')
            ->join('p_common', 'p_common.pc_fieldcd = m_barang.tb_jenis')
            ->where('tb_deleted_at', null)
            ->where('tb_jenis', "JB1")
            ->get()->getResultArray();
    }

    public function getAllBarangNONATK()
    {
        return $this->db->table('m_barang')
            ->where('tb_stok >', 0)
            ->where('tb_stok != tb_minstok')
            ->join('p_common', 'p_common.pc_fieldcd = m_barang.tb_category')
            ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
            ->where('tb_deleted_at', null)
            ->where('tb_jenis', "JB2")
            ->select('m_barang.*, p_common.pc_descrip as pc_category, pCommon.pc_descrip as pc_jenis')
            ->get()->getResultArray();
    }

    public function getLaporanATK()
    {
        return $this->db->table('m_barang')            
            ->join('p_common', 'p_common.pc_fieldcd = m_barang.tb_category')
            ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
            ->where('tb_deleted_at', null)
            ->where('tb_jenis', "JB1")
            ->select('m_barang.*, p_common.pc_descrip as pc_category, pCommon.pc_descrip as pc_jenis')
            ->get()->getResultArray();
    }

    public function getLaporanNONATK()
    {
        return $this->db->table('m_barang')            
            ->join('p_common', 'p_common.pc_fieldcd = m_barang.tb_category')
            ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
            ->where('tb_deleted_at', null)
            ->where('tb_jenis', "JB2")
            ->select('m_barang.*, p_common.pc_descrip as pc_category, pCommon.pc_descrip as pc_jenis')
            ->get()->getResultArray();
    }

    public function getAllBarangStok()
    {
        return $this->db->table('m_barang')
            ->where('tb_stok >', 0)
            ->where('tb_stok != tb_minstok')
            ->join('p_common', 'p_common.pc_fieldcd = m_barang.tb_jenis')
            ->select('m_barang.*, p_common.pc_descrip as pc_jenis')
            ->where('tb_deleted_at', null)
            ->get()->getResultArray();
    }

    public function getListStokBarang()
    {
        return $this->db->table('m_barang')
            ->join('t_users', 't_users.tu_id = m_barang.tb_useride')
            ->join('t_users as t_users2', 't_users2.tu_id = m_barang.tb_userupde', 'left')
            ->where('tb_stok >', 'tb_minstok')
            ->where('tb_deleted_at', null)
            ->select('tb_id, tb_name, tb_desc, tb_category, tb_kode, tb_jenis, tb_minstok, tb_stok, tb_dipinjam, tb_created_at, tb_updated_at, t_users.tu_nama AS tb_user, t_users2.tu_nama AS td_user_update, tb_deleted_at')
            ->orderBy('tb_id', 'DESC')
            ->get()->getResultArray();
    }

    public function getBarangInfoById($id)
    {
        return $this->db->table('m_barang')
            ->join('t_users', 't_users.tu_id = m_barang.tb_useride')
            ->join('p_common', 'p_common.pc_fieldcd = m_barang.tb_category')
            ->join('p_common as pCommon', 'pCommon.pc_fieldcd = m_barang.tb_jenis')
            ->select('tb_id, tb_name, tb_desc, tb_stok, tb_dipinjam, tb_minstok, tb_category, tb_kode, tb_jenis, tb_created_at, tb_updated_at, t_users.tu_nama AS tb_user, p_common.pc_descrip as pc_category, pCommon.pc_descrip as pc_jenis')
            ->where('tb_id', $id)
            ->get()
            ->getRowArray();
    }

    public function listBarangInventaris()
    {
        return $this->db->table('m_barang')
            ->join('t_users', 't_users.tu_id = m_barang.tb_useride')
            ->join('t_users as t_users2', 't_users2.tu_id = m_barang.tb_userupde', 'left')
            ->join('t_barang_inventaris', 't_barang_inventaris.tbi_tb_id = m_barang.tb_id', 'left')
            ->where('m_barang.tb_deleted_at', null)
            ->where('m_barang.tb_stok !=', 0)
            ->groupBy('tb_id')
            ->select('m_barang.tb_id, m_barang.tb_name, m_barang.tb_desc, m_barang.tb_category, m_barang.tb_kode, m_barang.tb_jenis, m_barang.tb_minstok, m_barang.tb_stok, m_barang.tb_dipinjam, m_barang.tb_created_at, m_barang.tb_updated_at, t_users.tu_nama AS tb_user, t_users2.tu_nama AS td_user_update, m_barang.tb_deleted_at')
            ->orderBy('m_barang.tb_id', 'DESC')
            ->get()->getResultArray();
    }
}
