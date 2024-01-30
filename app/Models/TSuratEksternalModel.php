<?php

namespace App\Models;

use CodeIgniter\Model;

class TSuratEksternalModel extends Model
{
    protected $table = 't_surat_eksternal';
    protected $primaryKey = 'tse_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'tse_nomor', 'tse_perihal','tse_divisi', 'tse_bulan', 'tse_tahun', 'tse_diminta_oleh', 'tse_disetujui_oleh', 'tse_created_at', 'tse_updated_at'
    ];
}
