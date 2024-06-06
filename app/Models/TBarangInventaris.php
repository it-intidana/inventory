<?php

namespace App\Models;

use CodeIgniter\Model;

class TBarangInventaris extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 't_barang_inventaris';
    protected $primaryKey       = 'tbi_id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['tbi_id', 'tbi_tb_id', 'tbi_tbm_id', 'tbi_tbk_id', 'tbi_user_at', 'tbi_noinv', 'tbi_namainv', 'tbi_kondisi', 'tbi_noseri', 'tbi_progress', 'tbi_status'];

    public function getInventarisBarang($id)
    {
        return $this->db->table('t_barang_inventaris')            
            ->where('tbi_tb_id', $id)
            ->where('tbi_progress', 2)
            ->orWhere('tbi_progress', 3)
            ->get()
            ->getResultArray();
    }

}
