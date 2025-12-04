<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\HouseholdModel;

class Households extends BaseController
{
    public function index()
    {
        $model = new HouseholdModel();
        $data = $model->findAll();
        return $this->respond($data);
    }

    public function show($id = null)
    {
        $model = new HouseholdModel();
        $data = $model->find($id);
        if ($data) {
            return $this->respond($data);
        }
        return $this->failNotFound('Household not found');
    }

    public function create()
    {
        $model = new HouseholdModel();

        $data = [
            'head_name' => $this->request->getVar('head_name'),
            'address' => $this->request->getVar('address'),
            'members_count' => $this->request->getVar('members_count'),
            'notes' => $this->request->getVar('notes'),
        ];

        $file = $this->request->getFile('photo');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads/households', $newName);
            $data['photo_path'] = 'uploads/households/' . $newName;
        }

        if ($model->save($data)) {
            return $this->respondCreated(['status' => 201, 'message' => 'Household created successfully', 'id' => $model->getInsertID()]);
        }

        return $this->fail($model->errors());
    }

    public function update($id = null)
    {
        $model = new HouseholdModel();
        if (!$model->find($id)) {
            return $this->failNotFound('Household not found');
        }

        $data = $this->request->getRawInput();
        if ($this->request->getMethod() === 'post') {
             $data = $this->request->getPost();
        }

        $file = $this->request->getFile('photo');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads/households', $newName);
            $data['photo_path'] = 'uploads/households/' . $newName;
        }

        if ($model->update($id, $data)) {
            return $this->respond(['status' => 200, 'message' => 'Household updated successfully']);
        }

        return $this->fail($model->errors());
    }

    public function delete($id = null)
    {
        $model = new HouseholdModel();
        if ($model->find($id)) {
            $model->delete($id);
            return $this->respondDeleted(['status' => 200, 'message' => 'Household deleted successfully']);
        }
        return $this->failNotFound('Household not found');
    }
}
