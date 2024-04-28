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
    protected $allowedFields = ['tp_menu_id', 'tp_submenu_id', 'tp_department_id'];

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
            ->select('t_permission.tp_id, menu.m_name as menu_name, submenu.ms_name as submenu_name, department.pc_descrip as department,')
            ->groupBy('tp_department_id, ')
            ->get()->getResultArray();
    }


    public function getMenuSub($id)
    {
        return $this->db->table('t_permission')
            ->join('m_menu AS menu', 'menu.m_id = t_permission.tp_menu_id')
            ->join('m_sub_menu AS submenu', 'submenu.ms_id = t_permission.tp_submenu_id')
            ->join('p_common AS department', 'department.pc_fieldcd = t_permission.tp_department_id')
            ->select('t_permission.tp_id, menu.m_name as menu_name, submenu.ms_name as submenu_name, department.pc_descrip as department,')
            ->where('t_permission.tp_id', $id)
            ->get()->getResultArray();
    }

    public function getSub($id)
    {
        return $this->db->table('t_permission')
            ->join('m_menu AS menu', 'menu.m_id = t_permission.tp_menu_id')
            ->join('m_sub_menu AS submenu', 'submenu.ms_id = t_permission.tp_submenu_id')
            ->join('p_common AS department', 'department.pc_fieldcd = t_permission.tp_department_id')
            ->select('t_permission.tp_id, menu.m_name as menu_name, submenu.ms_name as submenu_name, department.pc_descrip as department,, department.pc_descrip as department')
            ->where('t_permission.tp_id', $id)
            ->get()->getResultArray();
    }

    public function getSubMenu($department_id)
    {
        return $this->db->table('t_permission')
            ->join('m_menu AS menu', 'menu.m_id = t_permission.tp_menu_id')
            ->join('m_sub_menu AS submenu', 'submenu.ms_id = t_permission.tp_submenu_id')
            ->join('p_common AS department', 'department.pc_fieldcd = t_permission.tp_department_id')
            ->select('t_permission.tp_id, m_id, ms_url, ms_name, ms_menu_id, menu.m_name as menu_name, submenu.ms_name as submenu_name, department.pc_descrip as department,')
            ->where([
                't_permission.tp_department_id' => $department_id
            ])
            ->get()->getResultArray();
    }

    public function getsubsub($department_id)
    {
        return $this->db->table('t_permission')
            ->join('m_menu AS menu', 'menu.m_id = t_permission.tp_menu_id')
            ->join('m_sub_menu AS submenu', 'submenu.ms_id = t_permission.tp_submenu_id')
            ->where([
                't_permission.tp_department_id' => $department_id
            ])
            ->orderBy('submenu.ms_order', 'ASC')
            ->get()->getResultArray();
    }

    public function getSubMenuIdDepartment($id, $department_id)
    {
        return $this->db->table('t_permission')
            ->join('m_menu AS menu', 'menu.m_id = t_permission.tp_menu_id')
            ->join('m_sub_menu AS submenu', 'submenu.ms_id = t_permission.tp_submenu_id')
            ->join('p_common AS department', 'department.pc_fieldcd = t_permission.tp_department_id')
            ->select('t_permission.tp_id, m_id, ms_url, ms_name, ms_menu_id, menu.m_name as menu_name, submenu.ms_name as submenu_name, department.pc_descrip as department,')
            ->where('tp_department_id', $department_id)
            ->where('t_permission.tp_menu_id', $id)
            ->get()->getResultArray();
    }

    public function getUserMenu($department_id)
    {
        return $this->db->table('t_permission')
            ->join('m_menu', 'm_menu.m_id = t_permission.tp_menu_id')
            ->where('t_permission.tp_department_id', $department_id)
            ->groupBy('t_permission.tp_menu_id')
            ->get()->getResultArray();
    }
}
