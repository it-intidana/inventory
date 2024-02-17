<?php

namespace App\Models;

use CodeIgniter\Model;

class MMenuModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'm_menu';
    protected $primaryKey       = 'm_id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['m_name', 'm_url', 'm_icon', 'm_class'];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    public function index()
    {
        $menuModel = new MMenuModel();
        $subMenuModel = new MSubMenuModel();
    
        $menus = $menuModel->getAllMenu();
    
        foreach ($menus as &$menu) {
            $menu['sub_menus'] = $subMenuModel->getSubMenuByMenuId($menu['m_id']);
        }
    
        $data = [
            'menus' => $menus,
        ];
    
        return view('sidebar', $data);
    }
    


    public function getAllMenu()
    {
        return $this->db->table('m_menu')
        ->select('m_id, m_name, m_url, m_icon, m_class')
        ->get()->getResultArray();
    }

    public function getSubMenuByMenuId($menuId)
    {
        return $this->db->table('m_sub_menu')
            ->join('m_menu', 'm_menu.m_id = m_sub_menu.ms_menu_id')
            ->select('m_sub_menu.ms_id, m_sub_menu.ms_name, m_sub_menu.ms_class, m_sub_menu.ms_url, m_sub_menu.ms_menu_id')
            ->where('m_sub_menu.ms_menu_id', $menuId)
            ->get()->getResultArray();
    }
}
