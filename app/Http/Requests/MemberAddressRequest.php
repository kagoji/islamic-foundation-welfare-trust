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
            'meta_member_division',
            'meta_member_district',
            'meta_member_upazilla',
            'meta_member_union',
            'meta_member_thana',
            'meta_member_post_office',
            'meta_member_village',
        ];
    }
}
