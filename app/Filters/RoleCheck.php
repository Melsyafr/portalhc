<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class RoleCheck implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
       
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $userRole = session()->get('role');
        if (isset($arguments[0])) {
            if ($userRole !== $arguments[0]) {
                if ($userRole === 'user') {
                    return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini.'); 
                }
                return redirect()->to('/login')->with('error', 'Anda tidak memiliki akses ke halaman ini.'); 
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        
    }
}
