<?php

namespace App\Services;

use App\User;
use Exception;
use App\System;

use App\Model\MemberProfile;
use App\Model\Product\ProductMeta;
use DB;



class DashboardService{
    protected $memberRepository;

    public function __construct()
    {
    }


    /**
     * member profile data.
     *
     * @return \Illuminate\Http\Response
     */

    public function totalUser($district_id){
        try {
            $user_count['khatib']=MemberProfile::where('member_type','khatib');
            if($district_id>0){
                $user_count['khatib'] = $user_count['khatib']->where('member_registration_district_id',$district_id);
            }
            $user_count['khatib'] = $user_count['khatib']->count();
            $user_count['imam']=MemberProfile::where('member_type','imam');
            if($district_id>0){
                $user_count['imam'] = $user_count['imam']->where('member_registration_district_id',$district_id);
            }
            $user_count['imam'] = $user_count['imam']->count();
            $user_count['muazzin']=MemberProfile::where('member_type','muazzin');
            if($district_id>0){
                $user_count['muazzin'] = $user_count['muazzin']->where('member_registration_district_id',$district_id);
            }
            $user_count['muazzin'] = $user_count['muazzin']->count();
            return $user_count;
        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something Error. Please check your network connectivity.'];
        }
    }
    public function userLocation($district_id){
        try {
            $location_count['khatib'] = DB::select("select COUNT(DISTINCT ma.meta_member_division_id) AS div_count, COUNT(DISTINCT ma.meta_member_district_id) AS dis_count,COUNT(DISTINCT ma.meta_member_upazilla_id) AS upa_count, COUNT(DISTINCT ma.meta_member_union_id) AS uni_count from `member_address_metas` as `ma` left join `member_profiles` as `mp` on `ma`.`meta_member_id` = `mp`.`id` where `mp`.`member_type` = 'khatib' AND ma.meta_member_address_key = 'current_working_address' group by `ma`.`meta_member_division_id`AND  `ma`.`meta_member_district_id`AND  `ma`.`meta_member_upazilla_id`AND  `ma`.`meta_member_union_id`");

            $location_count['imam'] = DB::select("select COUNT(DISTINCT ma.meta_member_division_id) AS div_count, COUNT(DISTINCT ma.meta_member_district_id) AS dis_count,COUNT(DISTINCT ma.meta_member_upazilla_id) AS upa_count, COUNT(DISTINCT ma.meta_member_union_id) AS uni_count from `member_address_metas` as `ma` left join `member_profiles` as `mp` on `ma`.`meta_member_id` = `mp`.`id` where `mp`.`member_type` = 'imam' AND ma.meta_member_address_key = 'current_working_address' group by `ma`.`meta_member_division_id`AND  `ma`.`meta_member_district_id`AND  `ma`.`meta_member_upazilla_id`AND  `ma`.`meta_member_union_id`");

            $location_count['muazzin'] = DB::select("select COUNT(DISTINCT ma.meta_member_division_id) AS div_count, COUNT(DISTINCT ma.meta_member_district_id) AS dis_count,COUNT(DISTINCT ma.meta_member_upazilla_id) AS upa_count, COUNT(DISTINCT ma.meta_member_union_id) AS uni_count from `member_address_metas` as `ma` left join `member_profiles` as `mp` on `ma`.`meta_member_id` = `mp`.`id` where `mp`.`member_type` = 'muazzin' AND ma.meta_member_address_key = 'current_working_address' group by `ma`.`meta_member_division_id`AND  `ma`.`meta_member_district_id`AND  `ma`.`meta_member_upazilla_id`AND  `ma`.`meta_member_union_id`");

            return $location_count;
        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something Error. Please check your network connectivity!!.'];
        }
    }
    public function userDetailChart($district_id){
        try {
            $user_info = MemberProfile::groupBy('member_type')->select('member_type', DB::raw('count(*) as total'));
            if($district_id>0){
                $user_info = $user_info->where('member_registration_district_id',$district_id);
            }
            $user_info = $user_info->get();
            $user_chart = array();
            foreach ($user_info as $user_infos){
                $result = array($user_infos->member_type,$user_infos->total);
                array_push($user_chart,$result);
            }
            return $user_chart;
        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something Error. Please check your network connectivity!!.'];
        }
    }
    public function paymentDetailChart($district_id){
        try {
            $payment_infos = DB::table('member_monthly_fees_histories as mm')
                            ->selectRaw('mp.member_type, mm.fees_payment_month, SUM(mm.fees_payment_amount) AS total_payment');
                            if($district_id>0){
                                $payment_infos = $payment_infos->where('mp.member_registration_district_id',$district_id);
                            }
            $payment_infos = $payment_infos->leftjoin('member_profiles AS mp','mm.fees_member_id','=','mp.id')
                            ->groupBy('mm.fees_payment_month')
                            ->groupBy('mp.member_type')
                            ->orderBy('mm.fees_payment_month')->get();

            if(count($payment_infos)>0){
                $payment_chart = array();
                $title = ['Month','Khatib','Imam','Muazzin'];
                array_push($payment_chart,$title);
                $collection_fees_payment = collect($payment_infos)->groupBy('fees_payment_month');
                foreach ($collection_fees_payment as $month => $payment_info){
                    $result = array(System::getMonthListByNumber($month),isset($payment_info[0])?$payment_info[0]->total_payment:0,isset($payment_info[1])?$payment_info[1]->total_payment:0,isset($payment_info[2])?$payment_info[2]->total_payment:0);
                    array_push($payment_chart,$result);
                }
            }else{
                $payment_chart = array();
                $title = ['Month','Khatib','Imam','Muazzin'];
                array_push($payment_chart,$title);
//                $value = ['0','0','0','0'];
//                array_push($payment_chart,$value);
            }
            return $payment_chart;
        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something Error. Please check your network connectivity!!.'];
        }
    }

}
