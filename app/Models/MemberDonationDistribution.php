<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MemberDonationDistribution extends Model
{
    use SoftDeletes;
    protected $table = 'member_donation_distributions';
    protected $guarded = [];
}
