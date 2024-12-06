<?php

namespace App\Controllers;


use App\Models\TPeminjamBarang;
use App\Models\TUserModel;
use App\Models\PCommonModel;
use DateTime;

class Login extends BaseController
{
    protected $tUser;
    protected $pCommon;
    protected $userID;
    protected $title;
    protected $department;

    public function __construct()
    {        
        $this->tUser = new TUserModel();
        $this->pCommon = new PCommonModel();        
        $this->tUser = new TUserModel();
        $this->userID = session()->get('user_id');
        $this->title = "Inventaris";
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
                $update_data = [
                    'tu_last_login' => date('Y/m/d H:i:s'),
                ];
                $this->tUser->update($id, $update_data);
                $session->set($ses_data);

                $expiredDays = $this->pCommon->where('pc_fieldcd', 'ET1')->first();
                $days_limit = isset($expiredDays['pc_descrip']) ? $expiredDays['pc_descrip'] : 90;
                $last_login = new DateTime($data['tu_last_login']);
                $lastdate_pass = $data['tu_last_updated_password'] ? new DateTime($data['tu_last_updated_password']) : null;
                $limit_date = (clone $last_login)->modify("-{$days_limit} days");

                if (is_null($lastdate_pass) || $lastdate_pass < $limit_date) {
                    return redirect()->to(base_url('user/password'));
                }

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

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('');
    }

    public function checkNewPinjam()
    {
        $session = session();
        $userDepartment = $session->get('user_department');
        $lastCheckedPinjam = $session->get('lastCheckedPinjam') ?? 0;
        $lastCheckedTime = date('Y-m-d H:i:s', strtotime('-1 minutes'));

        $model = new TPeminjamBarang();
        $newData = $model->where('tpb_created_at >', $lastCheckedTime)
            ->where('tpb_id >', $lastCheckedPinjam)
            ->orderBy('tpb_id', 'DESC')
            ->first();

        if ($newData) {
            $pCommonModel = new PCommonModel();
            $userHasAccess = $pCommonModel->notifGA($userDepartment);

            if ($userHasAccess) {
                $session->set('lastCheckedPinjam', $newData['tpb_id']);
                return $this->response->setJSON(['newData' => true]);
            }
        }

        return $this->response->setJSON(['newData' => false]);
    }
}
