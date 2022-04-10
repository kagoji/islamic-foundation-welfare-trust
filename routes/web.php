<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use App\System;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Route;

/*
#######################
## Default Routes
######################
*/
Route::get('/', array('as' => 'login', 'task' => 'view', 'uses' => 'SystemAuthController@authLogin'));
Route::get('/login', array('as' => 'login', 'task' => 'view', 'uses' => 'SystemAuthController@authLogin'));
Route::post('/login', array('as' => 'login', 'task' => 'view', 'uses' => 'SystemAuthController@authPostLogin'));
Route::get('/profile/qr-view/{encrypt_member_id}', array('as' => 'QR Landing', 'task' => 'view', 'uses' => 'Common\ProfileManageController@profileQrLandingPage'));
Route::get('/profile/card/{encrypt_member_id}', array('as' => 'QRProfileID', 'task' => 'view', 'uses' => 'Common\ProfileManageController@profilePublicCardPage'));
Route::get('/profile/card/download/{encrypt_member_id}', array('as' => 'QR Profile Details', 'task' => 'view', 'uses' => 'Common\ProfileManageController@profilePublicIdCardDownload'));
Route::get('/404', array('as' => '404 Page', 'task' => 'view', 'uses' => 'Common\ProfileManageController@get404Page'));

$groups = [
    'administrator', 'divisional-administrator','district-administrator'
];

foreach ($groups as $group) {

    Route::prefix($group)->group(function () use ($group){

        Route::group([ 'middleware' => 'auth'],function(){
            Route::get('/logout/{email}', array('as' => 'logout', 'task' => 'logout', 'uses' => 'SystemAuthController@authLogout'));
            Route::get('/change-password', array('as' => 'Change Password', 'task' => 'Change Password', 'uses' => 'SystemAuthController@changePasswordForm'));
            Route::post('/change-password', array('as' => 'Change Password', 'task' => 'Change Password', 'uses' => 'SystemAuthController@changePassword'));
            //Route::get('/dashboard', array('as' => 'login', 'task' => 'view', 'uses' => 'Admin\AdminController@adminDashboard'));

            #UserManagement
            Route::get('/user/management', array('as' => 'User Management', 'task' => 'view', 'uses' => 'Admin\AdminController@UserManagement'));
            Route::post('/user/management', array('as' => 'User Management', 'task' => 'view', 'uses' => 'Admin\AdminController@userProfileSave'));
            #ChangeUserStatus
            Route::get('/change/user/status/{user_id}/{status}', array('as' => 'Change User Status', 'task' => 'edit', 'uses' => 'Admin\AdminController@changeUserStatus'));

            #Member Basic Registration
            Route::get('/member/registration', array('as' => 'Member Registration', 'task' => 'view', 'uses' => 'Member\MemberRegistrationController@memberRegistrationPage'));
            Route::post('/member/registration', array('as' => 'Member Registration', 'task' => 'view', 'uses' => 'Member\MemberRegistrationController@memberRegistrationSubmit'));
            Route::get('/member/profile/details/{encrypt_member_id}', array('as' => 'Member Profile Details', 'task' => 'view', 'uses' => 'Member\MemberRegistrationController@memberProfileDetails'));
            Route::post('/member/profile/details/basic', array('as' => 'Member Profile Details Basic Update', 'task' => 'save', 'uses' => 'Member\MemberRegistrationController@saveMemberProfileDetailsBasic'));
            Route::post('/member/profile/details/address', array('as' => 'Member Profile Address Update', 'task' => 'save', 'uses' => 'Member\MemberRegistrationController@saveMemberProfileAddressDetails'));
            Route::post('/member/profile/details/education', array('as' => 'Member Profile Education', 'task' => 'save', 'uses' => 'Member\MemberRegistrationController@saveMemberProfileEducation'));
            Route::post('/member/profile/details/experience', array('as' => 'Member Profile Experience', 'task' => 'save', 'uses' => 'Member\MemberRegistrationController@saveMemberProfileExperience'));


            #Member file Export
            Route::get('/member/export', array('as' => 'Member Excel Export', 'task' => 'download', 'uses' => 'Common\CommonInfoController@getExport'));

            


            Route::post('/register/member',array('as' => 'Create Member Profile', 'task' => 'view', 'uses' => 'Admin\AdminController@createMemberProfile'));
            #ProfileSearch
            Route::get('/member/profile-search', array('as' => 'Member Profile Search', 'task' => 'view', 'uses' => 'Common\ProfileManageController@memberProfileSerachPage'));
          
            #Member fees
            Route::get('/member/fees', array('as' => 'Member Fees', 'task' => 'view', 'uses' => 'Member\MemberFeesController@memberFeesPage'));
            Route::post('/member/fees', array('as' => 'Member Fees save', 'task' => 'save', 'uses' => 'Member\MemberFeesController@saveMemberProfileFees'));

            #Member loan 
            Route::get('/member/loan', array('as' => 'Member Loan', 'task' => 'view', 'uses' => 'Member\MemberLoanController@memberLoanPage'));
            Route::post('/member/loan', array('as' => 'Member Profile Loan History', 'task' => 'save', 'uses' => 'Member\MemberLoanController@memberLoanCollect'));
            Route::post('/member/loan/add', array('as' => 'Member Profile Loan Add', 'task' => 'save', 'uses' => 'Member\MemberLoanController@saveMemberProfileLoan'));

            Route::get('/member/loan-allocation', array('as' => 'Member Loan Allocation', 'task' => 'view', 'uses' => 'Member\MemberLoanController@memberLoanAllocationPage'));
            Route::get('/member/loan-recovery', array('as' => 'Member Loan Recovery', 'task' => 'view', 'uses' => 'Member\MemberLoanController@memberLoanRecoveryPage'));

            #Member donation
            Route::get('/member/donation', array('as' => 'Member Donation', 'task' => 'view', 'uses' => 'Member\MemberDonationController@memberDonationPage'));
            Route::post('/member/donation', array('as' => 'Member Donation Save', 'task' => 'save', 'uses' => 'Member\MemberDonationController@saveMemberProfileDonation'));

            #AjaxUpazilaList
            Route::get('/get-district/by-division-{division_id}', array('as' => 'Get District List', 'task' => 'view', 'uses' => 'Common\CommonInfoController@getDistrictListByDivison'));
            Route::get('/get-upazila/by-district-{district_id}', array('as' => 'Get Upazila List', 'task' => 'view', 'uses' => 'Common\CommonInfoController@getUpazilaListByDistrict'));
            Route::get('/get-union/by-upazila-{upazila_id}', array('as' => 'Get Union List', 'task' => 'view', 'uses' => 'Common\CommonInfoController@getUnionListByUpazila'));

            #MemberList
            Route::get('/member/list', array('as' => 'Member List', 'task' => 'view', 'uses' => 'Common\ProfileManageController@getAllMemberList'));
            Route::get('//member/list/dst', array('as' => 'Member List', 'task' => 'view', 'uses' => 'Common\ProfileManageController@member/loan-recovery'));
            Route::get('/member/imam/list', array('as' => 'Member List of Imam', 'task' => 'view', 'uses' => 'Common\ProfileManageController@getAllImamList'));
            Route::get('/member/khatib/list', array('as' => 'Member List of Khatib', 'task' => 'view', 'uses' => 'Common\ProfileManageController@getAllKatibList'));
            Route::get('/member/muazzin/list', array('as' => 'Member List of Muazzin', 'task' => 'view', 'uses' => 'Common\ProfileManageController@getAllMuazzinList'));

        });
    });
}

/*
#######################
## Admin Routes
######################
*/
Route::group(['prefix' => 'administrator', 'middleware' => 'administrator'],function(){
    Route::get('/dashboard', array('as' => 'login', 'task' => 'view', 'uses' => 'Admin\AdminController@adminDashboard'));
});

/*
#######################
## Divisional Admin Routes
######################
*/
Route::group(['prefix' => 'divisional-administrator','middleware' => 'division_administrator'],function(){
    Route::get('/dashboard', array('as' => 'Divisional Amdin Dashboard', 'task' => 'view', 'uses' => 'DivisionalAdmin\DivisionalAdminController@adminDashboard'));
});

/*
#######################
## District Admin Routes
######################
*/
Route::group(['prefix' => 'district-administrator','middleware' => 'district_administrator'],function(){
    Route::get('/dashboard', array('as' => 'District Amdin Dashboard', 'task' => 'view', 'uses' => 'DistrictAdmin\DistrcitAdminController@adminDashboard'));
});


Route::get('check-memeber',function(){

    $number=12;
    $encrypt = System::EncryptData($number);
    echo "<br>".$encrypt;
    $dencrypt = System::DecryptData($encrypt);
    echo "<br>".$dencrypt;
//     $str = "i:2;";
// $data = @unserialize($str);
// if ($data !== false) {
//     echo "ok".$data;
// } else {
//     echo "not ok";
// }
//     $encrypt_member_id =12;
//    //echo Crypt::encrypt($encrypt_member_id);

 //echo System::getMonthsBetweenDates('8/01/2020','10/01/2020');

        // $start_date = date("Y-m-d", strtotime('8/12/2020'));
        // $end_date = date("Y-m-d", strtotime('10/09/2020'));
        // $startDate = $start_date instanceof Datetime ? $start_date : new DateTime($start_date);
        // $endDate = $end_date instanceof Datetime ? $end_date : new DateTime($end_date);
        // $interval = $startDate->diff($endDate);
        // $months = ($interval->y * 12) + $interval->m;

        // echo "##>".$interval->m;

                    // $start    = new DateTime('8/01/2020');
                    // $end      = new DateTime('10/01/2020');
                    // $interval = DateInterval::createFromDateString('1 month');
                    // $period   = new DatePeriod($start, $interval, $end);

                    // foreach ($period as $dt) {

               
                    //  echo "<br>".$dt->format("Y").$dt->format("m");
                    
                    // }


});

Route::get('qr-check',function(){

    return view('card.id-card-pdf');
});
