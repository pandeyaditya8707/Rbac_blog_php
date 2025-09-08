<?= $this->include('admin/layout/header') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-edit me-2"></i>Edit Role: <?= esc($role['role_name']) ?></h2>
    <a href="/admin/roles" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Back to Roles
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="/admin/roles/update/<?= $role['id'] ?>" method="post">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label for="role_name" class="form-label">Role Name <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control <?= isset($validation) && $validation->hasError('role_name') ? 'is-invalid' : '' ?>" 
                               id="role_name" 
                               name="role_name" 
                               value="<?= old('role_name', $role['role_name']) ?>" 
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
                                                       <?= in_array($permission['id'], old('permissions', $role['permission_ids'] ?? [])) ? 'checked' : '' ?>>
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
                            <i class="fas fa-save me-1"></i>Update Role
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
                    <i class="fas fa-info-circle me-2"></i>Role Details
                </h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="fas fa-id-badge text-primary me-2"></i>
                        <strong>Role ID:</strong> <?= $role['id'] ?>
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-users text-success me-2"></i>
                        <strong>Assigned Users:</strong> <?= $role['user_count'] ?? 0 ?>
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-key text-info me-2"></i>
                        <strong>Current Permissions:</strong> 
                        <?php if (!empty($role['permissions'])): ?>
                            <?= count(explode(',', $role['permissions'])) ?>
                        <?php else: ?>
                            0
                        <?php endif; ?>
                    </li>
                    <li>
                        <i class="fas fa-shield-alt text-warning me-2"></i>
                        <strong>Security Level:</strong> 
                        <?php 
                        $permCount = !empty($role['permissions']) ? count(explode(',', $role['permissions'])) : 0;
                        if ($permCount >= 8) echo '<span class="badge bg-danger">High</span>';
                        elseif ($permCount >= 4) echo '<span class="badge bg-warning">Medium</span>';
                        else echo '<span class="badge bg-success">Low</span>';
                        ?>
                    </li>
                </ul>
            </div>
        </div>

        <?php if (($role['user_count'] ?? 0) > 0): ?>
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
                        This role is assigned to <?= $role['user_count'] ?> user(s).
                        <br><br>
                        <i class="fas fa-sync-alt me-1"></i>
                        Permission changes will affect all assigned users immediately.
                    </small>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-list me-2"></i>Current Permissions
                </h5>
            </div>
            <div class="card-body">
                <?php if (!empty($role['permissions'])): ?>
                    <div class="d-flex flex-wrap gap-1">
                        <?php foreach (explode(',', $role['permissions']) as $permission): ?>
                            <span class="badge bg-info"><?= esc(trim($permission)) ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0">No permissions currently assigned</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->include('admin/layout/footer') ?>
