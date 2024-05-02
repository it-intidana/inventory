<?php

namespace App\Models;

use CodeIgniter\Model;

class TLogPeminjamRoomModel extends Model
{
    protected $table      = 't_log_peminjam_room';
    protected $primaryKey = 'tlpr_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'tpr_id', 'tlpr_useride', 'tlpr_keterangan', 'tlpr_created_at'
    ];
    protected $createdField = 'tlpr_created_at';

    public function getAllLog($id)
    {
        return $this->db->table('t_log_peminjam_room')
            ->where('tpr_id', $id)
            ->orderBy('tlpr_id', 'DESC')
            ->get()
            ->getResultArray();
    }
}
