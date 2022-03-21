<?php

namespace App\Http\Controllers\Common;

use App\System;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\MemberProfile;
use App\Services\MemberProfileService;
use Illuminate\Support\Facades\Auth;
use App\Model\District;
use PDF;
use App\Exports\ExportKhatib;
use Maatwebsite\Excel\Facades\Excel;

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
                //dd($data['member_donations']);
               //dd(collect($data['member_fees'])->last()->created_at);
                // dd($data);
                //dd($data['registration_working_address']);
            }else{
                return redirect($prefix.'/member/profile-search')->with('errormessage', $profile_data['message']);
            }

        }
       
        $data['prefix'] = $prefix;
        $data['page_title'] = $this->page_title;
        return view('pages.profile-search',$data);
 
     }

      /**
     * All Imam List
     * if user meta data exist then update else insert user meta data.
     *
     * @param  Request mobile/nid/number
     * @return 'current_working_address','permanent_address','present_address','registration_working_address'
     */

    public function getAllImamList(){

        $getPrefix= Request()->route()->getPrefix();
        $prefix = !empty($getPrefix)? $getPrefix : Auth::user()->user_type;

        $all_imam_list = MemberProfile::where('member_type','imam')->paginate(15);
        $all_imam_list->setPath(url($prefix . '/member/imam/list'));
        $pagination = $all_imam_list->render();

        $data['perPage'] = $all_imam_list->perPage();
        $data['totalRecord'] = $all_imam_list->total();
        $data['pagination'] = $pagination;
        $data['all_imam_list'] = $all_imam_list;
       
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
        $exp_opt = isset($_GET['ext'])?$_GET['ext']:'';

        if($exp_opt == 'excel'){
            $all_khatib_list = MemberProfile::where('member_type','khatib');
            if($district>0){$all_khatib_list = $all_khatib_list->where('member_registration_district_id', $district);}
            if($upazila>0){$all_khatib_list = $all_khatib_list->where('member_registration_upazilla_id', $upazila);}
            $all_khatib_list = $all_khatib_list->get();
            return Excel::download(new ExportKhatib($all_khatib_list), 'Report.xlsx');
        }

        if($exp_opt == 'pdf'){
            $all_khatib_list = MemberProfile::where('member_type','khatib');
            if($district>0){$all_khatib_list = $all_khatib_list->where('member_registration_district_id', $district);}
            if($upazila>0){$all_khatib_list = $all_khatib_list->where('member_registration_upazilla_id', $upazila);}
            $all_khatib_list = $all_khatib_list->get();
            $pdf_doc = PDF::loadView('pages.pdf-file.khatib-pdf', compact('all_khatib_list'));
            return $pdf_doc->download('pdf.pdf');
        }

        $all_khatib_list = MemberProfile::where('member_type','khatib');
            if($district>0){$all_khatib_list = $all_khatib_list->where('member_registration_district_id', $district);}
            if($upazila>0){$all_khatib_list = $all_khatib_list->where('member_registration_upazilla_id', $upazila);}
        $all_khatib_list = $all_khatib_list->paginate(15);
        $all_khatib_list->setPath(url($prefix . '/member/khatib/list'));
        $pagination = $all_khatib_list->render();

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

        $all_muazzin_list = MemberProfile::where('member_type','muazzin')->paginate(15);
        $all_muazzin_list->setPath(url($prefix . '/member/muazzin/list'));
        $pagination = $all_muazzin_list->render();

        $data['perPage'] = $all_muazzin_list->perPage();
        $data['totalRecord'] = $all_muazzin_list->total();
        $data['pagination'] = $pagination;
        $data['all_muazzin_list'] = $all_muazzin_list;
       
        $data['prefix'] = $prefix;
        $data['page_title'] = $this->page_title;
        return view('pages.muazzin-list',$data);
 
     }
}
