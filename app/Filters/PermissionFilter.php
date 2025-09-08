<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;

class PermissionFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = \Config\Services::session();
        
        // First check if user is authenticated
        if (!$session->get('admin_logged_in')) {
            $session->setFlashdata('error', 'Please login to access this resource.');
            return redirect()->to('/admin/login');
        }

        // Get required permissions from arguments
        if (empty($arguments)) {
            return; // No specific permissions required
        }

        $requiredPermissions = is_array($arguments) ? $arguments : [$arguments];
        $userPermissions = $session->get('admin_permissions');
        
        if (!is_array($userPermissions)) {
            $userModel = new UserModel();
            $userId = $session->get('admin_id');
            $userPermissions = array_column($userModel->getUserPermissions($userId), 'permission_name');
            $session->set('admin_permissions', $userPermissions);
        }

        $hasPermission = !empty(array_intersect($requiredPermissions, $userPermissions));
        
        if (!$hasPermission) {
            $session->setFlashdata('error', 'You do not have permission to access this resource.');
            return redirect()->to('/admin/dashboard');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
