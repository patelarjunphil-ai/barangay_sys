<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = Services::session();
        $userRole = $session->get('role');

        if (empty($arguments)) {
            return;
        }

        if (!in_array($userRole, $arguments)) {
             return Services::response()
                ->setJSON(['status' => 403, 'message' => 'Forbidden - Insufficient Permissions'])
                ->setStatusCode(403);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing here
    }
}
