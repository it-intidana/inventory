<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\TDocument;
use App\Models\TpeminjamDocument;
use App\Models\TUserModel;

class Document extends BaseController
{
    protected $tDocument;
    protected $title;
    protected $route;
    protected $userID;
    protected $tUser;
    protected $department;
    protected $tPeminjamDocument;

    public function __construct()
    {
        $this->tDocument = new TDocument();
        $this->tPeminjamDocument = new TpeminjamDocument();
        $this->userID = session()->get('user_id');
        $this->title = "Document";
        $this->route = "document";
        $this->tUser = new TUserModel();
        $this->userID = session('user_id');
        $this->department = session()->get('user_department');

        $user = $this->tUser->find($this->userID);
        // if (!in_array($user['tu_department_id'], ['0000', '0029'])) {
        //     throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        // }
    }

    public function index()
  {    
    $user = $this->tUser->find($this->userID);
    if (!in_array($user['tu_department_id'], ['0000', '0018'])) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }
    $data = [
        'title' => $this->title,      
        'rooms' => $this->tDocument->getAllSertifikat($this->department),      
      ];      
    return view('pages/booking/document/sertifikat/index', $data);
  }

    public function create()
    {
      $categories = $this->tDocument->distinct('td_category')->where('td_divisi', $this->department)->findAll();       
      $data = [
          'title' => $this->title,
          'document' => $categories,
      ];
      return view('pages/master/document/create', $data);
    }

    public function createSertif()
    {
        $user = $this->tUser->find($this->userID);
        if (!in_array($user['tu_department_id'], ['0000', '0018'])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $data = [
            'title' => $this->title,
            'document' => $this->tDocument->findAll(),
        ];
        return view('pages/master/document/createSertif', $data);
    }

    public function save()
    {
        helper(['form', 'url']);
        $validation = $this->validate([
            'name' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama dokumen harus diisi.'
                ]
            ],
            'desc' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Deskripsi dokumen harus diisi.'
                ]
            ],
            'file' => [
                'rules' => 'uploaded[file]|max_size[file,30240]|mime_in[file,application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,text/csv,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation]',
                'errors' => [
                    'uploaded' => 'File dokumen harus diupload.',
                    'max_size' => 'Ukuran file tidak boleh lebih dari 30MB.',
                    'mime_in' => 'Tipe file harus PDF, Excel, Word, CSV, PowerPoint.'
                ]
            ],
        ]);
        if (!$validation) {
            $data = [
                'title' => $this->title,
                'document' => $this->tDocument->findAll(),
                'validation' => $this->validator,
            ];
            session()->setFlashdata('error', 'Gagal melakukan penambahan dokumen.');
            return view('pages/master/document/create', $data);
        }
        try {
            $files = $this->request->getFiles();
            $department = session()->get('user_department');
            $fileNames = [];
            if (count($files['file']) > 5) {
                session()->setFlashdata('error', 'Maaf, Anda hanya dapat mengunggah maksimal 5 file.');
                return redirect()->back();
            }
            foreach ($files['file'] as $index => $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $originalName = $file->getName();
                    $randomName = $file->getRandomName();
                    $file->move(ROOTPATH . 'public/files', $randomName);
                    $fileNames[] = $originalName;
                    $fileRandomNames[] = $randomName;

                    if ($index === 4)
                        break;
                }
            }
            $data = [
                "td_name" => $this->request->getVar('name'),
                "td_file_name_1" => isset($fileNames[0]) ? $fileNames[0] : null,
                "td_file_name_2" => isset($fileNames[1]) ? $fileNames[1] : null,
                "td_file_name_3" => isset($fileNames[2]) ? $fileNames[2] : null,
                "td_file_name_4" => isset($fileNames[3]) ? $fileNames[3] : null,
                "td_file_name_5" => isset($fileNames[4]) ? $fileNames[4] : null,
                "td_file_1" => isset($fileRandomNames[0]) ? $fileRandomNames[0] : null,
                "td_file_2" => isset($fileRandomNames[1]) ? $fileRandomNames[1] : null,
                "td_file_3" => isset($fileRandomNames[2]) ? $fileRandomNames[2] : null,
                "td_file_4" => isset($fileRandomNames[3]) ? $fileRandomNames[3] : null,
                "td_file_5" => isset($fileRandomNames[4]) ? $fileRandomNames[4] : null,
                "td_description" => $this->request->getVar('desc'),
                "td_category" => $this->request->getVar('new-category') ?: $this->request->getVar('existing-category'),
                "td_referensi" => $this->request->getVar('new-ref') ?: $this->request->getVar('existing-ref'),
                "td_user_id" => $this->userID,
                "td_divisi" => $department,
            ];
            $document = $this->tDocument->insert($data);
            if (!$document) {
                throw new \Exception('Gagal menambahkan dokumen baru.');
            }
            session()->setFlashdata('message', 'Berhasil menambahkan dokumen.');
            return redirect()->to(base_url('document/management-dokumen'));
        } catch (\Exception $e) {
            log_message('error', $e->getMessage());
            session()->setFlashdata('error', 'Gagal menambahkan dokumen.');
            return redirect()->back();
        }
    }

    public function saveSertif()
    {
        helper(['form', 'url']);
        $validation = $this->validate([
            'name' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama dokumen harus diisi.'
                ]
            ],
            'desc' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Deskripsi dokumen harus diisi.'
                ]
            ],            
            'file' => [
                'rules' => 'uploaded[file]|max_size[file,30240]|mime_in[file,application/pdf]',
                'errors' => [
                    'uploaded' => 'File dokumen harus diupload.',
                    'max_size' => 'Ukuran file tidak boleh lebih dari 30MB.',
                    'mime_in' => 'Tipe file harus PDF.'
                ]
            ],
        ]);
        if (!$validation) {
            $data = [
                'title' => $this->title,
                'document' => $this->tDocument->findAll(),
                'validation' => $this->validator,
            ];
            session()->setFlashdata('error', 'Gagal melakukan penambahan dokumen.');
            return view('pages/master/document/createSertif', $data);
        }
        try {            
            $files = $this->request->getFiles();
            $department = session()->get('user_department');
            $fileNames = [];
            if (count($files['file']) > 5) {
                session()->setFlashdata('error', 'Maaf, Anda hanya dapat mengunggah maksimal 5 file.');
                return redirect()->back();
            }
            foreach ($files['file'] as $index => $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $originalName = $file->getName();
                    $randomName = $file->getRandomName();
                    $file->move(ROOTPATH . 'public/files', $randomName);
                    $fileNames[] = $originalName;
                    $fileRandomNames[] = $randomName;

                    if ($index === 4)
                        break;
                }
            }
            $data = [
                "td_name" => $this->request->getVar('name'),
                "td_file_name_1" => isset($fileNames[0]) ? $fileNames[0] : null,
                "td_file_name_2" => isset($fileNames[1]) ? $fileNames[1] : null,
                "td_file_name_3" => isset($fileNames[2]) ? $fileNames[2] : null,
                "td_file_name_4" => isset($fileNames[3]) ? $fileNames[3] : null,
                "td_file_name_5" => isset($fileNames[4]) ? $fileNames[4] : null,
                "td_file_1" => isset($fileRandomNames[0]) ? $fileRandomNames[0] : null,
                "td_file_2" => isset($fileRandomNames[1]) ? $fileRandomNames[1] : null,
                "td_file_3" => isset($fileRandomNames[2]) ? $fileRandomNames[2] : null,
                "td_file_4" => isset($fileRandomNames[3]) ? $fileRandomNames[3] : null,
                "td_file_5" => isset($fileRandomNames[4]) ? $fileRandomNames[4] : null,
                "td_description" => $this->request->getVar('desc'),
                "td_category" => "Sertifikat Nasabah",
                "td_kelurahan" => $this->request->getVar('new-category') ?: $this->request->getVar('existing-category'),
                "td_referensi" => $this->request->getVar('ref'),
                "td_user_id" => $this->userID,
                "td_divisi" => $department,
            ];            
            $document = $this->tDocument->insert($data);
            if (!$document) {
                throw new \Exception('Gagal menambahkan dokumen baru.');
            }            
            session()->setFlashdata('message', 'Berhasil menambahkan dokumen.');
            return redirect()->to(base_url('sertifikat'));
        } catch (\Exception $e) {
            log_message('error', $e->getMessage());
            session()->setFlashdata('error', 'Gagal menambahkan dokumen.');
            return redirect()->back();
        }
    }    

    private function convertFileType($mimeType)
    {
        $fileTypes = [
            'application/pdf' => 'PDF',
            'application/vnd.ms-excel' => 'XLS',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'XLSX',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'DOCX',
            'application/msword' => 'DOC',
            'text/csv' => 'CSV',
            'application/vnd.ms-powerpoint' => 'PPT',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'PPTX',
        ];

        return $fileTypes[$mimeType] ?? '';
    }

    public function edit($id)
    {
        $data = [
            'title' => $this->title,
            'room' => $this->tDocument->find($id),
            'document' => $this->tDocument->findAll(),
        ];
        return view('pages/master/document/edit', $data);
    }

    public function editSertif($id)
    {
        $user = $this->tUser->find($this->userID);
        if (!in_array($user['tu_department_id'], ['0000', '0018'])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $data = [
            'title' => $this->title,
            'room' => $this->tDocument->find($id),
            'document' => $this->tDocument->findAll(),
        ];
        return view('pages/master/document/editSertif', $data);
    }

    public function update($id)
    {
        helper(['form', 'url']);
        $validation = $this->validate([
            'name' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama dokumen harus diisi.'
                ]
            ],
            'desc' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Deskripsi dokumen harus diisi.'
                ]
            ],
            'category' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Category dokumen harus diisi.'
                ]
            ],
            'ref' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'No Referensi dokumen harus diisi.'
                ]
            ],
            'file' => [
                'rules' => 'max_size[file,10240]|mime_in[file,application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,text/csv,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation]',
                'errors' => [
                    'max_size' => 'Ukuran file tidak boleh lebih dari 10MB.',
                    'mime_in' => 'Tipe file harus PDF, Excel, Word, CSV, PowerPoint.'
                ]
            ],
            'file_2' => [
                'rules' => 'max_size[file_2,10240]|mime_in[file_2,application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,text/csv,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation]',
                'errors' => [                    
                    'max_size' => 'Ukuran file 2 tidak boleh lebih dari 10MB.',
                    'mime_in' => 'Tipe file ke-2 harus PDF, Excel, Word, CSV, PowerPoint.'
                ]
            ],
            'file_3' => [
                'rules' => 'max_size[file_3,10240]|mime_in[file_3,application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,text/csv,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation]',
                'errors' => [                    
                    'max_size' => 'Ukuran file 3 tidak boleh lebih dari 10MB.',
                    'mime_in' => 'Tipe file ke-3 harus PDF, Excel, Word, CSV, PowerPoint.'
                ]
            ],
            'file_4' => [
                'rules' => 'max_size[file_4,10240]|mime_in[file_4,application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,text/csv,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation]',
                'errors' => [                    
                    'max_size' => 'Ukuran file 4 tidak boleh lebih dari 10MB.',
                    'mime_in' => 'Tipe file ke-4 harus PDF, Excel, Word, CSV, PowerPoint.'
                ]
            ],
            'file_5' => [
                'rules' => 'max_size[file_5,10240]|mime_in[file_5,application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,text/csv,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation]',
                'errors' => [                    
                    'max_size' => 'Ukuran file 5 tidak boleh lebih dari 10MB.',
                    'mime_in' => 'Tipe file ke-5 harus PDF, Excel, Word, CSV, PowerPoint.'
                ]
            ],
        ]);
        if (!$validation) {
            $data = [
                'title' => $this->title,
                'room' => $this->tDocument->find($id),
                'document' => $this->tDocument->findAll(),
                'validation' => $this->validator,
            ];
            session()->setFlashdata('error', 'Gagal melakukan update dokumen.');
            return view('pages/master/document/edit', $data);
        }
        try {
            $file1 = $this->request->getFile('file');
            $file2 = $this->request->getFile('file_2');
            $file3 = $this->request->getFile('file_3');
            $file4 = $this->request->getFile('file_4');
            $file5 = $this->request->getFile('file_5');

            $originalName1 = $file1->getName();
            $originalName2 = $file2->getName();
            $originalName3 = $file3->getName();
            $originalName4 = $file4->getName();
            $originalName5 = $file5->getName();            

            $file1Name = $this->moveAndUpdateFile($file1, 'td_file_1', $id);
            $file2Name = $this->moveAndUpdateFile($file2, 'td_file_2', $id);
            $file3Name = $this->moveAndUpdateFile($file3, 'td_file_3', $id);
            $file4Name = $this->moveAndUpdateFile($file4, 'td_file_4', $id);
            $file5Name = $this->moveAndUpdateFile($file5, 'td_file_5', $id);
            $doc = $this->tDocument->find($id);
            $department = session()->get('user_department');
            $data = [
                "td_name" => $this->request->getVar('name'),
                "td_file_1" => $file1Name,
                "td_file_2" => $file2Name,
                "td_file_3" => $file3Name,
                "td_file_4" => $file4Name,
                "td_file_5" => $file5Name,
                "td_file_name_1" => $originalName1 ?: $doc['td_file_name_1'],
                "td_file_name_2" => $originalName2 ?: $doc['td_file_name_2'],
                "td_file_name_3" => $originalName3 ?: $doc['td_file_name_3'],
                "td_file_name_4" => $originalName4 ?: $doc['td_file_name_4'],
                "td_file_name_5" => $originalName5 ?: $doc['td_file_name_5'],
                "td_description" => $this->request->getVar('desc'),
                "td_category" => $this->request->getVar('category'),
                "td_referensi" => $this->request->getVar('ref'),
                "td_user_id" => $this->userID,
                "td_divisi" => $department,
            ];
            $document = $this->tDocument->update($id, $data);
            if (!$document) {
                throw new \Exception('Gagal mengupdate dokumen.');
            }
            session()->setFlashdata('message', 'Berhasil mengupdate dokumen.');            
            return redirect()->to(base_url('document/edit/' . $id));
        } catch (\Exception $e) {
            log_message('error', $e->getMessage());
            session()->setFlashdata('error', 'Gagal mengupdate dokumen.');
            return redirect()->back();
        }
    }

    public function updateSertif($id)
    {
        helper(['form', 'url']);
        $validation = $this->validate([
            'name' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama dokumen harus diisi.'
                ]
            ],
            'desc' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Deskripsi dokumen harus diisi.'
                ]
            ],
            'kelurahan' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Kelurahan dokumen harus diisi.'
                ]
            ],
            'ref' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'No Referensi dokumen harus diisi.'
                ]
            ],
            'file' => [
                'rules' => 'max_size[file,30240]|mime_in[file,application/pdf]',
                'errors' => [
                    'uploaded' => 'File dokumen harus diupload.',
                    'max_size' => 'Ukuran file tidak boleh lebih dari 30MB.',
                    'mime_in' => 'Tipe file harus PDF.'
                ]
            ],
            'file_2' => [
                'rules' => 'max_size[file_2,30240]|mime_in[file_2,application/pdf]',
                'errors' => [                    
                    'max_size' => 'Ukuran file ke-2 tidak boleh lebih dari 30MB.',
                    'mime_in' => 'Tipe file harus PDF.'
                ]
            ],
            'file_3' => [
                'rules' => 'max_size[file_3,30240]|mime_in[file_3,application/pdf]',
                'errors' => [                    
                    'max_size' => 'Ukuran file ke-3 tidak boleh lebih dari 30MB.',
                    'mime_in' => 'Tipe file harus PDF.'
                ]
            ],
            'file_4' => [
                'rules' => 'max_size[file_4,30240]|mime_in[file_4,application/pdf]',
                'errors' => [                    
                    'max_size' => 'Ukuran file ke-4 tidak boleh lebih dari 30MB.',
                    'mime_in' => 'Tipe file harus PDF.'
                ]
            ],
            'file_5' => [
                'rules' => 'max_size[file_5,30240]|mime_in[file_5,application/pdf]',
                'errors' => [                    
                    'max_size' => 'Ukuran file ke-5 tidak boleh lebih dari 30MB.',
                    'mime_in' => 'Tipe file harus PDF.'
                ]
            ],
        ]);
        if (!$validation) {
            $data = [
                'title' => $this->title,
                'room' => $this->tDocument->find($id),
                'document' => $this->tDocument->findAll(),
                'validation' => $this->validator,
            ];
            session()->setFlashdata('error', 'Gagal melakukan update dokumen.');
            return view('pages/master/document/edit', $data);
        }
        try {
            $file1 = $this->request->getFile('file');
            $file2 = $this->request->getFile('file_2');
            $file3 = $this->request->getFile('file_3');
            $file4 = $this->request->getFile('file_4');
            $file5 = $this->request->getFile('file_5');

            $originalName1 = $file1->getName();
            $originalName2 = $file2->getName();
            $originalName3 = $file3->getName();
            $originalName4 = $file4->getName();
            $originalName5 = $file5->getName();            

            $file1Name = $this->moveAndUpdateFile($file1, 'td_file_1', $id);
            $file2Name = $this->moveAndUpdateFile($file2, 'td_file_2', $id);
            $file3Name = $this->moveAndUpdateFile($file3, 'td_file_3', $id);
            $file4Name = $this->moveAndUpdateFile($file4, 'td_file_4', $id);
            $file5Name = $this->moveAndUpdateFile($file5, 'td_file_5', $id);
            $doc = $this->tDocument->find($id);
            $department = session()->get('user_department');
            $data = [
                "td_name" => $this->request->getVar('name'),
                "td_file_1" => $file1Name,
                "td_file_2" => $file2Name,
                "td_file_3" => $file3Name,
                "td_file_4" => $file4Name,
                "td_file_5" => $file5Name,
                "td_file_name_1" => $originalName1 ?: $doc['td_file_name_1'],
                "td_file_name_2" => $originalName2 ?: $doc['td_file_name_2'],
                "td_file_name_3" => $originalName3 ?: $doc['td_file_name_3'],
                "td_file_name_4" => $originalName4 ?: $doc['td_file_name_4'],
                "td_file_name_5" => $originalName5 ?: $doc['td_file_name_5'],
                "td_description" => $this->request->getVar('desc'),
                "td_kelurahan" => $this->request->getVar('kelurahan'),
                "td_referensi" => $this->request->getVar('ref'),
                "td_user_id" => $this->userID,
                "td_divisi" => $department,
            ];
            $document = $this->tDocument->update($id, $data);
            if (!$document) {
                throw new \Exception('Gagal mengupdate dokumen.');
            }
            session()->setFlashdata('message', 'Berhasil mengupdate dokumen.');            
            return redirect()->to(base_url('sertifikat/edit/' . $id));
        } catch (\Exception $e) {
            log_message('error', $e->getMessage());
            session()->setFlashdata('error', 'Gagal mengupdate dokumen.');
            return redirect()->back();
        }
    }

    private function moveAndUpdateFile($file, $fileNameField, $id)
    {
        $existingDocument = $this->tDocument->find($id);
        $existingFileName = $existingDocument[$fileNameField] ?? null;
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $randomName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/files', $randomName);
            return $randomName;
        } else {
            return $existingFileName;
        }
    }

    public function delete($id)
    {
    $document = $this->tDocument->find($id);
    if (!$document) {
        session()->setFlashdata('error', 'Data tidak ditemukan');
        return redirect()->to(base_url('document/management-dokumen'));
    }
    // Check and delete associated files
    for ($i = 1; $i <= 5; $i++) {
        $fieldName = 'td_file_name_' . $i;
        $filePath = ROOTPATH . 'public/files/' . $document[$fieldName];
        if (!empty($document[$fieldName]) && file_exists($filePath)) {
            unlink($filePath);
        }
    }
    
    $deletedDate = date('Y-m-d');
    $this->tDocument->update($id, ['td_deleted_at' => $deletedDate]);
    
    // $this->tDocument->delete($id);

    session()->setFlashdata('message', 'Data dan file berhasil dihapus');
    return redirect()->to(base_url('document/management-dokumen'));
    }

    public function deleteFile($td_id, $file_number)
    {
        $document = $this->tDocument->find($td_id);
        if (!$document) {
            return redirect()->back()->with('error', 'Dokumen tidak ditemukan.');
        }
        $fileField = 'td_file_' . $file_number;
        $filePath = ROOTPATH . 'public/files/' . $document[$fileField];
        if (unlink($filePath)) {
            $this->tDocument->set($fileField, null)->set('td_file_name_' . $file_number, null)->where('td_id', $td_id)->update();
            session()->setFlashdata('message', 'Data dan file berhasil dihapus');
            return redirect()->back()->with('success', 'File berhasil dihapus.');
        } else {
            session()->setFlashdata('error', 'Gagal melakukan update dokumen.');
            return redirect()->back()->with('error', 'Gagal menghapus file.');
        }
    }

    public function viewFile($td_id, $file_number)
{
    $document = $this->tDocument->find($td_id);
    if (!$document) {
        return redirect()->back()->with('error', 'Dokumen tidak ditemukan.');
    }

    $fileField = 'td_file_' . $file_number;
    $fileNameField = 'td_file_name_' . $file_number;
    
    if ($document[$fileField]) {
        $filePath = ROOTPATH . 'public/files/' . $document[$fileField];

        if (!is_readable($filePath)) {
            return redirect()->back()->with('error', 'File tidak dapat diakses.');
        }

        header('Content-Type: ' . mime_content_type($filePath));
        header('Content-Disposition: inline; filename="' . $document[$fileNameField] . '"');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit(); // Prevent further code execution
    } else {
        return redirect()->back()->with('error', 'File tidak ditemukan.');
    }
}


}
