<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\NotificationModel;

class Notifications extends BaseController
{
    public function index()
    {
        $model = new NotificationModel();
        // Maybe filter by user_id if needed, assuming the logged in user sees their own notifications.
        // For now, let's list all or filter by query param.
        $userId = $this->request->getVar('user_id');
        if ($userId) {
            $data = $model->where('user_id', $userId)->findAll();
        } else {
             // If admin, maybe see all? Or restrict.
             // Let's rely on filter or just show all for simplicity as requested "list".
             $data = $model->findAll();
        }
        return $this->respond($data);
    }

    public function create()
    {
         // Usually system generated, but maybe admin sends notification
         $model = new NotificationModel();
         $data = [
             'user_id' => $this->request->getVar('user_id'),
             'title' => $this->request->getVar('title'),
             'message' => $this->request->getVar('message'),
             'is_read' => 0
         ];
         if ($model->save($data)) {
            return $this->respondCreated(['status' => 201, 'message' => 'Notification created successfully', 'id' => $model->getInsertID()]);
        }
        return $this->fail($model->errors());
    }

    public function markAsRead($id = null)
    {
        $model = new NotificationModel();
        if (!$model->find($id)) {
            return $this->failNotFound('Notification not found');
        }

        $model->update($id, ['is_read' => 1]);
        return $this->respond(['status' => 200, 'message' => 'Notification marked as read']);
    }

    // Optional: delete
    public function delete($id = null) {
        $model = new NotificationModel();
         if ($model->find($id)) {
            $model->delete($id);
            return $this->respondDeleted(['status' => 200, 'message' => 'Notification deleted successfully']);
        }
        return $this->failNotFound('Notification not found');
    }
}
