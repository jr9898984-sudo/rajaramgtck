<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    public function index()
    {
        $data['page'] = "website.content_page";
        return view('admin-main-view')->with($data);
    }
}
