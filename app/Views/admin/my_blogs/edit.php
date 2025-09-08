<?= $this->include('admin/layout/header') ?>

<!-- Page Header -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-edit me-2"></i><?= esc($title) ?>
    </h1>
    <a href="<?= base_url('admin/my-blogs') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Back to My Blogs
    </a>
</div>

<!-- Flash Messages -->
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-8">
        <!-- Blog Form -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Edit Blog Details</h6>
            </div>
            <div class="card-body">
                <?= form_open_multipart('admin/my-blogs/update/' . $blog['id'], ['class' => 'needs-validation', 'novalidate' => true]) ?>
                
                <!-- Title -->
                <div class="mb-3">
                    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" 
                           class="form-control <?= session('validation') && session('validation')->hasError('title') ? 'is-invalid' : '' ?>" 
                           id="title" 
                           name="title" 
                           value="<?= old('title', $blog['title']) ?>" 
                           required>
                    <?php if (session('validation') && session('validation')->hasError('title')): ?>
                        <div class="invalid-feedback">
                            <?= session('validation')->getError('title') ?>
                        </div>
                    <?php endif; ?>
                    <div class="form-text">Current slug: <code><?= esc($blog['slug']) ?></code></div>
                </div>

                <!-- Category -->
                <div class="mb-3">
                    <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                    <select class="form-select <?= session('validation') && session('validation')->hasError('category_id') ? 'is-invalid' : '' ?>" 
                            id="category_id" 
                            name="category_id" 
                            required>
                        <option value="">Select a category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id'] ?>" 
                                    <?= old('category_id', $blog['category_id']) == $category['id'] ? 'selected' : '' ?>>
                                <?= esc($category['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (session('validation') && session('validation')->hasError('category_id')): ?>
                        <div class="invalid-feedback">
                            <?= session('validation')->getError('category_id') ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Excerpt -->
                <div class="mb-3">
                    <label for="excerpt" class="form-label">Excerpt</label>
                    <textarea class="form-control <?= session('validation') && session('validation')->hasError('excerpt') ? 'is-invalid' : '' ?>" 
                              id="excerpt" 
                              name="excerpt" 
                              rows="3" 
                              placeholder="Brief description of your blog post..."><?= old('excerpt', $blog['excerpt']) ?></textarea>
                    <?php if (session('validation') && session('validation')->hasError('excerpt')): ?>
                        <div class="invalid-feedback">
                            <?= session('validation')->getError('excerpt') ?>
                        </div>
                    <?php endif; ?>
                    <div class="form-text">If left empty, it will be auto-generated from the content.</div>
                </div>

                <!-- Content -->
                <div class="mb-3">
                    <label for="content" class="form-label">Content <span class="text-danger">*</span></label>
                    <textarea class="form-control <?= session('validation') && session('validation')->hasError('content') ? 'is-invalid' : '' ?>" 
                              id="content" 
                              name="content" 
                              rows="15" 
                              required><?= old('content', $blog['content']) ?></textarea>
                    <?php if (session('validation') && session('validation')->hasError('content')): ?>
                        <div class="invalid-feedback">
                            <?= session('validation')->getError('content') ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Current Featured Image -->
                <?php if ($blog['featured_image']): ?>
                <div class="mb-3">
                    <label class="form-label">Current Featured Image</label>
                    <div class="d-flex align-items-center">
                        <img src="<?= base_url('admin/blogs/image/' . $blog['featured_image']) ?>" 
                             alt="Current featured image" 
                             class="img-thumbnail me-3" 
                             style="max-width: 150px; max-height: 150px; object-fit: cover;">
                        <div>
                            <div class="form-text">Current image will be replaced if you upload a new one.</div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- New Featured Image -->
                <div class="mb-3">
                    <label for="featured_image" class="form-label">
                        <?= $blog['featured_image'] ? 'Replace Featured Image' : 'Featured Image' ?>
                    </label>
                    <input type="file" 
                           class="form-control <?= session('validation') && session('validation')->hasError('featured_image') ? 'is-invalid' : '' ?>" 
                           id="featured_image" 
                           name="featured_image" 
                           accept="image/*">
                    <?php if (session('validation') && session('validation')->hasError('featured_image')): ?>
                        <div class="invalid-feedback">
                            <?= session('validation')->getError('featured_image') ?>
                        </div>
                    <?php endif; ?>
                    <div class="form-text">Maximum file size: 2MB. Supported formats: JPG, PNG, GIF, WebP</div>
                </div>

                <!-- Status -->
                <div class="mb-4">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="draft" <?= old('status', $blog['status']) === 'draft' ? 'selected' : '' ?>>Draft</option>
                        <option value="published" <?= old('status', $blog['status']) === 'published' ? 'selected' : '' ?>>Published</option>
                    </select>
                    <div class="form-text">
                        <?php if ($blog['status'] === 'published' && $blog['published_at']): ?>
                            Originally published on <?= date('M j, Y \a\t g:i A', strtotime($blog['published_at'])) ?>
                        <?php else: ?>
                            Drafts are only visible to you. Published posts are visible to everyone.
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>Update Blog
                    </button>
                    <a href="<?= base_url('admin/my-blogs') ?>" class="btn btn-secondary">
                        <i class="fas fa-times me-1"></i>Cancel
                    </a>
                </div>

                <?= form_close() ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Blog Info -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-info">Blog Information</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6><i class="fas fa-info-circle text-info me-1"></i>Details</h6>
                    <div class="mb-2">
                        <strong>Created:</strong><br>
                        <small><?= date('M j, Y \a\t g:i A', strtotime($blog['created_at'])) ?></small>
                    </div>
                    <div class="mb-2">
                        <strong>Last Updated:</strong><br>
                        <small><?= date('M j, Y \a\t g:i A', strtotime($blog['updated_at'])) ?></small>
                    </div>
                    <div class="mb-2">
                        <strong>Status:</strong><br>
                        <?php if ($blog['status'] === 'published'): ?>
                            <span class="badge bg-success">Published</span>
                        <?php elseif ($blog['status'] === 'draft'): ?>
                            <span class="badge bg-warning">Draft</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Archived</span>
                        <?php endif; ?>
                    </div>
                    <?php if ($blog['published_at']): ?>
                    <div class="mb-0">
                        <strong>Published:</strong><br>
                        <small><?= date('M j, Y \a\t g:i A', strtotime($blog['published_at'])) ?></small>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Guidelines -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-success">Editing Guidelines</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6><i class="fas fa-lightbulb text-warning me-1"></i>Best Practices</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-1"></i>
                            Review content for accuracy
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-1"></i>
                            Update outdated information
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-1"></i>
                            Improve readability
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-1"></i>
                            Check for broken links
                        </li>
                        <li class="mb-0">
                            <i class="fas fa-check text-success me-1"></i>
                            Optimize for SEO
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Publishing Info -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-warning">Publishing Notes</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6><i class="fas fa-exclamation-triangle text-warning me-1"></i>Important</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-info-circle text-info me-1"></i>
                            <small>Changes to published posts are visible immediately</small>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-clock text-warning me-1"></i>
                            <small>Publishing date updates when status changes to published</small>
                        </li>
                        <li class="mb-0">
                            <i class="fas fa-image text-primary me-1"></i>
                            <small>Uploading new image replaces the current one</small>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->include('admin/layout/footer') ?>

<?= $this->section('scripts') ?>
<script>
// Form validation
(function() {
    'use strict';
    window.addEventListener('load', function() {
        var forms = document.getElementsByClassName('needs-validation');
        var validation = Array.prototype.filter.call(forms, function(form) {
            form.addEventListener('submit', function(event) {
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    }, false);
})();

// Image preview
document.getElementById('featured_image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            // Create preview if doesn't exist
            let preview = document.getElementById('image-preview');
            if (!preview) {
                preview = document.createElement('div');
                preview.id = 'image-preview';
                preview.className = 'mt-2';
                e.target.parentNode.insertBefore(preview, e.target.nextSibling);
            }
            preview.innerHTML = `
                <img src="${e.target.result}" alt="Preview" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                <div class="form-text">Preview of new image (will replace current image)</div>
            `;
        };
        reader.readAsDataURL(file);
    }
});
</script>
<?= $this->endSection() ?>
