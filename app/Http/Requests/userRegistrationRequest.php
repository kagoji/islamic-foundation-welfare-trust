<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class userRegistrationRequest extends FormRequest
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
            'user_name' => 'required',
            'email' => 'required',
            'assign_division_id' => 'required|numeric',
            'assign_district_id' => 'required|numeric',
            'user_mobile_number' => 'required|regex:/(01)[0-9]{9}/|unique:member_profiles,member_mobile_number',
            'user_nid' => 'required|regex:/[0-9]{9}/|unique:member_profiles,member_nid',
            'user_profile_image' => 'image|mimes:jpeg,png,jpg|max:3072',
        ];
    }
}
