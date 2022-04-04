<?php

namespace App\Repositories;

use App\Model\MemberAddressMeta;
use App\Model\MemberDonationDistribution;
use App\Model\MemberEducationalQualification;
use App\Model\MemberWorkingExperience;
use App\Model\MemberLoanInfo;
use App\Model\MemberLoanPaymentHistory;
use App\Model\MemberMonthlyFeesHistory;
use App\Model\MemberProfile;
use App\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use App\Repositories\Interfaces\MemberRepositoryInterface;


class MemberRepository implements MemberRepositoryInterface
{

   public function getMemberProfileDetailsByKey($search_by,$search){
//       return 'dfdfdf';

       if($search_by=='mobile'){
            $profile= MemberProfile::where('member_mobile_number',$search)->first();
       }elseif($search_by=='nid'){
            $profile= MemberProfile::where('member_nid',$search)->first();
       }else{
            $profile= MemberProfile::where('member_number',$search)->first();
       }
       
       if(isset($profile->id)){
           $data['member_meta'] = MemberAddressMeta::where('meta_member_id',$profile->id)->get();
           $data['member_education'] = MemberEducationalQualification::where('education_member_id',$profile->id)->get();
           $data['member_experience'] = MemberWorkingExperience::where('exp_member_id',$profile->id)->orderBy('exp_member_start_at','DESC')->get();
           $data['member_loans'] = MemberLoanInfo::where('loan_member_id',$profile->id)->get();
           $data['member_donations'] = MemberDonationDistribution::where('donation_member_id',$profile->id)->orderBy('id','desc')->get();
           $data['member_fees'] = MemberMonthlyFeesHistory::where('fees_member_id',$profile->id)->get();
           if(!empty($data['member_loans'])&& count($data['member_loans'])>0){
                $loan_hostory = array();
               foreach($data['member_loans'] as $key => $loan){
                    $history = MemberLoanPaymentHistory::where('loan_info_id',$loan->id)->where('loan_payment_member_id',$profile->id)->get();
                    $loan_hostory[$loan->id][]=$history;
               }
               $data['loan_hostory'] = $loan_hostory;
           }
       }

       $data['profile'] =$profile;

       return $data;
   }

   public function getMemberProfileDetailsByMemberID($member_id){

     $profile= MemberProfile::where('id',$member_id)->first();
     
     if(isset($profile->id)){
         $data['member_address'] = MemberAddressMeta::where('meta_member_id',$profile->id)->get();
         $data['member_education'] = MemberEducationalQualification::where('education_member_id',$profile->id)->get();
         $data['member_experience'] = MemberWorkingExperience::where('exp_member_id',$profile->id)->get();
         $data['member_loans'] = MemberLoanInfo::where('loan_member_id',$profile->id)->get();
         $data['member_donations'] = MemberDonationDistribution::where('donation_member_id',$profile->id)->orderBy('id','desc')->get();
         $data['member_fees'] = MemberMonthlyFeesHistory::where('fees_member_id',$profile->id)->get();
         if(!empty($data['member_loans'])&& count($data['member_loans'])>0){
              $loan_hostory = array();
             foreach($data['member_loans'] as $key => $loan){
                  $history = MemberLoanPaymentHistory::where('loan_info_id',$loan->id)->where('loan_payment_member_id',$profile->id)->get();
                  $loan_hostory[$loan->id][]=$history;
             }
             $data['loan_hostory'] = $loan_hostory;
         }
     }

     $data['profile'] =$profile;

     return $data;
 }
}