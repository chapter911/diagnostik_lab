<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class PermissionFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('is_logged_in')) {
            return redirect()->to('/login')->with('warning', 'Silakan login terlebih dahulu.');
        }

        helper('access');

        if (!empty($arguments)) {
            $menuSlug = $arguments[0] ?? '';
            $action   = $arguments[1] ?? 'view';

            if (!has_access($menuSlug, $action)) {
                return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki hak akses (' . strtoupper($action) . ') untuk menu ' . $menuSlug . '.');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
