<?php

namespace App\Models;

use CodeIgniter\Model;

class TPermission extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 't_permission';
    protected $primaryKey       = 'tp_id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['tp_department_id','tp_level_id', 'tp_menu_id', 'tp_submenu_id', 'tp_user_id'];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    public function getPermission($id)
{
    return $this->db->table('t_permission')
        ->join('m_menu AS menu', 'menu.m_id = t_permission.tp_menu_id')
        ->join('m_sub_menu AS submenu', 'submenu.ms_id = t_permission.tp_submenu_id')
        ->join('p_common AS department', 'department.pc_fieldcd = t_permission.tp_department_id')
        ->join('p_common AS level', 'level.pc_fieldcd = t_permission.tp_level_id')
        ->join('t_users', 't_users.tu_id = t_permission.tp_user_id')
        ->where('t_permission.tp_user_id', $id)            
        ->select('t_permission.tp_id, department.pc_descrip as department_name, level.pc_descrip as level_name, menu.m_name as menu_name, submenu.ms_name as submenu_name, t_users.tu_id as tp_user_id')
        ->get()->getResultArray();
}

    
}
