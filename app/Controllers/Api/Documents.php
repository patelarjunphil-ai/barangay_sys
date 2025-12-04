<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\DocumentModel;

class Documents extends BaseController
{
    public function index()
    {
        $model = new DocumentModel();
        $data = $model->findAll();
        return $this->respond($data);
    }

    public function show($id = null)
    {
        $model = new DocumentModel();
        $data = $model->find($id);
        if ($data) {
            return $this->respond($data);
        }
        return $this->failNotFound('Document not found');
    }

    public function create()
    {
        $model = new DocumentModel();
        $data = [
            'resident_id' => $this->request->getVar('resident_id'),
            'type'        => $this->request->getVar('type'),
            'purpose'     => $this->request->getVar('purpose'),
            'status'      => $this->request->getVar('status'),
            'certificate_number' => $this->request->getVar('certificate_number'),
        ];

        $file = $this->request->getFile('pdf');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads/documents', $newName);
            $data['pdf_path'] = 'uploads/documents/' . $newName;
        }

        if ($model->save($data)) {
            return $this->respondCreated(['status' => 201, 'message' => 'Document created successfully', 'id' => $model->getInsertID()]);
        }
        return $this->fail($model->errors());
    }

    public function update($id = null)
    {
        $model = new DocumentModel();
        if (!$model->find($id)) {
            return $this->failNotFound('Document not found');
        }

        $data = $this->request->getRawInput();
        if ($this->request->getMethod() === 'post') {
             $data = $this->request->getPost();
        }

        $file = $this->request->getFile('pdf');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads/documents', $newName);
            $data['pdf_path'] = 'uploads/documents/' . $newName;
        }

        if ($model->update($id, $data)) {
            return $this->respond(['status' => 200, 'message' => 'Document updated successfully']);
        }
        return $this->fail($model->errors());
    }

    public function delete($id = null)
    {
        $model = new DocumentModel();
        if ($model->find($id)) {
            $model->delete($id);
            return $this->respondDeleted(['status' => 200, 'message' => 'Document deleted successfully']);
        }
        return $this->failNotFound('Document not found');
    }
}
