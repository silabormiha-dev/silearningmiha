<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class ImageUploadController extends BaseController
{
    public function upload()
    {
        $file = $this->request->getFile('file');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $validated = $this->validate([
                'file' => [
                    'uploaded[file]',
                    'mime_in[file,image/jpg,image/jpeg,image/gif,image/png]',
                    'max_size[file,2048]',
                ],
            ]);

            if (!$validated) {
                return $this->response->setStatusCode(400)->setJSON(['error' => $this->validator->getErrors()]);
            }

            $newName = $file->getRandomName();
            $file->move('uploads/editor/', $newName);

            return $this->response->setJSON([
                'location' => base_url('uploads/editor/' . $newName)
            ]);
        }
        return $this->response->setStatusCode(500)->setJSON(['error' => 'Upload gagal.']);
    }
}