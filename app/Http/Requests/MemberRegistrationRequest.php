<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MemberRegistrationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'digits.*' => 'required|numeric|digits_between:0,9',
            'digits' => 'array|size:8',
            'division' => 'required|numeric',
            'district' => 'required|numeric',
            'upazila' => 'required|numeric',
            'union' => 'required|numeric',
            'postOffice' => 'required|alpha',
            'member_name' => 'required|alpha',
            'member_type' => 'required|alpha',
            'reg_work_mosque_name' => 'required|alpha',
            'current_division_name' => 'required|alpha',
            'current_district_name' => 'required|alpha',
            'current_upazila_name' => 'required|alpha',
            'current_union_name' => 'required|alpha',
            'current_village_name' => 'required|alpha',
            'current_postOffice_name' => 'required|alpha',
            'member_mobile_number' => 'required|regex:/(01)[0-9]{9}/',
            'member_nid' => 'required|regex:/(01)[0-9]{9}/',
            'member_profile_image' => 'image|mimes:jpeg,png,jpg|max:3072',
            'member_registration_date' => 'required|date',
            'member_social_account_link' => 'required|url'
        ];
    }
}
