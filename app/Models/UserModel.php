<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'username', 'email', 'password', 'first_name', 'last_name', 
        'status', 'created_at', 'updated_at'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [];
    protected $validationMessages = [];
    protected $skipValidation = true;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = false;
    protected $beforeInsert = [];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }

    /**
     * Get user with all their roles
     */
    public function getUserWithRoles($id)
    {
        $user = $this->find($id);
        if (!$user) {
            return null;
        }

        $db = \Config\Database::connect();
        $roles = $db->table('user_roles ur')
                   ->select('r.id, r.role_name, ur.assigned_at')
                   ->join('roles r', 'r.id = ur.role_id')
                   ->where('ur.user_id', $id)
                   ->get()
                   ->getResultArray();

        $user['roles'] = $roles;
        return $user;
    }

    /**
     * Get all users with their roles
     */
    public function getUsersWithRoles()
    {
        $users = $this->orderBy('created_at', 'DESC')->findAll();
        
        foreach ($users as &$user) {
            $user['roles'] = $this->getUserRoles($user['id']);
        }
        
        return $users;
    }

    /**
     * Get user roles
     */
    public function getUserRoles($userId)
    {
        $db = \Config\Database::connect();
        return $db->table('user_roles ur')
                 ->select('r.id, r.role_name, ur.assigned_at')
                 ->join('roles r', 'r.id = ur.role_id')
                 ->where('ur.user_id', $userId)
                 ->get()
                 ->getResultArray();
    }

    /**
     * Get user permissions through roles
     */
    public function getUserPermissions($userId)
    {
        $db = \Config\Database::connect();
        return $db->table('user_roles ur')
                 ->select('p.permission_name')
                 ->join('role_permissions rp', 'rp.role_id = ur.role_id')
                 ->join('permissions p', 'p.id = rp.permission_id')
                 ->where('ur.user_id', $userId)
                 ->groupBy('p.permission_name')
                 ->get()
                 ->getResultArray();
    }

    /**
     * Check if user has specific permission
     */
    public function hasPermission($userId, $permission)
    {
        $db = \Config\Database::connect();
        $result = $db->table('user_roles ur')
                    ->select('COUNT(*) as count')
                    ->join('role_permissions rp', 'rp.role_id = ur.role_id')
                    ->join('permissions p', 'p.id = rp.permission_id')
                    ->where('ur.user_id', $userId)
                    ->where('p.permission_name', $permission)
                    ->get()
                    ->getRowArray();

        return $result['count'] > 0;
    }

    /**
     * Assign role to user
     */
    public function assignRole($userId, $roleId, $assignedBy = null)
    {
        $db = \Config\Database::connect();
        
        // Check if assignment already exists
        $existing = $db->table('user_roles')
                      ->where('user_id', $userId)
                      ->where('role_id', $roleId)
                      ->get()
                      ->getRowArray();

        if ($existing) {
            return false; // Already assigned
        }

        return $db->table('user_roles')->insert([
            'user_id' => $userId,
            'role_id' => $roleId,
            'assigned_at' => date('Y-m-d H:i:s'),
            'assigned_by' => $assignedBy
        ]);
    }

    /**
     * Remove role from user
     */
    public function removeRole($userId, $roleId)
    {
        $db = \Config\Database::connect();
        return $db->table('user_roles')
                 ->where('user_id', $userId)
                 ->where('role_id', $roleId)
                 ->delete();
    }

    /**
     * Update user roles (replace all existing roles)
     */
    public function updateUserRoles($userId, $roleIds, $assignedBy = null)
    {
        $db = \Config\Database::connect();
        
        // Start transaction
        $db->transStart();
        
        // Remove all existing roles
        $db->table('user_roles')->where('user_id', $userId)->delete();
        
        // Add new roles
        if (!empty($roleIds)) {
            $userRoles = [];
            foreach ($roleIds as $roleId) {
                $userRoles[] = [
                    'user_id' => $userId,
                    'role_id' => $roleId,
                    'assigned_at' => date('Y-m-d H:i:s'),
                    'assigned_by' => $assignedBy
                ];
            }
            $db->table('user_roles')->insertBatch($userRoles);
        }
        
        $db->transComplete();
        return $db->transStatus();
    }

    /**
     * Get user by username or email for login
     */
    public function getUserForLogin($identifier)
    {
        return $this->groupStart()
                   ->where('username', $identifier)
                   ->orWhere('email', $identifier)
                   ->groupEnd()
                   ->where('status', 'active')
                   ->first();
    }

    public function getUserByEmail($email)
    {
        return $this->where('email', $email)->first();
    }

    public function getUserByUsername($username)
    {
        return $this->where('username', $username)->first();
    }

    public function verifyPassword($password, $hash)
    {
        return password_verify($password, $hash);
    }
}
