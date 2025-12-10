<?php

namespace App\Controllers;

class Page extends BaseController
{
    public function activities(): string
    {
        return view('pages/activitydetail');
    }

    public function detail_service(): string
    {
        return view('pages/service');
    }

    public function about_detail(): string
    {
        return view('pages/aboutdetail');
    }

    public function pendaftaran(): string
    {
        return view('pages/daftar');
}
}