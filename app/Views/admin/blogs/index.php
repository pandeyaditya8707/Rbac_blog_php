<?= $this->include('admin/layout/header') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Blogs Management</h2>
    <div>
        <a href="/admin/blogs/create" class="btn btn-primary">
            Create New Blog
        </a>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-primary text-uppercase mb-1 fw-bold">Total Blogs</div>
                        <div class="h4 mb-0"><?= count($blogs) ?></div>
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
                        <div class="text-success text-uppercase mb-1 fw-bold">Published</div>
                        <div class="h4 mb-0">
                            <?= count(array_filter($blogs, function($blog) { return $blog['status'] == 'published'; })) ?>
                        </div>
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
                        <div class="text-warning text-uppercase mb-1 fw-bold">Drafts</div>
                        <div class="h4 mb-0">
                            <?= count(array_filter($blogs, function($blog) { return $blog['status'] == 'draft'; })) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-secondary">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-secondary text-uppercase mb-1 fw-bold">Archived</div>
                        <div class="h4 mb-0">
                            <?= count(array_filter($blogs, function($blog) { return $blog['status'] == 'archived'; })) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Blogs Table -->
<div class="card">
    <div class="card-header">
        <h6 class="mb-0 fw-bold">All Blogs</h6>
    </div>
    <div class="card-body">
        <?php if (!empty($blogs)): ?>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Author</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Image</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($blogs as $blog): ?>
                            <tr>
                                <td><?= $blog['id'] ?></td>
                                <td>
                                    <div>
                                        <strong><?= esc($blog['title']) ?></strong>
                                        <?php if (!empty($blog['excerpt'])): ?>
                                            <br><small class="text-muted"><?= esc(substr($blog['excerpt'], 0, 100)) ?>...</small>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <?php if (!empty($blog['category_name'])): ?>
                                        <span class="badge bg-info"><?= esc($blog['category_name']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">No Category</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($blog['author_name'])): ?>
                                        <?= esc($blog['author_name']) ?>
                                    <?php else: ?>
                                        <span class="text-muted">Unknown</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $statusClass = 'secondary';
                                    if ($blog['status'] == 'published') $statusClass = 'success';
                                    elseif ($blog['status'] == 'draft') $statusClass = 'warning';
                                    elseif ($blog['status'] == 'archived') $statusClass = 'secondary';
                                    ?>
                                    <span class="badge bg-<?= $statusClass ?>"><?= ucfirst($blog['status']) ?></span>
                                </td>
                                <td>
                                    <?= date('M d, Y', strtotime($blog['created_at'])) ?>
                                    <br><small class="text-muted"><?= date('H:i', strtotime($blog['created_at'])) ?></small>
                                </td>
                                <td>
                                    <?php if (!empty($blog['featured_image'])): ?>
                                        <img src="<?= base_url('admin/blogs/image/' . esc($blog['featured_image'])) ?>" 
                                             alt="Featured image" 
                                             class="img-thumbnail" 
                                             style="width: 50px; height: 50px; object-fit: cover;">
                                    <?php else: ?>
                                        <span class="text-muted">No image</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="/admin/blogs/view/<?= $blog['id'] ?>" 
                                           class="btn btn-sm btn-outline-info" 
                                           title="View Blog">
                                            View
                                        </a>
                                        <a href="/admin/blogs/edit/<?= $blog['id'] ?>" 
                                           class="btn btn-sm btn-outline-primary" 
                                           title="Edit Blog">
                                            Edit
                                        </a>
                                        <a href="/admin/blogs/delete/<?= $blog['id'] ?>" 
                                           class="btn btn-sm btn-outline-danger" 
                                           title="Delete Blog"
                                           onclick="return confirm('Are you sure you want to delete this blog?')">
                                            Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-4">
                <h5 class="text-muted">No Blogs Found</h5>
                <p class="text-muted">Create your first blog post to get started.</p>
                <a href="/admin/blogs/create" class="btn btn-primary">
                    Create First Blog
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->include('admin/layout/footer') ?>
