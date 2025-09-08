<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RbacSeeder extends Seeder
{
    public function run()
    {
        // Disable foreign key checks temporarily
        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');
        
        // Clear existing data in proper order (child tables first)
        $this->db->table('user_roles')->emptyTable();
        $this->db->table('role_permissions')->emptyTable();
        $this->db->table('blogs')->emptyTable();
        $this->db->table('comments')->emptyTable();
        $this->db->table('password_reset')->emptyTable();
        $this->db->table('categories')->emptyTable();
        $this->db->table('users')->emptyTable();
        $this->db->table('permissions')->emptyTable();
        $this->db->table('roles')->emptyTable();
        
        // Reset auto-increment counters
        $this->db->query('ALTER TABLE roles AUTO_INCREMENT = 1');
        $this->db->query('ALTER TABLE permissions AUTO_INCREMENT = 1');
        $this->db->query('ALTER TABLE users AUTO_INCREMENT = 1');
        $this->db->query('ALTER TABLE categories AUTO_INCREMENT = 1');
        $this->db->query('ALTER TABLE blogs AUTO_INCREMENT = 1');

        // Seed Roles (original table structure - no timestamps)
        $roles = [
            ['id' => 1, 'role_name' => 'Super Admin'],
            ['id' => 2, 'role_name' => 'Admin'],
            ['id' => 3, 'role_name' => 'Editor'],
            ['id' => 4, 'role_name' => 'Author'],
            ['id' => 5, 'role_name' => 'User']
        ];
        $this->db->table('roles')->insertBatch($roles);

        // Seed Permissions (original table structure - no timestamps)
        $permissions = [
            ['id' => 1, 'permission_name' => 'manage_users'],
            ['id' => 2, 'permission_name' => 'manage_roles'],
            ['id' => 3, 'permission_name' => 'manage_permissions'],
            ['id' => 4, 'permission_name' => 'manage_categories'],
            ['id' => 5, 'permission_name' => 'manage_blogs'],
            ['id' => 6, 'permission_name' => 'create_blog'],
            ['id' => 7, 'permission_name' => 'edit_blog'],
            ['id' => 8, 'permission_name' => 'delete_blog'],
            ['id' => 9, 'permission_name' => 'publish_blog'],
            ['id' => 10, 'permission_name' => 'view_dashboard']
        ];
        $this->db->table('permissions')->insertBatch($permissions);

        // Seed Role Permissions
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
            
            // Admin - Most permissions except manage_permissions
            ['role_id' => 2, 'permission_id' => 1],
            ['role_id' => 2, 'permission_id' => 2],
            ['role_id' => 2, 'permission_id' => 4],
            ['role_id' => 2, 'permission_id' => 5],
            ['role_id' => 2, 'permission_id' => 6],
            ['role_id' => 2, 'permission_id' => 7],
            ['role_id' => 2, 'permission_id' => 8],
            ['role_id' => 2, 'permission_id' => 9],
            ['role_id' => 2, 'permission_id' => 10],
            
            // Editor - Blog and category management
            ['role_id' => 3, 'permission_id' => 4],
            ['role_id' => 3, 'permission_id' => 5],
            ['role_id' => 3, 'permission_id' => 6],
            ['role_id' => 3, 'permission_id' => 7],
            ['role_id' => 3, 'permission_id' => 8],
            ['role_id' => 3, 'permission_id' => 9],
            ['role_id' => 3, 'permission_id' => 10],
            
            // Author - Create and edit own blogs
            ['role_id' => 4, 'permission_id' => 6],
            ['role_id' => 4, 'permission_id' => 7],
            ['role_id' => 4, 'permission_id' => 10],
            
            // User - View dashboard only
            ['role_id' => 5, 'permission_id' => 10]
        ];
        $this->db->table('role_permissions')->insertBatch($rolePermissions);

        // Check if users table has timestamp columns
        $userFields = $this->db->getFieldNames('users');
        $hasTimestamps = in_array('created_at', $userFields);

        // Seed Users (check for timestamp columns)
        $users = [
            [
                'id' => 1,
                'username' => 'superadmin',
                'password' => password_hash('admin123', PASSWORD_DEFAULT)
            ],
            [
                'id' => 2,
                'username' => 'admin',
                'password' => password_hash('admin123', PASSWORD_DEFAULT)
            ],
            [
                'id' => 3,
                'username' => 'editor',
                'password' => password_hash('editor123', PASSWORD_DEFAULT)
            ],
            [
                'id' => 4,
                'username' => 'author1',
                'password' => password_hash('author123', PASSWORD_DEFAULT)
            ],
            [
                'id' => 5,
                'username' => 'author2',
                'password' => password_hash('author123', PASSWORD_DEFAULT)
            ],
            [
                'id' => 6,
                'username' => 'user1',
                'password' => password_hash('user123', PASSWORD_DEFAULT)
            ],
            [
                'id' => 7,
                'username' => 'inactive_user',
                'password' => password_hash('user123', PASSWORD_DEFAULT)
            ]
        ];

        // Add additional fields if they exist
        foreach ($users as &$user) {
            if (in_array('email', $userFields)) {
                $user['email'] = $user['username'] . '@example.com';
            }
            if (in_array('first_name', $userFields)) {
                $firstNames = ['Super', 'John', 'Jane', 'Mike', 'Sarah', 'Bob', 'Inactive'];
                $user['first_name'] = $firstNames[$user['id'] - 1];
            }
            if (in_array('last_name', $userFields)) {
                $lastNames = ['Admin', 'Admin', 'Editor', 'Author', 'Writer', 'User', 'User'];
                $user['last_name'] = $lastNames[$user['id'] - 1];
            }
            if (in_array('status', $userFields)) {
                $user['status'] = ($user['id'] == 7) ? 'inactive' : 'active';
            }
            if ($hasTimestamps) {
                $user['created_at'] = date('Y-m-d H:i:s');
                $user['updated_at'] = date('Y-m-d H:i:s');
            }
        }
        $this->db->table('users')->insertBatch($users);

        // Seed User Roles
        $userRoles = [
            ['user_id' => 1, 'role_id' => 1],
            ['user_id' => 2, 'role_id' => 2],
            ['user_id' => 3, 'role_id' => 3],
            ['user_id' => 4, 'role_id' => 4],
            ['user_id' => 5, 'role_id' => 4],
            ['user_id' => 6, 'role_id' => 5],
            ['user_id' => 7, 'role_id' => 5]
        ];
        $this->db->table('user_roles')->insertBatch($userRoles);

        // Seed Categories (if table exists)
        if ($this->db->tableExists('categories')) {
            $categories = [
                [
                    'id' => 1,
                    'name' => 'Technology',
                    'slug' => 'technology',
                    'description' => 'Latest technology trends and news',
                    'status' => 'active',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ],
                [
                    'id' => 2,
                    'name' => 'Programming',
                    'slug' => 'programming',
                    'description' => 'Programming tutorials and tips',
                    'status' => 'active',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ],
                [
                    'id' => 3,
                    'name' => 'Web Development',
                    'slug' => 'web-development',
                    'description' => 'Web development resources and guides',
                    'status' => 'active',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ],
                [
                    'id' => 4,
                    'name' => 'Mobile Apps',
                    'slug' => 'mobile-apps',
                    'description' => 'Mobile application development',
                    'status' => 'active',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ],
                [
                    'id' => 5,
                    'name' => 'AI & Machine Learning',
                    'slug' => 'ai-machine-learning',
                    'description' => 'Artificial Intelligence and ML topics',
                    'status' => 'active',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ]
            ];
            $this->db->table('categories')->insertBatch($categories);
        }

        // Seed Blogs (if table exists)
        if ($this->db->tableExists('blogs')) {
            $blogs = [
                [
                    'id' => 1,
                    'title' => 'Getting Started with CodeIgniter 4',
                    'slug' => 'getting-started-with-codeigniter-4',
                    'content' => 'CodeIgniter 4 is a powerful PHP framework that makes web development easier and faster. In this comprehensive guide, we will explore the key features and benefits of using CodeIgniter 4 for your next project.',
                    'excerpt' => 'Learn the basics of CodeIgniter 4 framework and how to build modern web applications.',
                    'category_id' => 3,
                    'author_id' => 4,
                    'status' => 'published',
                    'featured_image' => null,
                    'created_at' => date('Y-m-d H:i:s', strtotime('-5 days')),
                    'updated_at' => date('Y-m-d H:i:s', strtotime('-5 days'))
                ],
                [
                    'id' => 2,
                    'title' => 'Building RESTful APIs with PHP',
                    'slug' => 'building-restful-apis-with-php',
                    'content' => 'REST APIs are essential for modern web applications. This tutorial covers how to build secure and scalable RESTful APIs using PHP, including authentication, validation, and best practices.',
                    'excerpt' => 'Learn how to create professional RESTful APIs using PHP with proper authentication and validation.',
                    'category_id' => 2,
                    'author_id' => 5,
                    'status' => 'published',
                    'featured_image' => null,
                    'created_at' => date('Y-m-d H:i:s', strtotime('-3 days')),
                    'updated_at' => date('Y-m-d H:i:s', strtotime('-3 days'))
                ],
                [
                    'id' => 3,
                    'title' => 'Introduction to Machine Learning',
                    'slug' => 'introduction-to-machine-learning',
                    'content' => 'Machine Learning is transforming the way we solve complex problems. This article provides a comprehensive introduction to ML concepts, algorithms, and practical applications in various industries.',
                    'excerpt' => 'Discover the fundamentals of Machine Learning and its real-world applications.',
                    'category_id' => 5,
                    'author_id' => 4,
                    'status' => 'published',
                    'featured_image' => null,
                    'created_at' => date('Y-m-d H:i:s', strtotime('-2 days')),
                    'updated_at' => date('Y-m-d H:i:s', strtotime('-2 days'))
                ],
                [
                    'id' => 4,
                    'title' => 'Mobile App Development Trends 2024',
                    'slug' => 'mobile-app-development-trends-2024',
                    'content' => 'The mobile app development landscape is constantly evolving. Here are the top trends and technologies that will shape mobile development in 2024, including cross-platform frameworks and emerging technologies.',
                    'excerpt' => 'Explore the latest trends in mobile app development for 2024.',
                    'category_id' => 4,
                    'author_id' => 5,
                    'status' => 'draft',
                    'featured_image' => null,
                    'created_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
                    'updated_at' => date('Y-m-d H:i:s', strtotime('-1 day'))
                ],
                [
                    'id' => 5,
                    'title' => 'Advanced JavaScript Techniques',
                    'slug' => 'advanced-javascript-techniques',
                    'content' => 'Take your JavaScript skills to the next level with these advanced techniques and patterns. Learn about closures, prototypes, async/await, and modern ES6+ features that every developer should know.',
                    'excerpt' => 'Master advanced JavaScript concepts and modern programming patterns.',
                    'category_id' => 2,
                    'author_id' => 4,
                    'status' => 'draft',
                    'featured_image' => null,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ]
            ];
            $this->db->table('blogs')->insertBatch($blogs);
        }

        // Re-enable foreign key checks
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');

        echo "RBAC Seeder completed successfully!\n";
        echo "Created:\n";
        echo "- 5 Roles (Super Admin, Admin, Editor, Author, User)\n";
        echo "- 10 Permissions\n";
        echo "- 7 Users with different roles\n";
        if ($this->db->tableExists('categories')) {
            echo "- 5 Categories\n";
        }
        if ($this->db->tableExists('blogs')) {
            echo "- 5 Blogs (3 published, 2 drafts)\n";
        }
        echo "\nLogin credentials:\n";
        echo "Super Admin: superadmin / admin123\n";
        echo "Admin: admin / admin123\n";
        echo "Editor: editor / editor123\n";
        echo "Author: author1 / author123\n";
    }
}
