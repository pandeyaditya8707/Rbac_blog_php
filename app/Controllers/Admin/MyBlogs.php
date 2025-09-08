<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BlogModel;
use App\Models\CategoryModel;

class MyBlogs extends BaseController
{
    protected $blogModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->blogModel = new BlogModel();
        $this->categoryModel = new CategoryModel();
        helper(['form', 'url']); 
    }

 
    public function index()
    {
        // Check permission - must have create_blog or edit_blog permission
        if (!\App\Filters\AdminAuth::hasAnyPermission(['create_blog', 'edit_blog'])) {
            session()->setFlashdata('error', 'You do not have permission to manage blogs.');
            return redirect()->to('/admin/dashboard');
        }

        $userId = session()->get('admin_id'); // Fixed: use admin_id instead of user_id
        $data = [
            'title' => 'My Blogs',
            'blogs' => $this->blogModel->getBlogsByAuthor($userId)
        ];

        return view('admin/my_blogs/index', $data);
    }

    public function create()
    {
        // Check permission
        if (!\App\Filters\AdminAuth::hasPermission('create_blog')) {
            session()->setFlashdata('error', 'You do not have permission to create blogs.');
            return redirect()->to('/admin/dashboard');
        }

        $data = [
            'title' => 'Create New Blog',
            'categories' => $this->categoryModel->where('status', 'active')->findAll()
        ];

        return view('admin/my_blogs/create', $data);
    }

    public function store()
    {
        // Check permission
        if (!\App\Filters\AdminAuth::hasPermission('create_blog')) {
            session()->setFlashdata('error', 'You do not have permission to create blogs.');
            return redirect()->to('/admin/dashboard');
        }

        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'content' => 'required|min_length[10]',
            'category_id' => 'required|integer',
            'excerpt' => 'permit_empty|max_length[500]',
            'status' => 'permit_empty|in_list[draft,published]',
            'featured_image' => 'permit_empty|uploaded[featured_image]|max_size[featured_image,2048]|is_image[featured_image]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        // Generate unique slug
        $title = $this->request->getPost('title');
        $slug = $this->generateUniqueSlug($title);

        $data = [
            'title' => $title,
            'slug' => $slug,
            'content' => $this->request->getPost('content'),
            'excerpt' => $this->request->getPost('excerpt'),
            'category_id' => $this->request->getPost('category_id'),
            'author_id' => session()->get('admin_id'), // Always set to current user
            'status' => $this->request->getPost('status') ?: 'draft'
        ];

        // Handle image upload
        $image = $this->request->getFile('featured_image');
    
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $newName = $image->getRandomName();
            $image->move(WRITEPATH . 'uploads/blogs', $newName);
            $data['featured_image'] = $newName;
        }

        // Set published_at if status is published
        if ($data['status'] === 'published') {
            $data['published_at'] = date('Y-m-d H:i:s');
        }

        if ($this->blogModel->save($data)) {
            session()->setFlashdata('success', 'Blog created successfully.');
        } else {
            session()->setFlashdata('error', 'Failed to create blog.');
        }

        return redirect()->to('/admin/my-blogs');
    }

    public function edit($id)
    {
        // Check permission
        if (!\App\Filters\AdminAuth::hasPermission('edit_blog')) {
            session()->setFlashdata('error', 'You do not have permission to edit blogs.');
            return redirect()->to('/admin/dashboard');
        }

        $blog = $this->blogModel->find($id);
        if (!$blog) {
            session()->setFlashdata('error', 'Blog not found.');
            return redirect()->to('/admin/my-blogs');
        }

        // Check ownership - user can only edit their own blogs
        if ($blog['author_id'] !== session()->get('admin_id')) {
            session()->setFlashdata('error', 'You can only edit your own blogs.');
            return redirect()->to('/admin/my-blogs');
        }

        $data = [
            'title' => 'Edit Blog',
            'blog' => $blog,
            'categories' => $this->categoryModel->where('status', 'active')->findAll()
        ];

        return view('admin/my_blogs/edit', $data);
    }

    public function update($id)
    {
        // Check permission
        if (!\App\Filters\AdminAuth::hasPermission('edit_blog')) {
            session()->setFlashdata('error', 'You do not have permission to edit blogs.');
            return redirect()->to('/admin/dashboard');
        }

        $blog = $this->blogModel->find($id);
        if (!$blog) {
            session()->setFlashdata('error', 'Blog not found.');
            return redirect()->to('/admin/my-blogs');
        }

        // Check ownership
        if ($blog['author_id'] !== session()->get('admin_id')) {
            session()->setFlashdata('error', 'You can only edit your own blogs.');
            return redirect()->to('/admin/my-blogs');
        }

        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'content' => 'required|min_length[10]',
            'category_id' => 'required|integer',
            'excerpt' => 'permit_empty|max_length[500]',
            'status' => 'permit_empty|in_list[draft,published]',
            'featured_image' => 'permit_empty|uploaded[featured_image]|max_size[featured_image,2048]|is_image[featured_image]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        // Generate unique slug if title changed
        $title = $this->request->getPost('title');
        $slug = ($title !== $blog['title']) ? $this->generateUniqueSlug($title, $id) : $blog['slug'];

        $data = [
            'title' => $title,
            'slug' => $slug,
            'content' => $this->request->getPost('content'),
            'excerpt' => $this->request->getPost('excerpt'),
            'category_id' => $this->request->getPost('category_id'),
            'status' => $this->request->getPost('status') ?: 'draft'
        ];

        // Handle image upload
        $image = $this->request->getFile('featured_image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
     
            if ($blog['featured_image'] && file_exists(WRITEPATH . 'uploads/blogs/' . $blog['featured_image'])) {
                unlink(WRITEPATH . 'uploads/blogs/' . $blog['featured_image']);
            }
            
            $newName = $image->getRandomName();
            $image->move(WRITEPATH . 'uploads/blogs', $newName);
            $data['featured_image'] = $newName;
        }

        // Set published_at if status changed to published
        if ($data['status'] === 'published' && $blog['status'] !== 'published') {
            $data['published_at'] = date('Y-m-d H:i:s');
        }

        if ($this->blogModel->update($id, $data)) {
            session()->setFlashdata('success', 'Blog updated successfully.');
        } else {
            session()->setFlashdata('error', 'Failed to update blog.');
        }

        return redirect()->to('/admin/my-blogs');
    }

    public function delete($id)
    {
        // Check permission
        if (!\App\Filters\AdminAuth::hasPermission('delete_blog')) {
            session()->setFlashdata('error', 'You do not have permission to delete blogs.');
            return redirect()->to('/admin/dashboard');
        }

        $blog = $this->blogModel->find($id);
        if (!$blog) {
            session()->setFlashdata('error', 'Blog not found.');
            return redirect()->to('/admin/my-blogs');
        }

        // Check ownership
        if ($blog['author_id'] !== session()->get('admin_id')) {
            session()->setFlashdata('error', 'You can only delete your own blogs.');
            return redirect()->to('/admin/my-blogs');
        }

        // Delete associated image
        if ($blog['featured_image'] && file_exists(WRITEPATH . 'uploads/blogs/' . $blog['featured_image'])) {
            unlink(WRITEPATH . 'uploads/blogs/' . $blog['featured_image']);
        }

        if ($this->blogModel->delete($id)) {
            session()->setFlashdata('success', 'Blog deleted successfully.');
        } else {
            session()->setFlashdata('error', 'Failed to delete blog.');
        }

        return redirect()->to('/admin/my-blogs');
    }

    private function generateUniqueSlug($title, $excludeId = null)
    {
        $slug = url_title($title, '-', true);
        $originalSlug = $slug;
        $counter = 1;

        while (true) {
            $builder = $this->blogModel->where('slug', $slug);
            if ($excludeId) {
                $builder->where('id !=', $excludeId);
            }
            
            if ($builder->countAllResults() === 0) {
                break;
            }
            
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
