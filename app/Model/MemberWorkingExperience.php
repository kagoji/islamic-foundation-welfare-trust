<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MemberWorkingExperience extends Model
{
    use SoftDeletes;
    protected $table = 'member_working_experience_histories';
    protected $guarded = [];
}
