<?php

namespace App\Services;

use App\Model\MemberAddressMeta;
use App\User;
use Exception;
use App\System;
use Illuminate\Support\Str;

use App\Model\MemberProfile;
use App\Model\Product\ProductMeta;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\MemberRepositoryInterface;


class MemberRegistrationService{
    protected $memberRepository;

    public function __construct(MemberRepositoryInterface $memberRepository)
    {
        $this->memberRepository = $memberRepository;
    }

    
    /**
     * member Registration Submit Process.
     *
     * @return \Illuminate\Http\Response
     */

    public function memberRegistrationSubmitProcess($request){
        try {
            
            if (!empty($request->file('member_profile_image'))) {

                $image = $request->file('member_profile_image');
                $img_location = $image->getRealPath();
                $img_ext = $image->getClientOriginalExtension();
                $user_profile_image = User::memberProfileImageUpload($img_location,$request->member_registration_district,$img_ext);
                System::EventLogWrite('Member Registration: Profile Image URL ',$user_profile_image);
            } else {
                $user_profile_image='';
            }

            DB::beginTransaction();

            #MemeberNumberGenerate
            $member_addressCode = implode('', $request->digits);
            $existiing_count = MemberProfile::where('member_registration_division_id',$request->division)
            ->where('member_registration_district_id',$request->district)
            ->where('member_registration_upazilla_id',$request->upazila)
            ->where('member_registration_union_id',$request->union)->count();

            $member_number_gen = str_pad(($existiing_count+1), 4, '0', STR_PAD_LEFT);
            $member_registrationNmeuber = $member_addressCode.$member_number_gen;

            System::EventLogWrite('Member Registration: Number generate ',$member_registrationNmeuber);


            $memberProfile = new MemberProfile();
            $memberProfile->member_name = trim($request->member_name);
            $memberProfile->member_type = $request->member_type;
            $memberProfile->member_number = $member_registrationNmeuber;
            $memberProfile->member_profile_image = $user_profile_image;
            $memberProfile->member_registration_date = date('Y-m-d',strtotime($request->member_registration_date));
            $memberProfile->member_registration_division = $request->member_registration_division;
            $memberProfile->member_registration_division_id = $request->division;
            $memberProfile->member_registration_district = $request->member_registration_district;
            $memberProfile->member_registration_district_id = $request->district;
            $memberProfile->member_registration_upazilla = $request->member_registration_upazilla;
            $memberProfile->member_registration_upazilla_id = $request->upazila;
            $memberProfile->member_registration_union = $request->member_registration_union;
            $memberProfile->member_registration_union_id = $request->union;
            $memberProfile->current_work_mosque_name = $request->current_work_mosque_name;
            $memberProfile->membership_registration_mosque_name = $request->membership_registration_mosque_name;
            $memberProfile->member_nid = $request->member_nid;
            $memberProfile->member_mobile_number = '880'.substr($request->member_mobile_number,-10);
            $memberProfile->member_social_account = $request->member_social_account;
            $memberProfile->member_social_account_link = $request->member_social_account_link;
            $memberProfile->member_monthly_fees_start_date = $memberProfile->member_registration_date;
            $memberProfile->created_by = Auth::user()->user_name;
            $memberProfile->created_id = Auth::user()->id;
            $memberProfile->created_district = !empty(Auth::user()->assign_district)?Auth::user()->assign_district:'system';
            $memberProfile->created_district_id = !empty(Auth::user()->assign_district_id)?Auth::user()->assign_district_id:-1;
            $memberProfile->save();

         

            System::EventLogWrite('Member Registration: Basic Profile',json_encode($memberProfile));

            $memberAddreessMeta = new MemberAddressMeta();
            $memberAddreessMeta->meta_member_id = $memberProfile->id;
            $memberAddreessMeta->meta_member_name = $memberProfile->member_name;
            $memberAddreessMeta->meta_member_address_key = 'registration_working_address';
            $memberAddreessMeta->meta_member_division = $memberProfile->member_registration_division;
            $memberAddreessMeta->meta_member_division_id = $memberProfile->member_registration_division_id;

            $memberAddreessMeta->meta_member_district = $memberProfile->member_registration_district;
            $memberAddreessMeta->meta_member_district_id = $memberProfile->member_registration_district_id;

            $memberAddreessMeta->meta_member_upazilla = $memberProfile->member_registration_upazilla;
            $memberAddreessMeta->meta_member_upazilla_id = $memberProfile->member_registration_upazilla_id;

            $memberAddreessMeta->meta_member_upazilla = $memberProfile->member_registration_upazilla;
            $memberAddreessMeta->meta_member_upazilla_id = $memberProfile->member_registration_upazilla_id;

            $memberAddreessMeta->meta_member_union = $memberProfile->member_registration_union;
            $memberAddreessMeta->meta_member_union_id = $memberProfile->member_registration_union_id;

            $memberAddreessMeta->meta_member_thana = $request->meta_member_thana;
            $memberAddreessMeta->meta_member_post_office = $request->meta_member_post_office;
            $memberAddreessMeta->meta_member_village = $request->meta_member_village;

            $memberAddreessMeta->created_by = Auth::user()->user_name;
            $memberAddreessMeta->created_id = Auth::user()->id;
            $memberAddreessMeta->created_district = !empty(Auth::user()->assign_district)?Auth::user()->assign_district:'system';
            $memberAddreessMeta->created_district_id = !empty(Auth::user()->assign_district_id)?Auth::user()->assign_district_id:-1;
            $memberAddreessMeta->save();

            System::EventLogWrite('Member Registration: Registration Address Meta',json_encode($memberAddreessMeta));


            #UpdateCaseStatus
            DB::commit();
            return ['status' => true, 'message' => 'Member Registration SuccessFully completed. Now update others information.', 'member'=>$memberProfile];
           
        } catch (\Exception $e) {
            DB::rollBack();
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Registration not completed. Please check your network connectivity!!.'];
        }
    }

  
}
