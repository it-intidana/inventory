<?php

namespace App\Models;

use CodeIgniter\Model;

class TLogPeminjamBarang extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 't_log_peminjam_barang';
    protected $primaryKey       = 'tlpb_id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['tlpb_id', 'tpb_id', 'tlpb_username', 'tlpb_keterangan', 'tlpb_created_at'];
    public function getAllLog($id)
    {
        return $this->db->table('t_log_peminjam_barang')
            ->where('tpb_id', $id)
            ->orderBy('tlpb_id', 'DESC')
            ->get()
            ->getResultArray();
    }
}
