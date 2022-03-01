<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    
    /**
     * __construct
     *
     * @param  mixed $request
     * @return void
     */
    public function __construct(Request $request)
    {
        $this->page_title = $request->route()->getName();
    }

        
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
        dd($request->all());
    }
    
    /**
     * searchProfile
     *
     * @return void
     */
    public function searchProfile()
    {
        return view('pages.profile_search');
    }
    
    /**
     * getProfile
     *
     * @return void
     */
    public function getProfile(Request $request){
        $nid = $request->input('nid');
        $mobile = $request->input('mobile');

        $member = User::where('user_mobile_number', $mobile)->where('user_nid', $nid)->first();
        if(isset($member)){
            return response()->json($member);
        }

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
