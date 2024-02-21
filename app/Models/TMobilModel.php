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

    public function getAvailableCar($start_date, $end_date){
        return $this->db->table('t_mobil')
        ->whereNotIn('tpm_start_date',$start_date)
        ->whereNotIn('tpm_end_date', $end_date)
        ->get()
        ->getResultArray();
    }
}
