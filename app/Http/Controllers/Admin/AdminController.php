<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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
        $user_count['khatib']=MemberProfile::where('member_type','khatib')->count();
        $user_count['imam']=MemberProfile::where('member_type','imam')->count();
        $user_count['muazzin']=MemberProfile::where('member_type','muazzin')->count();
        $location_count['khatib'] = DB::select("select COUNT(DISTINCT ma.meta_member_division_id) AS div_count, COUNT(DISTINCT ma.meta_member_district_id) AS dis_count,COUNT(DISTINCT ma.meta_member_upazilla_id) AS upa_count, COUNT(DISTINCT ma.meta_member_union_id) AS uni_count from `member_address_metas` as `ma` left join `member_profiles` as `mp` on `ma`.`meta_member_id` = `mp`.`id` where `mp`.`member_type` = 'khatib' AND ma.meta_member_address_key = 'current_working_address' group by `ma`.`meta_member_division_id`AND  `ma`.`meta_member_district_id`AND  `ma`.`meta_member_upazilla_id`AND  `ma`.`meta_member_union_id`");

        $location_count['imam'] = DB::select("select COUNT(DISTINCT ma.meta_member_division_id) AS div_count, COUNT(DISTINCT ma.meta_member_district_id) AS dis_count,COUNT(DISTINCT ma.meta_member_upazilla_id) AS upa_count, COUNT(DISTINCT ma.meta_member_union_id) AS uni_count from `member_address_metas` as `ma` left join `member_profiles` as `mp` on `ma`.`meta_member_id` = `mp`.`id` where `mp`.`member_type` = 'imam' AND ma.meta_member_address_key = 'current_working_address' group by `ma`.`meta_member_division_id`AND  `ma`.`meta_member_district_id`AND  `ma`.`meta_member_upazilla_id`AND  `ma`.`meta_member_union_id`");

        $location_count['muazzin'] = DB::select("select COUNT(DISTINCT ma.meta_member_division_id) AS div_count, COUNT(DISTINCT ma.meta_member_district_id) AS dis_count,COUNT(DISTINCT ma.meta_member_upazilla_id) AS upa_count, COUNT(DISTINCT ma.meta_member_union_id) AS uni_count from `member_address_metas` as `ma` left join `member_profiles` as `mp` on `ma`.`meta_member_id` = `mp`.`id` where `mp`.`member_type` = 'muazzin' AND ma.meta_member_address_key = 'current_working_address' group by `ma`.`meta_member_division_id`AND  `ma`.`meta_member_district_id`AND  `ma`.`meta_member_upazilla_id`AND  `ma`.`meta_member_union_id`");

        $user_info = MemberProfile::groupBy('member_type')->select('member_type', DB::raw('count(*) as total'))->get();
        $user_chart = array();
        foreach ($user_info as $user_infos){
            $result = array($user_infos->member_type,$user_infos->total);
            array_push($user_chart,$result);
        }

        $payment_infos = DB::select("SELECT mp.member_type, mm.fees_payment_month, SUM(mm.fees_payment_amount) AS total_payment FROM member_monthly_fees_histories AS mm
                            LEFT JOIN member_profiles AS mp ON mm.fees_member_id = mp.id
                            GROUP BY mm.fees_payment_month, mp.member_type
                            ORDER BY mm.fees_payment_month");

        if(count($payment_infos)>0){

            $payment_chart = array();
            $title = ['Month','Khatib','Imam','Muazzin'];
            array_push($payment_chart,$title);
            $collection_fees_payment = collect($payment_infos)->groupBy('fees_payment_month');
            foreach ($collection_fees_payment as $month => $payment_info){


                    $result = array(System::getMonthListByNumber($month),isset($payment_info[0])?$payment_info[0]->total_payment:0,isset($payment_info[1])?$payment_info[1]->total_payment:0,isset($payment_info[2])?$payment_info[2]->total_payment:0);
                    //print_r($result);
                    array_push($payment_chart,$result);
                }
            }




//        echo '<pre>';
//        print_r($collection_fees_payment);exit;
//        return $payment_chart;


//        exit;
//        return $payment_chart;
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
