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
    protected $allowedFields = ['ms_name', 'ms_url', 'ms_menu_id', 'm_class'];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    public function getAllSubMenu()
    {
        return $this->db->table('m_sub_menu')
            ->join('m_menu', 'm_menu.m_id = m_sub_menu.ms_menu_id')
            ->select('m_sub_menu.ms_id, m_sub_menu.ms_name, m_sub_menu.ms_class, m_sub_menu.ms_url, m_sub_menu.ms_menu_id')
            ->get()->getResultArray();
    }

}
