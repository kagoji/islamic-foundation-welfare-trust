<?php

namespace App\Http\Controllers\DistrictAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DistrcitAdminController extends Controller
{
    /**
     * Admin dashboard
     *
     * @return void
     */
    public function adminDashboard()
    {
        //return view('pages.dashboard');
        return view('pages.blank');
    }
}
