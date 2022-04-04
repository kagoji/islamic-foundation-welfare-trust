<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MemberAddressRequest extends FormRequest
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
//            'meta_member_address_key' => 'array|size:3',
//            'current_work_mosque_name' => 'array|min:4',
            
            'district.current_working_address' => 'required_with:division.current_working_address',
            'district.present_address' => 'required_with:division.present_address',
            'district.permanent_address' => 'required_with:division.permanent_address',

            'upazila.current_working_address' => 'required_with:division.current_working_address',
            'upazila.present_address' => 'required_with:division.present_address',
            'upazila.permanent_address' => 'required_with:division.permanent_address',

            'union.current_working_address' => 'required_with:division.current_working_address',
            'union.present_address' => 'required_with:division.present_address',
            'union.permanent_address' => 'required_with:division.permanent_address',

            'thana.current_working_address' => 'required_with:division.current_working_address',
            'thana.present_address' => 'required_with:division.present_address',
            'thana.permanent_address' => 'required_with:division.permanent_address',

            'post_office.current_working_address' => 'required_with:division.current_working_address',
            'post_office.present_address' => 'required_with:division.present_address',
            'post_office.permanent_address' => 'required_with:division.permanent_address',


            'village.current_working_address' => 'required_with:division.current_working_address',
            'village.present_address' => 'required_with:division.present_address',
            'village.permanent_address' => 'required_with:division.permanent_address',


        ];
    }
}
