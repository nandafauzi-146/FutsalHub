<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        return redirect()->to(session()->get('role') === 'admin' ? '/admin' : '/lapangan');
    }
}