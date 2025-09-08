<?= $this->include('admin/layout/header') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-edit me-2"></i>Edit Blog: <?= esc($blog['title']) ?></h2>
    <a href="/admin/blogs" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Back to Blogs
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="/admin/blogs/update/<?= $blog['id'] ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Blog Title <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control <?= isset($validation) && $validation->hasError('title') ? 'is-invalid' : '' ?>" 
                               id="title" 
                               name="title" 
                               value="<?= old('title', $blog['title']) ?>" 
                               required>
                        <?php if (isset($validation) && $validation->hasError('title')): ?>
                            <div class="invalid-feedback">
                                <?= $validation->getError('title') ?>
                            </div>
                        <?php endif; ?>
                        <div class="form-text">Current slug: <code><?= esc($blog['slug']) ?></code> (will be updated if title changes)</div>
                    </div>

                    <div class="mb-3">
                        <label for="excerpt" class="form-label">Excerpt</label>
                        <textarea class="form-control <?= isset($validation) && $validation->hasError('excerpt') ? 'is-invalid' : '' ?>" 
                                  id="excerpt" 
                                  name="excerpt" 
                                  rows="3" 
                                  placeholder="Brief description of the blog post (optional)"><?= old('excerpt', $blog['excerpt']) ?></textarea>
                        <?php if (isset($validation) && $validation->hasError('excerpt')): ?>
                            <div class="invalid-feedback">
                                <?= $validation->getError('excerpt') ?>
                            </div>
                        <?php endif; ?>
                        <div class="form-text">Optional short summary (max 500 characters)</div>
                    </div>

                    <div class="mb-3">
                        <label for="featured_image" class="form-label">Featured Image</label>
                        <input type="file" 
                               class="form-control <?= isset($validation) && $validation->hasError('featured_image') ? 'is-invalid' : '' ?>" 
                               id="featured_image" 
                               name="featured_image" 
                               accept="image/*">
                        <?php if (isset($validation) && $validation->hasError('featured_image')): ?>
                            <div class="invalid-feedback">
                                <?= $validation->getError('featured_image') ?>
                            </div>
                        <?php endif; ?>
                        <div class="form-text">Upload an image file (JPG, PNG, GIF - Max 2MB)</div>
                        <?php if (!empty($blog['featured_image'])): ?>
                            <div class="mt-2">
                                <p class="text-muted">Current image:</p>
                                <img src="<?= base_url('admin/blogs/image/' . esc($blog['featured_image'])) ?>" 
                                     alt="Current featured image" 
                                     class="img-thumbnail" 
                                     style="max-width: 200px; max-height: 150px;">
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                                <select class="form-select <?= isset($validation) && $validation->hasError('category_id') ? 'is-invalid' : '' ?>" 
                                        id="category_id" 
                                        name="category_id" 
                                        required>
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?= $category['id'] ?>" <?= old('category_id', $blog['category_id']) == $category['id'] ? 'selected' : '' ?>>
                                            <?= esc($category['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (isset($validation) && $validation->hasError('category_id')): ?>
                                    <div class="invalid-feedback">
                                        <?= $validation->getError('category_id') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="author_id" class="form-label">Author <span class="text-danger">*</span></label>
                                <select class="form-select <?= isset($validation) && $validation->hasError('author_id') ? 'is-invalid' : '' ?>" 
                                        id="author_id" 
                                        name="author_id" 
                                        required>
                                    <option value="">Select Author</option>
                                    <?php foreach ($users as $author): ?>
                                        <option value="<?= $author['id'] ?>" <?= old('author_id', $blog['author_id']) == $author['id'] ? 'selected' : '' ?>>
                                            <?= esc($author['username']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (isset($validation) && $validation->hasError('author_id')): ?>
                                    <div class="invalid-feedback">
                                        <?= $validation->getError('author_id') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="draft" <?= old('status', $blog['status']) == 'draft' ? 'selected' : '' ?>>Draft</option>
                                    <option value="published" <?= old('status', $blog['status']) == 'published' ? 'selected' : '' ?>>Published</option>
                                    <option value="archived" <?= old('status', $blog['status']) == 'archived' ? 'selected' : '' ?>>Archived</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Content <span class="text-danger">*</span></label>
                        <textarea class="form-control <?= isset($validation) && $validation->hasError('content') ? 'is-invalid' : '' ?>" 
                                  id="content" 
                                  name="content" 
                                  rows="12" 
                                  placeholder="Write your blog content here..."
                                  required><?= old('content', $blog['content'] ?? '') ?></textarea>
                        <?php if (isset($validation) && $validation->hasError('content')): ?>
                            <div class="invalid-feedback">
                                <?= $validation->getError('content') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="/admin/blogs" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Update Blog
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
                    <i class="fas fa-info-circle me-2"></i>Blog Details
                </h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="fas fa-id-badge text-primary me-2"></i>
                        <strong>Blog ID:</strong> <?= $blog['id'] ?>
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-calendar text-info me-2"></i>
                        <strong>Created:</strong> 
                        <?php if (isset($blog['created_at'])): ?>
                            <?= date('M d, Y H:i', strtotime($blog['created_at'])) ?>
                        <?php else: ?>
                            N/A
                        <?php endif; ?>
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-user text-success me-2"></i>
                        <strong>Author:</strong> 
                        <?php 
                        $currentAuthor = array_filter($users, function($u) use ($blog) { 
                            return $u['id'] == $blog['author_id']; 
                        });
                        $currentAuthor = reset($currentAuthor);
                        echo $currentAuthor ? esc($currentAuthor['username']) : 'Unknown';
                        ?>
                    </li>
                    <li>
                        <i class="fas fa-eye text-warning me-2"></i>
                        <strong>Current Status:</strong> 
                        <span class="badge bg-<?= ($blog['status'] ?? 'draft') == 'published' ? 'success' : 'warning' ?>">
                            <?= ucfirst($blog['status'] ?? 'draft') ?>
                        </span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>Publishing Notes
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info mb-0">
                    <small>
                        <i class="fas fa-info-circle me-1"></i>
                        Changes will be saved immediately upon submission.
                        <br><br>
                        <i class="fas fa-globe me-1"></i>
                        Published blogs are visible to the public.
                        <br><br>
                        <i class="fas fa-edit me-1"></i>
                        Draft blogs are only visible to admins.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->include('admin/layout/footer') ?>
