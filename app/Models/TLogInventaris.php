<?php

namespace App\Models;

use CodeIgniter\Model;

class TLogInventaris extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 't_log_inventaris';
    protected $primaryKey       = 'tli_id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['tli_id', 'tbi_id',' tli_username', 'tli_keterangan', 'tli_created_at'];

    public function getAllInventarisId($id)
    {
        return $this->db->table('t_log_inventaris')                        
            ->join('t_barang_inventaris', 't_barang_inventaris.tbi_id = t_log_inventaris.tbi_id')
            ->where('t_log_inventaris.tbi_id', $id)            
            ->get()
            ->getResultArray();
    }
}
