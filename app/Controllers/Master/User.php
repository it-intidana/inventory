<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;

use App\Models\MMenuModel;
use App\Models\MSubMenuModel;
use App\Models\PBranchModel;
use App\Models\PCommonModel;
use App\Models\TUserModel;
use App\Models\TAksesModel;
use App\Models\TPermission;

use CodeIgniter\API\ResponseTrait;

class User extends BaseController
{
  use ResponseTrait;

  protected $tUser;
  protected $tDepartment;
  protected $pBranch;
  protected $tAkses;
  protected $mMenu;
  protected $msMenu;
  protected $role;
  protected $title;
  protected $route;

  protected $tPermission;

  public function __construct()
  {
    $this->tUser = new TUserModel();
    $this->tDepartment = new PCommonModel();
    $this->pBranch = new PBranchModel();
    $this->tAkses = new TAksesModel();
    $this->tPermission = new TPermission();
    $this->mMenu = new MMenuModel();
    $this->msMenu = new MSubMenuModel();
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
      'level' => $this->tUser->getUserLevel(),      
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
        'users' => $this->tAkses->getUserAccess($id),
        'permission' => $this->tPermission->getPermission($id),
        'level' => $this->tUser->getUserLevel(),      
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
      'menu' => $this->mMenu->getAllMenu(),      
      // 'submenu' => $this->msMenu->getAllSubmenu(),
      // 'submenu' => $this->msMenu->getSubMenuByMenuId($id),
      'submenu' => $this->msMenu->getSubmenu($id),
    ];

    return view('pages/master/user/addAkses', $data);
  }


  public function addAkses($id)
  {
    $user = $this->tUser->find($id);
    if (!$user) {
      return redirect()->back()->with('error', 'User not found.');
    }

    $tp_department_id = $this->request->getPost('department');
    $tp_menu_id = $this->request->getPost('menu');
    $tp_submenu_id = $this->request->getPost('submenu');
    $tp_level_id = $this->request->getPost('level');

    if ($this->request->getMethod() === 'post') {
      $formData = [
        'tp_department_id' => $tp_department_id,
        'tp_menu_id' => $tp_menu_id,
        'tp_submenu_id' => $tp_submenu_id,
        'tp_level_id' => $tp_level_id,
        'tp_user_id' => $id,
      ];
      $this->tPermission->insert($formData);
      $userData = $this->tPermission->find($id);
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
      'department' => $this->tDepartment->getAllDepartment(),
      'level' => $this->tDepartment->getAllLevel(),
      'menu' => $this->mMenu->getAllMenu(),
      // 'submenu' => $this->msMenu->getSubMenuByMenuId($this->request->getPost('menu')),
      'submenu' => $this->msMenu->getAllSubmenu(),
      'permission' => $this->tPermission->find($id),
      'subsmenus' => $this->msMenu->find($id),
    ];

    return view('pages/master/user/updateAkses', $data);
  }

  public function updateAkses($id)
  {
    $tp_department_id = $this->request->getPost('department');
    $tp_menu_id = $this->request->getPost('menu');
    $tp_submenu_id = $this->request->getPost('submenu');
    $tp_level_id = $this->request->getPost('level');

    $data = array(
      'tp_department_id' => $tp_department_id,
        'tp_menu_id' => $tp_menu_id,
        'tp_submenu_id' => $tp_submenu_id,
        'tp_level_id' => $tp_level_id,        
    );
    $this->tPermission->update($id, $data);
    $userData = $this->tPermission->find($id);
    $userId = $userData['tp_user_id'];
    return redirect()->to(base_url('user/akses/' . $userId))->with('success', 'Data akses berhasil disimpan.');
  }

  public function deleteAkses($id)
  {
    $userData = $this->tPermission->find($id);
    $userId = $userData['tp_user_id'];
    $this->tPermission->delete($id);
    $script = "<script>window.location.href = '" . base_url('user/akses/' . $userId) . "';</script>";
    return $script;
  }

}
