<?php

namespace App\Models;

use CodeIgniter\Model;

class MSubMenuModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'm_sub_menu';
    protected $primaryKey = 'ms_id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['ms_name', 'ms_url', 'ms_menu_id'];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    public function getSubMenuByMenuId($id)
    {
        return $this->db->table('m_sub_menu')
            ->join('m_menu', 'm_menu.m_id = m_sub_menu.ms_menu_id')
            ->select('ms_id, ms_name, ms_url, ms_menu_id')
            ->where('m_sub_menu.ms_menu_id', $id)
            ->get()->getResultArray();
    }

    public function getMenus($menuId)
{
    $submenus = $this->msMenu->getSubMenuByMenuId($menuId);    
}

public function getSubmenu($menuId)
{
    return $this->db->table('m_sub_menu')
        ->where('ms_menu_id', $menuId)
        ->select('ms_id, ms_name, ms_url, ms_menu_id')
        ->get()->getResultArray();
}


    public function getAllSubmenu()
    {
        return $this->db->table('m_sub_menu')
            ->join('m_menu', 'm_menu.m_id = m_sub_menu.ms_menu_id')
            ->select('ms_id, ms_name, ms_url, ms_menu_id')
            ->get()->getResultArray();
    }
}
