<?php

namespace App\Models;

use CodeIgniter\Model;

class PBranchModel extends Model
{
    protected $table = 'p_branch';
    protected $primaryKey = 'pb_brncd';

    protected $useAutoIncrement = true;
    protected $allowedFields = ['pb_brnnm', 'pb_shrtnm', 'pb_address', 'pb_useride', 'pb_updatedte'];
    protected $useTimestamps = true;
    protected $createdField = 'pb_update_dte';
    protected $updatedField = 'pb_update_dte';

    public function getAllBranchName()
    {
        return $this->db->table("p_branch")
            ->select('pb_brnnm, pb_brncd')
            ->get()
            ->getResultArray();
    }

    public function getAllBranchCode()
    {
        return $this->db->table("p_branch")
            ->where('pb_shrtnm IS NOT NULL')
            ->select('pb_brnnm, pb_brncd, pb_shrtnm')
            ->get()
            ->getResultArray();
    }
}
