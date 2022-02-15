<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MemberMonthlyFeesHistory extends Model
{
    use SoftDeletes;
    protected $table = 'member_monthly_fees_histories';
    protected $guarded = [];
}
