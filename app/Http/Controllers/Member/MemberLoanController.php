<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Requests\MemberLoanCollectRequest;
use App\Http\Requests\MemberLoanRequest;
use App\Model\MemberLoanInfo;
use App\Model\MemberLoanPaymentHistory;
use App\Services\MemberProfileService;
use App\Services\MemberRegistrationService;
use App\System;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use App\Model\MemberProfile;

class MemberLoanController extends Controller
{
    protected $memberProfileService;
    protected $memberRegistrationService;

    public function __construct(MemberRegistrationService $memberRegistrationService, MemberProfileService $memberProfileService)
    {
        $this->page_title = request()->route()->getName() ?? request()->route()->getName();
        System::AccessLogWrite();
        $getPrefix = Request()->route()->getPrefix();
        $this->prefix = !empty($getPrefix) ? $getPrefix : (Auth::check() ? Auth::user()->user_type : '');
        $this->memberProfileService = $memberProfileService;
        $this->memberRegistrationService = $memberRegistrationService;
    }
    /**
     * Member Loan Details Page
     *
     * @return \Illuminate\Http\Response
     */
    public function memberLoanPage()
    {
        if(isset($_REQUEST['search_by'])&& !empty($_REQUEST['search_by']) && isset($_REQUEST['search']) && !empty($_REQUEST['search'])){

            $profile_data = $this->memberProfileService->getMemberProfileDetailsBySearch($_REQUEST['search_by'],trim($_REQUEST['search']));

            if(isset($profile_data['status']) && $profile_data['status'] == true){

                $data['profile'] = isset($profile_data['data']['profile'])?$profile_data['data']['profile']:'';
                $data['member_loans'] = isset($profile_data['data']['member_loans'])?$profile_data['data']['member_loans']:'';

                #LoanInfoHistory
                if(isset($_REQUEST['loan_info_id'])&& !empty($_REQUEST['loan_info_id'])){
                    $data['loan_history'] = MemberLoanPaymentHistory::where('loan_info_id', $_REQUEST['loan_info_id'])->where('loan_payment_member_id', $data['profile']->id)->orderBy('id','desc')->get();
                    $data['loanInfo'] = MemberLoanInfo::where('id', $_REQUEST['loan_info_id'])->where('loan_member_id', $data['profile']->id)->first();
                }
            }else return redirect(Request()->route()->getPrefix() . '/member/loan-allocation')->with('errormessage', $profile_data['message']) ;
        }


        $data['months'] = System::getMonthListByNumber();
        $data['member_id'] = Crypt::encryptString(isset($data['profile']) ? $data['profile']->id : '');
        $getPrefix= Request()->route()->getPrefix();
        $prefix = !empty($getPrefix)? $getPrefix : Auth::user()->user_type;
        $data['prefix'] = $prefix;
        $data['page_title'] = $this->page_title;
        // $data['loan_infos'] = MemberLoanInfo::all();
        // $data['loanInfoId'] = isset($_GET['loan_info_id']) ? $_GET['loan_info_id'] : '';


        return view('pages.loan', $data);
    }

    /**
     * Member Loan Allocation Submit
     *
     * @return \Illuminate\Http\Response
     */

    public function saveMemberProfileLoan(MemberLoanRequest $request)
    {

        try {
            $member_id =  Crypt::decryptString($request->encrypt_member_id);
            $memberProfile = MemberProfile::where('id',$member_id)->first();
            $loginUser = Auth::user();
            if($loginUser->user_type == 'administrator' || $memberProfile->member_registration_district_id == $loginUser->assign_district_id ) {
                $memberLoanInfo = $this->memberRegistrationService->memberProfileLoanSubmitProcess($request, $member_id);
                if ($memberLoanInfo['status']) {
                    return redirect()->back()->with('message', $memberLoanInfo['message']);
                } else return redirect()->back()->with('errormessage', $memberLoanInfo['message']);
            }else return redirect()->back()->with('errormessage', 'Not eligible !') ;
        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage', $e->getMessage());
        }
    }

    /**
     * Member Loan Collection Submit
     *
     * @return \Illuminate\Http\Response
     */

    public function memberLoanCollect(MemberLoanCollectRequest $request)
    {
        try {
            $member_id =  Crypt::decryptString($request->encrypt_member_id);
            $memberProfile = MemberProfile::where('id',$member_id)->first();
            $loginUser = Auth::user();
            if($loginUser->user_type == 'administrator' || $memberProfile->member_registration_district_id == $loginUser->assign_district_id ) {
                $memberLoanHistory = $this->memberRegistrationService->memberLoanHistorySubmitProcess($request, $member_id);

                if ($memberLoanHistory['status']) {
                    return redirect()->back()->with('message', $memberLoanHistory['message']);
                } else return redirect()->back()->with('errormessage', $memberLoanHistory['message']);
            } else return redirect()->back()->with('errormessage', 'Not eligible !');
        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage', $e->getMessage());
        }
    }

    /**
     * Member Loan Allocation Page
     *
     * @return \Illuminate\Http\Response
     */
    public function memberLoanAllocationPage()
    {
        if(isset($_REQUEST['search_by'])&& !empty($_REQUEST['search_by']) && isset($_REQUEST['search']) && !empty($_REQUEST['search'])){

            $profile_data = $this->memberProfileService->getMemberProfileDetailsBySearch($_REQUEST['search_by'],trim($_REQUEST['search']));

            if(isset($profile_data['status']) && $profile_data['status'] == true){

                $data['profile'] = isset($profile_data['data']['profile'])?$profile_data['data']['profile']:'';
                $data['member_loans'] = isset($profile_data['data']['member_loans'])?$profile_data['data']['member_loans']:'';

                #LoanInfoHistory
                if(isset($_REQUEST['loan_info_id'])&& !empty($_REQUEST['loan_info_id'])){
                    $data['loanInfo'] = MemberLoanInfo::where('id', $_REQUEST['loan_info_id'])->where('loan_member_id', $data['profile']->id)->first();
                }

            }else return redirect(Request()->route()->getPrefix() . '/member/loan-allocation')->with('errormessage', $profile_data['message']) ;
        }


        $data['months'] = System::getMonthListByNumber();
        $data['member_id'] = Crypt::encryptString(isset($data['profile']) ? $data['profile']->id : '');
        $getPrefix= Request()->route()->getPrefix();
        $prefix = !empty($getPrefix)? $getPrefix : Auth::user()->user_type;
        $data['prefix'] = $prefix;
        $data['page_title'] = $this->page_title;

        return view('pages.loan-allocation', $data);
    }

    /**
     * Member Loan Recovery Page
     *
     * @return \Illuminate\Http\Response
     */
    public function memberLoanRecoveryPage()
    {

        try{
            if(isset($_REQUEST['search_by'])&& !empty($_REQUEST['search_by']) && isset($_REQUEST['search']) && !empty($_REQUEST['search'])){

                $profile_data = $this->memberProfileService->getMemberProfileDetailsBySearch($_REQUEST['search_by'],trim($_REQUEST['search']));

                if(isset($profile_data['status']) && $profile_data['status'] == true){

                    if(isset($profile_data['status']) && $profile_data['status'] == true){

                        $data['profile'] = isset($profile_data['data']['profile'])?$profile_data['data']['profile']:'';
                        $data['member_loans'] = isset($profile_data['data']['member_loans'])?$profile_data['data']['member_loans']:'';

                        #LoanInfoHistory
                        if(isset($_REQUEST['loan_info_id'])&& !empty($_REQUEST['loan_info_id'])){
//                    dd($data['loanInfo']);
                            $data['loan_history'] = MemberLoanPaymentHistory::where('loan_info_id', $_REQUEST['loan_info_id'])->where('loan_payment_member_id', $data['profile']->id)->orderBy('id','desc')->get();
                            $data['loanInfo'] = MemberLoanInfo::where('id', $_REQUEST['loan_info_id'])->where('loan_member_id', $data['profile']->id)->first();
                            if(isset($data['loanInfo']->id) && $data['loanInfo']->loan_status=='paid'){
                                return redirect(Request()->route()->getPrefix() . '/member/loan-recovery?search_by='.$_REQUEST['search_by'].'&search='.$_REQUEST['search'])->with('errormessage','Loan EMI already paid');
                            }
                        }
                    }else return redirect(Request()->route()->getPrefix() . '/member/loan-recovery')->with('errormessage', $profile_data['message']) ;
                }
                #LoanInfoHistory
                if(isset($_REQUEST['loan_info_id'])&& !empty($_REQUEST['loan_info_id'])){
                    $data['loan_history'] = MemberLoanPaymentHistory::where('loan_info_id', $_REQUEST['loan_info_id'])->where('loan_payment_member_id', $data['profile']->id)->orderBy('id','desc')->get();
                    $data['loanInfo'] = MemberLoanInfo::where('id', $_REQUEST['loan_info_id'])->where('loan_member_id', $data['profile']->id)->first();
                    // dd($data['loanInfo']);
                    if(isset($data['loanInfo']->id) && $data['loanInfo']->loan_status=='paid'){
                        return redirect(Request()->route()->getPrefix() . '/member/loan-recovery?search_by='.$_REQUEST['search_by'].'&search='.$_REQUEST['search'])->with('errormessage','Loan EMI already paid');
                    }

                }

            }else return redirect(Request()->route()->getPrefix() . '/member/loan-recovery')->with('errormessage', $profile_data['message']) ;

            $data['months'] = System::getMonthListByNumber();
            $data['member_id'] = Crypt::encryptString(isset($data['profile']) ? $data['profile']->id : '');
            $getPrefix= Request()->route()->getPrefix();
            $prefix = !empty($getPrefix)? $getPrefix : Auth::user()->user_type;
            $data['prefix'] = $prefix;
            $data['page_title'] = $this->page_title;

            return view('pages.loan-recovery', $data);

        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect(Request()->route()->getPrefix() . '/member/loan-recovery')->with('errormessage', $e->getMessage());
        }
    }
}
