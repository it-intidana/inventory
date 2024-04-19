<?php

namespace App\Models;

use CodeIgniter\Model;

class TLogPeminjamDocument extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 't_log_peminjam_document';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['tlpd_id', 'tpd_id', 'tlpd_useride', 'tlpd_keterangan', 'tlpd_type', 'tlpd_created_at'];    

    public function getAllLog($id)
    {
        return $this->db->table('t_log_peminjam_document')
            ->where('tpd_id', $id)
            ->orderBy('tlpd_id', 'DESC')
            ->get()
            ->getResultArray();
    }
}
