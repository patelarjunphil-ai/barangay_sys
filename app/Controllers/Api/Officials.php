<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\OfficialModel;

class Officials extends BaseController
{
    public function index()
    {
        $model = new OfficialModel();
        $data = $model->findAll();
        return $this->respond($data);
    }

    public function show($id = null)
    {
        $model = new OfficialModel();
        $data = $model->find($id);
        if ($data) {
            return $this->respond($data);
        }
        return $this->failNotFound('Official not found');
    }

    public function create()
    {
        $model = new OfficialModel();

        $data = [
            'position' => $this->request->getVar('position'),
            'name' => $this->request->getVar('name'),
            'contact' => $this->request->getVar('contact'),
            'committee' => $this->request->getVar('committee'),
        ];

        $file = $this->request->getFile('photo');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads/officials', $newName);
            $data['photo_path'] = 'uploads/officials/' . $newName;
        }

        if ($model->save($data)) {
            return $this->respondCreated(['status' => 201, 'message' => 'Official created successfully', 'id' => $model->getInsertID()]);
        }

        return $this->fail($model->errors());
    }

    public function update($id = null)
    {
        $model = new OfficialModel();
        if (!$model->find($id)) {
            return $this->failNotFound('Official not found');
        }

        $data = $this->request->getRawInput();
        if ($this->request->getMethod() === 'post') {
             $data = $this->request->getPost();
        }

        $file = $this->request->getFile('photo');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads/officials', $newName);
            $data['photo_path'] = 'uploads/officials/' . $newName;
        }

        if ($model->update($id, $data)) {
            return $this->respond(['status' => 200, 'message' => 'Official updated successfully']);
        }

        return $this->fail($model->errors());
    }

    public function delete($id = null)
    {
        $model = new OfficialModel();
        if ($model->find($id)) {
            $model->delete($id);
            return $this->respondDeleted(['status' => 200, 'message' => 'Official deleted successfully']);
        }
        return $this->failNotFound('Official not found');
    }
}
