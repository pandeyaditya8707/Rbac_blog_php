<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAdditionalTables extends Migration
{
    public function up()
    {
        // Categories table - skip if exists (already created with unsigned id)
        if (!$this->db->tableExists('categories')) {
            $this->forge->addField([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'auto_increment' => true,
                ],
                'name' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                ],
                'slug' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                    'unique' => true,
                ],
                'description' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'status' => [
                    'type' => 'ENUM',
                    'constraint' => ['active', 'inactive'],
                    'default' => 'active',
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('categories');
        }

        // Blogs table - skip if exists
        if (!$this->db->tableExists('blogs')) {
            $this->forge->addField([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'auto_increment' => true,
                ],
                'title' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                ],
                'slug' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'unique' => true,
                ],
                'content' => [
                    'type' => 'LONGTEXT',
                ],
                'excerpt' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'featured_image' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'category_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
                ],
                'author_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
                ],
                'status' => [
                    'type' => 'ENUM',
                    'constraint' => ['draft', 'published', 'archived'],
                    'default' => 'draft',
                ],
                'published_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('blogs');
        }

        // Comments table - skip if exists
        if (!$this->db->tableExists('comments')) {
            $this->forge->addField([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'auto_increment' => true,
                ],
                'blog_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                ],
                'user_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
                ],
                'author_name' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                    'null' => true,
                ],
                'author_email' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                    'null' => true,
                ],
                'content' => [
                    'type' => 'TEXT',
                ],
                'status' => [
                    'type' => 'ENUM',
                    'constraint' => ['pending', 'approved', 'rejected'],
                    'default' => 'pending',
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('comments');

        if (!$this->db->tableExists('password_reset')) {
            $this->forge->addField([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'auto_increment' => true,
                ],
                'email' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                ],
                'token' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'expires_at' => [
                    'type' => 'DATETIME',
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('token');
            $this->forge->createTable('password_reset');
        }

        
        
        echo "Migration completed - skipping foreign keys due to existing table structure\n";
    }

    public function down()
  
        if ($this->db->tableExists('comments')) {
            $this->db->query('ALTER TABLE comments DROP FOREIGN KEY comments_blog_id_foreign');
            $this->db->query('ALTER TABLE comments DROP FOREIGN KEY comments_user_id_foreign');
        }
        if ($this->db->tableExists('blogs')) {
            $this->db->query('ALTER TABLE blogs DROP FOREIGN KEY blogs_category_id_foreign');
            $this->db->query('ALTER TABLE blogs DROP FOREIGN KEY blogs_author_id_foreign');
        }
        
        // Drop tables
        $this->forge->dropTable('comments', true);
        $this->forge->dropTable('blogs', true);
        $this->forge->dropTable('categories', true);
        $this->forge->dropTable('password_reset', true);
        
        // Remove added columns from users table
        if ($this->db->fieldExists('email', 'users')) {
            $this->forge->dropColumn('users', ['email', 'first_name', 'last_name', 'status', 'created_at', 'updated_at']);
        }
    }
}
