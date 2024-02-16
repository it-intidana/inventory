<?php

namespace App\Controllers;

use App\Models\TAksesModel;
use App\Models\TUserModel;

class Login extends BaseController
{
    protected $tUser;

    protected $tAkses;

    public function __construct()
    {
        $this->tUser = new TUserModel();
        $this->tAkses = new TAksesModel();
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
                $taAksesData = $this->tAkses->getUserAccess($id);
                $ta_department_id = $taAksesData['department_id'];
                
                $ses_data = [
                    'user_id'  => $id,
                    'employee_id' => $data['tu_employee_id'],
                    'user_name'     => $data['tu_nama'],
                    'user_email'    => $data['tu_email'],
                    'user_cabang'    => $data['tu_kode_cabang'],
                    'user_akses'    => $ta_department_id,
                    'user_department'    => $data['tu_department_id'],
                    'tu_level'      => $data['tu_level'],
                    'logged_in'     => TRUE
                ];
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

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('');
    }
}
