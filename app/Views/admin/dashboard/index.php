<?= $this->include('admin/layout/header') ?>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-uppercase mb-1 fw-bold">Total Blogs</div>
                        <div class="h4 mb-0"><?= $stats['total_blogs'] ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-uppercase mb-1 fw-bold">Categories</div>
                        <div class="h4 mb-0"><?= $stats['total_categories'] ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-success text-uppercase mb-1 fw-bold">Published Blogs</div>
                        <div class="h5 mb-0"><?= $stats['published_blogs'] ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-warning text-uppercase mb-1 fw-bold">Draft Blogs</div>
                        <div class="h5 mb-0"><?= $stats['draft_blogs'] ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- All Blogs -->
<div class="row">
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">All Blogs</h6>
                <?php if (\App\Filters\AdminAuth::hasAnyPermission(['manage_blogs', 'create_blog', 'edit_blog'])): ?>
                    <div>
                        <?php if (\App\Filters\AdminAuth::hasPermission('create_blog')): ?>
                            <a href="<?= \App\Filters\AdminAuth::hasPermission('manage_blogs') ? '/admin/blogs/create' : '/admin/my-blogs/create' ?>" class="btn btn-sm btn-success me-2">Create Blog</a>
                        <?php endif; ?>
                        <a href="<?= \App\Filters\AdminAuth::hasPermission('manage_blogs') ? '/admin/blogs' : '/admin/my-blogs' ?>" class="btn btn-sm btn-primary">Manage Blogs</a>
                    </div>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <?php if (!empty($blogs)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Author</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($blogs as $blog): ?>
                                    <tr>
                                        <td>
                                            <h6 class="mb-1"><?= esc($blog['title']) ?></h6>
                                            <?php if (!empty($blog['excerpt'])): ?>
                                                <small class="text-muted"><?= esc(substr($blog['excerpt'], 0, 100)) ?>...</small>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= esc($blog['author_name'] ?? 'Unknown') ?></td>
                                        <td><?= esc($blog['category_name'] ?? 'Uncategorized') ?></td>
                                        <td>
                                            <span class="badge bg-<?= $blog['status'] == 'published' ? 'success' : ($blog['status'] == 'draft' ? 'warning' : 'secondary') ?>">
                                                <?= ucfirst($blog['status']) ?>
                                            </span>
                                        </td>
                                        <td><?= date('M d, Y', strtotime($blog['created_at'])) ?></td>
                                        <td>
                                            <!-- View button - available to all dashboard users -->
                                            <a href="<?= base_url('admin/dashboard/view-blog/' . $blog['id']) ?>" class="btn btn-sm btn-outline-info me-1">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                            
                                            <?php 
                                            $canEdit = false;
                                            if (\App\Filters\AdminAuth::hasPermission('manage_blogs')) {
                                                $canEdit = true;
                                            } elseif (\App\Filters\AdminAuth::hasPermission('edit_blog') && $blog['author_id'] == session('admin_id')) {
                                                $canEdit = true;
                                            }
                                            ?>
                                            <?php if ($canEdit): ?>
                                                <a href="<?= \App\Filters\AdminAuth::hasPermission('manage_blogs') ? '/admin/blogs/edit/' . $blog['id'] : '/admin/my-blogs/edit/' . $blog['id'] ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <p class="text-muted mb-3">No blogs found</p>
                        <?php if (\App\Filters\AdminAuth::hasPermission('create_blog')): ?>
                            <a href="<?= \App\Filters\AdminAuth::hasPermission('manage_blogs') ? '/admin/blogs/create' : '/admin/my-blogs/create' ?>" class="btn btn-primary">Create Your First Blog</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->include('admin/layout/footer') ?>
