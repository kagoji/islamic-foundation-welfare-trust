<?php

namespace App\Services;

use App\Model\MemberAddressMeta;
use App\User;
use Exception;
use App\System;
use Illuminate\Support\Str;

use App\Model\MemberProfile;
use App\Model\Product\ProductMeta;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\MemberRepositoryInterface;


class MemberProfileService{
    protected $memberRepository;

    public function __construct(MemberRepositoryInterface $memberRepository)
    {
        $this->memberRepository = $memberRepository;
    }

    
    /**
     * member profile data.
     *
     * @return \Illuminate\Http\Response
     */

     public function getMemberProfileDetailsBySearch($search_by,$search){
         try {

            $details = $this->memberRepository->getMemberProfileDetailsByKey($search_by,$search);

            if(isset($details['profile']->id)){
                return ['status' => true, 'data' => $details];
            }else return ['status' => false, 'message' => 'Member profile not found'];


        } catch (\Exception $e) {
            DB::rollBack();
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Search not completed. Please check your network connectivity!!.'];
        }

        
     }

    

  
}
