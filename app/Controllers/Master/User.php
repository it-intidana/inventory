<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\PBranchModel;
use App\Models\PCommonModel;
use App\Models\TUserModel;
use App\Models\TAksesModel;

use CodeIgniter\API\ResponseTrait;

class User extends BaseController
{
  use ResponseTrait;

  protected $tUser;
  protected $tDepartment;
  protected $pBranch;
  protected $tAkses;
  protected $role;
  protected $title;
  protected $route;

  public function __construct()
  {
    $this->tUser = new TUserModel();
    $this->tDepartment = new PCommonModel();
    $this->pBranch = new PBranchModel();
    $this->tAkses = new TAksesModel();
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
      'nama' => 'required|min_length[3]|max_length[20]',
      'email' => [
        'rules' => 'required|max_length[50]|is_unique[t_users.tu_email]',
        'errors' => [
          'required' => 'Masukkan User ID.',
          'is_unique' => 'User ID sudah terdaftar'
        ]
      ],
      'password' => 'required|min_length[6]|max_length[200]',
      'confpassword' => [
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
        'tu_nama' => $this->request->getVar('nama'),
        'tu_email' => strtoupper($this->request->getVar('email')),
        'tu_employee_id' => $this->request->getVar('employee_id'),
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

  public function edit($id)
  {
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
        'rules' => 'required|min_length[8]|max_length[200]',
        'errors' => [
          'required' => 'Masukkan Password Baru.'
        ]
      ],
      'confpassword' => [
        'rules' => 'matches[password]',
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
        "tu_password" => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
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
        'cabang' => $this->pBranch->getAllBranchName()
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
        'cabang' => $this->pBranch->getAllBranchName(),
        'users' => $this->tAkses->getUserAccess($id)
      );
      return view('pages/master/user/akses', $data);
    }
    return view('errors/html/error_404');
  }
  
  public function beriAkses($id)
  {
      if ($this->role != "0000") {
          return view('errors/html/error_404');
      }
        
      if ($this->request->getMethod() === 'post') {
          return $this->addAkses($id);
      }
        
      $data = [
          'title' => $this->title,
          'user' => $this->tUser->find($id),
          'department' => $this->tDepartment->getAllDepartment(),      
          'level' => $this->tDepartment->getAllLevel(),
      ];
  
      return view('pages/master/user/addAkses', $data);
  }
  
  public function addAkses($id)
  {      
      $user = $this->tUser->find($id);
      if (!$user) {          
          return redirect()->back()->with('error', 'User not found.');
      }
  
      // Mendapatkan data ta_karyawan berdasarkan ta_user_id      
      $ta_karyawan = $user['tu_nama'];
  
      // Mendapatkan data ta_department berdasarkan ta_department_id
      $ta_department_id = $this->request->getPost('department');
      $ta_department = $this->tDepartment->find($ta_department_id)['pc_descrip'];
  
      $ta_level = $this->request->getPost('level');
        
      if ($this->request->getMethod() === 'post') {          
          $formData = [
              'ta_karyawan' => $ta_karyawan,
              'ta_department' => $ta_department,
              'ta_department_id' => $ta_department_id,
              'ta_level' => $ta_level,
              'ta_user_id' => $id, 
          ];          
          $this->tAkses->insert($formData);      
          $userData = $this->tAkses->find($id);
          $userId = $userData['ta_user_id'];    
          return redirect()->to(base_url('user/permission'))->with('success', 'Data akses berhasil disimpan.');
      }      
  }
  

  public function getAkses($id)
  {
    $data = $this->tAkses->find($id);
    return $this->response->setJSON($data);
  }

  public function getAllAkses()
  {
    $data = $this->tAkses->findAll();
    return $this->response->setJSON($data);
  }

  public function getAksesUser($ta_user_id)
  {
    $data = $this->tAkses->where('ta_user_id', $ta_user_id)->findAll();
    return $this->response->setJSON($data);
  }

  public function ubahAkses($id)
  {
    
      if ($this->role != "0000") {
          return view('errors/html/error_404');
      }
        
      if ($this->request->getMethod() === 'post') {
          return $this->updateAkses($id);
      }
        
      $data = [
          'title' => $this->title,
          'user' => $this->tUser->find($id),
          'access' => $this->tAkses->find($id),
          'akses' =>$this->tAkses->getUserAccess($id),
          'department' => $this->tDepartment->getAllDepartment(),      
          'level' => $this->tDepartment->getAllLevel(),
      ];
  
      return view('pages/master/user/updateAkses', $data);
  }

  public function updateAkses($id)
  {
    $ta_department_id = $this->request->getPost('department');
    $ta_department = $this->tDepartment->find($ta_department_id)['pc_descrip'];

    $ta_level = $this->request->getPost('level');

    $data = array(
      'ta_department' => $ta_department,
      'ta_department_id' => $ta_department_id,
      'ta_level' => $ta_level,
    );
    $this->tAkses->update($id, $data);
    $userData = $this->tAkses->find($id);
    $userId = $userData['ta_user_id'];
    return redirect()->to(base_url('user/akses/' . $userId))->with('success', 'Data akses berhasil disimpan.');
  }

  public function deleteAkses($id)
  {
    $userData = $this->tAkses->find($id);
    $userId = $userData['ta_user_id'];
    $this->tAkses->delete($id);    
    $script = "<script>window.location.href = '" . base_url('user/akses/' . $userId) . "';</script>";        
    return $script;
  }

}
