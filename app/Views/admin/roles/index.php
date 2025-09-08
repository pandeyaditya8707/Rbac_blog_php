<?= $this->include('admin/layout/header') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Roles Management</h2>
    <a href="/admin/roles/create" class="btn btn-primary">
        Add New Role
    </a>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-primary text-uppercase mb-1 fw-bold">Total Roles</div>
                        <div class="h5 mb-0"><?= count($roles) ?></div>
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
                        <div class="text-success text-uppercase mb-1 fw-bold">Active Permissions</div>
                        <div class="h5 mb-0"><?= count($permissions) ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-info text-uppercase mb-1 fw-bold">Assigned Users</div>
                        <div class="h5 mb-0">
                            <?= array_sum(array_column($roles, 'user_count')) ?>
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
                        <div class="text-warning text-uppercase mb-1 fw-bold">Admin Roles</div>
                        <div class="h5 mb-0">
                            <?= count(array_filter($roles, function($role) { return in_array($role['id'], [1, 2, 3]); })) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Roles Table -->
<div class="card">
    <div class="card-header">
        <h6 class="mb-0 fw-bold">All Roles</h6>
    </div>
    <div class="card-body">
        <?php if (!empty($roles)): ?>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Role Name</th>
                            <th>Permissions</th>
                            <th>Users Count</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($roles as $role): ?>
                            <tr>
                                <td><?= $role['id'] ?></td>
                                <td>
                                    <strong><?= esc($role['role_name']) ?></strong>
                                    <?php if (in_array($role['id'], [1, 2, 3])): ?>
                                        <span class="badge bg-warning ms-1">Admin</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($role['permissions'])): ?>
                                        <?php $perms = explode(',', $role['permissions']); ?>
                                        <?php foreach ($perms as $perm): ?>
                                            <span class="badge bg-info me-1 mb-1"><?= esc(trim($perm)) ?></span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="text-muted">No permissions</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $role['user_count'] > 0 ? 'success' : 'secondary' ?>">
                                        <?= $role['user_count'] ?> users
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="/admin/roles/edit/<?= $role['id'] ?>" 
                                           class="btn btn-sm btn-outline-primary" 
                                           title="Edit Role">
                                            Edit
                                        </a>
                                        <?php if ($role['user_count'] == 0 && !in_array($role['id'], [1, 2, 3])): ?>
                                            <a href="/admin/roles/delete/<?= $role['id'] ?>" 
                                               class="btn btn-sm btn-outline-danger" 
                                               title="Delete Role"
                                               onclick="return confirm('Are you sure you want to delete this role?')">
                                                Delete
                                            </a>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-outline-secondary" 
                                                    disabled 
                                                    title="Cannot delete role with assigned users or system role">
                                                Locked
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-4">
                <h5 class="text-muted">No Roles Found</h5>
                <p class="text-muted">Create your first role to get started with role-based access control.</p>
                <a href="/admin/roles/create" class="btn btn-primary">
                    Create First Role
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->include('admin/layout/footer') ?>
