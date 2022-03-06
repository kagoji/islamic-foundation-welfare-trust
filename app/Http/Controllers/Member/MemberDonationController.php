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
                $data['donations'] = MemberDonationDistribution::where('donation_member_id',  $data['profile']->id)->get();
            }
        }
        $data['member_id'] = Crypt::encryptString(isset($data['profile']) ? $data['profile']->id : '');
        $getPrefix= Request()->route()->getPrefix();
        $prefix = !empty($getPrefix)? $getPrefix : Auth::user()->user_type;
        $data['prefix'] = $prefix;
        
        return view('pages.donation', $data);
    }

    public function saveMemberProfileDonation(MemberDonationRequest $request, $encrypt_member_id)
    {
        try {
            $member_id =  Crypt::decryptString($encrypt_member_id);
            $memberRegistration = $this->memberRegistrationService->memberProfileDonationSubmitProcess($request, $member_id);

            if($memberRegistration['status']){
                return redirect()->back()->with('message', $memberRegistration['message']);
            }else return redirect()->back()->with('errormessage', $memberRegistration['message']) ;

        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage', $e->getMessage());
        }
    }
}
