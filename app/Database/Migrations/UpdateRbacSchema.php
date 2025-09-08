<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateRbacSchema extends Migration
{
    public function up()
    {
        // Disable foreign key checks to allow data manipulation
        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');

        // 1. Create user_roles table for many-to-many relationship
        if (!$this->db->tableExists('user_roles')) {
            $this->forge->addField([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'auto_increment' => true,
                ],
                'user_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                ],
                'role_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                ],
                'assigned_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'assigned_by' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['user_id', 'role_id'], false, true); // Unique constraint
            $this->forge->createTable('user_roles');
        }

        // 2. Update roles table - change role names to nouns
        if ($this->db->tableExists('roles')) {
            // Clear existing roles and add new ones using DELETE instead of TRUNCATE
            $this->db->query('DELETE FROM role_permissions');
            $this->db->query('DELETE FROM roles');
            
            // Reset auto increment
            $this->db->query('ALTER TABLE roles AUTO_INCREMENT = 1');
            
            // Insert new noun-based roles
            $roles = [
                ['id' => 1, 'role_name' => 'Super Admin'],
                ['id' => 2, 'role_name' => 'Admin'],
                ['id' => 3, 'role_name' => 'Moderator'],
                ['id' => 4, 'role_name' => 'Editor'],
                ['id' => 5, 'role_name' => 'Author'],
                ['id' => 6, 'role_name' => 'Viewer'],
            ];
            
            $this->db->table('roles')->insertBatch($roles);
        }

        // 3. Update permissions table with action-based permissions
        if ($this->db->tableExists('permissions')) {
            // Clear existing permissions using DELETE instead of TRUNCATE
            $this->db->query('DELETE FROM role_permissions');
            $this->db->query('DELETE FROM permissions');
            
            // Reset auto increment
            $this->db->query('ALTER TABLE permissions AUTO_INCREMENT = 1');
            
            // Insert action-based permissions
            $permissions = [
                ['id' => 1, 'permission_name' => 'create_blog'],
                ['id' => 2, 'permission_name' => 'edit_blog'],
                ['id' => 3, 'permission_name' => 'delete_blog'],
                ['id' => 4, 'permission_name' => 'manage_blogs'],
                ['id' => 5, 'permission_name' => 'publish_blog'],
                ['id' => 6, 'permission_name' => 'manage_categories'],
                ['id' => 7, 'permission_name' => 'manage_permissions'],
                ['id' => 8, 'permission_name' => 'manage_roles'],
                ['id' => 9, 'permission_name' => 'manage_users'],
                ['id' => 10, 'permission_name' => 'view_dashboard'],
            ];
            
            $this->db->table('permissions')->insertBatch($permissions);
        }

        // 4. Set up role permissions
        $rolePermissions = [
            // Super Admin - All permissions
            ['role_id' => 1, 'permission_id' => 1],
            ['role_id' => 1, 'permission_id' => 2],
            ['role_id' => 1, 'permission_id' => 3],
            ['role_id' => 1, 'permission_id' => 4],
            ['role_id' => 1, 'permission_id' => 5],
            ['role_id' => 1, 'permission_id' => 6],
            ['role_id' => 1, 'permission_id' => 7],
            ['role_id' => 1, 'permission_id' => 8],
            ['role_id' => 1, 'permission_id' => 9],
            ['role_id' => 1, 'permission_id' => 10],
            
            // Admin - All except manage_permissions
            ['role_id' => 2, 'permission_id' => 1],
            ['role_id' => 2, 'permission_id' => 2],
            ['role_id' => 2, 'permission_id' => 3],
            ['role_id' => 2, 'permission_id' => 4],
            ['role_id' => 2, 'permission_id' => 5],
            ['role_id' => 2, 'permission_id' => 6],
            ['role_id' => 2, 'permission_id' => 8],
            ['role_id' => 2, 'permission_id' => 9],
            ['role_id' => 2, 'permission_id' => 10],
            
            // Moderator - Blog and category management
            ['role_id' => 3, 'permission_id' => 1],
            ['role_id' => 3, 'permission_id' => 2],
            ['role_id' => 3, 'permission_id' => 3],
            ['role_id' => 3, 'permission_id' => 4],
            ['role_id' => 3, 'permission_id' => 5],
            ['role_id' => 3, 'permission_id' => 6],
            ['role_id' => 3, 'permission_id' => 10],
            
            // Editor - Blog management without delete
            ['role_id' => 4, 'permission_id' => 1],
            ['role_id' => 4, 'permission_id' => 2],
            ['role_id' => 4, 'permission_id' => 4],
            ['role_id' => 4, 'permission_id' => 5],
            ['role_id' => 4, 'permission_id' => 10],
            
            // Author - Create and edit own blogs
            ['role_id' => 5, 'permission_id' => 1],
            ['role_id' => 5, 'permission_id' => 2],
            ['role_id' => 5, 'permission_id' => 10],
            
            // Viewer - Only view dashboard
            ['role_id' => 6, 'permission_id' => 10],
        ];
        
        $this->db->table('role_permissions')->insertBatch($rolePermissions);

        // 5. Migrate existing users to user_roles table
        if ($this->db->tableExists('users') && $this->db->fieldExists('role_id', 'users')) {
            $users = $this->db->table('users')->select('id, role_id')->where('role_id IS NOT NULL')->get()->getResultArray();
            
            $userRoles = [];
            foreach ($users as $user) {
                $userRoles[] = [
                    'user_id' => $user['id'],
                    'role_id' => $user['role_id'],
                    'assigned_at' => date('Y-m-d H:i:s'),
                    'assigned_by' => 1, // Assume system assignment
                ];
            }
            
            if (!empty($userRoles)) {
                $this->db->table('user_roles')->insertBatch($userRoles);
            }
        }

        // 6. Add foreign key constraints (only if they don't exist)
        if ($this->db->tableExists('user_roles')) {
            try {
                $this->db->query('ALTER TABLE user_roles ADD CONSTRAINT fk_user_roles_user_id FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE');
            } catch (\Exception $e) {
                // Constraint might already exist
            }
            
            try {
                $this->db->query('ALTER TABLE user_roles ADD CONSTRAINT fk_user_roles_role_id FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE');
            } catch (\Exception $e) {
                // Constraint might already exist
            }
            
            try {
                $this->db->query('ALTER TABLE user_roles ADD CONSTRAINT fk_user_roles_assigned_by FOREIGN KEY (assigned_by) REFERENCES users(id) ON DELETE SET NULL');
            } catch (\Exception $e) {
                // Constraint might already exist
            }
        }

        // Re-enable foreign key checks
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');

        echo "RBAC schema updated successfully with many-to-many relationships and action-based permissions\n";
    }

    public function down()
    {
        // Drop foreign key constraints
        if ($this->db->tableExists('user_roles')) {
            $this->db->query('ALTER TABLE user_roles DROP FOREIGN KEY fk_user_roles_user_id');
            $this->db->query('ALTER TABLE user_roles DROP FOREIGN KEY fk_user_roles_role_id');
            $this->db->query('ALTER TABLE user_roles DROP FOREIGN KEY fk_user_roles_assigned_by');
        }

        // Drop user_roles table
        $this->forge->dropTable('user_roles', true);
        
        // Note: We don't restore the old data as this is a one-way migration
        echo "RBAC schema migration rolled back\n";
    }
}
