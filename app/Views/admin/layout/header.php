<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin Panel' ?> Welcome <?= session('admin_username') ?? 'Admin' ?></title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        .sidebar {
            min-height: 100vh;
            background-color: #212529;
            border-right: 1px solid #dee2e6;
        }
        .sidebar .nav-link {
            color: #adb5bd;
            padding: 15px 20px;
            margin: 2px 0;
            border-radius: 0;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #ffffff;
            background-color: #343a40;
            border-left-color: #ffffff;
        }
        .main-content {
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        .card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #dee2e6;
            padding: 15px 20px;
        }
        .card-body {
            padding: 20px;
        }
        .stats-card {
            background-color: #ffffff;
            color: #212529;
            border-left: 4px solid #212529;
        }
        .navbar-brand {
            font-weight: 600;
            color: #ffffff !important;
        }
        .btn-primary {
            background-color: #212529;
            border-color: #212529;
        }
        .btn-primary:hover {
            background-color: #343a40;
            border-color: #343a40;
        }
        .text-primary {
            color: #212529 !important;
        }
        .border-left-primary {
            border-left-color: #212529 !important;
        }
        .border-left-success {
            border-left-color: #198754 !important;
        }
        .border-left-warning {
            border-left-color: #ffc107 !important;
        }
        .border-left-info {
            border-left-color: #0dcaf0 !important;
        }
        .border-left-secondary {
            border-left-color: #6c757d !important;
        }
        .table th {
            background-color: #2c353e;
            border-color: #dee2e6;
            font-weight: 600;
        }
        .badge {
            font-size: 0.75em;
            padding: 0.35em 0.65em;
        }
        .alert {
            border-radius: 6px;
            border: none;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4 py-3">
                        <h4 class="text-white mb-1">Welcome, <?= session('admin_username') ?? 'Admin' ?></h4>
                        <small class="text-muted">Welcome, <?= session('admin_username') ?? 'Admin' ?></small>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link <?= (uri_string() == 'admin' || uri_string() == 'admin/dashboard') ? 'active' : '' ?>" href="/admin/dashboard">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        
                        <?php if (\App\Filters\AdminAuth::hasPermission('manage_users')): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos(uri_string(), 'admin/users') !== false ? 'active' : '' ?>" href="/admin/users">
                                <i class="fas fa-users me-2"></i>Users
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php if (\App\Filters\AdminAuth::hasPermission('manage_roles')): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos(uri_string(), 'admin/roles') !== false ? 'active' : '' ?>" href="/admin/roles">
                                <i class="fas fa-user-tag me-2"></i>Roles
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php if (\App\Filters\AdminAuth::hasPermission('manage_categories')): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos(uri_string(), 'admin/categories') !== false ? 'active' : '' ?>" href="/admin/categories">
                                <i class="fas fa-tags me-2"></i>Categories
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php if (\App\Filters\AdminAuth::hasPermission('manage_blogs')): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos(uri_string(), 'admin/blogs') !== false && strpos(uri_string(), 'admin/my-blogs') === false ? 'active' : '' ?>" href="/admin/blogs">
                                <i class="fas fa-blog me-2"></i>All Blogs
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php if (\App\Filters\AdminAuth::hasAnyPermission(['create_blog', 'edit_blog']) && !\App\Filters\AdminAuth::hasPermission('manage_blogs')): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos(uri_string(), 'admin/my-blogs') !== false ? 'active' : '' ?>" href="/admin/my-blogs">
                                <i class="fas fa-edit me-2"></i>My Blogs
                            </a>
                        </li>
                        <?php elseif (\App\Filters\AdminAuth::hasPermission('manage_blogs')): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos(uri_string(), 'admin/my-blogs') !== false ? 'active' : '' ?>" href="/admin/my-blogs">
                                <i class="fas fa-edit me-2"></i>My Blogs
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <li class="nav-item mt-4">
                            <hr class="text-secondary">
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/admin/logout">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2"><?= $title ?? 'Admin Panel' ?></h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <span class="btn btn-sm btn-outline-secondary">
                                <?= date('M d, Y') ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Flash Messages -->
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('warning')): ?>
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('warning') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Content starts here -->
