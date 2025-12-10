<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Admin extends BaseController
{
    public function admin()
    {
        echo view('admin/header');
        echo view('admin/sidebar');
        echo view('admin/dashboard');
        echo view('admin/footer');
    }
}
