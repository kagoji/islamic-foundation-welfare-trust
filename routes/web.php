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

use Illuminate\Support\Facades\Route;

/*
#######################
## Default Routes
######################
*/
Route::get('/', array('as' => 'login', 'task' => 'view', 'uses' => 'SystemAuthController@authLogin'));
Route::get('/login', array('as' => 'login', 'task' => 'view', 'uses' => 'SystemAuthController@authLogin'));
Route::post('/login', array('as' => 'login', 'task' => 'view', 'uses' => 'SystemAuthController@authPostLogin'));

$groups = [
    'administrator', 'divisional-administrator','district-administrator'
];

foreach ($groups as $group) {

    Route::prefix($group)->group(function () use ($group){

        Route::group([ 'middleware' => 'auth'],function(){
            Route::get('/logout/{email}', array('as' => 'logout', 'task' => 'logout', 'uses' => 'SystemAuthController@authLogout'));
            //Route::get('/dashboard', array('as' => 'login', 'task' => 'view', 'uses' => 'Admin\AdminController@adminDashboard'));
            #Member Basic Registration
            Route::get('/member/registration', array('as' => 'Member Registration', 'task' => 'view', 'uses' => 'Member\MemberRegistrationController@memberRegistrationPage'));
            Route::post('/member/registration', array('as' => 'Member Registration', 'task' => 'view', 'uses' => 'Member\MemberRegistrationController@memberRegistrationSubmit'));
            Route::get('/member/profile/details/{encrypt_member_id}', array('as' => 'Member Profile Details', 'task' => 'view', 'uses' => 'Member\MemberRegistrationController@memberProfileDetails'));
            Route::post('/member/profile/details/{encrypt_member_id}', array('as' => 'Member Profile Details', 'task' => 'save', 'uses' => 'Member\MemberRegistrationController@saveMemberProfileDetails'));
            Route::post('/member/profile/education/{encrypt_member_id}', array('as' => 'Member Profile Education', 'task' => 'save', 'uses' => 'Member\MemberRegistrationController@saveMemberProfileEducation'));
            Route::post('/member/profile/fees/{encrypt_member_id}', array('as' => 'Member Profile Fees', 'task' => 'save', 'uses' => 'Member\MemberRegistrationController@saveMemberProfileFees'));
            Route::post('/member/profile/loan/{encrypt_member_id}', array('as' => 'Member Profile Fees', 'task' => 'save', 'uses' => 'Member\MemberRegistrationController@saveMemberProfileLoan'));
            Route::post('/member/profile/donation/{encrypt_member_id}', array('as' => 'Member Profile Fees', 'task' => 'save', 'uses' => 'Member\MemberRegistrationController@saveMemberProfileDonation'));


            Route::post('/register/member',array('as' => 'Create Member Profile', 'task' => 'view', 'uses' => 'Admin\AdminController@createMemberProfile'));
            Route::get('/member/profile-search', array('as' => 'Create Member Profile', 'task' => 'view', 'uses' => 'Admin\AdminController@searchProfile'));
            Route::get('/member/profile/search', array('as' => 'Create Member Profile', 'task' => 'view', 'uses' => 'Admin\AdminController@getProfile'));

            #AjaxUpazilaList
            Route::get('/get-district/by-division-{division_id}', array('as' => 'Get District List', 'task' => 'view', 'uses' => 'Common\CommonInfoController@getDistrictListByDivison'));
            Route::get('/get-upazila/by-district-{district_id}', array('as' => 'Get Upazila List', 'task' => 'view', 'uses' => 'Common\CommonInfoController@getUpazilaListByDistrict'));
            Route::get('/get-union/by-upazila-{upazila_id}', array('as' => 'Get Union List', 'task' => 'view', 'uses' => 'Common\CommonInfoController@getUnionListByUpazila'));

        });
        

    });

    
}

/*
#######################
## Admin Routes
######################
*/
Route::group(['prefix' => 'administrator', 'middleware' => 'administrator'],function(){
    Route::get('/logout/{email}', array('as' => 'logout', 'task' => 'logout', 'uses' => 'SystemAuthController@authLogout'));
    Route::get('/dashboard', array('as' => 'login', 'task' => 'view', 'uses' => 'Admin\AdminController@adminDashboard'));
    // Route::get('/member/register', array('as' => 'Member Register', 'task' => 'view', 'uses' => 'Admin\AdminController@memberRegister'));
    Route::post('/register/member',array('as' => 'Create Member Profile', 'task' => 'view', 'uses' => 'Admin\AdminController@createMemberProfile'));
    Route::get('/member/profile-search', array('as' => 'Create Member Profile', 'task' => 'view', 'uses' => 'Admin\AdminController@searchProfile'));
    Route::get('/member/profile/search', array('as' => 'Create Member Profile', 'task' => 'view', 'uses' => 'Admin\AdminController@getProfile'));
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


Route::get('/member/profiles', array('as' => 'Divisional Amdin Dashboard', 'task' => 'view', 'uses' => 'Admin\AdminController@memberProfiles'));