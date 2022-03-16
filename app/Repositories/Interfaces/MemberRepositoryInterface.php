<?php

namespace App\Repositories\Interfaces;


interface MemberRepositoryInterface
{
    public function getMemberProfileDetailsByKey($search_by,$search);
    public function getMemberProfileDetailsByMemberID($member_id);
}
