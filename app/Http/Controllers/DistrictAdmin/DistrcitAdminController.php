<?php

namespace App\Http\Controllers\DistrictAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\DistrictDashboardService;
use App\System;
use App\User;
use Illuminate\Support\Facades\Auth;
use App\Model\MemberProfile;
use DB;
use App\Model\MemberAddressMeta;

class DistrcitAdminController extends Controller
{
    /**
     * Admin dashboard
     *
     * @return void
     */

    public function __construct(Request $request, DistrictDashboardService $dashboardService)
    {
        $this->page_title = $request->route()->getName();
        $this->dashboard = $dashboardService;
    }

    public function adminDashboard()
    {
        //return view('pages.dashboard');
        $user = Auth::user();
        $district_id = $user->assign_district_id;
        $user_count = $this->dashboard->totalUser($district_id);
        $location_count = $this->dashboard->userLocation($district_id);
        $user_chart = $this->dashboard->userDetailChart($district_id);
        $payment_chart = $this->dashboard->paymentDetailChart($district_id);

        return view('pages.district-dashboard',compact('user_chart','user_count','location_count','payment_chart'));
    }
}
