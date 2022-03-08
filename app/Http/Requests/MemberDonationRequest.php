<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MemberDonationRequest extends FormRequest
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
            'donation_member_leadger_number'=> 'required',
            'encrypt_member_id'=> 'required',
            'donation_amount'=> 'required|numeric',
            'donation_fiscale_year.*'=> 'required',
            'donation_title'=> 'required',
            'donation_date'=> 'required|date'
        ];
    }
}
