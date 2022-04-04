<?php

namespace App\Http\Controllers\Member;

use App\System;
use App\Model\Division;
use App\Model\MemberProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Model\MemberAddressMeta;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

use App\Services\MemberProfileService;
use App\Http\Requests\MemberAddressRequest;
use App\Services\MemberRegistrationService;
use App\Http\Requests\MemberDonationRequest;
use App\Http\Requests\MemberEducationRequest;
use App\Http\Requests\MemberBasicUpdateRequest;
use App\Http\Requests\MemberRegistrationRequest;
use App\Http\Requests\MemberExperienceRequest;


class MemberRegistrationController extends Controller
{
    protected $memberRegistrationService;


    public function __construct(MemberRegistrationService $memberRegistrationService)
    {
        $this->page_title = request()->route()->getName() ?? request()->route()->getName();
        System::AccessLogWrite();
        $getPrefix = Request()->route()->getPrefix();
        $this->prefix = !empty($getPrefix) ? $getPrefix : (Auth::check() ? Auth::user()->user_type : '');

        $this->memberRegistrationService= $memberRegistrationService;
    }

    /**
     * Member Registration Page.
     *
     * @return \Illuminate\Http\Response
     */

     public function memberRegistrationPage(){        

        $getPrefix= Request()->route()->getPrefix();
        $prefix = !empty($getPrefix)? $getPrefix : Auth::user()->user_type;
        $data['all_divisions'] = Division::all();

        $data['prefix'] = $prefix;
        $data['page_title'] = $this->page_title;
        return view('pages.registration',$data);
     }

     /**
     * Member Registration Page.
     *
     * @return \Illuminate\Http\Response
     */

    public function memberRegistrationSubmit(MemberRegistrationRequest $request){
         
        try {
            
            $memberRegistration = $this->memberRegistrationService->memberRegistrationSubmitProcess($request);

            if($memberRegistration['status']){
                
                $encrypt_member_id = Crypt::encryptString($memberRegistration['member']->id);
                return redirect(Request()->route()->getPrefix(). '/member/profile/details/' . $encrypt_member_id)->with('message', $memberRegistration['message']);
            
            }else return redirect()->back()->with('errormessage', $memberRegistration['message']) ;


        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage', $e->getMessage());
        }

     }

     /**
     * Member Details Page.
     *
     * @return \Illuminate\Http\Response
     */

    public function memberProfileDetails($encrypt_member_id){
        
        try {
            $member_id = Crypt::decryptString($encrypt_member_id);


            $profile_data = $this->memberRegistrationService->getMemberProfileDetailsByID($member_id);
            if(isset($profile_data['status']) && $profile_data['status'] == true){
                $data['profile'] = isset($profile_data['data']['profile'])?$profile_data['data']['profile']:'';
                $data['member_address'] = isset($profile_data['data']['member_address'])?$profile_data['data']['member_address']:'';
                $data['member_education'] = isset($profile_data['data']['member_education'])?$profile_data['data']['member_education']:'';
                $data['member_experience'] = isset($profile_data['data']['member_experience'])?$profile_data['data']['member_experience']:'';

     
                #AddressMeta
                $member_meta = isset($profile_data['data']['member_address'])?$profile_data['data']['member_address']:'';
                $member_meta_address_collection = collect($member_meta)->groupBy('meta_member_address_key');

                if(isset($member_meta_address_collection['current_working_address']))
                    $data['current_working_address'] = collect($member_meta_address_collection['current_working_address']);
                if(isset($member_meta_address_collection['permanent_address']))
                    $data['permanent_address'] = collect($member_meta_address_collection['permanent_address']);

                if(isset($member_meta_address_collection['present_address']))
                    $data['present_address'] = collect($member_meta_address_collection['present_address']);

                if(isset($member_meta_address_collection['registration_working_address']))
                    $data['registration_working_address'] = collect($member_meta_address_collection['registration_working_address']);

            }

            if (isset($_REQUEST['tab']) && !empty($_REQUEST['tab'])) {
                $tab = $_REQUEST['tab'];
            } else {
                $tab = 'profile';
            }
            $data['tab'] = $tab;

            $data['member_id'] = $encrypt_member_id;
            $data['all_divisions'] = Division::all();
            $getPrefix= Request()->route()->getPrefix();
            $prefix = !empty($getPrefix)? $getPrefix : Auth::user()->user_type;
           

            $data['prefix'] = $prefix;
            $data['page_title'] = $this->page_title;
//            return $data['member_experience'];
            return view('pages.member-reg-details', $data);

        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage', $e->getMessage());
        }

    }

    /**
     * Member Basic Update.
     *
     * @return \Illuminate\Http\Response
     */
    public function saveMemberProfileDetailsBasic(MemberBasicUpdateRequest $request)
    {
        try {
            $member_id =  Crypt::decryptString($request->encrypt_member_id);
            $memberRegistration = $this->memberRegistrationService->memberProfileBasicUpdateProcess($request, $member_id);

            if($memberRegistration['status']){
                return redirect(Request()->route()->getPrefix() . '/member/profile/details/'.$request->encrypt_member_id.'?tab=profile')->with('message', $memberRegistration['message']);
            }else return redirect(Request()->route()->getPrefix() . '/member/profile/details/'.$request->encrypt_member_id.'?tab=profile')->with('errormessage', $memberRegistration['message']) ;

        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return  redirect(Request()->route()->getPrefix() . '/member/profile/details/'.$request->encrypt_member_id.'?tab=profile')->with('errormessage', $e->getMessage());
        }
        
    }

    /**
     * Member Address Update.
     *
     * @return \Illuminate\Http\Response
     */
    public function saveMemberProfileAddressDetails(MemberAddressRequest $request)
//    public function saveMemberProfileAddressDetails(Request $request)
    {
//        echo '<pre>';
//        print_r($request->all());
//        exit();
        try {


            $member_id =  Crypt::decryptString($request->encrypt_member_id);
            $memberRegistration = $this->memberRegistrationService->memberProfileAddressDetailsSubmitProcess($request, $member_id);

            if($memberRegistration['status']){
                return redirect(Request()->route()->getPrefix() . '/member/profile/details/'.$request->encrypt_member_id.'?tab=address')->with('message', $memberRegistration['message']);
            }else return redirect(Request()->route()->getPrefix() . '/member/profile/details/'.$request->encrypt_member_id.'?tab=address')->with('errormessage', $memberRegistration['message']) ;

        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return  redirect(Request()->route()->getPrefix() . '/member/profile/details/'.$request->encrypt_member_id.'?tab=address')->with('errormessage', $e->getMessage());
        }
        
    }

    /**
     * Member Education Update.
     *
     * @return \Illuminate\Http\Response
     */
    public function saveMemberProfileEducation(MemberEducationRequest $request)
    {
       
        try {

            $member_id =  Crypt::decryptString($request->encrypt_member_id);
            $memberRegistration = $this->memberRegistrationService->memberProfileEducationSubmitProcess($request, $member_id);

            if($memberRegistration['status']){
                return redirect(Request()->route()->getPrefix() . '/member/profile/details/'.$request->encrypt_member_id.'?tab=education')->with('message', $memberRegistration['message']);
            }else return redirect(Request()->route()->getPrefix() . '/member/profile/details/'.$request->encrypt_member_id.'?tab=education')->with('errormessage', $memberRegistration['message']) ;

        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return  redirect(Request()->route()->getPrefix() . '/member/profile/details/'.$request->encrypt_member_id.'?tab=education')->with('errormessage', $e->getMessage());
        }
    }

    public function saveMemberProfileExperience(MemberExperienceRequest $request)
    {
        try {
            $member_id =  Crypt::decryptString($request->encrypt_member_id);
            $memberRegistration = $this->memberRegistrationService->memberProfileExperienceSubmitProcess($request, $member_id);

            if($memberRegistration['status']){
                return redirect(Request()->route()->getPrefix() . '/member/profile/details/'.$request->encrypt_member_id.'?tab=experience')->with('message', $memberRegistration['message']);
            }else return redirect(Request()->route()->getPrefix() . '/member/profile/details/'.$request->encrypt_member_id.'?tab=experience')->with('errormessage', $memberRegistration['message']) ;

        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return  redirect(Request()->route()->getPrefix() . '/member/profile/details/'.$request->encrypt_member_id.'?tab=education')->with('errormessage', $e->getMessage());
        }
    }


    
}
