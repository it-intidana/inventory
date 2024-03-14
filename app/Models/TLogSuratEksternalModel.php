<?php

namespace App\Models;

use CodeIgniter\Model;

class TLogSuratEksternalModel extends Model
{
    protected $table = 't_log_surat_eksternal';
    protected $primaryKey = 'tlse_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'tse_id', 'tlse_keterangan', 'tlse_useride', 'tlse_created_at'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'tlse_created_at';

    public function findLogEksternal($id)
    {
        return $this->db->table('t_log_surat_eksternal')
            ->where('tse_id', $id)
            ->get()
            ->getResultArray();
    }
}
