<?php

namespace App\Models;

use CodeIgniter\Model;

class PCommonModel extends Model
{
    protected $table = 'p_common';
    protected $primaryKey = 'pc_fieldcd';

    protected $useAutoIncrement = true;
    protected $allowedFields = ['pc_fieldnm', 'pc_fieldcd', 'pc_descrip', 'pc_useride', 'pc_updatedte'];
    protected $useTimestamps = true;
    protected $createdField = 'pc_update_dte';
    protected $updatedField = 'pc_update_dte';

    public function checkBarangAccess($userDepartment)
    {
        $accessList = $this->db->table('p_common')
            ->select('pc_descrip')
            ->where('pc_fieldnm', 'AKSESBARANG')
            ->get()
            ->getRowArray();

        if ($accessList) {
            $accessArray = json_decode($accessList['pc_descrip'], true);
            if (in_array($userDepartment, $accessArray)) {
                return true;
            }
        }

        return false;
    }

    public function kadivAkses($level)
    {
        $accessList = $this->db->table('p_common')
            ->select('pc_descrip')
            ->where('pc_fieldnm', 'AKSESKADIV')
            ->get()
            ->getRowArray();

        if ($accessList) {
            $accessArray = json_decode($accessList['pc_descrip'], true);
            if (in_array($level, $accessArray)) {
                return true;
            }
        }

        return false;
    }

    public function getAllJenisBarang()
    {
        return $this->db->table('p_common')
            ->select('pc_descrip, pc_fieldcd')
            ->where('pc_fieldnm', 'JENISBARANG')
            ->get()->getResultArray();
    }

    public function getAllCategoryBarang()
    {
        return $this->db->table('p_common')
            ->select('pc_descrip, pc_fieldcd')
            ->where('pc_fieldnm', 'CATEGORYITEM')
            ->get()->getResultArray();
    }

    public function getAllMerekBarang()
    {
        return $this->db->table('p_common')
            ->select('pc_descrip, pc_fieldcd')
            ->where('pc_fieldnm', 'MEREK')
            ->orderBy('pc_fieldcd', 'ASC')
            ->get()->getResultArray();
    }

    public function getAllVendor()
    {
        return $this->db->table('p_common')
            ->select('pc_descrip, pc_fieldcd')
            ->where('pc_fieldnm', 'VENDOR')
            ->get()->getResultArray();
    }

    public function getLimit()
    {
        $result = $this->db->table('p_common')
            ->select('pc_descrip')
            ->where('pc_fieldnm', 'LIMIT')
            ->get()->getRowArray();

        return isset($result['pc_descrip']) ? (int) $result['pc_descrip'] : 0;
    }


    public function getAllKodeBarang()
    {
        return $this->db->table('p_common')
            ->select('pc_descrip, pc_fieldcd')
            ->where('pc_fieldnm', 'KODEINV')
            ->get()->getResultArray();
    }

    public function getAllCabangBarang()
    {
        return $this->db->table('p_common')
            ->select('pc_descrip, pc_fieldcd')
            ->where('pc_fieldnm', 'KODECAB')
            ->get()->getResultArray();
    }

    public function getAllKantorBarang()
    {
        return $this->db->table('p_common')
            ->select('pc_descrip, pc_fieldcd')
            ->where('pc_fieldnm', 'KODEKANT')
            ->get()->getResultArray();
    }

    public function getAllDepartment()
    {
        return $this->db->table('p_common')
            ->select('pc_descrip, pc_fieldcd')
            ->where('pc_fieldnm', 'DEPARTMENT')
            ->get()->getResultArray();
    }

    public function getAllLevel()
    {
        return $this->db->table('p_common')
            ->select('pc_descrip, pc_fieldcd')
            ->where('pc_fieldnm', 'LEVEL')
            ->orderBy('pc_fieldcd', 'ASC')
            ->get()->getResultArray();
    }

    public function notifGA($userDepartment)
    {
        $accessList = $this->db->table('p_common')
            ->select('pc_descrip')
            ->where('pc_fieldcd', 'NT01')
            ->get()
            ->getRowArray();

        if ($accessList) {
            $accessArray = json_decode($accessList['pc_descrip'], true);
            if (in_array($userDepartment, $accessArray)) {
                return true;
            }
        }

        return false;
    }
}
