<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Auth extends BaseController
{
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session = \Config\Services::session();
    }

    public function login()
    {
        // If already logged in, redirect to dashboard
        if ($this->session->get('admin_logged_in')) {
            return redirect()->to('/admin/dashboard');
        }

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'identifier' => 'required|min_length[3]',
                'password' => 'required|min_length[3]'
            ];

            if (!$this->validate($rules)) {
                return view('admin/auth/login', [
                    'validation' => $this->validator,
                    'title' => 'Admin Login'
                ]);
            }

            $identifier = $this->request->getPost('identifier');
            $password = $this->request->getPost('password');

            // Get user by username or email
            $user = $this->userModel->getUserForLogin($identifier);

            if ($user && $this->userModel->verifyPassword($password, $user['password'])) {
                // Get user roles and permissions
                $userRoles = $this->userModel->getUserRoles($user['id']);
                $userPermissions = $this->userModel->getUserPermissions($user['id']);

                // Set session data
                $sessionData = [
                    'admin_id' => $user['id'],
                    'admin_username' => $user['username'],
                    'admin_email' => $user['email'] ?? '',
                    'admin_roles' => $userRoles,
                    'admin_permissions' => array_column($userPermissions, 'permission_name'),
                    'admin_logged_in' => true
                ];

                $this->session->set($sessionData);
                $this->session->setFlashdata('success', 'Welcome back, ' . $user['username'] . '!');
                
                return redirect()->to('/admin/dashboard');
            } else {
                $this->session->setFlashdata('error', 'Invalid credentials.');
            }
        }

        return view('admin/auth/login', ['title' => 'Admin Login']);
    }

    public function logout()
    {
        $this->session->destroy();
        $this->session->setFlashdata('success', 'You have been logged out successfully.');
        return redirect()->to('/admin/login');
    }
}
