<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Requests\MemberDonationRequest;
use App\Model\MemberDonationDistribution;
use App\Model\MemberMonthlyFeesHistory;
use App\Services\MemberProfileService;
use App\Services\MemberRegistrationService;
use App\System;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use App\Model\MemberProfile;

class MemberDonationController extends Controller
{
    protected $memberProfileService;
    protected $memberRegistrationService;

    public function __construct(MemberProfileService $memberProfileService, MemberRegistrationService $memberRegistrationService)
    {
        $this->page_title = request()->route()->getName() ?? request()->route()->getName();
        System::AccessLogWrite();
        $getPrefix = Request()->route()->getPrefix();
        $this->prefix = !empty($getPrefix) ? $getPrefix : (Auth::check() ? Auth::user()->user_type : '');
        $this->memberProfileService = $memberProfileService;
        $this->memberRegistrationService = $memberRegistrationService;
    }

    public function memberDonationPage()
    {
        if(isset($_REQUEST['search_by'])&& !empty($_REQUEST['search_by']) && isset($_REQUEST['search']) && !empty($_REQUEST['search'])){
            $profile_data = $this->memberProfileService->getMemberProfileDetailsBySearch($_REQUEST['search_by'],trim($_REQUEST['search']));
            if(isset($profile_data['status']) && $profile_data['status'] == true){
                $data['profile'] = isset($profile_data['data']['profile'])?$profile_data['data']['profile']:'';
                $data['donations'] = MemberDonationDistribution::where('donation_member_id',  $data['profile']->id)->orderBy('created_at','desc')->get();
            }
        }
        $data['member_id'] = Crypt::encryptString(isset($data['profile']) ? $data['profile']->id : '');
        $getPrefix= Request()->route()->getPrefix();
        $prefix = !empty($getPrefix)? $getPrefix : Auth::user()->user_type;
        $data['prefix'] = $prefix;
        $data['page_title'] = $this->page_title;
        return view('pages.donation', $data);
    }

    public function saveMemberProfileDonation(MemberDonationRequest $request)
    {
        try {
          
            $member_id =  Crypt::decryptString($request->encrypt_member_id);
            $memberProfile = MemberProfile::where('id',$member_id)->first();
            $loginUser = Auth::user();
            if($loginUser->user_type == 'administrator' || $memberProfile->member_registration_district_id == $loginUser->assign_district_id ) {
                $memberDonation = $this->memberRegistrationService->memberProfileDonationSubmitProcess($request, $member_id);

                if ($memberDonation['status']) {
                    return redirect()->back()->with('message', $memberDonation['message']);
                } else return redirect()->back()->with('errormessage', $memberDonation['message']);
            }else return redirect()->back()->with('errormessage', 'Not eligible !') ;

        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage', $e->getMessage());
        }
    }
}
