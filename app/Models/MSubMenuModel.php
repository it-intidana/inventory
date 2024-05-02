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
    protected $allowedFields = ['ms_name', 'ms_url', 'ms_menu_id', 'ms_order'];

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
            ->select('ms_id, ms_name, ms_url, ms_menu_id, ms_order')
            ->where('m_sub_menu.ms_id', $id)
            ->get()->getResultArray();
    }

    public function getSubmenu($id)
    {
        $subMenus = $this->db->table('m_sub_menu')
            ->join('m_menu', 'm_menu.m_id = m_sub_menu.ms_menu_id')
            ->select('ms_id, ms_name, ms_url, ms_menu_id, ms_order')
            ->where('m_sub_menu.ms_menu_id', $id)
            ->get()->getResultArray();
    
        // Jika tidak ada submenu yang terkait dengan menu tersebut, tambahkan opsi "Tidak ada Submenu"
        if (empty($subMenus)) {
            $subMenus[] = [
                'ms_id' => 24, // ms_id untuk "Tidak ada Submenu"
                'ms_name' => 'Tidak ada Submenu',
                'ms_url' => '',
                'ms_menu_id' => $id
            ];
        }
    
        return $subMenus;
    }
    

    public function getAllSubmenu()
    {
        return $this->db->table('m_sub_menu')
            ->join('m_menu', 'm_menu.m_id = m_sub_menu.ms_menu_id')
            ->select('ms_id, ms_name, ms_url, ms_menu_id, ms_order')
            ->get()->getResultArray();
    }

    public function deleteSubMenuByMenuId($menuId)
{
    $this->db->table('m_sub_menu')->where('ms_menu_id', $menuId)->delete();
}

}