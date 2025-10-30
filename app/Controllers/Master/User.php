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
  protected $userID;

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
    $this->userID = session()->get('user_id');
    $this->akses = "Akses";
    $this->route = "user";
    $this->role = session()->get('user_department');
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
      'level' => $this->tDepartment->getAllLevel(),
      'branch' => $this->pBranch->getAllBranch(),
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
      'password' => [
        'rules' => 'required|min_length[8]|max_length[200]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%^&*()_+\[\]{}|;:,.<>\/?\\-]).+$/]',
        'errors' => [
          'required' => 'Masukkan Password Baru.',
          'regex_match' => 'Password harus mengandung huruf besar, huruf kecil, dan karakter spesial seperti !#$%&'
        ]
      ],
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
      'level' => 'required',
    ];

    if ($this->validate($rules)) {
      $data = [
        'tu_nama' => $this->request->getVar('nama'),
        'tu_email' => strtoupper($this->request->getVar('email')),
        'tu_employee_id' => $this->request->getVar('employee_id'),
        'tu_password' => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
        'tu_department_id' => $this->request->getVar('department'),
        'tu_level' => $this->request->getVar('level'),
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
        'level' => $this->tDepartment->getAllLevel(),
        'branch' => $this->pBranch->getAllBranchName(),
      ];
      echo view('pages/master/user/register', $data);
    }
  }

  public function password()
  {
    $data = array(
      'user' => $this->tUser->find($this->userID),
      'title' => $this->title,
    );
    session()->setFlashdata('info', 'Password expired, ubah password anda sekarang');
    return view('pages/master/user/password', $data);
  }

  public function updateForcePassword()
  {
    $user = $this->tUser->find($this->userID);
    $validation = $this->validate([
      'password' => [
        'rules' => 'required|min_length[8]|max_length[200]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%^&*()_+\[\]{}|;:,.<>\/?\\-]).+$/]',
        'errors' => [
          'required' => 'Masukkan Password Baru.',
          'min_length' => 'Password harus memiliki panjang minimal 8 karakter.',
          'max_length' => 'Password tidak boleh lebih dari 200 karakter.',
          'regex_match' => 'Password harus mengandung huruf besar, huruf kecil, dan spesial karakter seperti !@#$%^&*()_+/\[]{}|;:?. Contoh: BPRintidana123!'
        ]
      ],
      'confpassword' => [
        'rules' => 'matches[password]',
        'errors' => [
          'matches' => 'Password yang anda masukkan berbeda'
        ]
      ],
    ]);

    if ($validation && password_verify($this->request->getVar('password'), $user['tu_password'])) {
      $validation = false;
      $this->validator->setError('password', 'Password baru tidak boleh sama dengan password lama.');
    }

    if (!$validation) {
      $user = $this->userID;
      return view('pages/master/user/password', [
        'user' => $this->tUser->find($user),
        'validation' => $this->validator,
        'title' => $this->title,
      ]);
    } else {
      $this->tUser->update($user['tu_id'], [
        "tu_password" => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
        "tu_last_updated_password" => date('Y-m-d H:i:s'),
      ]);
      session()->setFlashdata('message', 'Password Berhasil Diubah');
      return redirect()->to(base_url('dashboard'));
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
    $user = $this->tUser->find($id);
    $validation = $this->validate([
      'password' => [
        'rules' => 'required|min_length[8]|max_length[200]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%^&*()_+\[\]{}|;:,.<>\/?\\-]).+$/]',
        'errors' => [
          'required' => 'Masukkan Password Baru.',
          'regex_match' => 'Password harus mengandung huruf besar, huruf kecil, dan karakter spesial seperti !#$%&'
        ]
      ],
      'confpassword' => [
        'rules' => 'matches[password]',
        'errors' => [
          'matches' => 'Password yang anda masukkan berbeda'
        ]
      ],
    ]);

    if ($validation && password_verify($this->request->getVar('password'), $user['tu_password'])) {
      $validation = false;
      $this->validator->setError('password', 'Password baru tidak boleh sama dengan password lama.');
    }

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

  public function editPassword()
  {
    $data = array(
      'user' => $this->tUser->find($this->userID),
      'title' => $this->title,
    );
    return view('pages/master/user/changePass', $data);
  }

  public function updatePassword()
  {
    $user = $this->tUser->find($this->userID);
    $validation = $this->validate([
      'password' => [
        'rules' => 'required|min_length[8]|max_length[200]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%^&*()_+\[\]{}|;:,.<>\/?\\-]).+$/]',
        'errors' => [
          'required' => 'Masukkan Password Baru.',
          'regex_match' => 'Password harus mengandung huruf besar, huruf kecil, dan karakter spesial seperti !#$%&'
        ]
      ],
      'confpassword' => [
        'rules' => 'matches[password]',
        'errors' => [
          'matches' => 'Password yang anda masukkan berbeda'
        ]
      ],
    ]);

    if ($validation && password_verify($this->request->getVar('password'), $user['tu_password'])) {
      $validation = false;
      $this->validator->setError('password', 'Password baru tidak boleh sama dengan password lama.');
    }

    if (!$validation) {
      return view('pages/master/user/changePass', [
        'user' => $this->tUser->find($this->userID),
        'validation' => $this->validator,
        'title' => $this->title,
      ]);
    } else {
      $this->tUser->update($user['tu_id'], [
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
        'level' => $this->tDepartment->getAllLevel(),
        'title' => $this->title,
        'cabang' => $this->pBranch->getAllBranch()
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
        'level' => $this->tDepartment->getAllLevel(),
        'department' => $this->tDepartment->getAllDepartment(),
        'title' => $this->title,
        'validation' => $this->validator,
      );
      return view('pages/master/user/profile', $data);
    } else {
      $data = [
        'tu_nama' => $this->request->getVar('nama'),
        'tu_department_id' => $this->request->getVar('department'),
        'tu_level' => $this->request->getVar('level'),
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
      'akses' => $this->akses,
      'permission' => $this->mDepartLevel->getPermission(),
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
    $perm = $this->mDepartLevel->find($id);
    if (!$perm) {
      return redirect()->back()->with('error', 'Permission not found.');
    }

    $selectedDepartment = $perm['mdl_depart_id'];
    $selectedLevel = $perm['mdl_level_id'];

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
    $perm = $this->mDepartLevel->find($id);
    $menu_ids = $this->request->getPost('menu');
    $submenu_ids = $this->request->getPost('submenu');

    $this->tPermission->where('tp_mdl_id', $perm['mdl_id'])
      ->delete();

    if (empty($menu_ids)) {
      $this->tPermission->insert([
        'tp_mdl_id' => $perm['mdl_id'],
        'tp_menu_id' => null,
        'tp_submenu_id' => null,
      ]);
    } else {
      foreach ($menu_ids as $menu_id) {
        $submenus = $this->msMenu->where('ms_menu_id', $menu_id)->findAll();
        if (empty($submenus)) {
          $this->tPermission->insert([
            'tp_mdl_id' => $perm['mdl_id'],
            'tp_menu_id' => $menu_id,
            'tp_submenu_id' => null
          ]);
        } else {
          foreach ($submenu_ids as $submenu_id) {
            $submenu = $this->msMenu->find($submenu_id);
            if ($submenu && $submenu['ms_menu_id'] === $menu_id) {
              $this->tPermission->insert([
                'tp_mdl_id' => $perm['mdl_id'],
                'tp_menu_id' => $menu_id,
                'tp_submenu_id' => $submenu_id
              ]);
            }
          }
        }
      }
    }
    session()->setFlashdata('message', 'Berhasil mengubah akses');
    return redirect()->to(base_url('user/akses/' . $id));
  }

  public function getSub($id)
  {
    $subMenus = $this->msMenu->getSubmenu($id);

    if (empty($subMenus)) {
      return $this->failNotFound('No submenus found for the given menu id.');
    }

    return $this->respond($subMenus);
  }

  //TODO: Code here ft force update password
}