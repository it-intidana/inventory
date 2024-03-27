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
            $files = $this->request->getFiles();
            $department = session()->get('user_department');
            $fileType = [];
            $fileNames = [];
            if (count($files['file']) > 5) {
                session()->setFlashdata('error', 'Maaf, Anda hanya dapat mengunggah maksimal 5 file.');
                return redirect()->back();
            }
            foreach ($files['file'] as $index => $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $originalName = $file->getName();
                    $file->move(ROOTPATH . 'public/files', $originalName);
                    $fileType[] = $this->convertFileType($file->getClientMimeType());
                    $fileNames[] = $originalName;

                    if ($index === 4)
                        break;
                }
            }
            $data = [
                "td_name" => $this->request->getVar('name'),
                "td_size" => implode(',', array_map(fn($file) => $file->getSize(), $files['file'])),
                "td_type" => implode(',', $fileType),
                "td_file_name_1" => isset($fileNames[0]) ? $fileNames[0] : null,
                "td_file_name_2" => isset($fileNames[1]) ? $fileNames[1] : null,
                "td_file_name_3" => isset($fileNames[2]) ? $fileNames[2] : null,
                "td_file_name_4" => isset($fileNames[3]) ? $fileNames[3] : null,
                "td_file_name_5" => isset($fileNames[4]) ? $fileNames[4] : null,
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
                    'uploaded' => 'File dokumen harus diupload.',
                    'max_size' => 'Ukuran file tidak boleh lebih dari 10MB.',
                    'mime_in' => 'Tipe file harus PDF, Excel, Word, CSV, PowerPoint.'
                ]
            ],    
            'file_2' => [
                'rules' => 'max_size[file,10240]|mime_in[file,application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,text/csv,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation]',
                'errors' => [
                    'uploaded' => 'File dokumen 2 harus diupload.',
                    'max_size' => 'Ukuran file 2 tidak boleh lebih dari 10MB.',
                    'mime_in' => 'Tipe file harus PDF, Excel, Word, CSV, PowerPoint.'
                ]
            ],  
            'file_3' => [
                'rules' => 'max_size[file,10240]|mime_in[file,application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,text/csv,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation]',
                'errors' => [
                    'uploaded' => 'File dokumen 3 harus diupload.',
                    'max_size' => 'Ukuran file 3 tidak boleh lebih dari 10MB.',
                    'mime_in' => 'Tipe file harus PDF, Excel, Word, CSV, PowerPoint.'
                ]
            ],
            'file_4' => [
                'rules' => 'max_size[file,10240]|mime_in[file,application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,text/csv,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation]',
                'errors' => [
                    'uploaded' => 'File dokumen 4 harus diupload.',
                    'max_size' => 'Ukuran file 4 tidak boleh lebih dari 10MB.',
                    'mime_in' => 'Tipe file harus PDF, Excel, Word, CSV, PowerPoint.'
                ]
            ],
            'file_5' => [
                'rules' => 'max_size[file,10240]|mime_in[file,application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,text/csv,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation]',
                'errors' => [
                    'uploaded' => 'File dokumen 5 harus diupload.',
                    'max_size' => 'Ukuran file 5 tidak boleh lebih dari 10MB.',
                    'mime_in' => 'Tipe file harus PDF, Excel, Word, CSV, PowerPoint.'
                ]
            ],              
        ]);
        if (!$validation) {
            $data = [
                'title' => $this->title,
                'room' => $this->tDocument->find($id),
                'validation' => $this->validator,
            ];
            session()->setFlashdata('error', 'Gagal melakukan update dokumen.');
            return view('pages/master/document/edit', $data);
        }
        try {
            $file = $this->request->getFile('file_1');
            $file2 = $this->request->getFile('file_2');
            $file3 = $this->request->getFile('file_3');
            $file4 = $this->request->getFile('file_4');
            $file5 = $this->request->getFile('file_5');
            $department = session()->get('user_department');
            $newName = $file->getName();            
            $file->move(ROOTPATH . 'public/files', $newName);
            $fileType = $this->convertFileType($file->getClientMimeType());            
            // Get existing document data
            $existingDocument = $this->tDocument->find($id);
            if (!$existingDocument) {
                throw new \Exception('Dokumen tidak ditemukan.');
            }
            // Delete old file
            $oldFileName = $existingDocument['td_file_name_1'];
            unlink(ROOTPATH . 'public/files/' . $oldFileName);
            // Upload new file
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

    // public function update($id)
    // {
    //     helper(['form', 'url']);
    //     $validation = $this->validate([
    //         'name' => [
    //             'rules' => 'required',
    //             'errors' => [
    //                 'required' => 'Nama dokumen harus diisi.'
    //             ]
    //         ],
    //         'desc' => [
    //             'rules' => 'required',
    //             'errors' => [
    //                 'required' => 'Deskripsi dokumen harus diisi.'
    //             ]
    //         ],
    //         'category' => [
    //             'rules' => 'required',
    //             'errors' => [
    //                 'required' => 'Category dokumen harus diisi.'
    //             ]
    //         ],
    //         'ref' => [
    //             'rules' => 'required',
    //             'errors' => [
    //                 'required' => 'No Referensi dokumen harus diisi.'
    //             ]
    //         ],
    //         'file' => [
    //             'rules' => 'max_size[file,10240]|mime_in[file,application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,text/csv,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation]',
    //             'errors' => [
    //                 'uploaded' => 'File dokumen harus diupload.',
    //                 'max_size' => 'Ukuran file tidak boleh lebih dari 10MB.',
    //                 'mime_in' => 'Tipe file harus PDF, Excel, Word, CSV, PowerPoint.'
    //             ]
    //         ],
    //         'file_2' => [
    //             'rules' => 'max_size[file,10240]|mime_in[file,application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,text/csv,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation]',
    //             'errors' => [
    //                 'uploaded' => 'File dokumen 2 harus diupload.',
    //                 'max_size' => 'Ukuran file 2 tidak boleh lebih dari 10MB.',
    //                 'mime_in' => 'Tipe file harus PDF, Excel, Word, CSV, PowerPoint.'
    //             ]
    //         ],
    //         'file_3' => [
    //             'rules' => 'max_size[file,10240]|mime_in[file,application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,text/csv,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation]',
    //             'errors' => [
    //                 'uploaded' => 'File dokumen 3 harus diupload.',
    //                 'max_size' => 'Ukuran file 3 tidak boleh lebih dari 10MB.',
    //                 'mime_in' => 'Tipe file harus PDF, Excel, Word, CSV, PowerPoint.'
    //             ]
    //         ],
    //         'file_4' => [
    //             'rules' => 'max_size[file,10240]|mime_in[file,application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,text/csv,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation]',
    //             'errors' => [
    //                 'uploaded' => 'File dokumen 4 harus diupload.',
    //                 'max_size' => 'Ukuran file 4 tidak boleh lebih dari 10MB.',
    //                 'mime_in' => 'Tipe file harus PDF, Excel, Word, CSV, PowerPoint.'
    //             ]
    //         ],
    //         'file_5' => [
    //             'rules' => 'max_size[file,10240]|mime_in[file,application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,text/csv,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation]',
    //             'errors' => [
    //                 'uploaded' => 'File dokumen 5 harus diupload.',
    //                 'max_size' => 'Ukuran file 5 tidak boleh lebih dari 10MB.',
    //                 'mime_in' => 'Tipe file harus PDF, Excel, Word, CSV, PowerPoint.'
    //             ]
    //         ],
    //     ]);
    //     if (!$validation) {
    //         $data = [
    //             'title' => $this->title,
    //             'room' => $this->tDocument->find($id),
    //             'validation' => $this->validator,
    //         ];
    //         session()->setFlashdata('error', 'Gagal melakukan update dokumen.');
    //         return view('pages/master/document/edit', $data);
    //     }
    //     try {
    //         $file1 = $this->request->getFile('file_1');
    //         $file2 = $this->request->getFile('file_2');
    //         $file3 = $this->request->getFile('file_3');
    //         $file4 = $this->request->getFile('file_4');
    //         $file5 = $this->request->getFile('file_5');

    //         // Move and update files if they are uploaded
    //         $file1Name = $this->moveAndUpdateFile($file1, 'td_file_name_1', $id);
    //         $file2Name = $this->moveAndUpdateFile($file2, 'td_file_name_2', $id);
    //         $file3Name = $this->moveAndUpdateFile($file3, 'td_file_name_3', $id);
    //         $file4Name = $this->moveAndUpdateFile($file4, 'td_file_name_4', $id);
    //         $file5Name = $this->moveAndUpdateFile($file5, 'td_file_name_5', $id);

    //         $department = session()->get('user_department');
    //         $data = [
    //             "td_name" => $this->request->getVar('name'),
    //             "td_file_name_1" => $file1Name,
    //             "td_file_name_2" => $file2Name,
    //             "td_file_name_3" => $file3Name,
    //             "td_file_name_4" => $file4Name,
    //             "td_file_name_5" => $file5Name,
    //             "td_description" => $this->request->getVar('desc'),
    //             "td_category" => $this->request->getVar('category'),
    //             "td_referensi" => $this->request->getVar('ref'),
    //             "td_user_id" => $this->userID,
    //             "td_divisi" => $department,
    //         ];
    //         $document = $this->tDocument->update($id, $data);
    //         if (!$document) {
    //             throw new \Exception('Gagal mengupdate dokumen.');
    //         }
    //         session()->setFlashdata('message', 'Berhasil mengupdate dokumen.');
    //         return redirect()->to(base_url('document/management-dokumen'));
    //     } catch (\Exception $e) {
    //         log_message('error', $e->getMessage());
    //         session()->setFlashdata('error', 'Gagal mengupdate dokumen.');
    //         return redirect()->back();
    //     }
    // }

    // private function moveAndUpdateFile($file, $fileNameField, $id)
    // {
    //     if ($file && $file->isValid() && !$file->hasMoved()) {
    //         $newName = $file->getRandomName();
    //         $file->move(ROOTPATH . 'public/files', $newName);

    //         // Get existing document data
    //         $existingDocument = $this->tDocument->find($id);

    //         // Delete old file if it exists
    //         if ($existingDocument && !empty($existingDocument[$fileNameField])) {
    //             unlink(ROOTPATH . 'public/files/' . $existingDocument[$fileNameField]);
    //         }

    //         return $newName;
    //     }

    //     return null;
    // }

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
        $this->tDocument->delete($id);
        session()->setFlashdata('message', 'Data dan file berhasil dihapus');
        return redirect()->to(base_url('document/management-dokumen'));
    }
}
