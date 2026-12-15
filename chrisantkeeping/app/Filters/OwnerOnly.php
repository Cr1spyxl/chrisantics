<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

final class OwnerOnly implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = service('session');
        $last = (int) $session->get('owner_last_activity');
        if ($session->get('owner_id') && $last > 0 && time() - $last <= 1800) {
            $session->set('owner_last_activity', time());
            return null;
        }

        $session->remove(['owner_id', 'owner_last_activity']);
        return redirect()->to('/login')->with('error', 'Please sign in to continue.');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $response->setHeader('Cache-Control', 'private, no-store, max-age=0');
        $response->setHeader('Pragma', 'no-cache');
    }
}
