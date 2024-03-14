<?php

namespace App\Models;

use CodeIgniter\Model;

class TLogSuratInternalModel extends Model
{
    protected $table = 't_log_surat_internal';
    protected $primaryKey = 'tlsi_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'tsi_id', 'tlsi_keterangan', 'tlsi_useride', 'tlsi_created_at'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'tlsi_created_at';

    public function findLogInternal($id)
    {
        return $this->db->table('t_log_surat_internal')
            ->where('tsi_id', $id)
            ->get()
            ->getResultArray();
    }
}
