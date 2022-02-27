<?php

namespace App\Http\Controllers\DivisionalAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DivisionalAdminController extends Controller
{
    /**
     * Admin dashboard
     *
     * @return void
     */
    public function adminDashboard()
    {
        return view('pages.blank');
    }
}
