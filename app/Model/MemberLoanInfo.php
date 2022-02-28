<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MemberLoanInfo extends Model
{
    use SoftDeletes;
    protected $table = 'member_loan_infos';
    protected $guarded = [];
}
