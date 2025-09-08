<?= $this->include('admin/layout/header') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-edit me-2"></i>Edit Category: <?= esc($category['name']) ?></h2>
    <a href="/admin/categories" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Back to Categories
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="/admin/categories/update/<?= $category['id'] ?>" method="post">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Category Name <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control <?= isset($validation) && $validation->hasError('name') ? 'is-invalid' : '' ?>" 
                               id="name" 
                               name="name" 
                               value="<?= old('name', $category['name']) ?>" 
                               required>
                        <?php if (isset($validation) && $validation->hasError('name')): ?>
                            <div class="invalid-feedback">
                                <?= $validation->getError('name') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control <?= isset($validation) && $validation->hasError('description') ? 'is-invalid' : '' ?>" 
                                  id="description" 
                                  name="description" 
                                  rows="4" 
                                  placeholder="Enter category description..."><?= old('description', $category['description'] ?? '') ?></textarea>
                        <?php if (isset($validation) && $validation->hasError('description')): ?>
                            <div class="invalid-feedback">
                                <?= $validation->getError('description') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="active" <?= old('status', $category['status'] ?? 'active') == 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= old('status', $category['status'] ?? 'active') == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="/admin/categories" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Update Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle me-2"></i>Category Details
                </h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="fas fa-id-badge text-primary me-2"></i>
                        <strong>Category ID:</strong> <?= $category['id'] ?>
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-calendar text-info me-2"></i>
                        <strong>Created:</strong> 
                        <?php if (isset($category['created_at'])): ?>
                            <?= date('M d, Y H:i', strtotime($category['created_at'])) ?>
                        <?php else: ?>
                            N/A
                        <?php endif; ?>
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-blog text-success me-2"></i>
                        <strong>Associated Blogs:</strong> <?= $category['blog_count'] ?? 0 ?>
                    </li>
                    <li>
                        <i class="fas fa-toggle-on text-warning me-2"></i>
                        <strong>Current Status:</strong> 
                        <span class="badge bg-<?= ($category['status'] ?? 'active') == 'active' ? 'success' : 'warning' ?>">
                            <?= ucfirst($category['status'] ?? 'active') ?>
                        </span>
                    </li>
                </ul>
            </div>
        </div>

        <?php if (($category['blog_count'] ?? 0) > 0): ?>
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>Important Notice
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-warning mb-0">
                    <small>
                        <i class="fas fa-info-circle me-1"></i>
                        This category has <?= $category['blog_count'] ?> associated blog(s).
                        <br><br>
                        <i class="fas fa-eye-slash me-1"></i>
                        Setting status to "Inactive" will hide this category from blog assignment options.
                    </small>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->include('admin/layout/footer') ?>
