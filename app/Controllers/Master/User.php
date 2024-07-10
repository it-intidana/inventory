<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;

use App\Models\MMenuModel;
use App\Models\ModuleDepartLevel;
use App\Models\MSubMenuModel;
use App\Models\PBranchModel;
use App\Models\PCommonModel;
use App\Models\TUserModel;
use App\Models\TPermission;

use CodeIgniter\API\ResponseTrait;

class User extends BaseController
{
  use ResponseTrait;

  protected $tUser;
  protected $tDepartment;
  protected $pBranch;
  protected $akses;
  protected $department;
  protected $mMenu;
  protected $msMenu;
  protected $mDepartLevel;
  protected $role;
  protected $title;
  protected $route;

  protected $tPermission;

  public function __construct()
  {
    $this->tUser = new TUserModel();
    $this->tDepartment = new PCommonModel();
    $this->pBranch = new PBranchModel();
    $this->tPermission = new TPermission();
    $this->mMenu = new MMenuModel();
    $this->msMenu = new MSubMenuModel();
    $this->mDepartLevel = new ModuleDepartLevel();    
    $this->title = "User";
    $this->department = "Department";
    $this->akses = "Akses";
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
      'level' => $this->tDepartment->getAllLevel(),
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
      'level' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Masukkan level user.',
        ]
      ],
    ];

    if ($this->validate($rules)) {
      $data = [
        'tu_nama' => $this->request->getVar('nama'),
        'tu_email' => strtoupper($this->request->getVar('email')),
        'tu_employee_id' => $this->request->getVar('employee_id'),
        'tu_password' => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
        'tu_department_id' => $this->request->getVar('department'),
        'tu_kode_cabang' => $this->request->getVar('cabang'),
        'tu_level' => $this->request->getVar('level'),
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
        'cabang' => $this->pBranch->getAllBranchName(),
        'level' => $this->tDepartment->getAllLevel(),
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
      'level' => [
        'rules' => 'required',
        'errors' => [
          'required' => 'Masukkan level user.',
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
        'tu_level' => $this->request->getVar('level'),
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
      'akses' => $this->akses,
      'permission' => $this->tPermission->getPermission(),
    ];
    return view('pages/master/user/permission', $data);
  }

  public function getDepartmentLevel($department_id)
  {
    $data = $this->tPermission->getsubsub($department_id);
    return $this->response->setJSON($data);
  }

  public function akses($id)
  {
    $perm = $this->tPermission->find($id);
    if (!$perm) {
      return redirect()->back()->with('error', 'Permission not found.');
    }

    $departLevel = $this->mDepartLevel->find($perm['tp_mdl_id']);
    if (!$departLevel) {
      return redirect()->back()->with('error', 'Department Level not found.');
    }

    $selectedDepartment = $departLevel['mdl_depart_id'];
    $selectedLevel = $departLevel['mdl_level_id'];

    $perms = $this->tPermission
      ->join('m_depart_level', 'm_depart_level.mdl_id = t_permission.tp_mdl_id')
      ->where('m_depart_level.mdl_level_id', $selectedLevel)
      ->where('m_depart_level.mdl_depart_id', $selectedDepartment)
      ->findAll();
    $selectedMenus = array_column($perms, 'tp_menu_id');
    $selectedSubmenus = array_column($perms, 'tp_submenu_id');
    $data = array(
      'permission' => $perm,
      'divisi' => $this->tDepartment->getAllDepartment(),
      'level' => $this->tDepartment->getAllLevel(),
      'menu' => $this->mMenu->getAllMenu(),
      'submenus' => $this->msMenu->getAllSubmenu(),
      'selectedDepartment' => $selectedDepartment,
      'selectedLevel' => $selectedLevel,
      'selectedMenus' => $selectedMenus,
      'selectedSubmenus' => $selectedSubmenus,
    );
    return view('pages/master/user/akses', $data);
  }

  public function updateAkses($id)
  {
    $perm = $this->tPermission->find($id);
    $menu_ids = $this->request->getPost('menu');
    $submenu_ids = $this->request->getPost('submenu');

    // $validation = [
    //   'menu' => [
    //     'rules' => 'required',
    //     'errors' => [
    //       'required' => 'Tambahkan setidaknya 1 menu'
    //     ]
    //   ],
    // ];

    // if (!$this->validate($validation)) {
    //   $errors = $this->validator->getErrors();
    //   session()->setFlashdata('error', 'Tambahkan setidaknya 1 menu');
    //   return redirect()->back()->withInput()->with('errors', $errors);
    // }

    $this->tPermission->where('tp_mdl_id', $perm['tp_mdl_id'])
      ->delete();

    if (empty($menu_ids)) {
      $this->tPermission->insert([
        'tp_mdl_id' => $perm['tp_mdl_id'],
        'tp_menu_id' => null,
        'tp_submenu_id' => null,
      ]);
    } else {
      foreach ($menu_ids as $menu_id) {
        $submenus = $this->msMenu->where('ms_menu_id', $menu_id)->findAll();
        if (empty($submenus)) {
          $this->tPermission->insert([
            'tp_mdl_id' => $perm['tp_mdl_id'],
            'tp_menu_id' => $menu_id,
            'tp_submenu_id' => null
          ]);
        } else {
          foreach ($submenu_ids as $submenu_id) {
            $submenu = $this->msMenu->find($submenu_id);
            if ($submenu && $submenu['ms_menu_id'] === $menu_id) {
              $this->tPermission->insert([
                'tp_mdl_id' => $perm['tp_mdl_id'],
                'tp_menu_id' => $menu_id,
                'tp_submenu_id' => $submenu_id
              ]);
            }
          }
        }
      }
    }
    session()->setFlashdata('message', 'Berhasil mengubah akses');
    return redirect()->to(base_url('user/permission'));
  }

  public function getSub($id)
  {
    $subMenus = $this->msMenu->getSubmenu($id);

    if (empty($subMenus)) {
      return $this->failNotFound('No submenus found for the given menu id.');
    }

    return $this->respond($subMenus);
  }
}