<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\ResidentModel;

class Residents extends BaseController
{
    public function index()
    {
        $model = new ResidentModel();
        $data = $model->findAll();
        return $this->respond($data);
    }

    public function show($id = null)
    {
        $model = new ResidentModel();
        $data = $model->find($id);
        if ($data) {
            return $this->respond($data);
        }
        return $this->failNotFound('Resident not found');
    }

    public function create()
    {
        $model = new ResidentModel();

        // Anti-duplicate check (Name + Address)
        $name = $this->request->getVar('name');
        $address = $this->request->getVar('address');

        if ($name && $address) {
            $exists = $model->where('name', $name)->where('address', $address)->first();
            if ($exists) {
                return $this->fail('Duplicate resident entry detected (Name + Address match).', 409);
            }
        }

        $data = [
            'name' => $name,
            'age' => $this->request->getVar('age'),
            'gender' => $this->request->getVar('gender'),
            'address' => $address,
            'civil_status' => $this->request->getVar('civil_status'),
            'voter_status' => $this->request->getVar('voter_status'),
        ];

        // Handle Photo Upload
        $file = $this->request->getFile('photo');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads/residents', $newName);
            $data['photo_path'] = 'uploads/residents/' . $newName;
        }

        if ($model->save($data)) {
            return $this->respondCreated(['status' => 201, 'message' => 'Resident created successfully', 'id' => $model->getInsertID()]);
        }

        return $this->fail($model->errors());
    }

    public function update($id = null)
    {
        $model = new ResidentModel();
        $existing = $model->find($id);
        if (!$existing) {
            return $this->failNotFound('Resident not found');
        }

        $data = $this->request->getRawInput();
        if ($this->request->getMethod() === 'post') {
             $data = $this->request->getPost();
        }

        // Robust Anti-duplicate check (fetching current values if not provided)
        $newName = isset($data['name']) ? $data['name'] : $existing['name'];
        $newAddress = isset($data['address']) ? $data['address'] : $existing['address'];

        // Check if either changed and then check for duplicates
        if ($newName !== $existing['name'] || $newAddress !== $existing['address']) {
             $check = $model->where('name', $newName)->where('address', $newAddress)->where('id !=', $id)->first();
             if ($check) {
                 return $this->fail('Duplicate resident entry detected.', 409);
             }
        }

        // Handle Photo Upload (if using POST)
        $file = $this->request->getFile('photo');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads/residents', $newName);
            $data['photo_path'] = 'uploads/residents/' . $newName;
        }

        if ($model->update($id, $data)) {
            return $this->respond(['status' => 200, 'message' => 'Resident updated successfully']);
        }

        return $this->fail($model->errors());
    }

    public function delete($id = null)
    {
        $model = new ResidentModel();
        $data = $model->find($id);
        if ($data) {
            $model->delete($id);
            return $this->respondDeleted(['status' => 200, 'message' => 'Resident deleted successfully']);
        }
        return $this->failNotFound('Resident not found');
    }
}
