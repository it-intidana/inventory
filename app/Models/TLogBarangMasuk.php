<?php

namespace App\Models;

use CodeIgniter\Model;

class TLogBarangMasuk extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 't_log_barang_masuk';
    protected $primaryKey       = 'tlbm_id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['tlbm_id', 'tbm_id', 'tlbm_username', 'tlbm_keterangan', 'tlbm_created_at'];
    public function getAllLog($id)
    {
        return $this->db->table('t_log_barang_masuk')
            ->where('tbm_id', $id)
            ->orderBy('tlbm_id', 'DESC')
            ->get()
            ->getResultArray();
    }
}
