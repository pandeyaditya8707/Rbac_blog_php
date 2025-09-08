<?= $this->include('admin/layout/header') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Users Management</h2>
    <a href="/admin/users/create" class="btn btn-primary">
        Add New User
    </a>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-primary text-uppercase mb-1 fw-bold">Total Users</div>
                        <div class="h4 mb-0"><?= count($users) ?></div>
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
                        <div class="text-success text-uppercase mb-1 fw-bold">Active Users</div>
                        <div class="h4 mb-0">
                            <?= count(array_filter($users, function($user) { return $user['status'] == 'active'; })) ?>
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
                        <div class="text-warning text-uppercase mb-1 fw-bold">Inactive Users</div>
                        <div class="h4 mb-0">
                            <?= count(array_filter($users, function($user) { return $user['status'] == 'inactive'; })) ?>
                        </div>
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
                        <div class="text-info text-uppercase mb-1 fw-bold">Admin Users</div>
                        <div class="h4 mb-0">
                            <?php 
                            $adminCount = 0;
                            foreach ($users as $user) {
                                if (!empty($user['roles'])) {
                                    foreach ($user['roles'] as $role) {
                                        if (in_array($role['id'], [1, 2, 3])) { // Super Admin, Admin, Moderator
                                            $adminCount++;
                                            break;
                                        }
                                    }
                                }
                            }
                            echo $adminCount;
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Users Table -->
<div class="card">
    <div class="card-header">
        <h6 class="mb-0 fw-bold">All Users</h6>
    </div>
    <div class="card-body">
        <?php if (!empty($users)): ?>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= $user['id'] ?></td>
                                <td>
                                    <div>
                                        <strong><?= esc($user['first_name'] . ' ' . $user['last_name']) ?></strong>
                                        <br><small class="text-muted">@<?= esc($user['username']) ?></small>
                                    </div>
                                </td>
                                <td><?= esc($user['email']) ?></td>
                                <td>
                                    <?php if (!empty($user['roles'])): ?>
                                        <?php foreach ($user['roles'] as $role): ?>
                                            <span class="badge bg-info"><?= esc($role['role_name']) ?></span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="text-muted">No Role</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $user['status'] == 'active' ? 'success' : 'warning' ?>">
                                        <?= ucfirst($user['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?= date('M d, Y', strtotime($user['created_at'])) ?>
                                    <br><small class="text-muted"><?= date('H:i', strtotime($user['created_at'])) ?></small>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="/admin/users/edit/<?= $user['id'] ?>" 
                                           class="btn btn-sm btn-outline-primary" 
                                           title="Edit User">
                                            Edit
                                        </a>
                                        <?php if ($user['id'] != session('admin_id')): ?>
                                            <a href="/admin/users/delete/<?= $user['id'] ?>" 
                                               class="btn btn-sm btn-outline-danger" 
                                               title="Delete User"
                                               onclick="return confirm('Are you sure you want to delete this user?')">
                                                Delete
                                            </a>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-outline-secondary" 
                                                    disabled 
                                                    title="Cannot delete your own account">
                                                Self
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
                <h5 class="text-muted">No Users Found</h5>
                <p class="text-muted">Create your first user to get started.</p>
                <a href="/admin/users/create" class="btn btn-primary">
                    Create First User
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->include('admin/layout/footer') ?>
