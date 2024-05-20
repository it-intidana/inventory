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
    protected $allowedFields = ['tp_menu_id', 'tp_mdl_id', 'tp_submenu_id'];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    public function getPermission()
    {
        return $this->db->table('t_permission')
            ->join('m_depart_level', 'm_depart_level.mdl_id = t_permission.tp_mdl_id')
            ->join('p_common AS department', 'department.pc_fieldcd = m_depart_level.mdl_depart_id')
            ->join('p_common AS level', 'level.pc_fieldcd = m_depart_level.mdl_level_id')
            ->select('t_permission.tp_id, department.pc_descrip as department, level.pc_descrip as level')            
            ->groupBy('m_depart_level.mdl_depart_id')
            ->groupBy('m_depart_level.mdl_level_id')
            ->get()->getResultArray();
   }

   public function getsubsub($mdl_depart_id)
   {
       return $this->db->table('t_permission')
           ->join('m_menu AS menu', 'menu.m_id = t_permission.tp_menu_id')
           ->join('m_sub_menu AS submenu', 'submenu.ms_id = t_permission.tp_submenu_id')
           ->join('m_depart_level AS depart_level', 'depart_level.mdl_id = t_permission.tp_mdl_id')
           ->select('t_permission.tp_id, menu.m_name as menu_name, submenu.ms_name as submenu_name')
           ->where([
               'depart_level.mdl_depart_id' => $mdl_depart_id
           ])
           ->get()->getResultArray();
   }

   public function getSubmenu($mdl_depart_id, $mdl_level_id)
   {
       return $this->db->table('t_permission')
           ->join('m_menu AS menu', 'menu.m_id = t_permission.tp_menu_id')
           ->join('m_sub_menu AS submenu', 'submenu.ms_id = t_permission.tp_submenu_id')
           ->join('m_depart_level AS depart_level', 'depart_level.mdl_id = t_permission.tp_mdl_id')            
           ->where([
               'depart_level.mdl_depart_id' => $mdl_depart_id
           ])
           ->where('depart_level.mdl_level_id', $mdl_level_id)
           ->orderBy('submenu.ms_order', 'ASC')
           ->get()->getResultArray();
   }    

   public function getUserMenu($mdl_depart_id, $mdl_level_id)
   {
       return $this->db->table('t_permission')
           ->join('m_menu', 'm_menu.m_id = t_permission.tp_menu_id')
           ->join('m_depart_level AS depart_level', 'depart_level.mdl_id = t_permission.tp_mdl_id')
           ->where('depart_level.mdl_depart_id', $mdl_depart_id)
           ->where('depart_level.mdl_level_id', $mdl_level_id)
           ->groupBy('t_permission.tp_menu_id')
           ->get()->getResultArray();
   }
}