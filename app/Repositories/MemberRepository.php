<?php

namespace App\Repositories;

use App\Model\MemberAddressMeta;
use App\Model\MemberDonationDistribution;
use App\Model\MemberEducationalQualification;
use App\Model\MemberLoanInfo;
use App\Model\MemberMonthlyFeesHistory;
use App\Model\MemberProfile;
use App\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use App\Repositories\Interfaces\MemberRepositoryInterface;


class MemberRepository implements MemberRepositoryInterface
{

   public function getMemberProfileDetailsByKey($search_by,$search){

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
           $data['member_loans'] = MemberLoanInfo::where('loan_member_id',$profile->id)->first();
           $data['member_fees'] = MemberMonthlyFeesHistory::where('fees_member_id',$profile->id)->get();
       }

       $data['profile'] =$profile;

       return $data;
   }
}