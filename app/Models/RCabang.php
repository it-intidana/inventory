<?php

namespace App\Models;

use CodeIgniter\Model;

class RCabang extends Model
{
    protected $table      = 'r_cabang';
    protected $primaryKey = 'rc_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = ['rc_kode_cabang', 'rc_attachment', 'rc_date', 'rc_useride'];
    protected $useTimestamps = true;
    protected $createdField  = 'rc_update_dte';
    protected $updatedField  = 'rc_update_dtu';

    public function getAllLaporan($date)
    {
        return $this->db->table('r_cabang')
            ->join('p_branch', 'p_branch.pb_brncd = r_cabang.rc_kode_cabang')
            ->where('rc_date', $date)
            ->select('rc_id, pb_brnnm, rc_attachment, rc_date')
            ->orderBy('rc_id', 'DESC')
            ->get()->getRowArray();
    }

    public function uniqueDate($date){
        return $this->db->table('r_cabang')
            ->where('rc_date', $date)
            ->select('rc_id, rc_attachment, rc_date')
            ->get()->getRowArray();
    }
}
