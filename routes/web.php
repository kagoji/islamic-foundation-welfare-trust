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
            Route::get('/member/register', array('as' => 'Member Register', 'task' => 'view', 'uses' => 'Admin\AdminController@memberRegister'));
            Route::post('/register/member',array('as' => 'Create Member Profile', 'task' => 'view', 'uses' => 'Admin\AdminController@createMemberProfile'));
            Route::get('/member/profile-search', array('as' => 'Create Member Profile', 'task' => 'view', 'uses' => 'Admin\AdminController@searchProfile'));
            Route::get('/member/profile/search', array('as' => 'Create Member Profile', 'task' => 'view', 'uses' => 'Admin\AdminController@getProfile'));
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
    Route::get('/member/register', array('as' => 'Member Register', 'task' => 'view', 'uses' => 'Admin\AdminController@memberRegister'));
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
