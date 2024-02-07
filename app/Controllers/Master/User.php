<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\PBranchModel;
use App\Models\PCommonModel;
use App\Models\TUserModel;


class User extends BaseController
{

  protected $tUser;
  protected $tDepartment;
  protected $pBranch;
  protected $role;
  protected $title;
  protected $route;

  public function __construct()
  {
    $this->tUser = new TUserModel();
    $this->tDepartment = new PCommonModel();
    $this->pBranch = new PBranchModel();
    $this->title = "User";
    $this->route = "user";
    $this->role = session()->get('user_department');
    $this->tu_level = session()->get('tu_level');
  }

  public function index()
  {
    if ($this->role != "0000") {
      return view('errors/html/error_404');
    }
    $data = [
      'title' => $this->title,
      'users' => $this->tUser->getAllUser(),
    ];

    return view('pages/master/user/index', $data);
  }

  public function register()
  {
    if ($this->role != "0000") {
      return view('errors/html/error_404');
    }
    $data = [
      'title' => $this->title,
      'department' => $this->tDepartment->getAllDepartment(),
      'branch' => $this->pBranch->getAllBranchName(),
    ];

    return view('pages/master/user/register', $data);
  }

  public function save()
  {
    helper(['form']);

    $rules = [
      'nama'          => 'required|min_length[3]|max_length[20]',
      'email'         => [
        'rules' => 'required|max_length[50]|is_unique[t_users.tu_email]',
        'errors' => [
          'required' => 'Masukkan User ID.',
          'is_unique' => 'User ID sudah terdaftar'
        ]
      ],
      'password' => 'required|min_length[6]|max_length[200]',
      'confpassword'  => [
        'rules' => 'required|matches[password]',
        'errors' => [
          'required' => 'Masukkan konfirmasi password.',
          'matches' => 'Konfirmasi password tidak cocok',
        ]
      ],
      'cabang' => 'required',
      'employee_id' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Masukkan employee id.',
        ]
      ],
      'department' => 'required',
    ];

    if ($this->validate($rules)) {
      $data = [
        'tu_nama'     => $this->request->getVar('nama'),
        'tu_email'    => strtoupper($this->request->getVar('email')),
        'tu_employee_id'    => $this->request->getVar('employee_id'),
        'tu_password' => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
        'tu_department_id' => $this->request->getVar('department'),
        'tu_kode_cabang' => $this->request->getVar('cabang'),
      ];

      $this->tUser->save($data);
      session()->setFlashdata('message', 'Berhasil mendaftarkan user');
      return redirect()->to(base_url($this->route));
    } else {
      $data = [
        'validation' => $this->validator,
        'title' => $this->title,
        'department' => $this->tDepartment->getAllDepartment(),
        'branch' => $this->pBranch->getAllBranchName(),
      ];
      echo view('pages/master/user/register', $data);
    }
  }

  public function edit($id){
    if (session('user_id') == $id || $this->role == '0000') {
      $data = array(
        'user' => $this->tUser->find($id),
        'title' => $this->title,
      );
      return view('pages/master/user/edit', $data);
    }
    return view('errors/html/error_404');
  }

  public function update($id)
  {
    $validation = $this->validate([
      'password' => [
        'rules'  => 'required|min_length[8]|max_length[200]',
        'errors' => [
          'required' => 'Masukkan Password Baru.'
        ]
      ],
      'confpassword' => [
        'rules'  => 'matches[password]',
        'errors' => [
          'matches' => 'Password yang anda masukkan berbeda'
        ]
      ],
    ]);

    if (!$validation) {
      return view('pages/master/user/edit', [
        'user' => $this->tUser->find($id),
        'validation' => $this->validator,
        'title' => $this->title,
      ]);
    } else {
      $this->tUser->update($id, [
        "tu_password" =>  password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
      ]);
      session()->setFlashdata('message', 'Password Berhasil Diubah');
      return redirect()->to(base_url('dashboard'));
    }
  }

  public function profile($id)
  {
    if (session('user_id') == $id || $this->role == '0000') {
      $data = array(
        'user' => $this->tUser->find($id),
        'department' => $this->tDepartment->getAllDepartment(),
        'title' => $this->title,
        'cabang'=>$this->pBranch->getAllBranchName()
      );
      return view('pages/master/user/profile', $data);
    }
    return view('errors/html/error_404');
  }

  public function updateProfile($id)
  {
    $validation = [
      'nama' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Masukkan nama'
        ]
      ],
      'department' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Pilih department'
        ]
      ],
      'email' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Masukkan user ID'
        ]
      ],
      'cabang' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Pilih cabang'
        ]
      ],
      'employeed' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Masukkan Employee ID'
        ]
      ],
    ];

    if (!$validation) {
      $data = array(
        'user' => $this->tUser->find($id),
        'title' => $this->title,
        'validation' => $this->validator,
      );
      return view('pages/master/user/profile', $data);
    } else {
      $data = [
        'tu_nama' => $this->request->getVar('nama'),
        'tu_department_id' => $this->request->getVar('department'),
        'tu_employee_id' => $this->request->getVar('employee'),
        'tu_kode_cabang' => $this->request->getVar('cabang'),
      ];

      $this->tUser->update($id, $data);
      session()->setFlashdata('message', 'Profile Berhasil Diubah');
      return redirect()->to(base_url('user'));
    }
  }

  public function permission()
    {
      if ($this->role != "0000") {
        return view('errors/html/error_404');
      }
      $data = [
        'title' => $this->title,
        'users' => $this->tUser->getAllUser(),
      ];
        return view('pages/master/user/permission', $data);
    }

    public function akses($id)
  {
    if (session('user_id') == $id || $this->role == '0000') {
      $data = array(
        'user' => $this->tUser->find($id),
        'department' => $this->tDepartment->getAllDepartment(),
        'title' => $this->title,
        'cabang'=>$this->pBranch->getAllBranchName()
      );
      return view('pages/master/user/akses', $data);
    }
    return view('errors/html/error_404');
  }

  public function beriAkses(){
    
  }

}
