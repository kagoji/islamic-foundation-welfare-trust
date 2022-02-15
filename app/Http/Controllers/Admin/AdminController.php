<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{

    public function __construct(Request $request)
    {
        $this->page_title = $request->route()->getName();
    }
    public function index()
    {
        //return view('pages.dashboard');
        return view('pages.blank');
    }

    public function showLoginForm()
    {
        return view('pages.auth.login');
    }
}
