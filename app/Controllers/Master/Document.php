<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\TDocument;
use App\Models\TUserModel;

class Document extends BaseController
{
    protected $tDocument;
    protected $title;
    protected $route;
    protected $userID;
    protected $tUser;

    public function __construct()
    {
        $this->tDocument = new TDocument();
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
        $data = [
            'title' => $this->title,
            'rooms' => $this->tDocument->getDocumentInfo()
        ];
        return view('pages/master/document/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => $this->title,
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
                'rules' => 'uploaded[file]|max_size[file,10240]|mime_in[file,application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,text/csv,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation]',
                'errors' => [
                    'uploaded' => 'File dokumen harus diupload.',
                    'max_size' => 'Ukuran file tidak boleh lebih dari 10MB.',
                    'mime_in' => 'Tipe file harus PDF, Excel, Word, CSV, PowerPoint.'
                ]
            ],
        ]);

        if (!$validation) {
            $data = [
                'title' => $this->title,
                'validation' => $this->validator,
            ];
            session()->setFlashdata('error', 'Gagal melakukan penambahan dokumen.');
            return view('pages/master/document/create', $data);
        }

        try {
            // Upload file to public/files folder
            $files = $this->request->getFiles();
            $department = session()->get('user_department');
            $fileType = [];
            $fileNames = [];

            foreach ($files['file'] as $index => $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $originalName = $file->getName();
                    $file->move(ROOTPATH . 'public/files', $originalName);

                    $fileType[] = $this->convertFileType($file->getClientMimeType());
                    $fileNames[] = $originalName;

                    if ($index === 4)
                        break; // Stop processing after 5 files (0-4 indices)
                }
            }

            $data = [
                "td_name" => $this->request->getVar('name'),
                // Include size, type, and names of all uploaded files
                "td_size" => implode(',', array_map(fn($file) => $file->getSize(), $files['file'])),
                "td_type" => implode(',', $fileType),
                "td_file_name_1" => isset ($fileNames[0]) ? $fileNames[0] : null,
                "td_file_name_2" => isset ($fileNames[1]) ? $fileNames[1] : null,
                "td_file_name_3" => isset ($fileNames[2]) ? $fileNames[2] : null,
                "td_file_name_4" => isset ($fileNames[3]) ? $fileNames[3] : null,
                "td_file_name_5" => isset ($fileNames[4]) ? $fileNames[4] : null,
                "td_description" => $this->request->getVar('desc'),
                "td_category" => $this->request->getVar('category'),
                "td_referensi" => $this->request->getVar('ref'),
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
            'validation' => $this->validator,
        ];
        return view('pages/master/document/edit', $data);
    }

    // blm bisa update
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
            'rules' => 'uploaded[file]|max_size[file,10240]|mime_in[file,application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,text/csv,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation]',
            'errors' => [
                'uploaded' => 'File dokumen harus diupload.',
                'max_size' => 'Ukuran file tidak boleh lebih dari 10MB.',
                'mime_in' => 'Tipe file harus PDF, Excel, Word, CSV, PowerPoint.'
            ]
        ],
    ]);

    if (!$validation) {
        $data = [
            'title' => $this->title,
            'validation' => $this->validator,
        ];
        session()->setFlashdata('error', 'Gagal melakukan update dokumen.');
        return view('pages/master/document/edit', $data);
    }

    try {
        // Get existing document data
        $existingDocument = $this->tDocument->find($id);
        if (!$existingDocument) {
            throw new \Exception('Dokumen tidak ditemukan.');
        }

        // Delete old file
        $oldFileName = $existingDocument['td_file_name_1'];
        unlink(ROOTPATH . 'public/files/' . $oldFileName);

        // Upload new file
        $file = $this->request->getFile('file');
        $department = session()->get('user_department');
        $newName = $file->getName();
        $file->move(ROOTPATH . 'public/files', $newName);
        $fileType = $this->convertFileType($file->getClientMimeType());

        // Update document data
        $data = [
            "td_name" => $this->request->getVar('name'),
            "td_size" => $file->getSize(),
            "td_type" => $fileType,
            "td_file_name_1" => $newName,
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
        return redirect()->to(base_url('document/management-dokumen'));
    } catch (\Exception $e) {
        log_message('error', $e->getMessage());
        session()->setFlashdata('error', 'Gagal mengupdate dokumen.');
        return redirect()->back();
    }
}


    public function delete($id)
    {
        $document = $this->tDocument->find($id);
        if (!$document) {
            session()->setFlashdata('error', 'Data tidak ditemukan');
            return redirect()->to(base_url('document/management-dokumen'));
        }
        $this->tDocument->delete($id);
        // Check and delete the associated file from the public/files folder
        $filePath = ROOTPATH . 'public/files/' . $document['td_file_name_1'];
        if (file_exists($filePath)) {
            unlink($filePath);
            session()->setFlashdata('message', 'Data dan file berhasil dihapus');
        } else {
            session()->setFlashdata('error', 'File terkait tidak ditemukan');
        }
        return redirect()->to(base_url('document/management-dokumen'));
    }
}
