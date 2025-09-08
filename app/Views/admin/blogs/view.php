<?= $this->include('admin/layout/header') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>View Blog</h2>
    <div>
        <a href="/admin/blogs/edit/<?= $blog['id'] ?>" class="btn btn-primary me-2">
            Edit Blog
        </a>
        <a href="/admin/blogs" class="btn btn-secondary">
            Back to Blogs
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <?php if (!empty($blog['featured_image'])): ?>
                <img src="<?= base_url('admin/blogs/image/' . esc($blog['featured_image'])) ?>" 
                     class="card-img-top" 
                     alt="<?= esc($blog['title']) ?>"
                     style="height: 300px; object-fit: cover;">
            <?php endif; ?>
            
            <div class="card-body">
                <h1 class="card-title"><?= esc($blog['title']) ?></h1>
                
                <div class="mb-3">
                    <small class="text-muted">
                        By <strong><?= esc($blog['author_name'] ?? 'Unknown') ?></strong>
                        <?php if (!empty($blog['category_name'])): ?>
                            in <span class="badge bg-info"><?= esc($blog['category_name']) ?></span>
                        <?php endif; ?>
                        • <?= date('F j, Y', strtotime($blog['created_at'])) ?>
                        <?php if ($blog['status'] === 'published' && !empty($blog['published_at'])): ?>
                            • Published on <?= date('F j, Y', strtotime($blog['published_at'])) ?>
                        <?php endif; ?>
                    </small>
                </div>

                <?php if (!empty($blog['excerpt'])): ?>
                    <div class="alert alert-light mb-4">
                        <strong>Summary:</strong> <?= esc($blog['excerpt']) ?>
                    </div>
                <?php endif; ?>

                <div class="blog-content">
                    <?= nl2br(esc($blog['content'])) ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Blog Details</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <strong>ID:</strong> <?= $blog['id'] ?>
                    </li>
                    <li class="mb-2">
                        <strong>Slug:</strong> 
                        <code><?= esc($blog['slug']) ?></code>
                    </li>
                    <li class="mb-2">
                        <strong>Status:</strong> 
                        <span class="badge bg-<?= $blog['status'] == 'published' ? 'success' : ($blog['status'] == 'draft' ? 'warning' : 'secondary') ?>">
                            <?= ucfirst($blog['status']) ?>
                        </span>
                    </li>
                    <li class="mb-2">
                        <strong>Category:</strong> 
                        <?= esc($blog['category_name'] ?? 'No Category') ?>
                    </li>
                    <li class="mb-2">
                        <strong>Author:</strong> 
                        <?= esc($blog['author_name'] ?? 'Unknown') ?>
                    </li>
                    <li class="mb-2">
                        <strong>Created:</strong> 
                        <?= date('M d, Y H:i', strtotime($blog['created_at'])) ?>
                    </li>
                    <li class="mb-2">
                        <strong>Updated:</strong> 
                        <?= date('M d, Y H:i', strtotime($blog['updated_at'])) ?>
                    </li>
                    <?php if ($blog['status'] === 'published' && !empty($blog['published_at'])): ?>
                        <li class="mb-2">
                            <strong>Published:</strong> 
                            <?= date('M d, Y H:i', strtotime($blog['published_at'])) ?>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="/admin/blogs/edit/<?= $blog['id'] ?>" class="btn btn-primary">
                        Edit Blog
                    </a>
                    
                    <?php if ($blog['status'] === 'draft'): ?>
                        <button class="btn btn-success" onclick="publishBlog(<?= $blog['id'] ?>)">
                            Publish Blog
                        </button>
                    <?php elseif ($blog['status'] === 'published'): ?>
                        <button class="btn btn-warning" onclick="unpublishBlog(<?= $blog['id'] ?>)">
                            Unpublish Blog
                        </button>
                    <?php endif; ?>
                    
                    <a href="/admin/blogs/delete/<?= $blog['id'] ?>" 
                       class="btn btn-danger"
                       onclick="return confirm('Are you sure you want to delete this blog?')">
                        Delete Blog
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.blog-content {
    font-size: 1.1rem;
    line-height: 1.7;
    color: #333;
}

.blog-content p {
    margin-bottom: 1.5rem;
}

.card-img-top {
    border-radius: 0.375rem 0.375rem 0 0;
}
</style>

<script>
function publishBlog(id) {
    if (confirm('Are you sure you want to publish this blog?')) {
        // You can implement AJAX call here to update status
        window.location.href = '/admin/blogs/edit/' + id;
    }
}

function unpublishBlog(id) {
    if (confirm('Are you sure you want to unpublish this blog?')) {
        // You can implement AJAX call here to update status
        window.location.href = '/admin/blogs/edit/' + id;
    }
}
</script>

<?= $this->include('admin/layout/footer') ?>
