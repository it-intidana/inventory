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
}
