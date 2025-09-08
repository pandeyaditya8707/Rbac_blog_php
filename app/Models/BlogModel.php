<?php

namespace App\Models;

use CodeIgniter\Model;

class BlogModel extends Model
{
    protected $table = 'blogs';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'title', 'slug', 'content', 'excerpt', 'featured_image',
        'category_id', 'author_id', 'status', 'published_at',
        'created_at', 'updated_at'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation - Disabled to let controllers handle validation
    protected $validationRules = [];
    protected $validationMessages = [];
    protected $skipValidation = true;
    protected $cleanValidationRules = true;

    // Callbacks - Disabled to let controllers handle slug generation
    protected $allowCallbacks = false;
    protected $beforeInsert = [];
    protected $beforeUpdate = [];

    public function getBlogWithDetails($id = null)
    {
        $builder = $this->select('blogs.*, categories.name as category_name, users.username as author_name')
                        ->join('categories', 'categories.id = blogs.category_id', 'left')
                        ->join('users', 'users.id = blogs.author_id', 'left');
        
        if ($id) {
            return $builder->find($id);
        }
        
        return $builder->orderBy('blogs.created_at', 'DESC')->findAll();
    }

    public function getPublishedBlogs($limit = null)
    {
        $builder = $this->select('blogs.*, categories.name as category_name, users.username as author_name')
                        ->join('categories', 'categories.id = blogs.category_id', 'left')
                        ->join('users', 'users.id = blogs.author_id', 'left')
                        ->where('blogs.status', 'published')
                        ->where('blogs.published_at <=', date('Y-m-d H:i:s'))
                        ->orderBy('blogs.published_at', 'DESC');
        
        if ($limit) {
            $builder->limit($limit);
        }
        
        return $builder->findAll();
    }

    public function getBlogsByCategory($categoryId, $limit = null)
    {
        $builder = $this->select('blogs.*, categories.name as category_name, users.username as author_name')
                        ->join('categories', 'categories.id = blogs.category_id', 'left')
                        ->join('users', 'users.id = blogs.author_id', 'left')
                        ->where('blogs.category_id', $categoryId)
                        ->where('blogs.status', 'published')
                        ->orderBy('blogs.published_at', 'DESC');
        
        if ($limit) {
            $builder->limit($limit);
        }
        
        return $builder->findAll();
    }

    public function getBlogsByAuthor($authorId, $limit = null)
    {
        $builder = $this->select('blogs.*, categories.name as category_name, users.username as author_name')
                        ->join('categories', 'categories.id = blogs.category_id', 'left')
                        ->join('users', 'users.id = blogs.author_id', 'left')
                        ->where('blogs.author_id', $authorId)
                        ->orderBy('blogs.created_at', 'DESC');
        
        if ($limit) {
            $builder->limit($limit);
        }
        
        return $builder->findAll();
    }

    public function searchBlogs($keyword)
    {
        return $this->select('blogs.*, categories.name as category_name, users.username as author_name')
                    ->join('categories', 'categories.id = blogs.category_id', 'left')
                    ->join('users', 'users.id = blogs.author_id', 'left')
                    ->groupStart()
                        ->like('blogs.title', $keyword)
                        ->orLike('blogs.content', $keyword)
                        ->orLike('blogs.excerpt', $keyword)
                    ->groupEnd()
                    ->where('blogs.status', 'published')
                    ->orderBy('blogs.published_at', 'DESC')
                    ->findAll();
    }

    public function getBlogsWithDetails()
    {
        return $this->select('blogs.*, categories.name as category_name, users.username as author_name')
                    ->join('categories', 'categories.id = blogs.category_id', 'left')
                    ->join('users', 'users.id = blogs.author_id', 'left')
                    ->orderBy('blogs.created_at', 'DESC')
                    ->findAll();
    }
}
