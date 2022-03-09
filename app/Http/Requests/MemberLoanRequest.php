<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MemberLoanRequest extends FormRequest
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
            'loan_start_date'=> 'required|date',
            'loan_fiscale_year.*'=> 'required',
            'loan_title'=> 'required|max:50',
            'loan_emi_amount'=> 'required|numeric',
            'total_loan_amount'=> 'required|numeric',
            'total_emi_count'=> 'required',
        ];
    }
}
