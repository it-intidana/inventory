<?php

namespace App\Models;

use CodeIgniter\Model;

class TLogBarangKeluar extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 't_log_barang_keluar';
    protected $primaryKey       = 'tlbk_id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['tlbk_id', 'tbk_id', 'tlbk_username', 'tlbk_keterangan', 'tlbk_status', 'tlbk_created_at'];
    public function getAllLog($id)
    {
        return $this->db->table('t_log_barang_keluar')
            ->where('tbk_id', $id)
            ->orderBy('tlbk_id', 'DESC')
            ->get()
            ->getResultArray();
    }
}
