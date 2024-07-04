<?php

namespace App\Models;

use CodeIgniter\Model;

class TLogBarang extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 't_log_barang';
    protected $primaryKey       = 'tlb_id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['tlb_id', 'tb_id', 'tlb_username', 'tlb_keterangan', 'tlb_status', 'tlb_created_at'];
    public function getAllLog($id)
    {
        return $this->db->table('t_log_barang')
            ->where('tb_id', $id)
            ->orderBy('tlb_id', 'DESC')
            ->get()
            ->getResultArray();
    }
}
