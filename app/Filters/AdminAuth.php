<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;

class AdminAuth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = \Config\Services::session();
        
        if (!$session->get('admin_logged_in')) {
            $session->setFlashdata('error', 'Please login to access admin panel.');
            return redirect()->to('/admin/login');
        }

        // Check if user still exists and is active
        $userModel = new UserModel();
        $userId = $session->get('admin_id');
        $user = $userModel->find($userId);
        
        if (!$user || (isset($user['status']) && $user['status'] !== 'active')) {
            $session->destroy();
            $session->setFlashdata('error', 'Your account is no longer active. Please contact administrator.');
            return redirect()->to('/admin/login');
        }

        
        if (!$userModel->hasPermission($userId, 'view_dashboard')) {
            $session->destroy();
            $session->setFlashdata('error', 'You no longer have admin privileges.');
            return redirect()->to('/admin/login');
        }

      
        $currentPermissions = $session->get('admin_permissions');
        if (empty($currentPermissions)) {
            $userPermissions = $userModel->getUserPermissions($userId);
            $userRoles = $userModel->getUserRoles($userId);
            $session->set([
                'admin_permissions' => array_column($userPermissions, 'permission_name'),
                'admin_roles' => $userRoles
            ]);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }

    /**
     * Helper method to check if current user has specific permission
     */
    public static function hasPermission($permission)
    {
        $session = \Config\Services::session();
        $permissions = $session->get('admin_permissions');
        
        return is_array($permissions) && in_array($permission, $permissions);
    }

    /**
     * Helper method to check if current user has any of the specified permissions
     */
    public static function hasAnyPermission($permissions)
    {
        $session = \Config\Services::session();
        $userPermissions = $session->get('admin_permissions');
        
        if (!is_array($userPermissions) || !is_array($permissions)) {
            return false;
        }
        
        return !empty(array_intersect($permissions, $userPermissions));
    }


    public static function hasRole($roleName)
    {
        $session = \Config\Services::session();
        $roles = $session->get('admin_roles');
        
        if (!is_array($roles)) {
            return false;
        }
        
        foreach ($roles as $role) {
            if ($role['role_name'] === $roleName) {
                return true;
            }
        }
        
        return false;
    }
}
