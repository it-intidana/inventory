<?php

namespace App\Models;

use CodeIgniter\Model;

class TMobilModel extends Model
{
    protected $table      = 't_mobil';
    protected $primaryKey = 'tm_id';
    protected $defaultConditions = ['tm_deleted_at' => null];
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = true;
    protected $allowedFields = [
        'tm_merk', 'tm_model', 'tm_nomor_polisi', 'tm_ganjil_genap', 'tm_km', 'tm_status', 'tm_bbm', 'tm_is_booked'
    ];
    protected $useTimestamps = true;
    protected $deletedField  = 'tm_deleted_at';

    public function getAvailableCar($start_date, $end_date)
    {
        return $this->db->table('t_mobil')
            ->where($this->defaultConditions)
            ->whereNotIn('tpm_start_date', $start_date)
            ->whereNotIn('tpm_end_date', $end_date)
            ->get()
            ->getResultArray();
    }

    public function findAvailableCars($start_date, $end_date, $ganjil_genap)
    {
        // Query to select available cars
        $query = $this->db->table('t_mobil')
            ->select('*')
            ->where($this->defaultConditions); // Odd or even condition

        if ($ganjil_genap != 0) { //Check for all condition
            $query->where('tm_ganjil_genap', $ganjil_genap); // Odd or even condition
        }
        // Subquery to check if the car is not booked within the specified date range
        $query->whereNotIn('tm_id', function ($subquery) use ($start_date, $end_date) {
            $subquery->select('tm_id')
                ->from('t_peminjam_mobil') // Replace with your actual table name
                ->where('tpm_is_active', 1)
                ->where('tpm_start_date <=', $end_date)
                ->where('tpm_end_date >=', $start_date);
        });

        // Execute the query
        $result = $query->get()->getResultArray();

        // Return the result
        return $result;
    }
}
