<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MemberEducationalQualification extends Model
{
    use SoftDeletes;
    protected $table = 'member_educational_qualifications';
    protected $guarded = [];
}
