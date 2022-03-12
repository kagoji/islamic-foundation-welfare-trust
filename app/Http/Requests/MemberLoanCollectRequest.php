<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MemberLoanCollectRequest extends FormRequest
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
            'member_loan_start_date'=> 'required|date',
            'member_loan_end_date'=> 'required|date|after:member_loan_start_date',
            'loan_title'=> 'required',
            'loan_info_id'=> 'required',
            'loan_payment_emi_amount'=> 'required|numeric',
            'total_paid_emi_amount'=> 'required|numeric',
            'loan_payment_leadger_number'=> 'required|unique:member_loan_payment_histories,loan_payment_leadger_number',
            'loan_payment_way'=> 'required',
        ];
    }
}
