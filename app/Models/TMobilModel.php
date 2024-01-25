<?php

namespace App\Models;

use CodeIgniter\Model;

class TMobilModel extends Model
{
    protected $table      = 't_mobil';
    protected $primaryKey = 'tm_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'tm_merk', 'tm_model', 'tm_nomor_polisi', 'tm_km', 'tm_status', 'tm_bbm', 'tm_is_booked'
    ];
}
