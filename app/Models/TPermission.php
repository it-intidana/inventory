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
    protected $allowedFields    = ['tp_menu_id', 'tp_submenu_id', 'tp_user_id'];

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
        ->join('t_users', 't_users.tu_id = t_permission.tp_user_id')
        ->where('t_permission.tp_user_id', $id)                    
        ->select('t_permission.tp_id, menu.m_name as menu_name, submenu.ms_name as submenu_name, t_users.tu_id as tp_user_id')
        ->get()->getResultArray();
}

    
}
