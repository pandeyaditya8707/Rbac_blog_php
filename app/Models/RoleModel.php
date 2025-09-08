<?php

namespace App\Models;

use CodeIgniter\Model;

class RoleModel extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['role_name'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Validation
    protected $validationRules = [];
    protected $validationMessages = [];
    protected $skipValidation = true;
    protected $cleanValidationRules = true;

    public function getRoleWithPermissions($roleId)
    {
        return $this->select('roles.*, GROUP_CONCAT(permissions.permission_name) as permissions')
                    ->join('role_permissions', 'role_permissions.role_id = roles.id', 'left')
                    ->join('permissions', 'permissions.id = role_permissions.permission_id', 'left')
                    ->where('roles.id', $roleId)
                    ->groupBy('roles.id')
                    ->first();
    }

    public function getAllRolesWithPermissions()
    {
        return $this->select('roles.*, GROUP_CONCAT(permissions.permission_name) as permissions')
                    ->join('role_permissions', 'role_permissions.role_id = roles.id', 'left')
                    ->join('permissions', 'permissions.id = role_permissions.permission_id', 'left')
                    ->groupBy('roles.id')
                    ->findAll();
                    
    }

    public function getRolesWithUserCount()
    {
        return $this->select('roles.*, GROUP_CONCAT(permissions.permission_name) as permissions, COUNT(users.id) as user_count')
                    ->join('role_permissions', 'role_permissions.role_id = roles.id', 'left')
                    ->join('permissions', 'permissions.id = role_permissions.permission_id', 'left')
                    ->join('users', 'users.role_id = roles.id', 'left')
                    ->groupBy('roles.id')
                    ->findAll();
    }

    public function getRoleWithPermissionIds($roleId)
    {
        $role = $this->find($roleId);
        if ($role) {
            $db = \Config\Database::connect();
            $builder = $db->table('role_permissions');
            $permissions = $builder->select('permission_id')->where('role_id', $roleId)->get()->getResultArray();
            $role['permission_ids'] = array_column($permissions, 'permission_id');
        }
        return $role;
    }

    public function updateRolePermissions($roleId, $permissionIds)
    {
        $db = \Config\Database::connect();
        
        // Delete existing permissions
        $db->table('role_permissions')->where('role_id', $roleId)->delete();
        
        // Insert new permissions
        if (!empty($permissionIds)) {
            $data = [];
            foreach ($permissionIds as $permissionId) {
                $data[] = [
                    'role_id' => $roleId,
                    'permission_id' => $permissionId
                ];
            }
            $db->table('role_permissions')->insertBatch($data);
        }
        
        return true;
    }
}
