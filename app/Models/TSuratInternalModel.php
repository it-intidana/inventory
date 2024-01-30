<?php

namespace App\Models;

use CodeIgniter\Model;

class TSuratInternalModel extends Model
{
    protected $table = 't_surat_internal';
    protected $primaryKey = 'tsi_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'tsi_nomor', 'tsi_perihal', 'tsi_divisi', 'tsi_bulan', 'tsi_tahun', 'tsi_diminta_oleh', 'tsi_disetujui_oleh', 'tsi_created_at', 'tsi_updated_at'
    ];
}
