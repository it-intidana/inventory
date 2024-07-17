<?php

namespace App\Models;

use CodeIgniter\Model;

class HInventaris extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'h_inventaris';
    protected $primaryKey       = 'hi_id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['hi_id', 'tbi_id','hi_username', 'hi_keterangan', 'hi_created_at'];

    public function getAllInventarisId($id)
    {
        return $this->db->table('h_inventaris')                        
            ->join('t_barang_inventaris', 't_barang_inventaris.tbi_id = h_inventaris.tbi_id')            
            ->where('h_inventaris.tbi_id', $id)
            ->groupBy('h_inventaris.tbi_id')
            ->orderBy('h_inventaris.hi_created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getHistoriesInventaris($id)
    {
        return $this->db->table('h_inventaris')                        
            ->where('h_inventaris.tbi_id', $id)
            ->orderBy('h_inventaris.hi_created_at', 'DESC')
            ->get()
            ->getResultArray();
    } 
}
