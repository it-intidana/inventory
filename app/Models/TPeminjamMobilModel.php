<?php

namespace App\Models;

use CodeIgniter\Model;

class TPeminjamMobilModel extends Model
{
    protected $table      = 't_peminjam_mobil';
    protected $primaryKey = 'tpm_id';
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'tpm_nama', 'tm_id', 'tpm_divisi', 'tpm_posisi', 'tpm_start_bbm_path', 'tpm_end_bbm_path', 'tpm_keperluan', 'tpm_start_date', 'tpm_end_date', 'tpm_start_km', 'tpm_end_km',
        'tpm_actual_start', 'tpm_actual_end', 'tpm_start_bbm', 'tpm_end_bbm', 'tpm_status', 'tpm_user_id', 'tpm_progress',
        'tpm_is_active'
    ];
    protected $updatedField  = 'tpm_updated_at';

    public function user_request($id)
    {
        return $this->db->table('t_peminjam_mobil')
            ->where('tm_id', $id)
            ->orderBy('tpm_start_date', 'DESC')
            ->where('tpm_start_date >=', date('Y-m-d'))
            ->get()
            ->getResultArray();
    }

    public function getSuccessPeminjamanMobil($id)
    {
        return $this->db->table('t_peminjam_mobil')
            ->where('tm_id', $id)
            ->where('tpm_status', 'Selesai')
            ->orderBy('tpm_id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getAllListPeminjamanMobil($id)
    {
        return $this->db->table('t_peminjam_mobil')
            ->where('tm_id', $id)
            ->orderBy('tpm_id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function my_booking($id, $department)
{    
    if ($department === '0000' || $department === '0029' || $department === '0030') {
        return $this->db->table('t_peminjam_mobil')
            ->orderBy('tpm_id', 'DESC')
            ->whereNotIn('tpm_status',['Dibatalkan', 'Selesai', 'Reject'])
            ->join('t_mobil', 't_mobil.tm_id = t_peminjam_mobil.tm_id')
            ->get()
            ->getResultArray();
    } else {
        return $this->db->table('t_peminjam_mobil')
            ->where('tpm_user_id', $id)
            ->orderBy('tpm_id', 'DESC')
            ->whereNotIn('tpm_status',['Dibatalkan', 'Selesai', 'Reject'])
            ->join('t_mobil', 't_mobil.tm_id = t_peminjam_mobil.tm_id')
            ->get()
            ->getResultArray();
    }
}

public function riwayatPeminjamanMobil($id, $department)
{    
    if ($department === '0000' || $department === '0029' || $department === '0030') {
        return $this->db->table('t_peminjam_mobil')
            ->orderBy('tpm_updated_at', 'DESC')
            ->whereNotIn('tpm_status',['Dipakai', 'Menunggu'])            
            ->join('t_mobil', 't_mobil.tm_id = t_peminjam_mobil.tm_id')
            ->get()
            ->getResultArray();
    } else {
        return $this->db->table('t_peminjam_mobil')
            ->where('tpm_user_id', $id)
            ->orderBy('tpm_updated_at', 'DESC')
            ->whereNotIn('tpm_status',['Dipakai', 'Menunggu'])            
            ->join('t_mobil', 't_mobil.tm_id = t_peminjam_mobil.tm_id')
            ->get()
            ->getResultArray();
    }
}

    public function asd()
    {
        return $this->db->table('t_peminjam_mobil')
            ->orderBy('tpm_updated_at', 'DESC')
            ->whereNotIn('tpm_status',['Dipakai', 'Menunggu'])            
            ->join('t_mobil', 't_mobil.tm_id = t_peminjam_mobil.tm_id')
            ->get()
            ->getResultArray();
    }

    public function riwayatMobil($startDate, $endDate, $status, $mobil)
    {
        $query = $this->db->table('t_peminjam_mobil')
            ->orderBy('tpm_id', 'DESC')
            ->whereNotIn('tpm_status', ['Dipakai', 'Menunggu'])
            ->join('t_mobil', 't_mobil.tm_id = t_peminjam_mobil.tm_id');
    
        // Filter berdasarkan start_date
        if (!empty($startDate)) {
            $query->where('tpm_start_date >=', $startDate);
        }
    
        // Filter berdasarkan end_date
        if (!empty($endDate)) {
            $query->where('tpm_end_date <=', $endDate);
        }
    
        if (!empty($status)) {
            if ($status === '0') {
                // Jika status adalah '0' adalah (Semua)
            } else {
                $query->where('tpm_status', $status);
            }
        }
    
        if (!empty($mobil)) {
            $query->where('t_mobil.tm_id', $mobil);
        }
    
        return $query->get()->getResultArray();
    }

    public function list_booking()
    {

        return $this->db->table('t_peminjam_mobil')
            ->join('t_mobil', 't_mobil.tm_id = t_peminjam_mobil.tm_id')
            ->orderBy('tpm_id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function list_process($progress)
    {
        return $this->db->table('t_peminjam_mobil')
            ->join('t_mobil', 't_mobil.tm_id = t_peminjam_mobil.tm_id')
            ->orderBy('tpm_id', 'DESC')
            ->whereIn('tpm_progress', [$progress])
            ->where('tpm_is_active', 1)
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
            ->where('tpm_is_active', 1)
            ->get()
            ->getResultArray();
    }

    public function getUpdateBookingsForCar($id, $tpm_id)
    {
        return $this->db->table('t_peminjam_mobil')
            ->where('tm_id', $id)
            ->where('tpm_id !=', $tpm_id)
            ->where('tpm_is_active', 1)
            ->get()
            ->getResultArray();
    }
}
