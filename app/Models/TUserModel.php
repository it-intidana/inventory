<?php

namespace App\Models;

use CodeIgniter\Model;

class TUserModel extends Model
{
    protected $table      = 't_users';
    protected $primaryKey = 'tu_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = ['tu_nama', 'tu_email', 'tu_password', 'tu_department_id', 'tu_kode_cabang','tu_employee_id', 'tu_level', 'tu_last_login'];
    protected $useTimestamps = true;
    protected $createdField  = 'tu_created_at';
    // protected $updatedField  = 'tu_updated_at';

    public function getAllUser()
    {
        return $this->db->table('t_users')
            ->join('p_branch', 'p_branch.pb_brncd = t_users.tu_kode_cabang')
            ->join('p_common', 'p_common.pc_fieldcd = t_users.tu_department_id')
            ->select('tu_id, tu_nama, tu_email, pb_brnnm, pc_descrip, tu_employee_id, tu_level')
            ->get()->getResultArray();
    }    

    public function getUserLevels()
    {
        return $this->db->table('t_users')
            ->join('p_branch', 'p_branch.pb_brncd = t_users.tu_kode_cabang')
            ->join('p_common', 'p_common.pc_fieldcd = t_users.tu_department_id')
            ->select('tu_id, tu_nama, tu_email, pb_brnnm, pc_descrip, tu_employee_id, tu_level')
            ->get()->getResultArray();
    }    

    public function getUserLevel()
    {
        return $this->db->table('t_users')
            ->join('p_common', 'p_common.pc_fieldcd = t_users.tu_level')
            ->select('t_users.tu_id, t_users.tu_nama, t_users.tu_email, t_users.tu_employee_id, p_common.pc_descrip AS tu_level_description')
            ->get()->getResultArray();
    }    

}
