<?php

namespace App\Controllers;

use App\Models\CoofficeModel;

class CoofficeController extends BaseController
{
    function __construct()
    {
        $model  = new CoofficeModel();
    }

    public function simpan()
    {
        return "saya dari simpan";
    }

    public function cooffice()
    {
        return view('admin/Cooffice/index');
    }
}
