<?php

namespace App\Services;

use App\Http\Requests\MemberDonationRequest;
use App\Model\District;
use App\Model\Division;
use App\Model\MemberAddressMeta;
use App\Model\MemberDonationDistribution;
use App\Model\MemberEducationalQualification;
use App\Model\MemberLoanInfo;
use App\Model\MemberLoanPaymentHistory;
use App\Model\MemberMonthlyFeesHistory;
use App\Model\MemberWorkingExperience;
use App\User;
use Exception;
use App\System;
use Illuminate\Support\Str;

use App\Model\MemberProfile;
use App\Model\Product\ProductMeta;
use App\Model\Union;
use App\Model\Upazila;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\MemberRepositoryInterface;
use Carbon\Carbon;
use DateInterval;
use DatePeriod;
use DateTime;
use Illuminate\Support\Facades\Date;
use phpDocumentor\Reflection\Types\Null_;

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
            $memberProfile->member_monthly_fees_start_date = date('Y-m-d',strtotime($request->member_monthly_fees_start_date));
            $memberProfile->member_monthly_fees_amount = $request->member_monthly_fees_amount;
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

    /**
     * member Profile Basic Update.
     *
     * @return \Illuminate\Http\Response
     */
    public function memberProfileBasicUpdateProcess($request,$member_id){

        $memberProfile = MemberProfile::where('id',$member_id)->first();

        try {
            if(isset($memberProfile) && !empty($memberProfile)){

                if (!empty($request->file('member_profile_image'))) {

                    $image = $request->file('member_profile_image');
                    $img_location = $image->getRealPath();
                    $img_ext = $image->getClientOriginalExtension();
                    $user_profile_image = User::memberProfileImageUpload($img_location,$request->member_registration_district,$img_ext);
                    System::EventLogWrite('Member Registration: Profile Image URL ',$user_profile_image);
                } else {
                    $user_profile_image=$memberProfile->member_profile_image;
                }

                $memberProfile->member_name = trim($request->member_name);
                $memberProfile->member_type = $request->member_type;
                $memberProfile->member_profile_image = $user_profile_image;
                $memberProfile->member_mobile_number = '880'.substr($request->member_mobile_number,-10);
                $memberProfile->member_social_account = $request->member_social_account;
                $memberProfile->member_social_account_link = $request->member_social_account_link;
                $memberProfile->member_monthly_fees_start_date = date('Y-m-d',strtotime($request->member_monthly_fees_start_date));
                $memberProfile->member_monthly_fees_amount = $request->member_monthly_fees_amount;
                $memberProfile->save();

                System::EventLogWrite('Member Registration: Basic Profile Update',json_encode($memberProfile));
                System::EventLogWrite('Member Registration: Basic Profile Update BY',json_encode(Auth()->user()));

                return ['status' => true, 'message' => 'Basic Profile Update.'];

            }else return ['status' => false, 'message'=>'Data not found!'] ;


        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }
    /**
     * member Profile Address Update.
     *
     * @return \Illuminate\Http\Response
     */
    public function memberProfileAddressDetailsSubmitProcess($request, $id)
    {
        $memberProfile = MemberProfile::where('id',$id)->first();

        try {
            if(isset($memberProfile) && !empty($memberProfile)){
                foreach($request->meta_member_address_key as $key => $value){

                    #division
                    if(array_key_exists($value,$request->division)){
                        $division = Division::where('id', $request->division[$value])->first();
                    }

                    #district
                    if(array_key_exists($value,$request->district)){
                        $district = District::where('id', $request->district[$value])->first();
                    }

                    #upazilla
                    if(array_key_exists($value,$request->upazila)){
                        $upazila = Upazila::where('id', $request->upazila[$value])->first();
                    }

                    #union
                    if(array_key_exists($value,$request->union)){
                        $union = Union::where('id', $request->union[$value])->first();
                    }

                    #thana
                    if(array_key_exists($value,$request->thana)){
                        $thana = $request->thana[$value];
                    }

                    #post office
                    if(array_key_exists($value,$request->post_office)){
                        $post_office = $request->post_office[$value];
                    }

                    #village
                    if(array_key_exists($value,$request->village)){
                        $village = $request->village[$value];
                    }

                    if(isset($district->id)){
                        $memberAddreessMeta = new MemberAddressMeta();
                        $memberAddreessMeta->meta_member_id = $memberProfile->id;
                        $memberAddreessMeta->meta_member_name = $memberProfile->member_name;
                        $memberAddreessMeta->meta_member_address_key = $value;

                        $memberAddreessMeta->meta_member_division = $division->division_name;
                        $memberAddreessMeta->meta_member_division_id = $division->id;

                        $memberAddreessMeta->meta_member_district = $district->district_name;
                        $memberAddreessMeta->meta_member_district_id = $district->id;

                        $memberAddreessMeta->meta_member_upazilla = $upazila->upazila_name;
                        $memberAddreessMeta->meta_member_upazilla_id = $upazila->id;

                        $memberAddreessMeta->meta_member_union = $union->union_name;
                        $memberAddreessMeta->meta_member_union_id = $union->id;

                        $memberAddreessMeta->meta_member_thana = $thana;
                        $memberAddreessMeta->meta_member_post_office = $post_office;
                        $memberAddreessMeta->meta_member_village = $village;

                        $memberAddreessMeta->created_by = Auth::user()->user_name;
                        $memberAddreessMeta->created_id = Auth::user()->id;
                        $memberAddreessMeta->created_district = !empty(Auth::user()->assign_district)?Auth::user()->assign_district:'system';
                        $memberAddreessMeta->created_district_id = !empty(Auth::user()->assign_district_id)?Auth::user()->assign_district_id:-1;
                        $memberAddreessMeta->save();

                        System::EventLogWrite("Member Address Detail: Address Meta |$value =>",json_encode($memberAddreessMeta));
                    }
                }

                if(!empty($request->current_work_mosque_name)){
                    $memberProfile->current_work_mosque_name = trim($request->current_work_mosque_name);
                    $memberProfile->save();
                    System::EventLogWrite("Member Address Detail: Address Current masjid: ",$request->current_work_mosque_name);
                }

                return ['status' => true, 'message' => 'Member Address Updated Successfully.', ];

            }else return ['status' => false, 'message'=>'Data not found!'] ;

        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Member address not saved, please check your input'];
        }


    }

    public function memberProfileEducationSubmitProcess($request, $id)
    {
        $memberProfile = MemberProfile::where('id',$id)->first();

        try {

            if(isset($memberProfile) && !empty($memberProfile)){

                DB::beginTransaction();

                $memberProfile->member_education_type = $request->member_education_type;
                $memberProfile->member_is_trained_up = $request->member_is_trained_up;
                if($request->member_is_trained_up==1){
                    $memberProfile->traning_center_name = $request->traning_center_name;
                    $memberProfile->training_team_number = $request->training_team_number;
                    $memberProfile->training_roll_number = $request->training_roll_number;
                }else{
                    $memberProfile->traning_center_name = '';
                    $memberProfile->training_team_number = '';
                    $memberProfile->training_roll_number = '';
                }

                $memberProfile->save();

                foreach($request->member_educational_qualifications as $key => $value){

                    #exam name

                    $exam = !empty($request->education_exam_name[$key])?$request->education_exam_name[$key]:"";
                    $university = !empty($request->education_exam_board_or_university[$key])?$request->education_exam_board_or_university[$key]:'';
                    $passedYear = !empty($request->exam_passed_year[$key])?$request->exam_passed_year[$key]:'';
                    $result = !empty($request->exam_result[$key])?$request->exam_result[$key]:'';
                    $update = !empty($request->member_educational_qualifications[$key])?$request->member_educational_qualifications[$key]:'null';
                    $update2 = $request->member_educational_qualifications[$key];

                    if($update != 'null'){
                        $memberEducation =  MemberEducationalQualification::find($update);
                        if(!empty($exam)){
                            $memberEducation->education_member_id = $id;
                            $memberEducation->education_member_name = $memberProfile->member_name;
                            $memberEducation->education_exam_name = $exam;
                            $memberEducation->education_exam_board_or_university = $university;
                            $memberEducation->exam_passed_year = $passedYear;
                            $memberEducation->exam_result = $result;
                            $memberEducation->exam_passed_year = $passedYear;
                            $memberEducation->save();
                            System::EventLogWrite('Member Registration Detail: Registration Educationqualification Update',json_encode($memberEducation));
                        }else{

                            $memberEducation->delete();
                            System::EventLogWrite('Member Registration Detail: Registration Educationqualification Delete',json_encode($memberEducation));
                        }

                    }else{
                        $memberEducation =  new MemberEducationalQualification();
                        $memberEducation->education_member_id = $id;
                        $memberEducation->education_member_name = $memberProfile->member_name;
                        $memberEducation->education_exam_name = $exam;
                        $memberEducation->education_exam_board_or_university = $university;
                        $memberEducation->exam_passed_year = $passedYear;
                        $memberEducation->exam_result = $result;
                        $memberEducation->exam_passed_year = $passedYear;

                        $memberEducation->created_by = Auth::user()->user_name;
                        $memberEducation->created_id = Auth::user()->id;
                        $memberEducation->created_district = !empty(Auth::user()->assign_district)?Auth::user()->assign_district:'system';
                        $memberEducation->created_district_id = !empty(Auth::user()->assign_district_id)?Auth::user()->assign_district_id:-1;
                        $memberEducation->save();
                        System::EventLogWrite('Member Registration Detail: Registration Educationqualification Insert',json_encode($memberEducation));
                    }


                }
                DB::commit();
                return ['status' => true, 'message' => 'Member Educationqualification Saved Successfully.', 'member'=>$memberProfile];

            }else return ['status' => false, 'message'=>'Data not found!'] ;

        } catch (\Exception $e) {
            DB::rollBack();
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Member education qualification not saved, please check your input'];
        }

    }


    public function memberProfileExperienceSubmitProcess($request, $id)
    {
        $memberProfile = MemberProfile::where('id',$id)->first();
        try {

            if(isset($memberProfile) && !empty($memberProfile)){

                DB::beginTransaction();

                $memberProfile->member_education_type = $request->member_education_type;

                foreach($request->member_experience_qualifications as $key => $value){

                    #division
                    if(isset($request->exp_member_division_id[$key])){
                        $division = Division::where('id', $request->exp_member_division_id[$key])->first();
                    }

                    #district
                    if(isset($request->exp_member_district_id[$key])){
                        $district = District::where('id', $request->exp_member_district_id[$key])->first();
                    }

                    #upazilla
                    if(isset($request->exp_member_upazilla_id[$key])){
                        $upazila = Upazila::where('id', $request->exp_member_upazilla_id[$key])->first();
                    }

                    #union
                    if(isset($request->exp_member_union_id[$key])){
                        $union = Union::where('id', $request->exp_member_union_id[$key])->first();
                    }

                    $expMosqueName = !empty($request->exp_mosque_name[$key])?$request->exp_mosque_name[$key]:'';
                    $expmemberType = !empty($request->exp_member_type[$key])?$request->exp_member_type[$key]:'';
                    $expMemberStartAt = !empty($request->exp_member_start_at[$key])?$request->exp_member_start_at[$key]:'';
                    $expMemberEndAt = !empty($request->exp_member_end_at[$key])?$request->exp_member_end_at[$key]:'';
                    $expIsCurrent = !empty($request->exp_is_current[$key])?$request->exp_is_current[$key]:'';
                    $expMemberDivisionId = !empty($division->id)?$division->id:'';
                    $expMemberDistrictId = !empty($district->id)?$district->id:'';
                    $expMemberUpazillaId = !empty($upazila->id)?$upazila->id:'';
                    $expMemberUnionId = !empty($union->id)?$union->id:'';
                    $expMemberDivisionName = !empty($division->division_name)?$division->division_name:'';
                    $expMemberDistrictName = !empty($district->district_name)?$district->district_name:'';
                    $expMemberUpazillaName = !empty($upazila->upazila_name)?$upazila->upazila_name:'';
                    $expMemberUnionName = !empty($union->union_name)?$union->union_name:'';
                    $expMemberThana = !empty($request->exp_member_thana[$key])?$request->exp_member_thana[$key]:'';
                    $expMemberPostOffice = !empty($request->exp_member_post_office[$key])?$request->exp_member_post_office[$key]:'';
                    $expMemberVillage = !empty($request->exp_member_village[$key])?$request->exp_member_village[$key]:'';
                    $update = !empty($request->member_experience_qualifications[$key])?$request->member_experience_qualifications[$key]:'null';
                    $update2 = $request->member_experience_qualifications[$key];

                    if($update != 'null'){
                        $memberExperience =  MemberWorkingExperience::find($update);
                        if(!empty($expmemberType)){
                            $memberExperience->exp_member_id = $id;
                            $memberExperience->exp_member_name = $memberProfile->member_name;
                            $memberExperience->exp_member_type = $expmemberType;
                            $memberExperience->exp_mosque_name = $expMosqueName;
                            $memberExperience->exp_member_start_at = $expMemberStartAt;
                            $memberExperience->exp_member_end_at = $expMemberEndAt;
                            $memberExperience->exp_is_current = $expIsCurrent;
                            $memberExperience->exp_member_division_id = $expMemberDivisionId;
                            $memberExperience->exp_member_district_id = $expMemberDistrictId;
                            $memberExperience->exp_member_upazilla_id = $expMemberUpazillaId;
                            $memberExperience->exp_member_union_id = $expMemberUnionId;
                            $memberExperience->exp_member_division = $expMemberDivisionName;
                            $memberExperience->exp_member_district = $expMemberDistrictName;
                            $memberExperience->exp_member_upazilla = $expMemberUpazillaName;
                            $memberExperience->exp_member_union = $expMemberUnionName;
                            $memberExperience->exp_member_thana = $expMemberThana;
                            $memberExperience->exp_member_post_office = $expMemberPostOffice;
                            $memberExperience->exp_member_village = $expMemberVillage;
                            $memberExperience->save();
                            System::EventLogWrite('Member Registration Detail: Registration Educationqualification Update',json_encode($memberExperience));
                        }else{
                            $memberExperience->delete();
                            System::EventLogWrite('Member Registration Detail: Registration Educationqualification Delete',json_encode($memberExperience));
                        }
                    }else{
                        $memberExperience =  new MemberWorkingExperience();
                        $memberExperience->exp_member_id = $id;
                        $memberExperience->exp_member_name = $memberProfile->member_name;
                        $memberExperience->exp_member_type = $expmemberType;
                        $memberExperience->exp_mosque_name = $expMosqueName;
                        $memberExperience->exp_member_start_at = $expMemberStartAt;
                        $memberExperience->exp_member_end_at = $expMemberEndAt;
                        $memberExperience->exp_is_current = $expIsCurrent;
                        $memberExperience->exp_member_division_id = $expMemberDivisionId;
                        $memberExperience->exp_member_district_id = $expMemberDistrictId;
                        $memberExperience->exp_member_upazilla_id = $expMemberUpazillaId;
                        $memberExperience->exp_member_union_id = $expMemberUnionId;
                        $memberExperience->exp_member_division = $expMemberDivisionName;
                        $memberExperience->exp_member_district = $expMemberDistrictName;
                        $memberExperience->exp_member_upazilla = $expMemberUpazillaName;
                        $memberExperience->exp_member_union = $expMemberUnionName;
                        $memberExperience->exp_member_thana = $expMemberThana;
                        $memberExperience->exp_member_post_office = $expMemberPostOffice;
                        $memberExperience->exp_member_village = $expMemberVillage;

                        $memberExperience->created_by = Auth::user()->user_name;
                        $memberExperience->created_id = Auth::user()->id;
                        $memberExperience->created_district = !empty(Auth::user()->assign_district)?Auth::user()->assign_district:'system';
                        $memberExperience->created_district_id = !empty(Auth::user()->assign_district_id)?Auth::user()->assign_district_id:-1;
                        $memberExperience->save();
                        System::EventLogWrite('Member Registration Detail: Registration Experience Insert',json_encode($memberExperience));
                    }
                }
                DB::commit();
                return ['status' => true, 'message' => 'Member Experience Saved Successfully.', 'member'=>$memberProfile];

            }else return ['status' => false, 'message'=>'Data not found!'] ;

        } catch (\Exception $e) {
            DB::rollBack();
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Member experience not saved, please check your input'];
        }

    }



    public function memberProfileFeesSubmitProcess($request, $id)
    {
        $memberProfile = MemberProfile::where('id',$id)->first();
        $loginUser = Auth::user();

        try {
            if($loginUser->user_type == 'administrator' || $memberProfile->member_registration_district_id == $loginUser->assign_district_id ) {
                if (isset($memberProfile) && !empty($memberProfile)) {

                    #CheckTotalFees Amount
                    if (($request->total_fees_payment_amount % $memberProfile->member_monthly_fees_amount) == 0) {

                        $payment_month_count = System::getMonthsBetweenDates($request->fees_payment_from, $request->fees_payment_to);

                        if (($payment_month_count * $memberProfile->member_monthly_fees_amount) != $request->total_fees_payment_amount) {
                            System::EventLogWrite('FeesPayment', "SDate: " . $request->fees_payment_from . "|EDate: " . $request->fees_payment_to . " | Month Count: " . $payment_month_count . " | MonthlyFess: " . $memberProfile->member_monthly_fees_amount . " | Total Pay Fees" . $request->total_fees_payment_amount);
                            throw new Exception('Payment amount not sufficent!!');
                        }

                        #Make start and end date readable
                        $start = new DateTime($request->fees_payment_from);
                        $end = new DateTime($request->fees_payment_to);
                        $interval = DateInterval::createFromDateString('1 month');
                        $period = new DatePeriod($start, $interval, $end);

                        foreach ($period as $dt) {

                            $memberFees = new MemberMonthlyFeesHistory();
                            $memberFees->fees_member_id = $id;
                            $memberFees->fees_member_name = $memberProfile->member_name;
                            $memberFees->fees_leadger_number = $request->fees_leadger_number;
                            $memberFees->fees_payment_year = $dt->format("Y");
                            $memberFees->fees_payment_month = $dt->format("m");
                            $memberFees->fees_payment_amount = $memberProfile->member_monthly_fees_amount;
                            $memberFees->fees_paid_date = date('Y-m-d');
                            $memberFees->fees_payment_way = $request->fees_payment_way;
                            $memberFees->fees_status = 'paid';

                            $memberFees->created_by = Auth::user()->user_name;
                            $memberFees->created_id = Auth::user()->id;
                            $memberFees->created_district = !empty(Auth::user()->assign_district) ? Auth::user()->assign_district : 'system';
                            $memberFees->created_district_id = !empty(Auth::user()->assign_district_id) ? Auth::user()->assign_district_id : -1;
                            $memberFees->save();
                            System::EventLogWrite('Member Registration Detail: Member Fees', json_encode($memberFees));
                        }

                        return ['status' => true, 'message' => 'Member Fees Saved Successfully.', 'fees' => $memberFees];

                    } else return ['status' => false, 'message' => 'Total Amount must be multiple of monthly fees amount'];


                } else return ['status' => false, 'message' => 'Data not found!'];
            } else return ['status' => false, 'message' => 'Not eligible !'];


        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function memberProfileLoanSubmitProcess($request, $id)
    {
        $memberProfile = MemberProfile::where('id',$id)->first();
        $loginUser = Auth::user();

        try {
            if($loginUser->user_type == 'administrator' || $memberProfile->member_registration_district_id == $loginUser->assign_district_id ) {
                if(isset($memberProfile) && !empty($memberProfile)){

                    #fiscale year
                    $fiscaleYear = implode('/', $request->loan_fiscale_year);

                    #total emi
                    $totalEmi = $request->total_emi_count;

                    #loan emi amount
                    $loanEmiAmount = $request->total_loan_amount;

                    #loan start date
                    $loanStartDate = date('Y-m-d', strtotime($request->loan_start_date));

                    #loan end date
                    $loanEndDate = date('Y-m-d', strtotime("+ $totalEmi months",strtotime($request->loan_start_date)));

                    $loanInfo = new MemberLoanInfo();
                    $loanInfo->loan_member_id = $memberProfile->id;
                    $loanInfo->loan_member_name = $memberProfile->member_name;
                    $loanInfo->loan_start_date = $loanStartDate;
                    $loanInfo->loan_end_date = $loanEndDate;
                    $loanInfo->total_loan_amount = $request->total_loan_amount;
                    $loanInfo->total_emi_count =$request->total_emi_count;
                    $loanInfo->loan_emi_amount = number_format(($request->total_loan_amount/$request->total_emi_count), 2, '.', '');
                    $loanInfo->loan_fiscale_year = $fiscaleYear;
                    $loanInfo->loan_title = $request->loan_title;
                    $loanInfo->loan_status = 'due';
                    $loanInfo->created_by = Auth::user()->user_name;
                    $loanInfo->created_id = Auth::user()->id;
                    $loanInfo->created_district = !empty(Auth::user()->assign_district)?Auth::user()->assign_district:'system';
                    $loanInfo->created_district_id = !empty(Auth::user()->assign_district_id)?Auth::user()->assign_district_id:-1;
                    $loanInfo->save();

                    System::EventLogWrite('Member Loan Add: Add Loan ',json_encode($loanInfo));

                    return ['status' => true, 'message' => 'Member Loan information added.', 'loanInfo'=>$loanInfo];

                }else return ['status' => false, 'message' => 'Profile Data not found. Please check your input information!'] ;
            } else return ['status' => false, 'message' => 'Not eligible !'];

        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function memberLoanHistorySubmitProcess($request, $id)
    {
        $memberProfile = MemberProfile::where('id',$id)->first();
        $loginUser = Auth::user();

        try {
            if($loginUser->user_type == 'administrator' || $memberProfile->member_registration_district_id == $loginUser->assign_district_id ) {
                if(isset($memberProfile->id)){

                    #LonInfoCheck
                    $loanInfo = MemberLoanInfo::where('id', $request->loan_info_id)->where('loan_member_id',$id)->where('loan_status', 'due')->first();
                    if(!isset($loanInfo->id))
                        throw new Exception('Loan Information not found. Please check your information correctly.');

                    $loan_history = MemberLoanPaymentHistory::where('loan_payment_member_id',$id)->where('loan_info_id',$request->loan_info_id)->get();
                    $total_loan_paid=0;
                    if(count($loan_history)>0){
                        $total_loan_paid = collect($loan_history)->sum('loan_payment_emi_amount');
                        if(($request->total_paid_emi_amount + $total_loan_paid) > $loanInfo->total_loan_amount)
                            throw new Exception('Paid Amount exceed your loan amount. Please check your information correctly.');

                    }

                    #CheckTotalFees Amount
                    if(($request->total_paid_emi_amount % $request->loan_payment_emi_amount) !=0)
                        throw new Exception('Total Paid Amount must be multiple of EMI amount. Please check your information correctly.');

                    $payment_month_count = System::getMonthsBetweenDates($request->member_loan_start_date,$request->member_loan_end_date);

                    if(($payment_month_count*$request->loan_payment_emi_amount)!=$request->total_paid_emi_amount){
                        System::EventLogWrite('Loan Payment',"SDate: ".$request->member_loan_start_date."|EDate: ".$request->member_loan_end_date." | Month Count: ".$payment_month_count." | MonthlyFess: ".$request->loan_payment_emi_amount." | Total Pay Fees".$request->total_paid_emi_amount);
                        throw new Exception('Payment amount not sufficent!!');
                    }
                    System::EventLogWrite('Loan Payment',"SDate: ".$request->member_loan_start_date."|EDate: ".$request->member_loan_end_date." | Month Count: ".$payment_month_count." | MonthlyFess: ".$request->loan_payment_emi_amount." | Total Pay Fees".$request->total_paid_emi_amount);


                    #loan start date
                    //$loanStartDate = date('Y-m-d', strtotime("-1 month",strtotime($request->member_loan_start_date)));
                    $loanStartDate = date('Y-m-d', strtotime($request->member_loan_start_date));
                    #loan end date
                    $loanEndDate = date('Y-m-d', strtotime($request->member_loan_end_date));

                    #if end date is not found current months will be the end date
                    $now = Carbon::now();
                    $date = $now->startOfMonth();

                    $start    = new DateTime($loanStartDate);
                    $end      = new DateTime($loanEndDate ? $loanEndDate : $date);
                    $interval = DateInterval::createFromDateString('1 month');
                    $period   = new DatePeriod($start, $interval, $end);

                    foreach($period as $dt){

                        $loanHistroy = new MemberLoanPaymentHistory();
                        $loanHistroy->loan_info_id = $loanInfo->id;
                        $loanHistroy->loan_payment_member_id = $memberProfile->id;
                        $loanHistroy->loan_payment_member_name = $memberProfile->member_name;
                        $loanHistroy->loan_payment_leadger_number = $request->loan_payment_leadger_number;
                        $loanHistroy->loan_payment_year = $dt->format("Y");
                        $loanHistroy->loan_payment_months = $dt->format("m");
                        $loanHistroy->loan_payment_emi_amount = $request->loan_payment_emi_amount;
                        $loanHistroy->loan_payment_way = $request->loan_payment_way;

                        $loanHistroy->created_by = Auth::user()->user_name;
                        $loanHistroy->created_id = Auth::user()->id;
                        $loanHistroy->created_district = !empty(Auth::user()->assign_district)?Auth::user()->assign_district:'system';
                        $loanHistroy->created_district_id = !empty(Auth::user()->assign_district_id)?Auth::user()->assign_district_id:-1;
                        $loanHistroy->save();

                        System::EventLogWrite('Member Laon Payment : Payment History',json_encode($loanHistroy));
                    }

                    #LaonInfoUpdate
                    System::EventLogWrite('Member Laon Info Updat : Paid '.($request->total_paid_emi_amount + $total_loan_paid).'##'.$loanInfo->total_loan_amount,json_encode($loanInfo));
                    if((float)($request->total_paid_emi_amount + $total_loan_paid) == (float) $loanInfo->total_loan_amount){
                        $loanInfo->loan_status='paid';
                        $loanInfo->save();
                        System::EventLogWrite('Member Laon Info Updat : Paid',json_encode($loanInfo));
                    }

                    return ['status' => true, 'message' => 'Member Loan payment added Successfully.'];

                }else return ['status' => false, 'message' => 'Profile Data not found. Please check your input information!'] ;
            } else return ['status' => false, 'message' => 'Not eligible !'];
        } catch (\Exception $e) {

            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function memberProfileDonationSubmitProcess($request, $id)
    {
        $memberProfile = MemberProfile::where('id',$id)->first();
        $loginUser = Auth::user();

        try {
            if($loginUser->user_type == 'administrator' || $memberProfile->member_registration_district_id == $loginUser->assign_district_id ) {
                if(isset($memberProfile) && !empty($memberProfile)){

                    #forward slash fiscal year
                    $fiscaleYear = implode('/', $request->donation_fiscale_year);

                    $memberDonation = new MemberDonationDistribution();
                    $memberDonation->donation_member_id = $memberProfile->id;
                    $memberDonation->donation_member_name = $memberProfile->member_name;
                    $memberDonation->donation_member_leadger_number = $request->donation_member_leadger_number;
                    $memberDonation->donation_fiscale_year = $fiscaleYear;
                    $memberDonation->donation_date = date('Y-m-d', strtotime($request->donation_date));
                    $memberDonation->donation_amount = $request->donation_amount;
                    $memberDonation->donation_title = $request->donation_title;
                    $memberDonation->created_by = Auth::user()->user_name;
                    $memberDonation->created_id = Auth::user()->id;
                    $memberDonation->created_district = !empty(Auth::user()->assign_district)?Auth::user()->assign_district:'system';
                    $memberDonation->created_district_id = !empty(Auth::user()->assign_district_id)?Auth::user()->assign_district_id:-1;
                    $memberDonation->save();

                    System::EventLogWrite('Member Registration Detail: Donation',json_encode($memberDonation));
                    return ['status' => true, 'message' => 'Member Donation Saved Successfully.', 'fees'=>$memberDonation];

                }else return ['status' => true, 'message' => 'Member profile not found, please check your inputData not found!']; ;
            } else return ['status' => false, 'message' => 'Not eligible !'];

        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Member donation not saved, please check your input'];
        }
    }

    /**
     * member profile data By ID.
     *
     * @return \Illuminate\Http\Response
     */

    public function getMemberProfileDetailsByID($member_id){
        try {

            $details = $this->memberRepository->getMemberProfileDetailsByMemberID($member_id);

            if(isset($details['profile']->id)){
                return ['status' => true, 'data' => $details];
            }else return ['status' => false, 'message' => 'Member profile not found'];


        } catch (\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Profile not completed. Please check your network connectivity!!.'];
        }


    }
}
