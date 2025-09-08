<?= $this->include('admin/layout/header') ?>

<!-- Page Header -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-eye me-2"></i>View Blog
    </h1>
    <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
    </a>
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

<div class="row">
    <div class="col-lg-8">
        <!-- Blog Content -->
        <div class="card shadow mb-4">
            <div class="card-body">
                <!-- Featured Image -->
                <?php if ($blog['featured_image']): ?>
                    <div class="mb-4">
                        <img src="<?= base_url('admin/blogs/image/' . $blog['featured_image']) ?>" 
                             alt="<?= esc($blog['title']) ?>" 
                             class="img-fluid rounded"
                             style="width: 100%; max-height: 400px; object-fit: cover;">
                    </div>
                <?php endif; ?>

                <!-- Title -->
                <h1 class="mb-3"><?= esc($blog['title']) ?></h1>

                <!-- Meta Information -->
                <div class="mb-4 text-muted">
                    <div class="row">
                        <div class="col-md-6">
                            <i class="fas fa-user me-1"></i>
                            <strong>Author:</strong> <?= esc($blog['author_name'] ?? 'Unknown') ?>
                        </div>
                        <div class="col-md-6">
                            <i class="fas fa-folder me-1"></i>
                            <strong>Category:</strong> <?= esc($blog['category_name'] ?? 'Uncategorized') ?>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <i class="fas fa-calendar me-1"></i>
                            <strong>Created:</strong> <?= date('M d, Y \a\t g:i A', strtotime($blog['created_at'])) ?>
                        </div>
                        <div class="col-md-6">
                            <i class="fas fa-clock me-1"></i>
                            <strong>Status:</strong> 
                            <span class="badge bg-<?= $blog['status'] == 'published' ? 'success' : ($blog['status'] == 'draft' ? 'warning' : 'secondary') ?>">
                                <?= ucfirst($blog['status']) ?>
                            </span>
                        </div>
                    </div>
                    <?php if ($blog['published_at']): ?>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <i class="fas fa-paper-plane me-1"></i>
                                <strong>Published:</strong> <?= date('M d, Y \a\t g:i A', strtotime($blog['published_at'])) ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <hr>

                <!-- Excerpt -->
                <?php if ($blog['excerpt']): ?>
                    <div class="mb-4">
                        <h5>Summary</h5>
                        <p class="text-muted"><?= esc($blog['excerpt']) ?></p>
                    </div>
                    <hr>
                <?php endif; ?>

                <!-- Content -->
                <div class="blog-content">
                    <?= nl2br(esc($blog['content'])) ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Blog Information -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Blog Information</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Blog ID:</strong><br>
                    <code>#<?= $blog['id'] ?></code>
                </div>
                <div class="mb-3">
                    <strong>URL Slug:</strong><br>
                    <code><?= esc($blog['slug']) ?></code>
                </div>
                <div class="mb-3">
                    <strong>Word Count:</strong><br>
                    <?= str_word_count(strip_tags($blog['content'])) ?> words
                </div>
                <div class="mb-3">
                    <strong>Character Count:</strong><br>
                    <?= strlen(strip_tags($blog['content'])) ?> characters
                </div>
                <?php if ($blog['updated_at'] !== $blog['created_at']): ?>
                <div class="mb-0">
                    <strong>Last Updated:</strong><br>
                    <?= date('M d, Y \a\t g:i A', strtotime($blog['updated_at'])) ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Actions -->
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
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
                        <a href="<?= \App\Filters\AdminAuth::hasPermission('manage_blogs') ? '/admin/blogs/edit/' . $blog['id'] : '/admin/my-blogs/edit/' . $blog['id'] ?>" class="btn btn-primary">
                            <i class="fas fa-edit me-1"></i>Edit This Blog
                        </a>
                    <?php endif; ?>
                    
                    <?php if (\App\Filters\AdminAuth::hasPermission('manage_blogs')): ?>
                        <a href="<?= base_url('admin/blogs') ?>" class="btn btn-outline-primary">
                            <i class="fas fa-list me-1"></i>All Blogs
                        </a>
                    <?php elseif (\App\Filters\AdminAuth::hasAnyPermission(['create_blog', 'edit_blog'])): ?>
                        <a href="<?= base_url('admin/my-blogs') ?>" class="btn btn-outline-primary">
                            <i class="fas fa-user-edit me-1"></i>My Blogs
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->include('admin/layout/footer') ?>
