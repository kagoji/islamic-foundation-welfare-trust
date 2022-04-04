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
use App\Model\District;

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
    public function adminDashboard(Request $request)
    {
        $district_id = isset($_GET['district_id'])?$_GET['district_id']:'';
        $user_count = $this->dashboard->totalUser($district_id);
        $location_count = $this->dashboard->userLocation($district_id);
        $user_chart = $this->dashboard->userDetailChart($district_id);
        $payment_chart = $this->dashboard->paymentDetailChart($district_id);
        $all_districts = District::all();

        return view('pages.dashboard',compact('user_chart','user_count','location_count','payment_chart','all_districts'));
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
