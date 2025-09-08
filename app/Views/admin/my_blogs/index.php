<?= $this->include('admin/layout/header') ?>

<!-- Page Header -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-blog me-2"></i><?= esc($title) ?>
    </h1>
    <?php if (\App\Filters\AdminAuth::hasPermission('create_blog')): ?>
    <a href="<?= base_url('admin/my-blogs/create') ?>" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i>Create New Blog
    </a>
    <?php endif; ?>
</div>

<!-- Flash Messages -->
<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Statistics Cards -->
<div class="row mb-4">
    <?php 
    $totalBlogs = count($blogs);
    $publishedBlogs = count(array_filter($blogs, fn($blog) => $blog['status'] === 'published'));
    $draftBlogs = count(array_filter($blogs, fn($blog) => $blog['status'] === 'draft'));
    ?>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Blogs</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $totalBlogs ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-blog fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Published</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $publishedBlogs ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Drafts</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $draftBlogs ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-edit fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Blogs Table -->
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">My Blog Posts</h6>
    </div>
    <div class="card-body">
        <?php if (empty($blogs)): ?>
            <div class="text-center py-5">
                <i class="fas fa-blog fa-3x text-gray-300 mb-3"></i>
                <h5 class="text-gray-600">No blogs found</h5>
                <p class="text-gray-500">You haven't created any blog posts yet.</p>
                <?php if (\App\Filters\AdminAuth::hasPermission('create_blog')): ?>
                <a href="<?= base_url('admin/my-blogs/create') ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>Create Your First Blog
                </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Published At</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($blogs as $blog): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <?php if ($blog['featured_image']): ?>
                                        <img src="<?= base_url('admin/blogs/image/' . $blog['featured_image']) ?>" 
                                             alt="<?= esc($blog['title']) ?>" 
                                             class="rounded me-2" 
                                             style="width: 40px; height: 40px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center" 
                                             style="width: 40px; height: 40px;">
                                            <i class="fas fa-image text-gray-400"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <div class="font-weight-bold"><?= esc($blog['title']) ?></div>
                                        <?php if ($blog['excerpt']): ?>
                                            <small class="text-muted"><?= esc(substr($blog['excerpt'], 0, 50)) ?>...</small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info"><?= esc($blog['category_name'] ?? 'Uncategorized') ?></span>
                            </td>
                            <td>
                                <?php
                                $statusClass = match($blog['status']) {
                                    'published' => 'success',
                                    'draft' => 'warning',
                                    'archived' => 'secondary',
                                    default => 'secondary'
                                };
                                ?>
                                <span class="badge bg-<?= $statusClass ?>"><?= ucfirst($blog['status']) ?></span>
                            </td>
                            <td>
                                <?= $blog['published_at'] ? date('M d, Y', strtotime($blog['published_at'])) : '-' ?>
                            </td>
                            <td><?= date('M d, Y', strtotime($blog['created_at'])) ?></td>
                            <td>
                                <div class="btn-group" role="group">
                                    <?php if (\App\Filters\AdminAuth::hasPermission('edit_blog')): ?>
                                    <a href="<?= base_url('admin/my-blogs/edit/' . $blog['id']) ?>" 
                                       class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <?php endif; ?>
                                    
                                    <?php if (\App\Filters\AdminAuth::hasPermission('delete_blog')): ?>
                                    <a href="<?= base_url('admin/my-blogs/delete/' . $blog['id']) ?>" 
                                       class="btn btn-sm btn-outline-danger" 
                                       title="Delete"
                                       onclick="return confirm('Are you sure you want to delete this blog?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->include('admin/layout/footer') ?>
