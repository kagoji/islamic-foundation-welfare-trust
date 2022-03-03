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
            'loan_start_date',
            'total_loan_amount',
            'total_emi_count',
            'loan_emi_amount',
            'loan_fiscale_year',
            'load_description',
            'loan_status',
        ];
    }
}
