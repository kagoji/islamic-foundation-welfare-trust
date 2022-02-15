<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MemberLoanPaymentHistory extends Model
{
    use SoftDeletes;
    protected $table = 'member_loan_payment_histories';
    protected $guarded = [];
}
