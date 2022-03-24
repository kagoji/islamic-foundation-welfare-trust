<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use App\System;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Model\MemberProfile;
use DB;
use App\Model\MemberAddressMeta;

class AdminController extends Controller
{
    
    /**
     * __construct
     *
     * @param  mixed $request
     * @return void
     */
    public function __construct(Request $request, DashboardService $dashboardService)
    {
        $this->page_title = $request->route()->getName();
        $this->dashboard = $dashboardService;
    }

        
    /**
     * Admin dashboard
     *
     * @return void
     */
    public function adminDashboard()
    {
        $user_count = $this->dashboard->totalUser();
        $location_count = $this->dashboard->userLocation();
        $user_chart = $this->dashboard->userDetailChart();
        $payment_chart = $this->dashboard->paymentDetailChart();

        return view('pages.dashboard',compact('user_chart','user_count','location_count','payment_chart'));
    }
    
    /**
     * Show admin login page for admin
     * checked Auth user, if failed get user data according to email.
     * checked user type, if "admin" redirect to dashboard
     * or redirect to login.
     * @return void
    */
    
    public function memberRegister()
    {
        $data['page_title'] = $this->page_title;
        //return view('pages.member-reg-details',$data);
        return view('pages.registration',$data);
    }
    
    /**
     * createMemberProfile
     *
     * @param  mixed $request
     * @return void
     */
    public function createMemberProfile(Request $request)
    {
        //dd($request->all());
    }
    
    /**
     * searchProfile
     *
     * @return void
     */
    public function searchProfile()
    {
        //return view('pages.profile_search');
    }

    
    /**
     * memberProfiles
     *
     * @return void
     */
    public function memberProfiles()
    {
        return view('pages.profiles');
    }
}
