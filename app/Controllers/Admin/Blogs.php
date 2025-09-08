<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BlogModel;
use App\Models\CategoryModel;
use App\Models\UserModel;

class Blogs extends BaseController
{
    protected $blogModel;
    protected $categoryModel;
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->blogModel = new BlogModel();
        $this->categoryModel = new CategoryModel();
        $this->userModel = new UserModel();
        $this->session = \Config\Services::session();
    }

    public function index()
    {
        $data = [
            'title' => 'Blogs Management',
            'blogs' => $this->blogModel->getBlogsWithDetails()
        ];

        return view('admin/blogs/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Create Blog',
            'categories' => $this->categoryModel->where('status', 'active')->findAll(),
            'users' => $this->userModel->findAll()
        ];

        return view('admin/blogs/create', $data);
    }

    public function store()
    {
        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'content' => 'required|min_length[10]',
            'excerpt' => 'permit_empty|max_length[500]',
            'category_id' => 'required|integer',
            'author_id' => 'required|integer',
            'status' => 'required|in_list[draft,published,archived]'
        ];

    
        $imageFile = $this->request->getFile('featured_image');
        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            $rules['featured_image'] = 'uploaded[featured_image]|is_image[featured_image]|max_size[featured_image,2048]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }
        $title = $this->request->getPost('title');
        $slug = $this->generateUniqueSlug($title);

        $data = [
            'title' => $title,
            'slug' => $slug,
            'content' => $this->request->getPost('content'),
            'excerpt' => $this->request->getPost('excerpt'),
            'category_id' => (int)$this->request->getPost('category_id'),
            'author_id' => (int)$this->request->getPost('author_id'),
            'status' => $this->request->getPost('status'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

  
        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
           
            $uploadPath = WRITEPATH . 'uploads/blogs/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

       
            $newName = $imageFile->getRandomName();
            

            if ($imageFile->move($uploadPath, $newName)) {
        
                $data['featured_image'] = $newName;
            }
        }

        
        if ($data['status'] === 'published') {
            $data['published_at'] = date('Y-m-d H:i:s');
        }

        try {
            $result = $this->blogModel->save($data);
            if ($result) {
                $this->session->setFlashdata('success', 'Blog created successfully.');
            } else {
                $errors = $this->blogModel->errors();
                $this->session->setFlashdata('error', 'Failed to create blog. Errors: ' . implode(', ', $errors));
            }
        } catch (\Exception $e) {
            $this->session->setFlashdata('error', 'Database error: ' . $e->getMessage());
        }

        return redirect()->to('/admin/blogs');
    }

    public function edit($id)
    {
        $blog = $this->blogModel->find($id);
        if (!$blog) {
            $this->session->setFlashdata('error', 'Blog not found.');
            return redirect()->to('/admin/blogs');
        }

        $data = [
            'title' => 'Edit Blog',
            'blog' => $blog,
            'categories' => $this->categoryModel->where('status', 'active')->findAll(),
            'users' => $this->userModel->findAll()
        ];

        return view('admin/blogs/edit', $data);
    }

    public function update($id)
    {
        $blog = $this->blogModel->find($id);
        if (!$blog) {
            $this->session->setFlashdata('error', 'Blog not found.');
            return redirect()->to('/admin/blogs');
        }

        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'content' => 'required|min_length[10]',
            'excerpt' => 'permit_empty|max_length[500]',
            'category_id' => 'required|integer',
            'author_id' => 'required|integer',
            'status' => 'required|in_list[draft,published,archived]'
        ];

        // Only validate image if uploaded
        $imageFile = $this->request->getFile('featured_image');
        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            $rules['featured_image'] = 'uploaded[featured_image]|is_image[featured_image]|max_size[featured_image,2048]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        // Generate unique slug from title
        $title = $this->request->getPost('title');
        $slug = $this->generateUniqueSlug($title, $id);

        $data = [
            'title' => $title,
            'slug' => $slug,
            'content' => $this->request->getPost('content'),
            'excerpt' => $this->request->getPost('excerpt'),
            'category_id' => (int)$this->request->getPost('category_id'),
            'author_id' => (int)$this->request->getPost('author_id'),
            'status' => $this->request->getPost('status'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        // Handle image upload
        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
           
            $uploadPath = WRITEPATH . 'uploads/blogs/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }


            $newName = $imageFile->getRandomName();
            
         
            if ($imageFile->move($uploadPath, $newName)) {
                
                $data['featured_image'] = $newName;
            
                if (!empty($blog['featured_image'])) {
                    
                    $oldImageFile = '';
                    if (strpos($blog['featured_image'], 'http') === 0) {
                      
                        $oldImageFile = basename($blog['featured_image']);
                    } else {
                  
                        $oldImageFile = $blog['featured_image'];
                    }
                    
                    $oldImagePath = WRITEPATH . 'uploads/blogs/' . $oldImageFile;
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }
            }
        }

        if ($data['status'] === 'published' && $blog['status'] !== 'published') {
            $data['published_at'] = date('Y-m-d H:i:s');
        }

        try {
            $result = $this->blogModel->update($id, $data);
            if ($result) {
                $this->session->setFlashdata('success', 'Blog updated successfully.');
            } else {
                $errors = $this->blogModel->errors();
                $this->session->setFlashdata('error', 'Failed to update blog. Errors: ' . implode(', ', $errors));
            }
        } catch (\Exception $e) {
            $this->session->setFlashdata('error', 'Database error: ' . $e->getMessage());
        }

        return redirect()->to('/admin/blogs');
    }

    public function delete($id)
    {
        $blog = $this->blogModel->find($id);
        if (!$blog) {
            $this->session->setFlashdata('error', 'Blog not found.');
            return redirect()->to('/admin/blogs');
        }

        if ($this->blogModel->delete($id)) {
            $this->session->setFlashdata('success', 'Blog deleted successfully.');
        } else {
            $this->session->setFlashdata('error', 'Failed to delete blog.');
        }

        return redirect()->to('/admin/blogs');
    }

    public function view($id)
    {
        $blog = $this->blogModel->getBlogWithDetails($id);
        if (!$blog) {
            $this->session->setFlashdata('error', 'Blog not found.');
            return redirect()->to('/admin/blogs');
        }

        $data = [
            'title' => 'View Blog',
            'blog' => $blog
        ];

        return view('admin/blogs/view', $data);
    }

    
    public function image($filename)
    {
        $imagePath = WRITEPATH . 'uploads/blogs/' . $filename;
        
        if (!file_exists($imagePath)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Image not found');
        }

      
        $fileInfo = pathinfo($imagePath);
        $extension = strtolower($fileInfo['extension']);
        
       
        $mimeTypes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp'
        ];
        
        $contentType = $mimeTypes[$extension] ?? 'application/octet-stream';
        
        // Set headers
        header('Content-Type: ' . $contentType);
        header('Content-Length: ' . filesize($imagePath));
        header('Cache-Control: public, max-age=31536000'); // Cache for 1 year
        
        // Output the file
        readfile($imagePath);
        exit;
    }

    private function generateUniqueSlug($title, $id = null)
    {
        $slug = url_title($title, '-', true);
        $existingSlug = $this->blogModel->where('slug', $slug)->first();
        
        if ($existingSlug && ($id === null || $existingSlug['id'] !== $id)) {
            $slug .= '-' . time();
        }
        
        return $slug;
    }
}
