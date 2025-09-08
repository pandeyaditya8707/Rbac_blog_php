<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\BlogModel;

class OwnershipFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = \Config\Services::session();
        
        // First check if user is authenticated
        if (!$session->get('admin_logged_in')) {
            $session->setFlashdata('error', 'Please login to access this resource.');
            return redirect()->to('/admin/login');
        }

        // Get the resource ID from the URI
        $uri = $request->getUri();
        $segments = $uri->getSegments();
        
        // Find the ID in the URI 
        $resourceId = null;
        foreach (array_reverse($segments) as $segment) {
            if (is_numeric($segment)) {
                $resourceId = (int)$segment;
                break;
            }
        }

        if (!$resourceId) {
            return; // controller handle kregaa phir
        }

        // Check ownership based on resource type
        $currentUserId = $session->get('admin_id');
        
        // For blog resources
        if (strpos($uri->getPath(), '/blogs/') !== false || strpos($uri->getPath(), '/my-blogs/') !== false) {
            $blogModel = new BlogModel();
            $blog = $blogModel->find($resourceId);
            
            if (!$blog) {
                $session->setFlashdata('error', 'Blog not found.');
                return redirect()->to('/admin/my-blogs');
            }
            
            // For my-blogs routes
            if (strpos($uri->getPath(), '/my-blogs/') !== false) {
                if ($blog['author_id'] !== $currentUserId) {
                    $userPermissions = $session->get('admin_permissions');
                    if (!in_array('manage_blogs', $userPermissions)) {
                        $session->setFlashdata('error', 'You can only access your own content.');
                        return redirect()->to('/admin/my-blogs');
                    }
                }
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
