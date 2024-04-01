<?php

namespace App\Models;

use CodeIgniter\Model;

class TpeminjamDocument extends Model
{
    protected $table = 't_peminjam_document';
    protected $primaryKey = 'tpd_id';
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'tpd_id',
        'td_id',
        'tpd_divisi',
        'tpd_nama',
        'tpd_posisi',
        'tpd_keperluan',
        'tpd_start_date',
        'tpd_end_date',
        'tpd_actual_start',
        'tpd_actual_end',
        'tpd_status',
        'tpd_user_id',
        'tpd_progress',
        'tpd_is_active',
        'tpd_created_at',
        'tpd_updated_at',
        'tpd_deleted_at'
    ];
    protected $updatedField = 'tpd_updated_at';

    public function peminjamByRoom($id)
    {
        return $this->db->table('t_peminjam_document')
            ->where('td_id', $id)
            ->orderBy('tpd_id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function riwayatRuangan($startDate, $endDate, $category, $divisi, $referensi, $status, $id, $department)
    {
        $query = $this->db->table('t_peminjam_document')
            ->whereNotIn('tpd_status', ['Dipakai', 'Menunggu'])
            ->join('t_document', 't_document.td_id = t_peminjam_document.td_id')
            ->join('p_common', 'p_common.pc_fieldcd = t_peminjam_document.tpd_divisi');

        if (!empty($startDate)) {
            $query->where('tpd_start_date >=', $startDate);
        }

        if (!empty($endDate)) {
            $query->where('tpd_actual_end <=', $endDate);
        }

        if (!empty($category)) {
            $query->where('t_document.td_id', $category);
        }

        if (!empty($divisi)) {
            $query->where('t_document.td_id', $divisi);
        }

        if (!empty($referensi)) {
            $query->where('t_document.td_id', $referensi);
        }

        if (!empty($status)) {
            if ($status === '0') {
                // Jika status adalah '0' adalah (Semua)
            } else {
                $query->where('tpr_status', $status);
            }
        }

        if (!in_array($department, ['0000'])) {
            $query->where('tpd_user_id', $id);
        }

        $query->orderBy('t_peminjam_document.tpd_updated_at', 'DESC');
        return $query->get()->getResultArray();
    }

    public function riwayatDokumen($startDate, $endDate, $referensi, $category, $department)
    {

        $query = $this->db->table('t_peminjam_document')
            ->whereNotIn('tpd_status', ['Dipakai', 'Menunggu'])
            ->join('t_document', 't_document.td_id = t_peminjam_document.td_id');

        // Filter berdasarkan start_date
        if (!empty($startDate)) {
            $query->where('tpd_start_date >=', $startDate);
        }

        if (!empty($divisi)) {
            $query->where('t_document.td_id', $divisi);
        }

        // Filter berdasarkan end_date
        if (!empty($endDate)) {
            $query->where('tpd_end_date <=', $endDate);
        }

        if (!empty($category)) {
            $query->where('t_document.td_id', $category);
        }

        if (!empty($referensi)) {
            $query->where('t_document.td_id', $referensi);
        }

        $query->orderBy('t_peminjam_document.tpd_updated_at', 'DESC');
        return $query->get()->getResultArray();
    }

    public function getBookingsForRoom($id)
    {
        return $this->db->table('t_peminjam_document')
            ->where('td_id', $id)
            ->where('tpd_is_active', 1)
            ->get()
            ->getResultArray();
    }

    public function getUpdateBookingForRoom($id, $tpd_id)
    {
        return $this->db->table('t_peminjam_document')
            ->where('td_id', $id)
            ->where('tpd_id !=', $tpd_id)
            ->where('tpd_is_active', 1)
            ->get()
            ->getResultArray();
    }

    public function getAllPeminjamRoom($id, $department)
    {
        if (in_array($department, ['0000'])) {
            return $this->db->table('t_peminjam_document')
                ->orderBy('tpd_id', 'DESC')
                ->join('p_common', 'p_common.pc_fieldcd = t_peminjam_document.tpd_divisi')
                ->join('t_document', 't_document.td_id = t_peminjam_document.td_id')
                ->where('tpd_is_active', 1)
                ->get()
                ->getResultArray();
        } else {
            return $this->db->table('t_peminjam_document')
                ->orderBy('tpd_id', 'DESC')
                ->join('p_common', 'p_common.pc_fieldcd = t_peminjam_document.tpd_divisi')
                ->where('tpd_user_id', $id)
                ->join('t_document', 't_document.td_id = t_peminjam_document.td_id')
                ->where('tpd_is_active', 1)
                ->get()
                ->getResultArray();
        }
    }

    public function getCurrentDipakai()
    {
        return $this->db->table('t_peminjam_document')
            ->select('t_peminjam_document.td_id, tpd_id')

            ->orderBy('tpd_id', 'DESC')
            ->join('t_document', 't_document.td_id = t_peminjam_document.td_id')
            ->where('DATE_FORMAT(tpd_start_date, "%Y-%m-%d")', date('Y-m-d'))
            ->where('tpd_status', 'Dipakai')
            ->get()
            ->getResultArray();
    }

    // public function getCurrentDipakai($userDepartment)
    // {
    //     return $this->db->table('t_peminjam_document')
    //         ->select('t_peminjam_document.td_id, tpd_id')
    //         ->orderBy('tpd_id', 'DESC')
    //         ->join('t_document', 't_document.td_id = t_peminjam_document.td_id')
    //         ->where('DATE_FORMAT(tpd_start_date, "%Y-%m-%d")', date('Y-m-d'))
    //         ->where('tpd_status', 'Dipakai')
    //         ->where('t_document.td_divisi', $userDepartment)
    //         ->get()
    //         ->getResultArray();
    // }

    public function getLaporanPeminjamRoom($id, $department)
    {
        if (in_array($department, ['0000'])) {
            return $this->db->table('t_peminjam_document')
                ->orderBy('tpd_updated_at', 'DESC')
                ->join('t_document', 't_document.td_id = t_peminjam_document.td_id')
                ->join('p_common', 'p_common.pc_fieldcd = t_peminjam_document.tpd_divisi')
                ->where('tpd_is_active', 0)
                ->get()
                ->getResultArray();
        } else {
            return $this->db->table('t_peminjam_document')
                ->orderBy('tpd_updated_at', 'DESC')
                ->where('tpd_user_id', $id)
                ->join('t_document', 't_document.td_id = t_peminjam_document.td_id')
                ->where('tpd_is_active', 0)
                ->get()
                ->getResultArray();
        }
    }

    public function list_process($progress)
    {
        return $this->db->table('t_peminjam_document')
            ->join('t_document', 't_document.td_id = t_peminjam_document.td_id')
            ->join('p_common', 'p_common.pc_fieldcd = t_peminjam_document.tpd_divisi')
            ->orderBy('tpd_id', 'DESC')
            ->whereIn('tpd_progress', [$progress])
            ->where('tpd_is_active', 1)
            ->get()
            ->getResultArray();
    }

    public function list_approve($progress, $department)
    {
        if (in_array($department, ['0000'])) {
            return $this->db->table('t_peminjam_document')
                ->join('t_document', 't_document.td_id = t_peminjam_document.td_id')
                ->join('p_common', 'p_common.pc_fieldcd = t_peminjam_document.tpd_divisi')
                ->orderBy('tpd_id', 'DESC')
                ->whereIn('tpd_progress', [$progress])
                ->where('tpd_is_active', 1)
                ->get()
                ->getResultArray();
        } else {
            return $this->db->table('t_peminjam_document')
                ->join('t_document', 't_document.td_id = t_peminjam_document.td_id')
                ->join('p_common', 'p_common.pc_fieldcd = t_peminjam_document.tpd_divisi')
                ->orderBy('tpd_id', 'DESC')
                ->where('td_divisi', $department)
                ->whereIn('tpd_progress', [$progress])
                ->where('tpd_is_active', 1)
                ->get()
                ->getResultArray();
        }
    }

    public function findPeminjamRoom($id)
    {
        return $this->db->table('t_peminjam_document')
            ->where('tpd_id', $id)
            ->join('t_document', 't_document.td_id = t_peminjam_document.td_id')
            ->join('p_common', 'p_common.pc_fieldcd = t_peminjam_document.tpd_divisi')
            ->join('t_users', 't_users.tu_id = t_peminjam_document.tpd_user_id')
            ->orderBy('tpd_id', 'DESC')
            ->get()
            ->getRowArray();
    }
}