<?php

namespace App\Models;

use CodeIgniter\Model;

class TPeminjamMobilModel extends Model
{
    protected $table      = 't_peminjam_mobil';
    protected $primaryKey = 'tpm_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'tpm_user', 'tm_id', 'tpm_posisi', 'tpm_keperluan', 'tpm_start_date', 'tpm_end_date', 'tpm_start_km', 'tpm_end_km',
        'tpm_actual_start', 'tpm_actual_end', 'tpm_start_bbm', 'tpm_end_bbm', 'tpm_status'
    ];

    public function user_request($id)
    {
        return $this->db->table('t_peminjam_mobil')
            ->where('tm_id', $id)
            ->orderBy('tpm_id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function list_approval()
    {

        return $this->db->table('t_peminjam_mobil')
            ->join('t_mobil', 't_mobil.tm_id = t_peminjam_mobil.tm_id')
            ->orderBy('tpm_id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function find_peminjam_mobil($id)
    {
        return $this->db->table('t_peminjam_mobil')
            ->where('tpm_id', $id)
            ->join('t_mobil', 't_mobil.tm_id = t_peminjam_mobil.tm_id')
            ->orderBy('tpm_id', 'DESC')
            ->get()
            ->getRowArray();
    }

    public function getBookingsForCar($id)
    {
        return $this->db->table('t_peminjam_mobil')
            ->where('tm_id', $id)
            ->get()
            ->getResultArray();
    }
}
