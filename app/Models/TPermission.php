<?php

namespace App\Models;

use CodeIgniter\Model;

class TPermission extends Model
{
    protected $DBGroup = 'default';
    protected $table = 't_permission';
    protected $primaryKey = 'tp_id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['tp_menu_id', 'tp_submenu_id', 'tp_department_id', 'tp_level_id'];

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
            ->join('p_common AS level', 'level.pc_fieldcd = t_permission.tp_level_id')
            ->select('t_permission.tp_id, menu.m_name as menu_name, submenu.ms_name as submenu_name, department.pc_descrip as department, level.pc_descrip as level')
            ->groupBy('tp_department_id, tp_level_id')
            ->get()->getResultArray();
    }


    public function getMenuSub($id)
    {
        return $this->db->table('t_permission')
            ->join('m_menu AS menu', 'menu.m_id = t_permission.tp_menu_id')
            ->join('m_sub_menu AS submenu', 'submenu.ms_id = t_permission.tp_submenu_id')
            ->join('p_common AS department', 'department.pc_fieldcd = t_permission.tp_department_id')
            ->join('p_common AS level', 'level.pc_fieldcd = t_permission.tp_level_id')
            ->select('t_permission.tp_id, menu.m_name as menu_name, submenu.ms_name as submenu_name, department.pc_descrip as department, level.pc_descrip as level, department.pc_descrip as department')
            ->where('t_permission.tp_id', $id)
            ->get()->getResultArray();
    }

    public function getSub($id)
    {
        return $this->db->table('t_permission')
            ->join('m_menu AS menu', 'menu.m_id = t_permission.tp_menu_id')
            ->join('m_sub_menu AS submenu', 'submenu.ms_id = t_permission.tp_submenu_id')
            ->join('p_common AS department', 'department.pc_fieldcd = t_permission.tp_department_id')
            ->join('p_common AS level', 'level.pc_fieldcd = t_permission.tp_level_id')
            ->select('t_permission.tp_id, menu.m_name as menu_name, submenu.ms_name as submenu_name, department.pc_descrip as department, level.pc_descrip as level, department.pc_descrip as department')
            ->where('t_permission.tp_id', $id)
            ->get()->getResultArray();
    }

    public function getsubsub($department_id, $level_id)
    {
        return $this->db->table('t_permission')
            ->join('m_menu AS menu', 'menu.m_id = t_permission.tp_menu_id')
            ->join('m_sub_menu AS submenu', 'submenu.ms_id = t_permission.tp_submenu_id')
            ->join('p_common AS department', 'department.pc_fieldcd = t_permission.tp_department_id')
            ->join('p_common AS level', 'level.pc_fieldcd = t_permission.tp_level_id')
            ->select('t_permission.tp_id, menu.m_name as menu_name, submenu.ms_name as submenu_name, department.pc_descrip as department, level.pc_descrip as level')
            ->where([
                't_permission.tp_department_id' => $department_id,
                't_permission.tp_level_id' => $level_id
            ])
            ->get()->getResultArray();
    }


}
