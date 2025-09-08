<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\RoleModel;

class Users extends BaseController
{
    protected $userModel;
    protected $roleModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->roleModel = new RoleModel();
        $this->session = \Config\Services::session();
    }

    public function index()
    {
        $data = [
            'title' => 'Users Management',
            'users' => $this->userModel->getUsersWithRoles(),
            'roles' => $this->roleModel->findAll()
        ];

        return view('admin/users/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Create User',
            'roles' => $this->roleModel->findAll()
        ];

        return view('admin/users/create', $data);
    }

    public function store()
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'password' => 'required|min_length[6]',
            'role_ids' => 'required|is_array',
            'role_ids.*' => 'integer'
        ];

        // Add email validation if field exists
        $userFields = $this->userModel->db->getFieldNames('users');
        if (in_array('email', $userFields)) {
            $rules['email'] = 'permit_empty|valid_email|is_unique[users.email]';
        }
        if (in_array('first_name', $userFields)) {
            $rules['first_name'] = 'permit_empty|max_length[50]';
        }
        if (in_array('last_name', $userFields)) {
            $rules['last_name'] = 'permit_empty|max_length[50]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $data = [
            'username' => $this->request->getPost('username'), 
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT)
        ];

        // Add optional fields if they exist
        foreach (['email', 'first_name', 'last_name'] as $field) {
            if (in_array($field, $userFields) && $this->request->getPost($field)) {
                $data[$field] = $this->request->getPost($field);
            }
        }

        if (in_array('status', $userFields)) {
            $data['status'] = $this->request->getPost('status') ?: 'active';
        }

        try {
            if ($this->userModel->save($data)) {
                $userId = $this->userModel->getInsertID();
                $roleIds = $this->request->getPost('role_ids');
                $currentUserId = $this->session->get('admin_id');
                
                // Assign roles to user
                if ($this->userModel->updateUserRoles($userId, $roleIds, $currentUserId)) {
                    $this->session->setFlashdata('success', 'User created successfully with assigned roles.');
                } else {
                    $this->session->setFlashdata('warning', 'User created but failed to assign some roles.');
                }
            } else {
                $this->session->setFlashdata('error', 'Failed to create user.');
            }
        } catch (\Exception $e) {
            $this->session->setFlashdata('error', 'Error creating user: ' . $e->getMessage());
        }

        return redirect()->to('/admin/users');
    }

    public function edit($id)
    {
        $user = $this->userModel->getUserWithRoles($id);
        if (!$user) {
            $this->session->setFlashdata('error', 'User not found.');
            return redirect()->to('/admin/users');
        }

        $data = [
            'title' => 'Edit User',
            'user' => $user,
            'roles' => $this->roleModel->findAll(),
            'userRoleIds' => array_column($user['roles'], 'id')
        ];

        return view('admin/users/edit', $data);
    }

    public function update($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            $this->session->setFlashdata('error', 'User not found.');
            return redirect()->to('/admin/users');
        }

        $rules = [
            'username' => "required|min_length[3]|max_length[50]|is_unique[users.username,id,{$id}]",
            'role_ids' => 'required|is_array',
            'role_ids.*' => 'integer'
        ];

        // Add email validation if field exists
        $userFields = $this->userModel->db->getFieldNames('users');
        if (in_array('email', $userFields)) {
            $rules['email'] = "permit_empty|valid_email|is_unique[users.email,id,{$id}]";
        }
        if (in_array('first_name', $userFields)) {
            $rules['first_name'] = 'permit_empty|max_length[50]';
        }
        if (in_array('last_name', $userFields)) {
            $rules['last_name'] = 'permit_empty|max_length[50]';
        }

        // Password is optional on update
        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        // Add optional fields if they exist
        foreach (['email', 'first_name', 'last_name'] as $field) {
            if (in_array($field, $userFields)) {
                $fieldValue = $this->request->getPost($field);
                if ($fieldValue !== null && $fieldValue !== '') {
                    $data[$field] = $fieldValue;
                }
            }
        }

        if (in_array('status', $userFields)) {
            $data['status'] = $this->request->getPost('status') ?: 'active';
        }

        // Update password if provided (hash it manually since model callbacks are disabled)
        if ($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        try {
            $result = $this->userModel->update($id, $data);
            if ($result) {
                $roleIds = $this->request->getPost('role_ids');
                $currentUserId = $this->session->get('admin_id');
                
                // Update user roles
                if ($this->userModel->updateUserRoles($id, $roleIds, $currentUserId)) {
                    $this->session->setFlashdata('success', 'User and roles updated successfully.');
                } else {
                    $this->session->setFlashdata('warning', 'User updated but failed to update some roles.');
                }
            } else {
                $errors = $this->userModel->errors();
                $this->session->setFlashdata('error', 'Failed to update user. Errors: ' . implode(', ', $errors));
            }
        } catch (\Exception $e) {
            $this->session->setFlashdata('error', 'Database error: ' . $e->getMessage());
        }

        return redirect()->to('/admin/users');
    }

    public function delete($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            $this->session->setFlashdata('error', 'User not found.');
            return redirect()->to('/admin/users');
        }

        // Prevent deleting current user
        if ($id == $this->session->get('admin_id')) {
            $this->session->setFlashdata('error', 'You cannot delete your own account.');
            return redirect()->to('/admin/users');
        }

        // Check if user has Super Admin role - prevent deletion
        $db = \Config\Database::connect();
        $superAdminRoleId = $db->table('roles')->where('role_name', 'Super Admin')->get()->getRow()->id ?? null;
        
        if ($superAdminRoleId) {
            $hasSuperAdminRole = $db->table('user_roles')
                ->where('user_id', $id)
                ->where('role_id', $superAdminRoleId)
                ->countAllResults();
            
            if ($hasSuperAdminRole > 0) {
                $this->session->setFlashdata('error', 'Cannot delete Super Admin user.');
                return redirect()->to('/admin/users');
            }
        }

        // Delete user roles first
        $db->table('user_roles')->where('user_id', $id)->delete();

        if ($this->userModel->delete($id)) {
            $this->session->setFlashdata('success', 'User deleted successfully.');
        } else {
            $this->session->setFlashdata('error', 'Failed to delete user.');
        }

        return redirect()->to('/admin/users');
    }
}
