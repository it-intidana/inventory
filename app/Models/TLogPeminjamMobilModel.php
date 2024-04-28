<?php

namespace App\Models;

use CodeIgniter\Model;

class TLogPeminjamMobilModel extends Model
{
    protected $table      = 't_log_peminjam_mobil';
    protected $primaryKey = 'tlpm_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'tpm_id', 'tlpm_useride', 'tlpm_message', 'tlpm_created_at'
    ];
    protected $createdField  = 'tlpm_created_at';

    public function get_all_log_peminjam($id)
    {
        return $this->db->table('t_log_peminjam_mobil')
            ->where('tpm_id', $id)
            ->orderBy('tlpm_id', 'DESC')
            ->get()
            ->getResultArray();
    }
}
