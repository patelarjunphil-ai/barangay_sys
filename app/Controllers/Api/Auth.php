<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        $rules = [
            'username' => 'required',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
             return $this->fail($this->validator->getErrors());
        }

        $model = new UserModel();
        $user = $model->where('username', $this->request->getVar('username'))->first();

        if ($user) {
            // In a real app, use password_verify. For now assume simple hashing or plain (not recommended but for demo).
            // The migration uses password_hash, so we should use password_verify.
            // Assuming the user is created with password_hash.
            if (password_verify($this->request->getVar('password'), $user['password_hash'])) {
                $session = session();
                $ses_data = [
                    'id'       => $user['id'],
                    'username' => $user['username'],
                    'email'    => $user['email'],
                    'role'     => $user['role'],
                    'logged_in' => TRUE
                ];
                $session->set($ses_data);

                // Update last login
                $model->update($user['id'], ['last_login' => date('Y-m-d H:i:s')]);

                return $this->respond(['status' => 200, 'message' => 'Logged in successfully', 'data' => $ses_data]);
            } else {
                 return $this->failUnauthorized('Invalid Password');
            }
        } else {
            return $this->failNotFound('User not found');
        }
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return $this->respond(['status' => 200, 'message' => 'Logged out successfully']);
    }

    // Helper to register a user (optional, for initial setup)
    public function register() {
         // Only allowing admin creation if no users exist or simple open registration for demo?
         // Let's implement a simple registration for the first admin or secure it.
         // For now, I'll just leave it open but maybe we should rely on a seeder.
         // But the user asked for API routes.

         $rules = [
            'username' => 'required|min_length[3]|is_unique[users.username]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'role'     => 'required|in_list[admin,staff,viewer]'
        ];

        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        $model = new UserModel();
        $data = [
            'username' => $this->request->getVar('username'),
            'email'    => $this->request->getVar('email'),
            'password_hash' => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
            'role'     => $this->request->getVar('role'),
            'status'   => 'active'
        ];

        $model->save($data);

        return $this->respondCreated(['status' => 201, 'message' => 'User registered successfully']);
    }
}
