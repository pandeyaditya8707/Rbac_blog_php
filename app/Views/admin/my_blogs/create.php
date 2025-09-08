<?= $this->include('admin/layout/header') ?>

<!-- Page Header -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-plus me-2"></i><?= esc($title) ?>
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
                <h6 class="m-0 font-weight-bold text-primary">Blog Details</h6>
            </div>
            <div class="card-body">
                <?= form_open_multipart('admin/my-blogs/store', ['class' => 'needs-validation', 'novalidate' => true]) ?>
                
                <!-- Title -->
                <div class="mb-3">
                    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" 
                           class="form-control <?= session('validation') && session('validation')->hasError('title') ? 'is-invalid' : '' ?>" 
                           id="title" 
                           name="title" 
                           value="<?= old('title') ?>" 
                           required>
                    <?php if (session('validation') && session('validation')->hasError('title')): ?>
                        <div class="invalid-feedback">
                            <?= session('validation')->getError('title') ?>
                        </div>
                    <?php endif; ?>
                    <div class="form-text">This will be used to generate the URL slug automatically.</div>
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
                            <option value="<?= $category['id'] ?>" <?= old('category_id') == $category['id'] ? 'selected' : '' ?>>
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
                              placeholder="Brief description of your blog post..."><?= old('excerpt') ?></textarea>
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
                              required><?= old('content') ?></textarea>
                    <?php if (session('validation') && session('validation')->hasError('content')): ?>
                        <div class="invalid-feedback">
                            <?= session('validation')->getError('content') ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Featured Image -->
                <div class="mb-3">
                    <label for="featured_image" class="form-label">Featured Image</label>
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
                        <option value="draft" <?= old('status', 'draft') === 'draft' ? 'selected' : '' ?>>Draft</option>
                        <option value="published" <?= old('status') === 'published' ? 'selected' : '' ?>>Published</option>
                    </select>
                    <div class="form-text">Drafts are only visible to you. Published posts are visible to everyone.</div>
                </div>

                <!-- Submit Buttons -->
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>Create Blog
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
        <!-- Guidelines -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-success">Writing Guidelines</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6><i class="fas fa-lightbulb text-warning me-1"></i>Tips for Great Content</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-1"></i>
                            Write engaging, original content
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-1"></i>
                            Use clear, descriptive titles
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-1"></i>
                            Add relevant featured images
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-1"></i>
                            Choose appropriate categories
                        </li>
                        <li class="mb-0">
                            <i class="fas fa-check text-success me-1"></i>
                            Proofread before publishing
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Publishing Info -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-info">Publishing Info</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6><i class="fas fa-info-circle text-info me-1"></i>About Status</h6>
                    <div class="mb-2">
                        <span class="badge bg-warning me-2">Draft</span>
                        <small>Only visible to you for editing</small>
                    </div>
                    <div class="mb-0">
                        <span class="badge bg-success me-2">Published</span>
                        <small>Visible to all website visitors</small>
                    </div>
                </div>
                
                <hr>
                
                <div class="mb-0">
                    <h6><i class="fas fa-user text-primary me-1"></i>Author</h6>
                    <p class="mb-0">
                        <strong><?= esc(session()->get('username')) ?></strong><br>
                        <small class="text-muted">You will be listed as the author</small>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->include('admin/layout/footer') ?>
