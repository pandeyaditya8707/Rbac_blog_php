<?php

namespace App\Models;

use CodeIgniter\Model;

class PermissionModel extends Model
{
    protected $table = 'permissions';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['permission_name'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Validation
    protected $validationRules = [
        'permission_name' => 'required|min_length[2]|max_length[50]|is_unique[permissions.permission_name,id,{id}]'
    ];
    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    public function getPermissionsByRole($roleId)
    {
        return $this->select('permissions.*')
                    ->join('role_permissions', 'role_permissions.permission_id = permissions.id')
                    ->where('role_permissions.role_id', $roleId)
                    ->findAll();
    }

    public function assignPermissionToRole($roleId, $permissionId)
    {
        $db = \Config\Database::connect();
        return $db->table('role_permissions')->insert([
            'role_id' => $roleId,
            'permission_id' => $permissionId
        ]);
    }

    public function removePermissionFromRole($roleId, $permissionId)
    {
        $db = \Config\Database::connect();
        return $db->table('role_permissions')
                  ->where('role_id', $roleId)
                  ->where('permission_id', $permissionId)
                  ->delete();
    }

    public function syncRolePermissions($roleId, $permissionIds)
    {
        $db = \Config\Database::connect();
        
        // Remove existing permissions
        $db->table('role_permissions')->where('role_id', $roleId)->delete();
        
        // Add new permissions
        if (!empty($permissionIds)) {
            $data = [];
            foreach ($permissionIds as $permissionId) {
                $data[] = [
                    'role_id' => $roleId,
                    'permission_id' => $permissionId
                ];
            }
            return $db->table('role_permissions')->insertBatch($data);
        }
        
        return true;
    }
}
