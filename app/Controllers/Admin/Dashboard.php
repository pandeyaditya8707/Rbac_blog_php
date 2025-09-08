<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BlogModel;
use App\Models\CategoryModel;

class Dashboard extends BaseController
{
    protected $blogModel;
    protected $categoryModel;
    protected $session;

    public function __construct()
    {
        $this->blogModel = new BlogModel();
        $this->categoryModel = new CategoryModel();
        $this->session = \Config\Services::session();
    }

    public function index()
    {
        // Get dashboard statistics
        $data = [
            'title' => 'Rbac Blog Dashboard',
            'admin_name' => $this->session->get('admin_username'),
            'stats' => [
                'total_blogs' => $this->blogModel->countAll(),
                'total_categories' => $this->categoryModel->countAll(),
                'published_blogs' => $this->blogModel->where('status', 'published')->countAllResults(),
                'draft_blogs' => $this->blogModel->where('status', 'draft')->countAllResults(),
            ],
            'blogs' => $this->blogModel->getBlogWithDetails(null)
        ];

        return view('admin/dashboard/index', $data);
    }

    public function viewBlog($id)
    {
        $blog = $this->blogModel->getBlogWithDetails($id);
        
        if (!$blog) {
            $this->session->setFlashdata('error', 'Blog not found.');
            return redirect()->to('/admin/dashboard');
        }

        $data = [
            'title' => 'View Blog - ' . $blog['title'],
            'blog' => $blog
        ];

        return view('admin/dashboard/view_blog', $data);
    }
}
