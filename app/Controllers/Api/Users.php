<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Users extends BaseController
{
    public function index()
    {
        $model = new UserModel();
        // Hide password hash
        $data = $model->findAll();
        foreach ($data as &$user) {
            unset($user['password_hash']);
        }
        return $this->respond($data);
    }

    public function show($id = null)
    {
        $model = new UserModel();
        $data = $model->find($id);
        if ($data) {
            unset($data['password_hash']);
            return $this->respond($data);
        }
        return $this->failNotFound('User not found');
    }

    public function create()
    {
        $model = new UserModel();
        $data = [
            'username' => $this->request->getVar('username'),
            'email' => $this->request->getVar('email'),
            'password_hash' => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
            'role' => $this->request->getVar('role'),
            'status' => $this->request->getVar('status'),
        ];

        if ($model->save($data)) {
            return $this->respondCreated(['status' => 201, 'message' => 'User created successfully', 'id' => $model->getInsertID()]);
        }
        return $this->fail($model->errors());
    }

    public function update($id = null)
    {
        $model = new UserModel();
        if (!$model->find($id)) {
            return $this->failNotFound('User not found');
        }

        $data = $this->request->getRawInput();
        if (isset($data['password'])) {
            $data['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
            unset($data['password']);
        }

        if ($model->update($id, $data)) {
            return $this->respond(['status' => 200, 'message' => 'User updated successfully']);
        }
        return $this->fail($model->errors());
    }

    public function delete($id = null)
    {
        $model = new UserModel();
        if ($model->find($id)) {
            $model->delete($id);
            return $this->respondDeleted(['status' => 200, 'message' => 'User deleted successfully']);
        }
        return $this->failNotFound('User not found');
    }
}
