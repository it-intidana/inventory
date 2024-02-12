<?php

namespace App\Models;

use CodeIgniter\Model;

class TAksesModel extends Model
{
    protected $table      = 't_akses';
    protected $primaryKey = 'ta_id';

    protected $useAutoIncrement = true;
    protected $allowedFields = ['ta_karyawan', 'ta_department', 'ta_department_id', 'ta_level', 'ta_user_id'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getUserAccess()
    {
        return $this->db->table('t_akses')
            ->join('t_users', 't_users.tu_employee_id = t_akses.ta_user_id')
            ->join('p_common', 'p_common.pc_fieldcd = t_akses.ta_department_id')
            ->join('p_common', 'p_common.pc_descrip = t_akses.ta_department')
            ->join('t_users', 't_users.tu_nama = t_akses.ta_karyawan')
            ->join('p_common', 'p_common.pc_fieldcd = t_akses.ta_level')
            ->select('t_akses.ta_id, t_users.tu_nama as ta_karyawan, p_common.pc_descrip as ta_department, p_common.pc_fieldcd as ta_department_id, p_common.pc_fieldcd as ta_level, t_akses.ta_user_id')
            ->get()->getResultArray();
    }
}
