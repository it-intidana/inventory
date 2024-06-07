<?php

namespace App\Models;

use CodeIgniter\Model;

class TBarang extends Model
{
    protected $DBGroup = 'default';
    protected $table = 't_barang';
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
        'tb_minstok',
        'tb_stok',
        'tb_useride',
        'tb_userupde',
        'tb_created_at',
        'tb_updated_at',
        'tb_deleted_at'
    ];

    public function listBarang()
    {
        return $this->db->table('t_barang')
            ->join('t_users', 't_users.tu_id = t_barang.tb_useride')    
            ->join('t_users as t_users2', 't_users2.tu_id = t_barang.tb_userupde', 'left')
            ->where('tb_deleted_at', null)
            ->select('tb_id, tb_name, tb_desc, tb_category, tb_jenis, tb_minstok, tb_stok, tb_created_at, tb_updated_at, t_users.tu_nama AS tb_user, t_users2.tu_nama AS td_user_update, tb_deleted_at')
            ->orderBy('tb_id', 'DESC')
            ->get()->getResultArray();
    }

    public function getAllBarang()
    {
        return $this->db->table('t_barang')
            ->where('tb_deleted_at', null)            
            ->get()->getResultArray();
    }

    public function getAllBarangStok()
    {
        return $this->db->table('t_barang')
            ->where('tb_stok >', 0)
            ->select('tb_id, tb_name')
            ->get()->getResultArray();
    }

    public function getListStokBarang()
    {
        return $this->db->table('t_barang')            
            ->join('t_users', 't_users.tu_id = t_barang.tb_useride')
            ->join('t_users as t_users2', 't_users2.tu_id = t_barang.tb_userupde', 'left')
            ->where('tb_stok >', 0)
            ->where('tb_deleted_at', null)
            ->select('tb_id, tb_name, tb_desc, tb_category, tb_jenis, tb_minstok, tb_stok, tb_created_at, tb_updated_at, t_users.tu_nama AS tb_user, t_users2.tu_nama AS td_user_update, tb_deleted_at')
            ->orderBy('tb_id', 'DESC')
            ->get()->getResultArray();
    }

    public function getBarangInfoById($id)
    {
        return $this->db->table('t_barang')
            ->join('t_users', 't_users.tu_id = t_barang.tb_useride')            
            ->select('tb_id, tb_name, tb_desc, tb_stok, tb_minstok, tb_category, tb_jenis, tb_created_at, tb_updated_at, t_users.tu_nama AS tb_user')
            ->where('tb_id', $id)
            ->get()
            ->getRowArray();
    }

    public function riwayatRuangan($barang, $category)
    {
        $query = $this->db->table('t_barang');                

        if (!empty($startDate)) {
            $query->where('tb_created_at >=', $startDate);
        }

        if (!empty($endDate)) {
            $query->where('tb_created_at <=', $endDate);
        }

        if (!empty($category) && $category != '0') {
            $query->where('tb_category', $category);
        }

        if (!empty($barang) && $barang != '0') {
            $query->where('tb_name', $barang);
        }

        $query->orderBy('t_barang.tb_created_at', 'DESC');
        return $query->get()->getResultArray();
    }

    public function listBarangInventaris()
    {
        return $this->db->table('t_barang')
            ->join('t_users', 't_users.tu_id = t_barang.tb_useride')    
            ->join('t_users as t_users2', 't_users2.tu_id = t_barang.tb_userupde', 'left')            
            ->where('tb_deleted_at', null)
            ->where('tb_jenis', 'NON - ATK')
            ->select('tb_id, tb_name, tb_desc, tb_category, tb_jenis, tb_minstok, tb_stok, tb_created_at, tb_updated_at, t_users.tu_nama AS tb_user, t_users2.tu_nama AS td_user_update, tb_deleted_at')
            ->orderBy('tb_id', 'DESC')
            ->get()->getResultArray();
    }
}
