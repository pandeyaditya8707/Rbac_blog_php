<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\RoleModel;
use App\Models\PermissionModel;

class Roles extends BaseController
{
    protected $roleModel;
    protected $permissionModel;
    protected $session;

    public function __construct()
    {
        $this->roleModel = new RoleModel();
        $this->permissionModel = new PermissionModel();
        $this->session = \Config\Services::session();
    }

    public function index()
    {
        $data = [
            'title' => 'Roles Management',
            'roles' => $this->roleModel->getRolesWithUserCount(),
            'permissions' => $this->permissionModel->findAll()
        ];

        return view('admin/roles/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Create Role',
            'permissions' => $this->permissionModel->findAll()
        ];

        return view('admin/roles/create', $data);
    }

    public function store()
    {
        $rules = [
            'role_name' => 'required|min_length[2]|max_length[50]|is_unique[roles.role_name]',
            'permissions' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $roleData = [
            'role_name' => $this->request->getPost('role_name')
        ];

        if ($this->roleModel->save($roleData)) {
            $roleId = $this->roleModel->getInsertID();
            $permissions = $this->request->getPost('permissions');
            
            if ($permissions) {
                $this->roleModel->updateRolePermissions($roleId, $permissions);
            }
            
            $this->session->setFlashdata('success', 'Role created successfully.');
        } else {
            $this->session->setFlashdata('error', 'Failed to create role.');
        }

        return redirect()->to('/admin/roles');
    }

    public function edit($id)
    {
        $role = $this->roleModel->getRoleWithPermissionIds($id);
        if (!$role) {
            $this->session->setFlashdata('error', 'Role not found.');
            return redirect()->to('/admin/roles');
        }

        // Get role with permissions for display
        $roleWithPerms = $this->roleModel->getRoleWithPermissions($id);
        if ($roleWithPerms) {
            $role['permissions'] = $roleWithPerms['permissions'];
        }

        // Get user count
        $userModel = new \App\Models\UserModel();
        $role['user_count'] = $userModel->where('role_id', $id)->countAllResults();

        $data = [
            'title' => 'Edit Role',
            'role' => $role,
            'permissions' => $this->permissionModel->findAll()
        ];

        return view('admin/roles/edit', $data);
    }

    public function update($id)
    {
        $role = $this->roleModel->find($id);
        if (!$role) {
            $this->session->setFlashdata('error', 'Role not found.');
            return redirect()->to('/admin/roles');
        }

        $rules = [
            'role_name' => "required|min_length[2]|max_length[50]|is_unique[roles.role_name,id,{$id}]",
            'permissions' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $roleData = [
            'role_name' => $this->request->getPost('role_name')
        ];

        try {
            $result = $this->roleModel->update($id, $roleData);
            if ($result) {
                $permissions = $this->request->getPost('permissions');
                $this->roleModel->updateRolePermissions($id, $permissions);
                
                $this->session->setFlashdata('success', 'Role updated successfully.');
            } else {
                $errors = $this->roleModel->errors();
                $this->session->setFlashdata('error', 'Failed to update role. Errors: ' . implode(', ', $errors));
            }
        } catch (\Exception $e) {
            $this->session->setFlashdata('error', 'Database error: ' . $e->getMessage());
        }

        return redirect()->to('/admin/roles');
    }

    public function delete($id)
    {
        $role = $this->roleModel->find($id);
        if (!$role) {
            $this->session->setFlashdata('error', 'Role not found.');
            return redirect()->to('/admin/roles');
        }

        $db = \Config\Database::connect();
        $userCount = $db->table('user_roles')->where('role_id', $id)->countAllResults();
        
        if ($userCount > 0) {
            $this->session->setFlashdata('error', 'Cannot delete role. It is assigned to ' . $userCount . ' user(s).');
            return redirect()->to('/admin/roles');
        }

        
        $this->roleModel->updateRolePermissions($id, []);

        if ($this->roleModel->delete($id)) {
            $this->session->setFlashdata('success', 'Role deleted successfully.');
        } else {
            $this->session->setFlashdata('error', 'Failed to delete role.');
        }

        return redirect()->to('/admin/roles');
    }
}
