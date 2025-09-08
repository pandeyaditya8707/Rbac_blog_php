<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/db-test', 'DatabaseTest::index');
$routes->get('/db-test/fix-user-permissions', 'DatabaseTest::fixUserPermissions');


$routes->group('admin', function($routes) {
    // Public admin routes (no auth required)
    $routes->get('login', 'Admin\Auth::login');
    $routes->post('login', 'Admin\Auth::login');
    $routes->get('register', 'Admin\Auth::register');
    $routes->post('register', 'Admin\Auth::register');
    $routes->get('logout', 'Admin\Auth::logout');
    
    $routes->group('', ['filter' => 'adminauth'], function($routes) {
        $routes->get('dashboard', 'Admin\Dashboard::index');
        $routes->get('/', 'Admin\Dashboard::index');
        $routes->get('dashboard/view-blog/(:num)', 'Admin\Dashboard::viewBlog/$1');
    });
    
    // User management - requires manage_users permission
    $routes->group('users', ['filter' => 'permission:manage_users'], function($routes) {
        $routes->get('', 'Admin\Users::index');
        $routes->get('create', 'Admin\Users::create');
        $routes->post('store', 'Admin\Users::store');
        $routes->get('edit/(:num)', 'Admin\Users::edit/$1');
        $routes->post('update/(:num)', 'Admin\Users::update/$1');
        $routes->get('delete/(:num)', 'Admin\Users::delete/$1');
    });
    
    // Role management - requires manage_roles permission
    $routes->group('roles', ['filter' => 'permission:manage_roles'], function($routes) {
        $routes->get('', 'Admin\Roles::index');
        $routes->get('create', 'Admin\Roles::create');
        $routes->post('store', 'Admin\Roles::store');
        $routes->get('edit/(:num)', 'Admin\Roles::edit/$1');
        $routes->post('update/(:num)', 'Admin\Roles::update/$1');
        $routes->get('delete/(:num)', 'Admin\Roles::delete/$1');
    });
    
    // Category management - requires manage_categories permission
    $routes->group('categories', ['filter' => 'permission:manage_categories'], function($routes) {
        $routes->get('', 'Admin\Categories::index');
        $routes->get('create', 'Admin\Categories::create');
        $routes->post('store', 'Admin\Categories::store');
        $routes->get('edit/(:num)', 'Admin\Categories::edit/$1');
        $routes->post('update/(:num)', 'Admin\Categories::update/$1');
        $routes->get('delete/(:num)', 'Admin\Categories::delete/$1');
    });
    
    // Blog management - requires manage_blogs permission for full access
    $routes->group('blogs', ['filter' => 'permission:manage_blogs'], function($routes) {
        $routes->get('', 'Admin\Blogs::index');
        $routes->get('create', 'Admin\Blogs::create');
        $routes->post('store', 'Admin\Blogs::store');
        $routes->get('view/(:num)', 'Admin\Blogs::view/$1');
        $routes->get('edit/(:num)', 'Admin\Blogs::edit/$1');
        $routes->post('update/(:num)', 'Admin\Blogs::update/$1');
        $routes->get('delete/(:num)', 'Admin\Blogs::delete/$1');
    });
    
    
    $routes->get('blogs/image/(:any)', 'Admin\Blogs::image/$1', ['filter' => 'adminauth']);
    
    // My Blogs 
    $routes->group('my-blogs', ['filter' => 'permission:create_blog,edit_blog'], function($routes) {
        $routes->get('', 'Admin\MyBlogs::index');
        $routes->get('create', 'Admin\MyBlogs::create');
        $routes->post('store', 'Admin\MyBlogs::store');
    });
    
    // My Blogs - Edit 
    $routes->group('my-blogs', ['filter' => 'permission:edit_blog'], function($routes) {
        $routes->get('edit/(:num)', 'Admin\MyBlogs::edit/$1');
        $routes->post('update/(:num)', 'Admin\MyBlogs::update/$1');
    });
    
    // My Blogs - Delete operations (requires delete_blog permission + ownership)
    $routes->group('my-blogs', ['filter' => 'permission:delete_blog'], function($routes) {
        $routes->get('delete/(:num)', 'Admin\MyBlogs::delete/$1');
    });
});
