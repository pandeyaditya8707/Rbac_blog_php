<?= $this->include('admin/layout/header') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-plus-circle me-2"></i>Create New Role</h2>
    <a href="/admin/roles" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Back to Roles
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="/admin/roles/store" method="post">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label for="role_name" class="form-label">Role Name <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control <?= isset($validation) && $validation->hasError('role_name') ? 'is-invalid' : '' ?>" 
                               id="role_name" 
                               name="role_name" 
                               value="<?= old('role_name') ?>" 
                               required>
                        <?php if (isset($validation) && $validation->hasError('role_name')): ?>
                            <div class="invalid-feedback">
                                <?= $validation->getError('role_name') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Permissions <span class="text-danger">*</span></label>
                        <div class="border rounded p-3">
                            <?php if (!empty($permissions)): ?>
                                <div class="row">
                                    <?php foreach ($permissions as $permission): ?>
                                        <div class="col-md-6 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" 
                                                       type="checkbox" 
                                                       name="permissions[]" 
                                                       value="<?= $permission['id'] ?>" 
                                                       id="permission_<?= $permission['id'] ?>"
                                                       <?= in_array($permission['id'], old('permissions', [])) ? 'checked' : '' ?>>
                                                <label class="form-check-label" for="permission_<?= $permission['id'] ?>">
                                                    <strong><?= esc($permission['permission_name']) ?></strong>
                                                    <br><small class="text-muted">
                                                        <?= ucwords(str_replace('_', ' ', $permission['permission_name'])) ?>
                                                    </small>
                                                </label>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <p class="text-muted mb-0">No permissions available</p>
                            <?php endif; ?>
                        </div>
                        <?php if (isset($validation) && $validation->hasError('permissions')): ?>
                            <div class="text-danger mt-1">
                                <?= $validation->getError('permissions') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="/admin/roles" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Create Role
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
                    <i class="fas fa-info-circle me-2"></i>Role Guidelines
                </h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="fas fa-user-shield text-primary me-2"></i>
                        <strong>Role Name:</strong> Should be unique and descriptive
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-key text-info me-2"></i>
                        <strong>Permissions:</strong> Select appropriate permissions for this role
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-users text-success me-2"></i>
                        <strong>Users:</strong> Users assigned this role will inherit these permissions
                    </li>
                    <li>
                        <i class="fas fa-shield-alt text-warning me-2"></i>
                        <strong>Security:</strong> Only grant necessary permissions
                    </li>
                </ul>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-list me-2"></i>Permission Categories
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <strong>Management:</strong>
                    <span class="badge bg-primary ms-1">manage_users</span>
                    <span class="badge bg-primary ms-1">manage_roles</span>
                </div>
                <div class="mb-2">
                    <strong>Content:</strong>
                    <span class="badge bg-success ms-1">manage_blogs</span>
                    <span class="badge bg-success ms-1">manage_categories</span>
                </div>
                <div class="mb-2">
                    <strong>Publishing:</strong>
                    <span class="badge bg-info ms-1">create_blog</span>
                    <span class="badge bg-info ms-1">publish_blog</span>
                </div>
                <div>
                    <strong>System:</strong>
                    <span class="badge bg-warning ms-1">view_dashboard</span>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->include('admin/layout/footer') ?>
