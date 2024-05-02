<?php

namespace App\Models;

use CodeIgniter\Model;
use PDO;

class TPeminjamRoomModel extends Model
{
    protected $table      = 't_peminjam_room';
    protected $primaryKey = 'tpr_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'tmr_id', 'tpr_nama', 'tpr_divisi', 'tpr_posisi', 'tpr_keperluan', 'tpr_start_date', 'tpr_end_date', 'tpr_actual_start',
        'tpr_actual_end', 'tpr_user_id', 'tpr_progress', 'tpr_is_active', 'tpr_status'
    ];
    protected $updatedField  = 'tpr_updated_at';

    public function peminjamByRoom($id)
    {
        return $this->db->table('t_peminjam_room')
            ->where('tmr_id', $id)
            ->orderBy('tpr_id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function riwayatRuangan($startDate, $endDate, $status, $ruangan, $id, $department)
    {

        $query = $this->db->table('t_peminjam_room')
            ->whereNotIn('tpr_status', ['Dipakai', 'Menunggu'])
            ->join('t_meeting_room', 't_meeting_room.tmr_id = t_peminjam_room.tmr_id');

            $pCommon = new PCommonModel();
            if ($pCommon->checkUserBooking($department)) {
            $query->where('tpr_user_id', $id);
        }
        // Filter berdasarkan start_date
        if (!empty($startDate)) {
            $query->where('tpr_start_date >=', $startDate);
        }

        // Filter berdasarkan end_date
        if (!empty($endDate)) {
            $query->where('tpr_end_date <=', $endDate);
        }

        if (!empty($status)) {
            if ($status === '0') {
                // Jika status adalah '0' adalah (Semua)
            } else {
                $query->where('tpr_status', $status);
            }
        }

        if (!empty($ruangan)) {
            $query->where('t_meeting_room.tmr_id', $ruangan);
        }

        $query->orderBy('t_peminjam_room.tpr_updated_at', 'DESC');
        return $query->get()->getResultArray();
    }

    public function getBookingsForRoom($id)
    {
        return $this->db->table('t_peminjam_room')
            ->where('tmr_id', $id)
            ->where('tpr_is_active', 1)
            ->get()
            ->getResultArray();
    }

    public function getUpdateBookingForRoom($id, $tpr_id)
    {
        return $this->db->table('t_peminjam_room')
            ->where('tmr_id', $id)
            ->where('tpr_id !=', $tpr_id)
            ->where('tpr_is_active', 1)
            ->get()
            ->getResultArray();
    }

    public function getAllPeminjamRoom($id, $department)
    {
        $pCommon = new PCommonModel();
    if ($pCommon->checkUserBooking($department)) {
            return $this->db->table('t_peminjam_room')
                ->orderBy('tpr_id', 'DESC')
                ->join('t_meeting_room', 't_meeting_room.tmr_id = t_peminjam_room.tmr_id')
                ->where('tpr_is_active', 1)
                ->get()
                ->getResultArray();
        } else {
            return $this->db->table('t_peminjam_room')
                ->orderBy('tpr_id', 'DESC')
                ->where('tpr_user_id', $id)
                ->join('t_meeting_room', 't_meeting_room.tmr_id = t_peminjam_room.tmr_id')
                ->where('tpr_is_active', 1)
                ->get()
                ->getResultArray();
        }
    }

    public function getCurrentDipakai()
    {
        return $this->db->table('t_peminjam_room')
            ->select('t_peminjam_room.tmr_id, tpr_id')

            ->orderBy('tpr_id', 'DESC')
            ->join('t_meeting_room', 't_meeting_room.tmr_id = t_peminjam_room.tmr_id')
            ->where('DATE_FORMAT(tpr_start_date, "%Y-%m-%d")', date('Y-m-d'))
            ->where('tpr_status', 'Dipakai')
            ->get()
            ->getResultArray();
    }

    public function getLaporanPeminjamRoom($id, $department)
    {
        $pCommon = new PCommonModel();
    if ($pCommon->checkUserBooking($department)) {
            return $this->db->table('t_peminjam_room')
                ->orderBy('tpr_updated_at', 'DESC')
                ->join('t_meeting_room', 't_meeting_room.tmr_id = t_peminjam_room.tmr_id')
                ->where('tpr_is_active', 0)
                ->get()
                ->getResultArray();
        } else {
            return $this->db->table('t_peminjam_room')
                ->orderBy('tpr_updated_at', 'DESC')
                ->where('tpr_user_id', $id)
                ->join('t_meeting_room', 't_meeting_room.tmr_id = t_peminjam_room.tmr_id')
                ->where('tpr_is_active', 0)
                ->get()
                ->getResultArray();
        }
    }

    public function list_process($progress)
    {
        return $this->db->table('t_peminjam_room')
            ->join('t_meeting_room', 't_meeting_room.tmr_id = t_peminjam_room.tmr_id')
            ->orderBy('tpr_id', 'DESC')
            ->whereIn('tpr_progress', [$progress])
            ->where('tpr_is_active', 1)
            ->get()
            ->getResultArray();
    }

    public function findPeminjamRoom($id)
    {
        return $this->db->table('t_peminjam_room')
            ->where('tpr_id', $id)
            ->join('t_meeting_room', 't_meeting_room.tmr_id = t_peminjam_room.tmr_id')
            ->orderBy('tpr_id', 'DESC')
            ->get()
            ->getRowArray();
    }
}
