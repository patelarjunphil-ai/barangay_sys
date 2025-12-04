<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\SettingsModel;

class Settings extends BaseController
{
    public function index()
    {
        $model = new SettingsModel();
        $data = $model->findAll();
        return $this->respond($data);
    }

    public function show($id = null)
    {
        $model = new SettingsModel();
        $data = $model->find($id);
        if ($data) {
            return $this->respond($data);
        }
        return $this->failNotFound('Setting not found');
    }

    public function create()
    {
        $model = new SettingsModel();
        $data = [
            'key' => $this->request->getVar('key'),
            'value' => $this->request->getVar('value'),
            'group' => $this->request->getVar('group'),
        ];

        if ($model->save($data)) {
            return $this->respondCreated(['status' => 201, 'message' => 'Setting created successfully', 'id' => $model->getInsertID()]);
        }
        return $this->fail($model->errors());
    }

    public function update($id = null)
    {
        $model = new SettingsModel();
        if (!$model->find($id)) {
            return $this->failNotFound('Setting not found');
        }

        $data = $this->request->getRawInput();
        if ($model->update($id, $data)) {
            return $this->respond(['status' => 200, 'message' => 'Setting updated successfully']);
        }
        return $this->fail($model->errors());
    }

    public function delete($id = null)
    {
        $model = new SettingsModel();
        if ($model->find($id)) {
            $model->delete($id);
            return $this->respondDeleted(['status' => 200, 'message' => 'Setting deleted successfully']);
        }
        return $this->failNotFound('Setting not found');
    }
}
