<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\BlotterModel;

class Blotters extends BaseController
{
    public function index()
    {
        $model = new BlotterModel();
        $data = $model->findAll();
        return $this->respond($data);
    }

    public function show($id = null)
    {
        $model = new BlotterModel();
        $data = $model->find($id);
        if ($data) {
            return $this->respond($data);
        }
        return $this->failNotFound('Blotter not found');
    }

    public function create()
    {
        $model = new BlotterModel();
        $data = [
            'complaint_type' => $this->request->getVar('complaint_type'),
            'complainant_id' => $this->request->getVar('complainant_id'),
            'respondent_id' => $this->request->getVar('respondent_id'),
            'incident_date' => $this->request->getVar('incident_date'),
            'status' => $this->request->getVar('status'),
            'resolution' => $this->request->getVar('resolution'),
        ];

        $file = $this->request->getFile('pdf');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads/blotters', $newName);
            $data['pdf_path'] = 'uploads/blotters/' . $newName;
        }

        if ($model->save($data)) {
            return $this->respondCreated(['status' => 201, 'message' => 'Blotter created successfully', 'id' => $model->getInsertID()]);
        }
        return $this->fail($model->errors());
    }

    public function update($id = null)
    {
        $model = new BlotterModel();
        if (!$model->find($id)) {
            return $this->failNotFound('Blotter not found');
        }

        $data = $this->request->getRawInput();
        if ($this->request->getMethod() === 'post') {
             $data = $this->request->getPost();
        }

        $file = $this->request->getFile('pdf');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads/blotters', $newName);
            $data['pdf_path'] = 'uploads/blotters/' . $newName;
        }

        if ($model->update($id, $data)) {
            return $this->respond(['status' => 200, 'message' => 'Blotter updated successfully']);
        }
        return $this->fail($model->errors());
    }

    public function delete($id = null)
    {
        $model = new BlotterModel();
        if ($model->find($id)) {
            $model->delete($id);
            return $this->respondDeleted(['status' => 200, 'message' => 'Blotter deleted successfully']);
        }
        return $this->failNotFound('Blotter not found');
    }
}
