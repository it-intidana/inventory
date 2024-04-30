<?php

namespace App\Controllers;

use App\Models\TLogPeminjamMobilModel;
use App\Models\TLogPeminjamRoomModel;
use App\Models\TMeetingRoomModel;
use App\Models\TMobilModel;
use App\Models\TPeminjamMobilModel;
use App\Models\TPeminjamRoomModel;
use App\Models\TUserModel;
use App\Models\PCommonModel;
use App\Models\TFiles;
use App\Models\TLogPeminjamDocument;
use App\Models\tDocument;
use App\Models\TpeminjamDocument;

class Login extends BaseController
{
    protected $tUser;
    protected $tMobil;
    protected $tPeminjamMobil;
    protected $tLogPeminjamMobil;
    protected $tRoom;
    protected $tPeminjamRoom;
    protected $tLogPeminjamRoom;
    protected $pCommon;
    protected $userID;
    protected $title;
    protected $department;
    protected $tDocument;
    protected $tPeminjamDocument;
    protected $tLogPeminjamDocument;
    protected $tFile;

    public function __construct()
    {
        $this->tMobil = new TMobilModel();
        $this->tPeminjamMobil = new TPeminjamMobilModel();
        $this->tLogPeminjamMobil = new TLogPeminjamMobilModel();
        $this->tRoom = new TMeetingRoomModel();
        $this->tPeminjamRoom = new TPeminjamRoomModel();
        $this->tLogPeminjamRoom = new TLogPeminjamRoomModel();
        $this->tUser = new TUserModel();
        $this->pCommon = new PCommonModel();
        $this->tDocument = new TDocument();
        $this->tPeminjamDocument = new TpeminjamDocument();
        $this->tLogPeminjamDocument = new TLogPeminjamDocument();
        $this->tFile = new TFiles();
        $this->tUser = new TUserModel();
        $this->userID = session()->get('user_id');
        $this->title = "Dokumen";
        $this->department = session()->get('user_department');
    }

    public function index()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('dashboard');
        }
        return view('pages/auth/login');
    }

    public function auth()
    {
        $session = session();
        $email = $this->request->getVar('email');
        $password = $this->request->getVar('password');
        $data = $this->tUser->where('tu_email', $email)->first();
        if ($data) {
            $pass = $data['tu_password'];
            $verify_pass = password_verify($password, $pass);
            if ($verify_pass) {
                $id = $data['tu_id'];

                $ses_data = [
                    'user_id'  => $id,
                    'employee_id' => $data['tu_employee_id'],
                    'user_name'     => $data['tu_nama'],
                    'user_email'    => $data['tu_email'],
                    'user_cabang'    => $data['tu_kode_cabang'],
                    'user_department'    => $data['tu_department_id'],
                    'tu_level'      => $data['tu_level'],
                    'logged_in'     => TRUE
                ];
                $this->overDueCar();
                $this->overDueRoom();
                $this->completeOverdueDocuments($data['tu_department_id']);
                $update_data = [
                    'tu_last_login' => date('Y/m/d H:i:s'),
                ];
                $this->tUser->update($id, $update_data);
                $session->set($ses_data);
                return redirect()->to('dashboard');
            } else {
                $session->setFlashdata('message', 'Wrong Password');
                return redirect()->to('');
            }
        } else {
            $session->setFlashdata('message', 'Email not Found');
            return redirect()->to('');
        }
    }



    private function overDueCar()
    {
        $overwaitcar = $this->tPeminjamMobil
            ->where('tpm_end_date <', date('Y-m-d H:i:s'))
            ->where('tpm_is_active', 1)
            ->where('tpm_progress', 0)
            ->findAll();

        foreach ($overwaitcar as $peminjam) {
            $updateData = [
                "tpm_is_active" => 0,
                "tpm_progress" => 3,
                'tpm_status' => 'Selesai'
            ];
            $this->tPeminjamMobil->update($peminjam['tpm_id'], $updateData);
            $log = [
                'tpm_id' => $peminjam['tpm_id'],
                'tlpm_useride' => "System",
                'tlpm_message' => 'Tanggal peminjaman telah berakhir/expired',
            ];
            $dataRoom = [
                'tm_is_booked' => 0,
            ];
            $this->tMobil->update($peminjam['tm_id'], $dataRoom);
            $this->tLogPeminjamMobil->insert($log);
        }
    }
    private function overDueRoom()
    {
        $overwaitroom = $this->tPeminjamRoom
            ->where('tpr_end_date <', date('Y-m-d H:i:s'))
            ->where('tpr_is_active', 1)
            ->where('tpr_progress', 0)
            ->orWhere('tpr_progress', 1)
            ->findAll();

        foreach ($overwaitroom as $peminjam) {
            $updateData = [
                "tpr_is_active" => 0,
                "tpr_progress" => 2,
                'tpr_status' => 'Selesai',
                'tpr_actual_end' => date('Y-m-d H:i:s')
            ];
            $this->tPeminjamRoom->update($peminjam['tpr_id'], $updateData);
            $log = [
                'tpr_id' => $peminjam['tpr_id'],
                'tlpr_useride' => "System",
                'tlpr_keterangan' => 'Tanggal peminjaman telah berakhir/expired',
            ];
            $dataRoom = [
                'tmr_is_booked' => 0,
            ];
            $this->tRoom->update($peminjam['tmr_id'], $dataRoom);
            $this->tLogPeminjamRoom->insert($log);
        }
    }

    private function completeOverdueDocuments($userDepartmentId)
    {
        $overdueDocuments = $this->tPeminjamDocument
            ->where('tpd_end_date <', date('Y-m-d'))
            // ->where('tpd_divisi', $userDepartmentId)
            // ->where('tpd_is_active', 1)
            // ->where('tpd_progress', 1)
            // ->where('tpd_status', 'Dipakai')
            ->findAll();

        foreach ($overdueDocuments as $peminjam) {
            $end_date = date("Y-m-d ");
            $updateData = [
                "tpd_actual_end" => $end_date,
                "tpd_is_active" => 0,
                "tpd_progress" => 2,
                'tpd_status' => 'Selesai'
            ];
            $this->tPeminjamDocument->update($peminjam['tpd_id'], $updateData);
            $log = [
                'tpd_id' => $peminjam['tpd_id'],
                'tlpd_useride' => "System",
                'tlpd_keterangan' => 'Peminjaman Dokumen Telah Berakhir/Expired',
            ];
            $dataRoom = [
                'td_is_booked' => 0,
            ];
            $this->tDocument->update($peminjam['td_id'], $dataRoom);
            $this->tLogPeminjamDocument->insert($log);
        }
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('');
    }
}
