<?php

namespace App\Http\Controllers\Common;

use App\Model\Upazila;
use App\System;
use App\Model\District;
use PDF;
use App\Model\MemberProfile;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use App\Services\MemberProfileService;


class ProfileManageController extends Controller
{
    protected $memberProfileService;

    public function __construct(MemberProfileService $memberProfileService)
    {
        $this->page_title = request()->route()->getName() ?? request()->route()->getName();
        System::AccessLogWrite();
        $getPrefix = Request()->route()->getPrefix();
        $this->prefix = !empty($getPrefix) ? $getPrefix : (Auth::check() ? Auth::user()->user_type : '');
        $this->memberProfileService = $memberProfileService;
    }

    /**
     * Member Profile Search
     * if user meta data exist then update else insert user meta data.
     *
     * @param  Request mobile/nid/number
     * @return 'current_working_address','permanent_address','present_address','registration_working_address'
     */

     public function memberProfileSerachPage(){

        $getPrefix= Request()->route()->getPrefix();
        $prefix = !empty($getPrefix)? $getPrefix : Auth::user()->user_type;

        if(isset($_REQUEST['search_by'])&& !empty($_REQUEST['search_by']) && isset($_REQUEST['search']) && !empty($_REQUEST['search'])){

            $profile_data = $this->memberProfileService->getMemberProfileDetailsBySearch($_REQUEST['search_by'],trim($_REQUEST['search']));





            if(isset($profile_data['status']) && $profile_data['status'] == true){
                $data['profile'] = isset($profile_data['data']['profile'])?$profile_data['data']['profile']:'';

                #AddressMeta
                $member_meta = isset($profile_data['data']['member_meta'])?$profile_data['data']['member_meta']:'';
                $member_meta_address_collection = collect($member_meta)->groupBy('meta_member_address_key');

//                echo '<pre>';
//                print_r($member_meta_address_collection);
//                exit;

                if(isset($member_meta_address_collection['current_working_address']))
                    $data['current_working_address'] = collect($member_meta_address_collection['current_working_address']);
                if(isset($member_meta_address_collection['permanent_address']))
                    $data['permanent_address'] = collect($member_meta_address_collection['permanent_address']);

                if(isset($member_meta_address_collection['present_address']))
                    $data['present_address'] = collect($member_meta_address_collection['present_address']);

                if(isset($member_meta_address_collection['registration_working_address']))
                    $data['registration_working_address'] = collect($member_meta_address_collection['registration_working_address']);

                #FeesCalCulate
                $data['member_fees'] = isset($profile_data['data']['member_fees'])?$profile_data['data']['member_fees']:'';
                if(!empty($data['member_fees'])&& count($data['member_fees'])>0){
                    $data['fees_month_diff_count'] = System::getMonthsBetweenDates($data['profile']->member_monthly_fees_start_date,date('Y-m-d'));
                    $data['fees_month_pay_count'] = count($data['member_fees']);
                    $data['fees_last_paid_date'] = collect($data['member_fees'])->last()->created_at;
                    $data['total_paid_fees'] = collect($data['member_fees'])->sum('fees_payment_amount');
                }
                
                #EducationInfo
                $data['profile_education'] = isset($profile_data['data']['member_education'])?$profile_data['data']['member_education']:'';

                #Experience
                $data['current_working_details'] = isset($profile_data['data']['member_experience'])?$profile_data['data']['member_experience']:'';

                #LaonInforamtion
                $data['member_loans'] = isset($profile_data['data']['member_loans'])?$profile_data['data']['member_loans']:'';
                $data['loan_hostory'] = isset($profile_data['data']['loan_hostory'])?$profile_data['data']['loan_hostory']:'';

                #DonationInforamtions
                $data['member_donations'] = isset($profile_data['data']['member_donations'])?$profile_data['data']['member_donations']:'';
            
            }else{
                return redirect($prefix.'/member/profile-search')->with('errormessage', $profile_data['message']);
            }

        }
       
        $data['prefix'] = $prefix;
        $data['page_title'] = $this->page_title;

//            echo '<pre>';
//            print_r($data);
//            exit;


        return view('pages.profile-search',$data);
 
     }

      /**
     * All Imam List
     * if user meta data exist then update else insert user meta data.
     *
     * @param  Request mobile/nid/number
     * @return 'current_working_address','permanent_address','present_address','registration_working_address'
     */

    public function getAllMemberList(){

        $getPrefix= Request()->route()->getPrefix();
        $prefix = !empty($getPrefix)? $getPrefix : Auth::user()->user_type;
        $member_type = isset($_GET['member_type'])?$_GET['member_type']:'';
        $district = isset($_GET['district'])?$_GET['district']:0;
        $upazila = isset($_GET['upazila'])?$_GET['upazila']:0;

        $all_member_list = MemberProfile::select('*');
        if($member_type!=''){$all_member_list = $all_member_list->where('member_type',$member_type);}
        if($district>0){$all_member_list = $all_member_list->where('member_registration_district_id', $district);}
        if($upazila>0){$all_member_list = $all_member_list->where('member_registration_upazilla_id', $upazila);}
        $all_member_list = $all_member_list->paginate(15);
        $all_member_list->setPath(url($prefix . '/member/imam/list'));
        $pagination = $all_member_list->appends(['district' => $district, 'upazila' => $upazila])->render();
   

        $data['perPage'] = $all_member_list->perPage();
        $data['totalRecord'] = $all_member_list->total();
        $data['pagination'] = $pagination;
        $data['all_member_list'] = $all_member_list;
        $data['all_districts'] = District::all();
       
        $data['prefix'] = $prefix;
        $data['page_title'] = $this->page_title;
        return view('pages.member-list',$data);
 
     }
    public function getAllMemberListDst(){

        $getPrefix= Request()->route()->getPrefix();
        $prefix = !empty($getPrefix)? $getPrefix : Auth::user()->user_type;
        $member_type = isset($_GET['member_type'])?$_GET['member_type']:'';
        $upazila = isset($_GET['upazila'])?$_GET['upazila']:0;

        $all_member_list = MemberProfile::select('*')->where('member_registration_district_id', Auth::user()->assign_district_id);
        if($member_type!=''){$all_member_list = $all_member_list->where('member_type',$member_type);}
        if($upazila>0){$all_member_list = $all_member_list->where('member_registration_upazilla_id', $upazila);}
        $all_member_list = $all_member_list->paginate(15);
        $all_member_list->setPath(url($prefix . '/member/imam/list'));
        $pagination = $all_member_list->appends(['upazila' => $upazila])->render();


        $data['perPage'] = $all_member_list->perPage();
        $data['totalRecord'] = $all_member_list->total();
        $data['pagination'] = $pagination;
        $data['all_member_list'] = $all_member_list;
        $data['all_upazillas'] = Upazila::where('district_id',Auth::user()->assign_district_id)->get();

        $data['prefix'] = $prefix;
        $data['page_title'] = $this->page_title;
        return view('pages.member-list-dst',$data);

     }

    public function getAllImamList(){

        $getPrefix= Request()->route()->getPrefix();
        $prefix = !empty($getPrefix)? $getPrefix : Auth::user()->user_type;
        $district = isset($_GET['district'])?$_GET['district']:0;
        $upazila = isset($_GET['upazila'])?$_GET['upazila']:0;

        $all_imam_list = MemberProfile::where('member_type','imam');
        if($district>0){$all_imam_list = $all_imam_list->where('member_registration_district_id', $district);}
        if($upazila>0){$all_imam_list = $all_imam_list->where('member_registration_upazilla_id', $upazila);}
        $all_imam_list = $all_imam_list->paginate(15);
        $all_imam_list->setPath(url($prefix . '/member/imam/list'));
        $pagination = $all_imam_list->appends(['district' => $district, 'upazila' => $upazila])->render();


        $data['perPage'] = $all_imam_list->perPage();
        $data['totalRecord'] = $all_imam_list->total();
        $data['pagination'] = $pagination;
        $data['all_imam_list'] = $all_imam_list;
        $data['all_districts'] = District::all();

        $data['prefix'] = $prefix;
        $data['page_title'] = $this->page_title;
        return view('pages.imam-list',$data);

    }

      /**
     * All Khatib List
     * if user meta data exist then update else insert user meta data.
     *
     * @param  Request mobile/nid/number
     * @return 'current_working_address','permanent_address','present_address','registration_working_address'
     */

    public function getAllKatibList(){
        $getPrefix= Request()->route()->getPrefix();
        $prefix = !empty($getPrefix)? $getPrefix : Auth::user()->user_type;
        $district = isset($_GET['district'])?$_GET['district']:0;
        $upazila = isset($_GET['upazila'])?$_GET['upazila']:0;

        $all_khatib_list = MemberProfile::where('member_type','khatib');
            if($district>0){$all_khatib_list = $all_khatib_list->where('member_registration_district_id', $district);}
            if($upazila>0){$all_khatib_list = $all_khatib_list->where('member_registration_upazilla_id', $upazila);}
        $all_khatib_list = $all_khatib_list->paginate(15);
        $all_khatib_list->setPath(url($prefix . '/member/khatib/list'));
        $pagination = $all_khatib_list->appends(['district' => $district, 'upazila' => $upazila])->render();

        $data['perPage'] = $all_khatib_list->perPage();
        $data['totalRecord'] = $all_khatib_list->total();
        $data['pagination'] = $pagination;
        $data['all_khatib_list'] = $all_khatib_list;
        $data['all_districts'] = District::all();
       
        $data['prefix'] = $prefix;
        $data['page_title'] = $this->page_title;
        return view('pages.khatib-list',$data);
 
     }


    /**
     * All Muazzin List
     * if user meta data exist then update else insert user meta data.
     *
     * @param  Request mobile/nid/number
     * @return 'current_working_address','permanent_address','present_address','registration_working_address'
     */

    public function getAllMuazzinList(){

        $getPrefix= Request()->route()->getPrefix();
        $prefix = !empty($getPrefix)? $getPrefix : Auth::user()->user_type;
        $district = isset($_GET['district'])?$_GET['district']:0;
        $upazila = isset($_GET['upazila'])?$_GET['upazila']:0;

        $all_muazzin_list = MemberProfile::where('member_type','muazzin');
        if($district>0){$all_muazzin_list = $all_muazzin_list->where('member_registration_district_id', $district);}
        if($upazila>0){$all_muazzin_list = $all_muazzin_list->where('member_registration_upazilla_id', $upazila);}
        $all_muazzin_list = $all_muazzin_list->paginate(15);
        $all_muazzin_list->setPath(url($prefix . '/member/muazzin/list'));
        $pagination = $all_muazzin_list->appends(['district' => $district, 'upazila' => $upazila])->render();

        $data['perPage'] = $all_muazzin_list->perPage();
        $data['totalRecord'] = $all_muazzin_list->total();
        $data['pagination'] = $pagination;
        $data['all_muazzin_list'] = $all_muazzin_list;
        $data['all_districts'] = District::all();
       
        $data['prefix'] = $prefix;
        $data['page_title'] = $this->page_title;
        return view('pages.muazzin-list',$data);
 
     }


    /**
     * Profile Card Page
     * if user meta data exist then update else insert user meta data.
     *
     * @param  Request encrypt_member_id
     * @return Profile card
     */

    public function profilePublicCardPage($encrypt_member_id){
        
        try {

            $srz_member_id = Crypt::decryptString($encrypt_member_id);
            #Serilizecheck
            $data = @unserialize($srz_member_id);
            if ($data !== false) {
                $member_id = $data;
            } else {
                $member_id = $srz_member_id;
            }
            


            $profile_data = $this->memberProfileService->getMemberProfileDetailsByID($member_id);
            $data = array();
            if(isset($profile_data['status']) && $profile_data['status'] == true){
               //dd($profile_data['data']['profile']);
                $data['profile'] = isset($profile_data['data']['profile'])? $profile_data['data']['profile']:'';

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

                #FeesCalCulate
                $data['member_fees'] = isset($profile_data['data']['member_fees'])?$profile_data['data']['member_fees']:'';
                if(!empty($data['member_fees'])&& count($data['member_fees'])>0){
                    $data['fees_month_diff_count'] = System::getMonthsBetweenDates($data['profile']->member_monthly_fees_start_date,date('Y-m-d'));
                    $data['fees_month_pay_count'] = count($data['member_fees']);
                    $data['fees_last_paid_date'] = collect($data['member_fees'])->last()->created_at;
                    $data['total_paid_fees'] = collect($data['member_fees'])->sum('fees_payment_amount');
                }
                
                #EducationInfo
                $data['profile_education'] = isset($profile_data['data']['member_education'])?$profile_data['data']['member_education']:'';
                
                #LaonInforamtion
                $data['member_loans'] = isset($profile_data['data']['member_loans'])?$profile_data['data']['member_loans']:'';
                $data['loan_hostory'] = isset($profile_data['data']['loan_hostory'])?$profile_data['data']['loan_hostory']:'';

                #DonationInforamtions
                $data['member_donations'] = isset($profile_data['data']['member_donations'])?$profile_data['data']['member_donations']:'';

            }

          
            $data['page_title'] = $this->page_title;
            //dd($member_id);
            return view('card.card-preview', $data);

        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);

            //echo $message;
            return redirect()->to('/404')->with('errormessage', $e->getMessage());
        }
    }

    /**
     * 404 Page
     * if user meta data exist then update else insert user meta data.
     *
     * @param  Request mobile/nid/number
     * @return Profile card
     */

     public function get404Page()
     {
        $data['page_title'] = $this->page_title;
        return view('layouts.404', $data);
     }

     /**
     * Qr Landing
     * if user meta data exist then update else insert user meta data.
     *
     * @param  Request encrypt_member_id
     * @return Profile card
     */

    public function profileQrLandingPage($encrypt_member_id){
        
        try {

            $decrypt_id = base64_decode($encrypt_member_id);
            //return redirect('/profile/card',Crypt::encrypt($decrypt_id));
            return redirect()->route('QRProfileID', ['encrypt_member_id' => Crypt::encrypt($decrypt_id)]);

        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->to('/404')->with('errormessage', $e->getMessage());
        }
    }

     /**
     * Profile ID Card Download
     * if user meta data exist then update else insert user meta data.
     *
     * @param  Request encrypt_member_id
     * @return Profile card
     */

    public function profilePublicIdCardDownload($encrypt_member_id){
        
        try {

            $srz_member_id = Crypt::decryptString($encrypt_member_id);
            #Serilizecheck
            $data = @unserialize($srz_member_id);
            if ($data !== false) {
                $member_id = $data;
            } else {
                $member_id = $srz_member_id;
            }
            
            $profile_data = $this->memberProfileService->getMemberProfileDetailsByID($member_id);
            $data = array();
            if(isset($profile_data['status']) && $profile_data['status'] == true){
                $data['profile'] = isset($profile_data['data']['profile'])? $profile_data['data']['profile']:'';
            }

          
            $data['page_title'] = $this->page_title;
           // $pdf_doc = PDF::loadView('card.card-download-pdf', $data);
            //return $pdf_doc->download($data['profile']->member_number.'_id_card.pdf');
            //return view('card.id-card-pdf', $data);
            return view('card.card-download-pdf', $data);
            //return view('card.card-preview', $data);

        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->to('/404')->with('errormessage', $e->getMessage());
        }
    }


}
