<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MemberBasicUpdateRequest extends FormRequest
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
            
            'member_name' => 'required|min:4|max:150',
            'member_type' => 'required|min:4|max:150',
            'member_monthly_fees_start_date'=> 'required|date',
            'member_monthly_fees_amount'=> 'required|numeric',
            'member_mobile_number' => 'required|regex:/(01)[0-9]{9}/',
            'member_profile_image' => 'image|mimes:jpeg,png,jpg|max:3072',
            'member_social_account_link' => 'required_if:member_social_account,facebook,twitter'
        ];
    }
}
