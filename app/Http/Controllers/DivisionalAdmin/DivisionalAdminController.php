<?php

namespace App\Http\Controllers\DivisionalAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\DivisionDashboardService;
use App\System;
use App\User;
use Illuminate\Support\Facades\Auth;
use App\Model\MemberProfile;
use DB;
use App\Model\MemberAddressMeta;

class DivisionalAdminController extends Controller
{
    /**
     * Admin dashboard
     *
     * @return void
     */

    public function __construct(Request $request, DivisionDashboardService $dashboardService)
    {
        $this->page_title = $request->route()->getName();
        $this->dashboard = $dashboardService;
    }

    public function adminDashboard()
    {
        $user_count = $this->dashboard->totalUser();
        $location_count = $this->dashboard->userLocation();
        $user_chart = $this->dashboard->userDetailChart();
        $payment_chart = $this->dashboard->paymentDetailChart();

        return view('pages.division-dashboard',compact('user_chart','user_count','location_count','payment_chart'));
    }
}
