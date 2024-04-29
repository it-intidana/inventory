<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\PCommonModel;
use App\Models\TDocument;
use App\Models\TFiles;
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
    protected $pCommon;
    protected $tFile;

    public function __construct()
    {
        $this->tDocument = new TDocument();
        $this->tPeminjamDocument = new TpeminjamDocument();
        $this->pCommon = new PCommonModel();
        $this->tFile = new TFiles();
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

    public function create()
    {
        $data = [
            'title' => $this->title,
            'category' => $this->pCommon->getAllCategoryDokumen()
        ];
        return view('pages/master/document/create', $data);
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
            'ref' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nomor referensi dokumen harus diisi.'
                ]
            ],
            'desc' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Deskripsi dokumen harus diisi.'
                ]
            ],
            'file' => [
                'rules' => 'uploaded[file]|max_size[file,30240]|mime_in[file,application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,text/csv,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation,image/png,image/jpeg,image/jpg]',
                'errors' => [
                    'uploaded' => 'File dokumen harus diupload.',
                    'max_size' => 'Ukuran file tidak boleh lebih dari 30MB.',
                    'mime_in' => 'Tipe file harus PDF, Excel, Word, CSV, PowerPoint, JPG, JPEG, PNG.'                    
                ]
            ],
        ]);
        if (!$validation) {
            $data = [
                'title' => $this->title,
                'document' => $this->tDocument->findAll(),
                'category' => $this->pCommon->getAllCategoryDokumen(),
                'validation' => $this->validator,
            ];
            session()->setFlashdata('error', 'Gagal melakukan penambahan dokumen.');
            return view('pages/master/document/create', $data);
        }
        try {
            // Upload and move files
            $files = $this->request->getFiles();
            $fileNames = [];
            $fileRandomNames = [];
            foreach ($files['file'] as $index => $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $originalName = $file->getName();
                    $randomName = $file->getRandomName();
                    $file->move(ROOTPATH . 'public/files', $randomName);
                    $fileNames[] = $originalName;
                    $fileRandomNames[] = $randomName;
                }
            }

            // Store data in TDocument
            $department = session()->get('user_department');
            $dataDocument = [
                "td_name" => $this->request->getVar('name'),
                "td_description" => $this->request->getVar('desc'),
                "td_category" => $this->request->getVar('category'),
                "td_referensi" => $this->request->getVar('ref'),
                "td_user_id" => $this->userID,
                "td_divisi" => $department,
            ];
            $document = $this->tDocument->insert($dataDocument);
            if (!$document) {
                throw new \Exception('Gagal menambahkan dokumen baru.');
            }

            // Store data in TFiles
            $dataFiles = [];
            foreach ($fileNames as $index => $fileName) {
                $dataFiles[] = [
                    "tf_td_id" => $document,
                    "tf_filename" => $fileName,
                    "tf_url" => $fileRandomNames[$index],
                ];
            }
            $this->tFile->insertBatch($dataFiles);

            session()->setFlashdata('message', 'Berhasil menambahkan dokumen.');
            return redirect()->to(base_url('document/management-dokumen'));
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
        $room = $this->tDocument->find($id);
        $files = $this->tFile->where('tf_td_id', $id)->findAll();
        $data = [
            'title' => $this->title,
            'room' => $room,
            'files' => $files,
            'category' => $this->pCommon->getAllCategoryDokumen()
        ];
        return view('pages/master/document/edit', $data);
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
            'ref' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nomor referensi dokumen harus diisi.'
                ]
            ],
            'desc' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Deskripsi dokumen harus diisi.'
                ]
            ],
            'file' => [
                'rules' => 'uploaded[file]|max_size[file,30240]|mime_in[file,application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,text/csv,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation,image/png,image/jpeg,image/jpg]',
                'errors' => [                    
                    'max_size' => 'Ukuran file tidak boleh lebih dari 30MB.',
                    'mime_in' => 'Tipe file harus PDF, Excel, Word, CSV, PowerPoint, JPG, JPEG, PNG.'
                ]
            ],
        ]);
        if (!$validation) {
            $room = $this->tDocument->find($id);
            $files = $this->tFile->where('tf_td_id', $id)->findAll();
            $data = [
                'title' => $this->title,
                'room' => $room,
                'files' => $files,
                'category' => $this->pCommon->getAllCategoryDokumen(),
                'validation' => $this->validator,
            ];
            session()->setFlashdata('error', 'Gagal melakukan pembaruan dokumen.');
            return view('pages/master/document/edit', $data);
        }
        try {                        
            $dataDocument = [
                "td_name" => $this->request->getVar('name'),
                "td_description" => $this->request->getVar('desc'),
                "td_category" => $this->request->getVar('category'),
                "td_referensi" => $this->request->getVar('ref'),
                "td_user_update" => $this->userID,                
                "td_updated_at" => date('Y-m-d H:i:s'),
            ];
            $this->tDocument->update($id, $dataDocument);
            // Handle file updates in TFiles
            $files = $this->request->getFiles();
            foreach ($files['file'] as $index => $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $originalName = $file->getName();
                    $randomName = $file->getRandomName();
                    $file->move(ROOTPATH . 'public/files', $randomName);
                    $dataFile = [
                        "tf_td_id" => $id,
                        "tf_filename" => $originalName,
                        "tf_url" => $randomName,
                    ];
                    // Simpan file baru ke database
                    $this->tFile->insert($dataFile);
                }
            }
    
            session()->setFlashdata('message', 'Berhasil memperbarui dokumen.');
            return redirect()->to(base_url('document/edit/' . $id));
        } catch (\Exception $e) {
            log_message('error', $e->getMessage());
            session()->setFlashdata('error', 'Gagal memperbarui dokumen.');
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
        $files = $this->tFile->where('tf_td_id', $id)->findAll();
        foreach ($files as $file) {
            $filePath = ROOTPATH . 'public/files/' . $file['tf_url'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            $this->tFile->delete($file['tf_id']);
        }

        $deletedDate = date('Y-m-d');
        $this->tDocument->update($id, ['td_deleted_at' => $deletedDate]);

        session()->setFlashdata('message', 'Data dan file berhasil dihapus');
        return redirect()->to(base_url('document/management-dokumen'));
    }

    public function deleteFile($td_id, $file_number)
    {
        $document = $this->tDocument->find($td_id);
        if (!$document) {
            return redirect()->back()->with('error', 'Dokumen tidak ditemukan.');
        }
        $file = $this->tFile->where('tf_td_id', $td_id)->where('tf_id', $file_number)->first();
        if (!$file) {
            return redirect()->back()->with('error', 'File tidak ditemukan.');
        }
        $filePath = ROOTPATH . 'public/files/' . $file['tf_url'];
        if (unlink($filePath)) {
            $this->tFile->delete($file['tf_id']);
            session()->setFlashdata('message', 'File berhasil dihapus');
            return redirect()->back()->with('success', 'File berhasil dihapus.');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus file.');
            return redirect()->back()->with('error', 'Gagal menghapus file.');
        }
    }

    public function viewFile($td_id, $file_number)
    {
        $document = $this->tDocument->find($td_id);
        if (!$document) {
            return redirect()->back()->with('error', 'Dokumen tidak ditemukan.');
        }
        // Ambil informasi file terkait dari model TFiles berdasarkan tf_td_id dan nomor file
        $fileField = 'tf_url';
        $fileNameField = 'tf_filename';
        $file = $this->tFile->where('tf_td_id', $td_id)->where('tf_id', $file_number)->first();
        if (!$file) {
            return redirect()->back()->with('error', 'File tidak ditemukan.');
        }
        $filePath = ROOTPATH . 'public/files/' . $file[$fileField];
        if (!is_readable($filePath)) {
            return redirect()->back()->with('error', 'File tidak dapat diakses.');
        }
        header('Content-Type: ' . mime_content_type($filePath));
        header('Content-Disposition: inline; filename="' . $file[$fileNameField] . '"');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit();
    }

}
