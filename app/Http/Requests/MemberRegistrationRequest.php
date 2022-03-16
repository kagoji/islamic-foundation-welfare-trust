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
            'member_name' => 'required|min:4|max:150',
            'member_type' => 'required|min:4|max:150',
            'membership_registration_mosque_name' => 'required|min:4|max:150',
            'current_work_mosque_name' => 'required|min:4|max:150',
            'member_registration_division' => 'required|min:4|max:150',
            'member_registration_district' => 'required|min:4|max:150',
            'member_registration_upazilla' => 'required|min:4|max:150',
            'member_registration_union' => 'required|min:4|max:150',
            'meta_member_village' => 'required|min:4|max:150',
            'meta_member_thana' => 'required|min:4|max:150',
            'meta_member_post_office' => 'required|min:4|max:150',
            'member_mobile_number' => 'required|regex:/(01)[0-9]{9}/|unique:member_profiles,member_mobile_number',
            'member_nid' => 'required|regex:/[0-9]{9}/|unique:member_profiles,member_nid',
            'member_profile_image' => 'image|mimes:jpeg,png,jpg|max:3072',
            'member_registration_date' => 'required|date',
            'member_social_account_link' => 'required_if:member_social_account,facebook,twitter',
            'member_monthly_fees_start_date'=> 'required|date',
            'member_monthly_fees_amount'=> 'required|numeric',
        ];
    }
}
