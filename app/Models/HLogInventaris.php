<?php

namespace App\Models;

use CodeIgniter\Model;

class HLogInventaris extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'h_log_inventaris';
    protected $primaryKey       = 'hli_id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['hli_id', 'tbi_id','hli_username', 'hli_keterangan', 'hli_created_at'];

    public function getAllInventarisId($id)
    {
        return $this->db->table('h_log_inventaris')                        
            ->join('t_barang_inventaris', 't_barang_inventaris.tbi_id = h_log_inventaris.tbi_id')            
            ->where('h_log_inventaris.tbi_id', $id)
            ->groupBy('h_log_inventaris.tbi_id')
            ->orderBy('h_log_inventaris.hli_created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getHistoriesInventaris($id)
    {
        return $this->db->table('h_log_inventaris')                        
            ->where('h_log_inventaris.tbi_id', $id)
            ->orderBy('h_log_inventaris.hli_created_at', 'DESC')
            ->get()
            ->getResultArray();
    } 
}
