<?php

namespace App\Services;

use App\Models\MemberProfile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\User;
use Illuminate\Support\Facades\Log;

class AuthService{

    public function authPostLoginService($request) {

        $credentials = [
            'email' => $request->input('email'),
            'password'=>$request->input('password'),
            'user_status'=> 'active'
        ];

        if (Auth::attempt($credentials)) {
            if(in_array('/'.Auth::user()->user_type,['/administrator','/divisional-administrator','/district-administrator'])){
                $user = User::find(Auth::user()->id);
                Auth::login($user);
                return ['status' => true, 'message' => 'Login Successful !'];
            }else {
                Auth::logout();
                User::LogInStatusUpdate("logout");
                return ['status' => false, 'message' => "Sorry, You don't have permission to access this page."];
            }
        } else {

            return ['status' => false, 'message' => "Incorrect combinations.Please try again."];
        }
    }

    public function registrationCustomerVendorService($request){

        $now = date('Y-m-d H:i:s');

      
        $registration = array(
            'member_name' => ucwords($request->get('member_name')),
            'member_type' => $request->get('member_type'),
            'member_profile_image' => '',
            'member_number' => $request->get('member_number'),
            'member_registration_date' => $now,
            'member_registration_district' => $request->get('member_registration_district'),
            'member_registration_district_id' => $request->get('member_registration_district_id'),
            'member_registration_upazilla' => $request->get('member_registration_upazilla'),
            'member_registration_upazilla_id' => $request->get('member_registration_upazilla_id'),
            'member_registration_union' => $request->get('member_registration_union'),
            'member_registration_union_id' => $request->get('member_registration_union_id'),
            'current_work_mosque_name' => $request->get('current_work_mosque_name'),
            'membership_registration_mosque_name' => $request->get('membership_registration_mosque_name'),
            'member_nid' => $request->get('member_nid'),
            'member_mobile_number' => $request->get('member_mobile_number'),
            'member_social_account' => $request->get('member_social_account'),
            'member_social_account_link' => $request->get('member_social_account_link'),
            'member_education_type' => $request->get('member_education_type'),
            'member_is_trained_up' => $request->get('member_is_trained_up'),
            'traning_center_name' => $request->get('traning_center_name'),
            'training_team_member' => $request->get('training_team_member'),
            'training_roll_number' => $request->get('training_roll_number'),
            'member_monthly_fees_start_date' => $request->get('member_monthly_fees_start_date'),
            'member_monthly_fees_amount' => $request->get('member_monthly_fees_amount'),
            'created_by' => Auth::user()->user_name,
            'created_id' => Auth::user()->id,
            'created_at' => $now,
            'updated_at' => $now,
        );

        try {

            $registration_response = User::create($registration);

            $user_profile=array(
                'member_name	' => $registration_response->user_name,
                'member_type' => $registration_response->member_type,
                'member_profile_image' => $registration_response->member_profile_image,
                'member_number' => $registration_response->member_number,
                'member_registration_date' => $registration_response->created_at,
                'created_at' => $now,
                'updated_at' => $now,
            );
            $profile= MemberProfile::create($user_profile);
           // $profile = DB::table('customer_profiles')->insert($user_profile);
            if ($profile) {
                return ['status' => true, 'message' => 'You have successfully registered.Wait For Admin Approval. !'];
            }
        } catch(\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();

            return ['status' => false, 'message' => 'Duplicate email or something is wrong on user registration ! Please try again..'];
        }

    }
}