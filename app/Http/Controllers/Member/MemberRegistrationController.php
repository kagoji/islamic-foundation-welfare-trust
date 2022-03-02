<?php

namespace App\Http\Controllers\Member;

use App\System;
use App\Model\Division;
use App\Model\MemberProfile;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use App\Services\MemberRegistrationService;
use App\Http\Requests\MemberRegistrationRequest;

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
        $prefix = !empty($getPrefix)? $getPrefix : '/'.Auth::user()->user_type;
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
                return redirect(Request()->route()->getPrefix() . '/member/profile/details/' . $encrypt_member_id)->with('message', $memberRegistration['message']);
            
            }else return redirect()->back()->with('errormessage', $memberRegistration['message']) ;


        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage', $e->getMessage());
        }

     }

     /**
     * Member Registration Page.
     *
     * @return \Illuminate\Http\Response
     */

    public function memberProfileDetails($encrypt_member_id){
         
        try {

            $member_id = Crypt::decryptString($encrypt_member_id);
            $getPrefix= Request()->route()->getPrefix();
            $prefix = !empty($getPrefix)? $getPrefix : '/'.Auth::user()->user_type;
           

            $data['prefix'] = $prefix;
            return view('pages.member-reg-details', $data);

        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage', $e->getMessage());
        }

     }
}
