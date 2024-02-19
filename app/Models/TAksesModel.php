<?php

namespace App\Models;

use CodeIgniter\Model;

class TAksesModel extends Model
{
    protected $table      = 't_akses';
    protected $primaryKey = 'ta_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = ['ta_karyawan', 'ta_department', 'ta_department_id', 'ta_level', 'ta_user_id'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getUserAccess($id)
{
    return $this->db->table('t_akses')
        ->join('t_users', 't_users.tu_id = t_akses.ta_user_id')
        ->where('t_akses.ta_user_id', $id)
        ->join('p_common AS department', 'department.pc_fieldcd = t_akses.ta_department_id')
        ->join('p_common AS level', 'level.pc_fieldcd = t_akses.ta_level')
        ->select('t_akses.ta_id, t_users.tu_nama as ta_karyawan, department.pc_descrip as ta_department, department.pc_fieldcd as ta_department_id, level.pc_descrip as ta_level, t_akses.ta_user_id')
        ->get()->getResultArray();
}

public function getPermission($id)
{
    return $this->db->table('t_permission')
        ->join('m_menu AS menu', 'menu.m_id = t_permission.tp_menu_id')
        ->join('m_sub_menu AS submenu', 'submenu.ms_id = t_permission.tp_submenu_id')
        ->join('p_common AS department', 'department.pc_fieldcd = t_permission.tp_department_id')
        ->join('p_common AS level', 'level.pc_fieldcd = t_permission.tp_level')
        ->join('t_users', 't_users.tu_id = t_permission.tp_user_id')
        ->where('t_permission.tp_user_id', $id)            
        ->select('t_permission.tp_id, t_permission.tp_level, t_permission.tp_menu_id, t_permission.tp_submenu_id, level.pc_descrip as level, t_users.tu_id as tp_user_id')
        ->get()->getResultArray();
}

}
