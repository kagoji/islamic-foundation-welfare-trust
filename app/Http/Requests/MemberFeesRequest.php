<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MemberFeesRequest extends FormRequest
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
            'encrypt_member_id'=> 'required',
            'fees_payment_from'=> 'required|date|before:fees_payment_to',
            'fees_payment_to'=> 'required|date|after:fees_payment_from',
            'fees_leadger_number'=> 'required|max:20',
            'fees_payment_amount'=> 'required|numeric',
            'total_fees_payment_amount'=> 'required|numeric',
            'fees_payment_way'=> 'required',
        ];
    }
}
