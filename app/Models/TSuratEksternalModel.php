<?php

namespace App\Models;

use CodeIgniter\Model;

class TSuratEksternalModel extends Model
{
    protected $table = 't_surat_eksternal';
    protected $primaryKey = 'tse_id';

    
    protected $defaultConditions = ['tse_deleted_at' => null];
    protected $useSoftDeletes = true;
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'tse_nomor', 'tse_perihal', 'tse_divisi_initial','tse_req_initial','tse_status','tse_divisi', 'tse_bulan', 'tse_tahun', 'tse_diminta_oleh', 'tse_disetujui_oleh', 'tse_created_at', 'tse_updated_at'
    ];
    protected $deletedField  = 'tse_deleted_at';

    public function divisiRequest($id)
    {
        $data = $this->db->table('t_surat_eksternal')
            ->select('tse_perihal,tse_id,tse_nomor,tse_divisi_initial, tse_status, tse_req_initial, tse_bulan, tse_tahun, tse_disetujui_oleh ,tse_diminta_oleh, pc_descrip')
            ->where('tse_id', $id)
            ->where($this->defaultConditions)
            ->join('p_common', 'p_common.pc_fieldcd = t_surat_eksternal.tse_divisi')
            ->get()
            ->getRowArray();

        $words = explode(' ', $data['tse_diminta_oleh']);

        $initials = '';
        foreach ($words as $word) {
            $initials .= strtoupper(substr($word, 0, 1));
        }
        $data['initial'] = $initials;
        return $data;
    }

    public function list()
    {
        $data = $this->db->table('t_surat_eksternal')
            ->select('tse_perihal,tse_diminta_oleh, tse_divisi_initial,tse_id,tse_nomor, tse_status, tse_req_initial, tse_bulan, tse_tahun, tse_disetujui_oleh ,tse_diminta_oleh, pc_descrip')
            ->join('p_common', 'p_common.pc_fieldcd = t_surat_eksternal.tse_divisi')
            ->orderBy('FIELD(tse_status, "0", "1")', '', false) // custom order
            ->orderBy('tse_nomor','DESC')
            ->where($this->defaultConditions)
            ->get()
            ->getResultArray();

        return $data;
    }

    public function lastNomorSurat()
    {
        $data = $this->db->table('t_surat_eksternal')
            ->select('tse_nomor')
            ->where($this->defaultConditions)
            ->where('tse_nomor !=', null)
            ->orderBy('tse_nomor', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        return $data;
    }
}
