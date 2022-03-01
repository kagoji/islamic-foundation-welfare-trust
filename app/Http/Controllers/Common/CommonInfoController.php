<?php

namespace App\Http\Controllers\Common;

use App\System;
use App\Model\Union;
use App\Model\Upazila;
use App\Model\District;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class CommonInfoController extends Controller
{
    public function __construct()
    {
        $this->page_title = request()->route()->getName() ?? request()->route()->getName();
        System::AccessLogWrite();
        $getPrefix = Request()->route()->getPrefix();
        $this->prefix = !empty($getPrefix) ? $getPrefix : (Auth::check() ? Auth::user()->user_type : '');
    }

     /**
     * Get District List By Divison
     * if user meta data exist then update else insert user meta data.
     *
     * @param  Request $division_id
     * @return
     */
    public function getDistrictListByDivison($division_id)
    {

        try {
            $list_option = "<option value='0'>District</option>";
            $districts_list = District::where('division_id',$division_id)->orderBy('district_code','asc')->get();

            if(count($districts_list)>0){
                foreach ($districts_list as $key =>$district)
                   // $list_option .= "<option data-code='$district->district_code' value='$district->id'>$district->district_name-$district->district_code</option>";
                    $list_option .= "<option data-code='$district->district_code' value='$district->id'>$district->district_name</option>";
            }

            return $list_option;

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            \App\System::ErrorLogWrite($message);
            return $list_option;
        }
    }

    /**
     * Get Upazila List By District
     * if user meta data exist then update else insert user meta data.
     *
     * @param  Request $district_id
     * @return
     */
    public function getUpazilaListByDistrict($district_id)
    {

        try {
            $list_option = "<option value='0'>Upazilla</option>";
            $upazilas_list = Upazila::where('district_id',$district_id)->orderBy('upazila_code','asc')->get();

            if(count($upazilas_list)>0){
                foreach ($upazilas_list as $key =>$upazila)
                    //$list_option .= "<option data-code='$upazila->upazila_code' value='$upazila->id'>$upazila->upazila_name-$upazila->upazila_code</option>";
                    $list_option .= "<option data-code='$upazila->upazila_code' value='$upazila->id'>$upazila->upazila_name</option>";
            }

            return $list_option;

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            \App\System::ErrorLogWrite($message);
            return $list_option;
        }
    }

    /**
     * Get Union List By Upazila
     * if user meta data exist then update else insert user meta data.
     *
     * @param  Request $upazila_id
     * @return
     */
    public function getUnionListByUpazila($upazila_id)
    {

        try {
            $list_option = "<option value='0'>Union</option>";
            $union_list = Union::where('upazilla_id',$upazila_id)->orderBy('unions_code','asc')->get();

            if(count($union_list)>0){
                foreach ($union_list as $key =>$union)
                    //$list_option .= "<option data-code='$union->unions_code' value='$union->id'>$union->union_name-$union->unions_code</option>";
                    $list_option .= "<option data-code='$union->unions_code' value='$union->id'>$union->union_name</option>";
            }

            return $list_option;

        } catch (\Exception $e) {
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            \App\System::ErrorLogWrite($message);
            return $list_option;
        }
    }
}
