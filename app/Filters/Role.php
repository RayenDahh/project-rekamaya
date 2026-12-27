<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

// Pengganti wajibRole() dan guard.php
class Role implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = session()->get('user');
        if ($user && in_array($user['role'], $arguments ?? [], true)) {
            return null;
        }

        if (str_starts_with(trim($request->getUri()->getRoutePath(), '/'), 'api/')) {
            return service('response')->setStatusCode($user ? 403 : 401)->setJSON([
                'ok'    => false,
                'pesan' => $user ? 'Akses ditolak.' : 'Silakan login terlebih dahulu.',
            ]);
        }

        if (! $user) {
            $query = (string) $request->getUri()->getQuery();
            $next  = basename($request->getUri()->getRoutePath()) . ($query !== '' ? '?' . $query : '');

            return redirect()->to(base_url('login.html') . '?next=' . rawurlencode($next));
        }

        return redirect()->to(base_url('index.html'));
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
