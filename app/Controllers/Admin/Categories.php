<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

class Categories extends BaseController
{
    protected $categoryModel;
    protected $session;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
        $this->session = \Config\Services::session();
    }

    public function index()
    {
        $data = [
            'title' => 'Categories Management',
            'categories' => $this->categoryModel->getCategoryWithBlogCount()
        ];

        return view('admin/categories/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Create Category'
        ];

        return view('admin/categories/create', $data);
    }

    public function store()
    {
        $rules = [
            'name' => 'required|min_length[2]|max_length[100]',
            'description' => 'permit_empty|max_length[500]',
            'status' => 'permit_empty|in_list[active,inactive]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'status' => $this->request->getPost('status') ?: 'active'
        ];

        if ($this->categoryModel->save($data)) {
            $this->session->setFlashdata('success', 'Category created successfully.');
        } else {
            $this->session->setFlashdata('error', 'Failed to create category.');
        }

        return redirect()->to('/admin/categories');
    }

    public function edit($id)
    {
        $category = $this->categoryModel->getCategoryWithBlogCount($id);
        if (!$category) {
            $this->session->setFlashdata('error', 'Category not found.');
            return redirect()->to('/admin/categories');
        }

        $data = [
            'title' => 'Edit Category',
            'category' => $category
        ];

        return view('admin/categories/edit', $data);
    }

    public function update($id)
    {
        $category = $this->categoryModel->find($id);
        if (!$category) {
            $this->session->setFlashdata('error', 'Category not found.');
            return redirect()->to('/admin/categories');
        }

        $rules = [
            'name' => 'required|min_length[2]|max_length[100]',
            'description' => 'permit_empty|max_length[500]',
            'status' => 'permit_empty|in_list[active,inactive]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'status' => $this->request->getPost('status') ?: 'active'
        ];

        if ($this->categoryModel->update($id, $data)) {
            $this->session->setFlashdata('success', 'Category updated successfully.');
        } else {
            $this->session->setFlashdata('error', 'Failed to update category.');
        }

        return redirect()->to('/admin/categories');
    }

    public function delete($id)
    {
        $category = $this->categoryModel->find($id);
        if (!$category) {
            $this->session->setFlashdata('error', 'Category not found.');
            return redirect()->to('/admin/categories');
        }

        if ($this->categoryModel->delete($id)) {
            $this->session->setFlashdata('success', 'Category deleted successfully.');
        } else {
            $this->session->setFlashdata('error', 'Failed to delete category.');
        }

        return redirect()->to('/admin/categories');
    }
}
