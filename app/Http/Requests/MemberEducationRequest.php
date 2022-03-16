<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MemberEducationRequest extends FormRequest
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
            'education_exam_name.*' => 'required',
            'education_exam_name.*' => 'required',
            'education_exam_board_or_university.*'=> 'required',
            'exam_passed_year.*'=> 'required',
            'exam_result.*'=> 'required',
            'traning_center_name' => 'required_if:member_is_trained_up,1',
            'training_team_number' => 'required_if:member_is_trained_up,1',
            'training_roll_number' => 'required_if:member_is_trained_up,1',
            'member_education_type' => 'required',
        ];
    }
}
