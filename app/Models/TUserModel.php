<?php

namespace App\Models;

use CodeIgniter\Model;

class TUserModel extends Model
{
    protected $table = 't_users';
    protected $primaryKey = 'tu_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = ['tu_nama', 'tu_email', 'tu_password', 'tu_department_id', 'tu_kode_cabang', 'tu_employee_id', 'tu_level', 'tu_last_login', 'tu_last_updated_password'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getAllUser()
    {
        return $this->db->table('t_users')
            ->join('p_branch', 'p_branch.pb_brncd = t_users.tu_kode_cabang')
            ->join('p_common AS department', 'department.pc_fieldcd = t_users.tu_department_id')
            ->join('p_common AS level', 'level.pc_fieldcd = t_users.tu_level')
            ->select('tu_id, tu_department_id, tu_nama, tu_email, pb_brnnm, tu_employee_id, level.pc_descrip as level_name, department.pc_descrip as department_name')
            ->get()->getResultArray();
    }

    public function getUserLevel()
    {
        return $this->db->table('t_users')
            ->join('p_common', 'p_common.pc_fieldcd = t_users.tu_level')
            ->select('t_users.tu_id, t_users.tu_nama, t_users.tu_email, t_users.tu_employee_id, p_common.pc_descrip AS tu_level_description')
            ->get()->getResultArray();
    }

    public function getUsersByIds($userIds)
    {
        return $this->db->table('t_users')
            ->whereIn('tu_id', $userIds)
            ->join('p_branch', 'p_branch.pb_brncd = t_users.tu_kode_cabang')
            ->join('p_common AS department', 'department.pc_fieldcd = t_users.tu_department_id')
            ->select('tu_id, tu_nama, department.pc_descrip as department_name')
            ->get()->getResultArray();
    }

    public function getUserNamesByIds(array $userIds)
    {
        return $this->db->table('t_users')
            ->join('p_common AS department', 'department.pc_fieldcd = t_users.tu_department_id')
            ->whereIn('tu_id', $userIds)
            ->select('tu_id, tu_nama, department.pc_descrip as department_name')
            ->get()
            ->getResultArray();
    }

}
