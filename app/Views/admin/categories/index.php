<?= $this->include('admin/layout/header') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-tags me-2"></i>Categories Management</h2>
    <a href="/admin/categories/create" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i>Add New Category
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Blogs Count</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($categories)): ?>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td><?= $category['id'] ?></td>
                                <td>
                                    <strong><?= esc($category['name']) ?></strong>
                                </td>
                                <td>
                                    <?php if (!empty($category['description'])): ?>
                                        <?= esc(substr($category['description'], 0, 100)) ?>
                                        <?= strlen($category['description']) > 100 ? '...' : '' ?>
                                    <?php else: ?>
                                        <span class="text-muted">No description</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?= ($category['status'] ?? 'active') == 'active' ? 'success' : 'warning' ?>">
                                        <?= ucfirst($category['status'] ?? 'active') ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-info">
                                        <?= $category['blog_count'] ?? 0 ?> blogs
                                    </span>
                                </td>
                                <td>
                                    <?php if (isset($category['created_at'])): ?>
                                        <?= date('M d, Y', strtotime($category['created_at'])) ?>
                                    <?php else: ?>
                                        N/A
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="/admin/categories/edit/<?= $category['id'] ?>" 
                                           class="btn btn-outline-primary" 
                                           title="Edit Category">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="/admin/categories/delete/<?= $category['id'] ?>" 
                                           class="btn btn-sm btn-outline-danger" 
                                           title="Delete Category"
                                           onclick="return confirmDelete('Are you sure you want to delete this category? This will also affect associated blogs.')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-tags fa-3x mb-3 d-block"></i>
                                No categories found
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Total Categories</h6>
                        <h3><?= count($categories) ?></h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-tags fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Active Categories</h6>
                        <h3><?= count(array_filter($categories, function($c) { return ($c['status'] ?? 'active') == 'active'; })) ?></h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Total Blogs</h6>
                        <h3><?= array_sum(array_column($categories, 'blog_count')) ?></h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-blog fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Empty Categories</h6>
                        <h3><?= count(array_filter($categories, function($c) { return ($c['blog_count'] ?? 0) == 0; })) ?></h3>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-folder-open fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->include('admin/layout/footer') ?>
