<?php

namespace App\Models;

use CodeIgniter\Model;

class TDocument extends Model
{
    protected $DBGroup = 'default';
    protected $table = 't_document';
    protected $primaryKey = 'td_id';
    protected $useAutoIncrement = true;
    protected $insertID = 0;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['td_id', 'td_name', 'td_category', 'td_referensi', 'td_kelurahan', 'td_description', 'td_divisi', 'td_user_id', 'td_user_update', 'td_file_1', 'td_file_2', 'td_file_3', 'td_file_4', 'td_file_5', 'td_file_name_1', 'td_file_name_2', 'td_file_name_3', 'td_file_name_4', 'td_file_name_5', 'td_is_booked', 'td_created_at', 'td_updated_at', 'td_deleted_at'];

    public function getDocumentInfo($userDepartment)
    {
        return $this->db->table('t_document')
            ->join('p_common', 'p_common.pc_fieldcd = t_document.td_divisi')
            ->join('t_users', 't_users.tu_id = t_document.td_user_id')
            ->select('td_id,  td_name,td_category, td_referensi, td_kelurahan, td_file_1, td_file_2, td_file_3, td_file_4, td_file_5, td_file_name_1, td_file_name_2, td_file_name_3, td_file_name_4, td_file_name_5, td_description, td_divisi, p_common.pc_descrip AS td_descrip, t_users.tu_nama AS td_user,  td_is_booked, td_created_at, td_updated_at ')
            ->where('td_divisi !=', $userDepartment)
            ->where('t_document.td_deleted_at', null)
            ->orderBy('t_document.td_id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getDocumentInfoById($id)
    {
        return $this->db->table('t_document')
            ->join('p_common', 'p_common.pc_fieldcd = t_document.td_divisi')
            ->join('t_users', 't_users.tu_id = t_document.td_user_id')
            ->join('t_files', 't_files.tf_td_id = t_document.td_id')
            ->join('t_users as t_users2', 't_users2.tu_id = t_document.td_user_update', 'left')
            ->select('td_id, td_name, td_category, td_referensi, td_kelurahan, tf_url, tf_filename, tf_id, tf_td_id, td_file_1, td_file_2, td_file_3, td_file_4, td_file_5, td_file_name_1, td_file_name_2, td_file_name_3, td_file_name_4, td_file_name_5, td_description, td_divisi, p_common.pc_descrip AS td_descrip, t_users2.tu_nama AS td_user_update, t_users.tu_nama AS td_user,  td_is_booked, td_created_at, td_updated_at ')
            ->where('td_id', $id)
            ->get()
            ->getRowArray();
    }

    public function getDepartment()
    {
        return $this->db->table('t_document')
            ->join('p_common', 'p_common.pc_fieldcd = t_document.td_divisi')
            ->get()
            ->getResultArray();
    }

    public function getDocumentDepart($department)
    {
        $pCommon = new PCommonModel();
        if ($pCommon->checkUserAccess($department)) {
            return $this->db->table('t_document')
                ->join('p_common', 'p_common.pc_fieldcd = t_document.td_divisi')
                ->join('t_users', 't_users.tu_id = t_document.td_user_id')
                ->join('t_users as t_users2', 't_users2.tu_id = t_document.td_user_update', 'left')
                ->whereNotIn('td_category', ['Sertifikat Nasabah'])
                ->where('td_deleted_at', null)
                ->select('td_id, td_name, td_category, td_referensi, td_user_id, td_user_update, td_kelurahan, td_file_1, td_file_2, td_file_3, td_file_4, td_file_5, td_file_name_1, td_file_name_2, td_file_name_3, td_file_name_4, td_file_name_5, td_description, td_divisi, p_common.pc_descrip AS td_descrip, t_users.tu_nama AS td_user, COALESCE(t_users2.tu_nama, "-") AS td_user_update, td_is_booked, td_created_at, td_updated_at')
                ->get()
                ->getResultArray();
        } else {
            return $this->db->table('t_document')
                ->orderBy('td_id', 'DESC')
                ->join('p_common', 'p_common.pc_fieldcd = t_document.td_divisi')
                ->join('t_users', 't_users.tu_id = t_document.td_user_id')
                ->join('t_users as t_users2', 't_users2.tu_id = t_document.td_user_update', 'left')
                ->whereNotIn('td_category', ['Sertifikat Nasabah'])
                ->where('td_deleted_at', null)
                ->select('td_id, td_name, td_category, td_referensi, td_user_id, td_user_update, td_kelurahan, td_file_1, td_file_2, td_file_3, td_file_4, td_file_5, td_file_name_1, td_file_name_2, td_file_name_3, td_file_name_4, td_file_name_5, td_description, td_divisi, p_common.pc_descrip AS td_descrip, t_users.tu_nama AS td_user, COALESCE(t_users2.tu_nama, "-") AS td_user_update, td_is_booked, td_created_at, td_updated_at')
                ->where('td_divisi', $department)
                ->get()
                ->getResultArray();
        }
    }

    public function getAllSertifikat($department)
    {
        return $this->db->table('t_document')
            ->join('p_common', 'p_common.pc_fieldcd = t_document.td_divisi')
            ->join('t_users', 't_users.tu_id = t_document.td_user_id')
            ->join('t_users as t_users2', 't_users2.tu_id = t_document.td_user_update', 'left')
            ->whereIn('td_category', ['Sertifikat Nasabah'])
            ->where('td_deleted_at', null)
            ->select('td_id,  td_name,td_category, td_referensi, td_kelurahan, td_file_1, td_file_2, td_file_3, td_file_4, td_file_5, td_file_name_1, td_file_name_2, td_file_name_3, td_file_name_4, td_file_name_5, td_description, td_divisi, p_common.pc_descrip AS td_descrip, t_users.tu_nama AS td_user, COALESCE(t_users2.tu_nama, "-") AS td_user_update,  td_is_booked, td_created_at, td_updated_at ')
            ->get()
            ->getResultArray();
    }


    public function riwayatDokumen($startDate, $endDate, $category, $divisi, $department)
    {
        $pCommon = new PCommonModel();
        if ($pCommon->checkUserAccess($department)) {
            $query = $this->db->table('t_document')
                ->join('p_common', 'p_common.pc_fieldcd = t_document.td_divisi')
                ->join('t_users', 't_users.tu_id = t_document.td_user_id')
                ->join('t_users as t_users2', 't_users2.tu_id = t_document.td_user_update', 'left')
                ->where('td_deleted_at', null)
                ->select('td_id, td_name, td_category, td_referensi, td_kelurahan, td_file_1, td_file_2, td_file_3, td_file_4, td_file_5, td_file_name_1, td_file_name_2, td_file_name_3, td_file_name_4, td_file_name_5, td_description, td_divisi, p_common.pc_descrip AS td_descrip, t_users.tu_nama AS td_user, COALESCE(t_users2.tu_nama, "-") AS td_user_update, td_is_booked, td_created_at, td_updated_at');

            if (!empty($startDate)) {
                $query->where('td_created_at >=', $startDate);
            }

            if (!empty($endDate)) {
                $query->where('td_created_at <=', $endDate);
            }

            if (!empty($category) && $category != '0') {
                $query->where('td_category', $category);
            }

            if (!empty($divisi) && $divisi != '0') {
                $query->where('td_divisi', $divisi);
            }

            $query->orderBy('t_document.td_id', 'DESC');
            return $query->get()->getResultArray();
        } else {
            $query = $this->db->table('t_document')
                ->join('p_common', 'p_common.pc_fieldcd = t_document.td_divisi')
                ->join('t_users', 't_users.tu_id = t_document.td_user_id')
                ->join('t_users as t_users2', 't_users2.tu_id = t_document.td_user_update', 'left')
                ->where('td_divisi', $department)
                ->where('td_deleted_at', null)
                ->select('td_id, td_name, td_category, td_referensi, td_kelurahan, td_file_1, td_file_2, td_file_3, td_file_4, td_file_5, td_file_name_1, td_file_name_2, td_file_name_3, td_file_name_4, td_file_name_5, td_description, td_divisi, p_common.pc_descrip AS td_descrip, t_users.tu_nama AS td_user, COALESCE(t_users2.tu_nama, "-") AS td_user_update, td_is_booked, td_created_at');

            if (!empty($startDate)) {
                $query->where('td_created_at >=', $startDate);
            }

            if (!empty($endDate)) {
                $query->where('td_created_at <=', $endDate);
            }

            if (!empty($category) && $category != '0') {
                $query->where('td_category', $category);
            }

            if (!empty($divisi) && $divisi != '0') {
                $query->where('td_divisi', $divisi);
            }

            $query->orderBy('t_document.td_id', 'DESC');
            return $query->get()->getResultArray();
        }
    }

    public function dokumenAll($category, $divisi, $department)
    {
        $query = $this->db->table('t_document')
            ->join('p_common', 'p_common.pc_fieldcd = t_document.td_divisi')
            ->join('t_users', 't_users.tu_id = t_document.td_user_id')
            ->join('t_users as t_users2', 't_users2.tu_id = t_document.td_user_update', 'left')
            ->where('td_divisi !=', $department)
            ->where('td_deleted_at', null)
            ->select('td_id, td_name, td_category, td_referensi, td_kelurahan, td_description, td_divisi, p_common.pc_descrip AS td_descrip, t_users.tu_nama AS td_user, COALESCE(t_users2.tu_nama, "-") AS td_user_update, td_is_booked, td_created_at');

        if (!empty($category) && $category != '0') {
            $query->where('td_category', $category);
        }

        if (!empty($divisi) && $divisi != '0') {
            $query->where('td_divisi', $divisi);
        }

        $query->orderBy('t_document.td_id', 'DESC');
        return $query->get()->getResultArray();
    }
}

