<?php

namespace App\Models;

use CodeIgniter\Model;

class TPermission extends Model
{
    protected $DBGroup = 'default';
    protected $table = 't_permission';
    protected $primaryKey = 'tp_id';
    protected $useAutoIncrement = true;
    
    protected $useSoftDeletes = false;
    protected $allowedFields = ['tp_menu_id', 'tp_submenu_id', 'tp_department_id', 'tp_level'];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    public function getPermission()
    {
        return $this->db->table('t_permission')
            ->join('m_menu AS menu', 'menu.m_id = t_permission.tp_menu_id')
            ->join('m_sub_menu AS submenu', 'submenu.ms_id = t_permission.tp_submenu_id')
            ->join('p_common AS department', 'department.pc_fieldcd = t_permission.tp_department_id')
            ->join('p_common AS level', 'level.pc_fieldcd = t_permission.tp_level')
            ->select('t_permission.tp_id, menu.m_name as menu_name, submenu.ms_name as submenu_name, department.pc_descrip as department, level.pc_descrip as level')
            ->groupBy('tp_level')
            ->get()->getResultArray();
    }

    public function getMenuSub($id)
    {
        return $this->db->table('t_permission')
            ->join('m_menu AS menu', 'menu.m_id = t_permission.tp_menu_id')
            ->join('m_sub_menu AS submenu', 'submenu.ms_id = t_permission.tp_submenu_id')
            ->join('p_common AS department', 'department.pc_fieldcd = t_permission.tp_department_id')
            ->join('p_common AS level', 'level.pc_fieldcd = t_permission.tp_level')
            ->select('t_permission.tp_id, menu.m_name as menu_name, submenu.ms_name as submenu_name, department.pc_descrip as department, level.pc_descrip as level')
            ->where('t_permission.tp_id', $id)
            ->get()->getResultArray();
    }    

    public function getsubsub($department_id)
    {
        return $this->db->table('t_permission')
            ->join('m_menu AS menu', 'menu.m_id = t_permission.tp_menu_id')
            ->join('m_sub_menu AS submenu', 'submenu.ms_id = t_permission.tp_submenu_id')
            ->select('t_permission.tp_id, menu.m_name as menu_name, submenu.ms_name as submenu_name,')
            ->where([
                't_permission.tp_department_id' => $department_id
            ])
            ->get()->getResultArray();
    }

    public function getSubmenu($department_id, $level_id)
    {
        return $this->db->table('t_permission')
            ->join('m_menu AS menu', 'menu.m_id = t_permission.tp_menu_id')
            ->join('m_sub_menu AS submenu', 'submenu.ms_id = t_permission.tp_submenu_id')            
            ->where([
                't_permission.tp_department_id' => $department_id
            ])
            ->where('t_permission.tp_level', $level_id)
            ->orderBy('submenu.ms_order', 'ASC')
            ->get()->getResultArray();
    }    

    public function getUserMenu($department_id, $level_id)
    {
        return $this->db->table('t_permission')
            ->join('m_menu', 'm_menu.m_id = t_permission.tp_menu_id')
            ->where('t_permission.tp_department_id', $department_id)
            ->where('t_permission.tp_level', $level_id)
            ->groupBy('t_permission.tp_menu_id')
            ->get()->getResultArray();
    }
}