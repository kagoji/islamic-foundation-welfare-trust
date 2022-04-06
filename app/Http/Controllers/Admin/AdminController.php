<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use App\Services\UserRegistrationService;
use App\System;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Model\MemberProfile;
use DB;
use App\Model\MemberAddressMeta;
use App\Model\District;
use App\Model\Division;
use App\Http\Requests\userRegistrationRequest;

class AdminController extends Controller
{
    protected $userRegistrationService;
    /**
     * __construct
     *
     * @param  mixed $request
     * @return void
     */
    public function __construct(Request $request, DashboardService $dashboardService, UserRegistrationService $userRegistrationService)
    {
        $this->page_title = $request->route()->getName();
        $this->dashboard = $dashboardService;
        $this->userRegistrationService = $userRegistrationService;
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

    public function UserManagement()
    {
        $getPrefix= Request()->route()->getPrefix();
        $prefix = !empty($getPrefix)? $getPrefix : Auth::user()->user_type;
        $data['all_divisions'] = Division::all();

        $data['prefix'] = $prefix;

        $data['page_title'] = $this->page_title;
        if (isset($_REQUEST['tab']) && !empty($_REQUEST['tab'])) {
            $tab = $_REQUEST['tab'];
        } else {
            $tab = 'create_user';
        }
        $data['tab'] = $tab;
        $data['user_info'] = \App\User::all();
        if(\Auth::user()->user_type=='admin'){
            $data['block_users'] = \App\User::where('user_status','deactive')->get();
            $data['active_users'] = \App\User::where('user_status','active')->get();
//            $data['roles'] = \DB::table('roles')->whereNotIn('name',['admin'])->get();
        }else{
            $data['block_users'] = \App\User::where('user_status','deactive')->whereNotIn('user_type',['admin','admin-staff'])->get();
            $data['active_users'] = \App\User::where('user_status','active')->whereNotIn('user_type',['admin','admin-staff'])->get();
//            $data['roles'] = \DB::table('roles')->whereNotIn('name',['admin','admin-staff'])->get();
        }

//        $data['permissions'] = \DB::table('permissions')->get();
//        return $data;

        return view('pages.user-management',$data);
    }

    public function userProfileSave(userRegistrationRequest $request){
        try {
//            return 'sdsdsd';

            $userRegistration = $this->userRegistrationService->userRegistrationSubmitProcess($request);

            if($userRegistration['status']){

//                $encrypt_member_id = Crypt::encryptString($userRegistration['member']->id);
//                return redirect(Request()->route()->getPrefix(). '/member/profile/details/' . $encrypt_member_id)->with('message', $userRegistration['message']);
                return redirect()->back()->with('message', $userRegistration['message']);
            }else return redirect()->back()->with('errormessage', $userRegistration['message']) ;


        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage', $e->getMessage());
        }
    }

    public function ChangeUserStatus($user_id, $status)
    {
        $now = date('Y-m-d H:i:s');
        $update = \App\User::where('id', $user_id)
            ->update(array(
                'user_status' => $status,
                'updated_at' => $now
            ));
        if ($update) {
            \App\System::EventLogWrite('update,user status '.$user_id,$status);
            echo 'User update successfully.';
        } else {
            echo 'User did not update.';
        }
    }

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
