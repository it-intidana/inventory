<?php

namespace App\Models;

use CodeIgniter\Model;

class TLogMintaBarang extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 't_log_minta_barang';
    protected $primaryKey       = 'tlmb_id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['tlmb_id', 'tmb_id', 'tlmb_username', 'tlmb_keterangan', 'tlmb_created_at'];
    public function getAllLog($id)
    {
        return $this->db->table('t_log_minta_barang')
            ->where('tmb_id', $id)
            ->orderBy('tlmb_id', 'DESC')
            ->get()
            ->getResultArray();
    }
}
