@extends('layouts.master')

@section('content')
    <div class="right_col" role="main">
        <div class="x_content">
            <form action="{{ url('/administrator/member/profile/search') }}" method="post" id="memberSearch">
                @csrf
                <div class="col-md-5">
                    <div class="form-group">
                        <label class="control-label col-md-4 col-sm-4 col-xs-12" for="member_nid">Member NID
                            <span class="required">*</span>
                        </label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <input type="text" id="member_nid" name="member_nid" required="required"
                                class="form-control col-md-7 col-xs-12 parsley-success" placeholder="Mobile">
                            <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="form-group">
                        <label class="control-label col-md-4 col-sm-4 col-xs-12" for="member_mobile">Member Mobile
                            <span class="required">*</span>
                        </label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <input type="text" id="member_mobile" name="member_mobile" required="required"
                                class="form-control col-md-7 col-xs-12 parsley-success" placeholder="NID">
                            <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-success" id="search_btn">Search</button>
                </div>
            </form>
        </div>


        <div class="x_panel">
            <div class="x_content">
                <div class="col-md-3 col-sm-3 col-xs-12 profile_left">
                    <div class="profile_img">
                        <div id="crop-avatar">
                            <!-- Current avatar -->
                            <img class="img-responsive avatar-view" src="{{ asset('images/picture.jpg') }}" alt="Avatar"
                                title="Change the avatar">
                        </div>
                    </div>
                    <h3>Samuel Doe</h3>
    
                    <ul class="list-unstyled user_data">
                        <li><i class="fa fa-map-marker user-profile-icon"></i> San Francisco, California, USA
                        </li>
    
                        <li>
                            <i class="fa fa-briefcase user-profile-icon"></i> Software Engineer
                        </li>
    
                        <li class="m-top-xs">
                            <i class="fa fa-external-link user-profile-icon"></i>
                            <a href="http://www.kimlabs.com/profile/" target="_blank">www.kimlabs.com</a>
                        </li>
                    </ul>
         
                </div>
                <div class="col-md-9 col-sm-9 col-xs-12">
    
                    <div class="" role="tabpanel" data-example-id="togglable-tabs">
                        <ul id="myTab1" class="nav nav-tabs bar_tabs left" role="tablist">
                            <li role="presentation" class="active"><a href="#tab_content11" id="home-tabb" role="tab"
                                    data-toggle="tab" aria-controls="home" aria-expanded="true">Profile</a>
                            </li>
                            <li role="presentation" class=""><a href="#tab_content22" role="tab" id="profile-tabb"
                                    data-toggle="tab" aria-controls="profile" aria-expanded="false">Address</a>
                            </li>
                            <li role="presentation" class=""><a href="#tab_content33" role="tab" id="profile-tabb3"
                                    data-toggle="tab" aria-controls="profile" aria-expanded="false">Education</a>
                            </li>
                            <li role="presentation" class=""><a href="#fees" role="tab" id="fees-tab"
                                data-toggle="tab" aria-controls="profile" aria-expanded="false">Fees</a>
                            </li>
                            <li role="presentation" class=""><a href="#loan" role="tab" id="loan-tab"
                                    data-toggle="tab" aria-controls="profile" aria-expanded="false">Loan</a>
                            </li>
                            <li role="presentation" class=""><a href="#donation" role="tab" id="loan-donation"
                                data-toggle="tab" aria-controls="profile" aria-expanded="false">Donation</a>
                            </li>
                        </ul>
                        <div id="myTabContent2" class="tab-content">
                            <div role="tabpanel" class="tab-pane fade active in" id="tab_content11" aria-labelledby="home-tab">
                                <form action="{{ url('/administrator/register/member') }}" class="form-horizontal form-label-left"
                                    method="post">
                                    @csrf
                                    <h4>Basic Information</h4>
                                    <div class="ln_solid"></div>
                                    <div class="form-group">
                                        <label class="control-label col-md-4 col-sm-4 col-xs-12" for="member-name">Member Name
                                            <span class="required">*</span>
                                        </label>
                                        <div class="col-md-8 col-sm-8 col-xs-12">
                                            <input type="text" id="member_name" name="member_name" required="required"
                                                class="form-control col-md-7 col-xs-12 parsley-success" readonly>
                                            <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-4 col-sm-4 col-xs-12" for="member_type">Member Type
                                            <span class="required">*</span>
                                        </label>
                                        <div class="col-md-8 col-sm-8 col-xs-12 d-flex">
                                            <div class="radio">
                                                <label class="hover">
                                                    <div class="iradio_flat-green hover" style="position: relative;"><input
                                                            type="radio" class="flat" name="member_type"
                                                            style="position: absolute; opacity: 0;"><ins class="iCheck-helper"
                                                            style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                    </div> Khatib
                                                </label>
                                            </div>
                                            <div class="radio">
                                                <label class="hover">
                                                    <div class="iradio_flat-green hover" style="position: relative;"><input
                                                            type="radio" class="flat" name="member_type"
                                                            style="position: absolute; opacity: 0;"><ins class="iCheck-helper"
                                                            style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                    </div> Imam
                                                </label>
                                            </div>
                                            <div class="radio">
                                                <label class="hover">
                                                    <div class="iradio_flat-green hover" style="position: relative;"><input
                                                            type="radio" class="flat" name="member_type"
                                                            style="position: absolute; opacity: 0;"><ins class="iCheck-helper"
                                                            style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                    </div> Muazzin
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-4 col-sm-4 col-xs-12" for="member_id">Member ID
                                            <span class="required">*</span>
                                        </label>
                                        <div class="col-md-8 col-sm-8 col-xs-12">
                                            <input type="text" id="social-media-account"
                                                                name="member_social_account" required="required"
                                                                class="form-control col-md-7 col-xs-12 parsley-success"
                                                                data-parsley-id="5" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                            for="member_profile_image">Member Image
                                        </label>
                                        <div class="col-md-8 col-sm-8 col-xs-12">
                                            <div class="fileupload fileupload-new" data-provides="fileupload">
                                                <img src="" alt="">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                            for="member_mobile_number">Member Mobile
                                            <span class="required">*</span>
                                        </label>
                                        <div class="col-md-8 col-sm-8 col-xs-12">
                                            <input type="text" id="member_mobile_number" name="member_mobile_number"
                                                required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                                                data-parsley-id="5" readonly>
                                            <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-4 col-sm-4 col-xs-12" for="member_nid">Member NID
                                            <span class="required">*</span>
                                        </label>
                                        <div class="col-md-8 col-sm-8 col-xs-12">
                                            <input type="text" id="member_nid" name="member_nid" required="required"
                                                class="form-control col-md-7 col-xs-12 parsley-success" data-parsley-id="5" readonly>
                                            <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                            for="member_social_account">Social Media Account
                                        </label>
                                        <div class="col-md-8 col-sm-8 col-xs-12">
                                            <input type="text" id="member_social_account" name="member_social_account"
                                                required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                                                data-parsley-id="5" readonly>
                                            <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                            for="member_social_account_link">Social Media Account Link
                                        </label>
                                        <div class="col-md-8 col-sm-8 col-xs-12">
                                            <input type="text" id="member_social_account_link" name="member_social_account_link"
                                                required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                                                data-parsley-id="5" readonly>
                                            <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="member_registration_date" class="control-label col-md-4 col-sm-4 col-xs-12">Member
                                            Registration Date</label>
                                        <div class="col-md-8 col-sm-8 col-xs-12">
                                            <input type="text" class="form-control" value="" readonly>
                                        </div>
                                    </div>
    
                                    <h4>Masjid Information (During Registration)</h4>
                                    <div class="ln_solid"></div>
                                    
                                    <div class="form-group">
                                        <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                            for="current_work_mosque_name">Working Mosque Name(Current)
                                            <span class="required">*</span>
                                        </label>
                                        <div class="col-md-8 col-sm-8 col-xs-12">
                                            <input type="text" id="current_work_mosque_name" name="current_work_mosque_name"
                                                required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                                                data-parsley-id="5" readonly>
                                            <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-4 col-sm-4 col-xs-12">Member Current Address</label>
                                        <div class="col-md-8 col-sm-8 col-xs-12">
                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr>
                                                        <th>District</th>
                                                        <td>
                                                            <div class="form-group">
                                                                <input type="text" id="current_work_mosque_name" name="current_work_mosque_name"
                                                                required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                                                                data-parsley-id="5" readonly>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Upazilla</th>
                                                        <td>
                                                            <input type="text" id="current_work_mosque_name" name="current_work_mosque_name"
                                                required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                                                data-parsley-id="5" readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Thana</th>
                                                        <td>
                                                             <input type="text" id="current_work_mosque_name" name="current_work_mosque_name" required="required" class="form-control col-md-7 col-xs-12 parsley-success" readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Union/Ward</th>
                                                        <td>
                                                            <input type="text" id="current-mosque-name" name="current_work_mosque_name" required="required" class="form-control col-md-7 col-xs-12 parsley-success" placeholder="Union/Ward" readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Post Office</th>
                                                        <td>
                                                            <input type="text" id="current-mosque-name" name="current_work_mosque_name" required="required" class="form-control col-md-7 col-xs-12 parsley-success" placeholder="Post Office" readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Village</th>
                                                        <td>
                                                            <input type="text" id="current-mosque-name" name="member_registration_union" required="required" class="form-control col-md-7 col-xs-12 parsley-success" placeholder="Village" readonly>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    
                                    <div class="ln_solid"></div>
                                    <div class="form-group">
                                        <div class="col-md-8 col-sm-8 col-xs-12 col-md-offset-3">
                                            <button class="btn btn-primary" type="button">Cancel</button>
                                            <button class="btn btn-primary" type="reset">Reset</button>
                                            <button type="submit" class="btn btn-success">Submit</button>
                                        </div>
                                    </div>
    
                                </form>
                            </div>
                            <div role="tabpanel" class="tab-pane fade" id="tab_content22" aria-labelledby="profile-tab">
                                <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left"
                                    novalidate="">
                                    <h4>Member Current Address</h4>
                                    <div class="ln_solid"></div>
                                    <div class="form-group">
                                        <label class="control-label col-md-2 col-sm-2 col-xs-12"></label>
                                        <div class="col-md-8 col-sm-8 col-xs-12">
                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr>
                                                        <th>District</th>
                                                        <td>
                                                            <div class="form-group">
                                                                <input type="text" class="form-control" value="" readonly>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Upazilla</th>
                                                        <td>
                                                            <input type="text" class="form-control" value="" readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Thana</th>
                                                        <td>
                                                            <input type="text" class="form-control" value="" readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Union/Ward</th>
                                                        <td>
                                                            <input type="text" class="form-control" value="" readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Post Office</th>
                                                        <td>
                                                            <input type="text" class="form-control" value="" readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Village</th>
                                                        <td>
                                                            <input type="text" class="form-control" value="" readonly>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
    
                                    <h4>Member Permanent Address</h4>
                                    <div class="ln_solid"></div>
                                    <div class="form-group">
                                        <label class="control-label col-md-2 col-sm-2 col-xs-12"></label>
                                        <div class="col-md-8 col-sm-8 col-xs-12">
                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr>
                                                        <th>District</th>
                                                        <td>
                                                            <div class="form-group">
                                                                <input type="text" class="form-control" value="" readonly>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Upazilla</th>
                                                        <td>
                                                            <input type="text" class="form-control" value="" readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Thana</th>
                                                        <td>
                                                            <input type="text" class="form-control" value="" readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Union/Ward</th>
                                                        <td>
                                                            <input type="text" class="form-control" value="" readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Post Office</th>
                                                        <td>
                                                            <input type="text" class="form-control" value="" readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Village</th>
                                                        <td>
                                                            <input type="text" class="form-control" value="" readonly>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
    
                                    <h4>Member Current Address</h4>
                                    <div class="ln_solid"></div>
                                    <div class="form-group">
                                        <label class="control-label col-md-2 col-sm-2 col-xs-12"></label>
                                        <div class="col-md-8 col-sm-8 col-xs-12">
                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr>
                                                        <th>District</th>
                                                        <td>
                                                            <div class="form-group">
                                                                <input type="text" class="form-control" value="" readonly>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Upazilla</th>
                                                        <td>
                                                            <input type="text" class="form-control" value="" readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Thana</th>
                                                        <td>
                                                            <input type="text" class="form-control" value="" readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Union/Ward</th>
                                                        <td>
                                                            <input type="text" class="form-control" value="" readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Post Office</th>
                                                        <td>
                                                            <input type="text" class="form-control" value="" readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Village</th>
                                                        <td>
                                                            <input type="text" class="form-control" value="" readonly>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
    
                                    <div class="ln_solid"></div>
                                    <div class="form-group">
                                        <div class="col-md-8 col-sm-8 col-xs-12 col-md-offset-3">
                                            <button class="btn btn-primary" type="button">Cancel</button>
                                            <button class="btn btn-primary" type="reset">Reset</button>
                                            <button type="submit" class="btn btn-success">Submit</button>
                                        </div>
                                    </div>
    
                                </form>
                            </div>
                            <div role="tabpanel" class="tab-pane fade" id="tab_content33" aria-labelledby="profile-tab">
                                <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left"
                                    novalidate="">
                                    <div class="form-group">
                                        <label class="control-label col-md-4 col-sm-4 col-xs-12" for="last-name">Education Type
                                            <span class="required">*</span>
                                        </label>
                                        <div class="col-md-8 col-sm-8 col-xs-12 d-flex">
                                            <div class="radio">
                                                <label class="hover">
                                                    <div class="iradio_flat-green hover" style="position: relative;"><input
                                                            type="radio" class="flat" name="member_type"
                                                            style="position: absolute; opacity: 0;"><ins class="iCheck-helper"
                                                            style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                    </div> Kaomi
                                                </label>
                                            </div>
                                            <div class="radio">
                                                <label class="hover">
                                                    <div class="iradio_flat-green hover" style="position: relative;"><input
                                                            type="radio" class="flat" name="member_type"
                                                            style="position: absolute; opacity: 0;"><ins class="iCheck-helper"
                                                            style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                    </div> Alia
                                                </label>
                                            </div>
                                            <div class="radio">
                                                <label class="hover">
                                                    <div class="iradio_flat-green hover" style="position: relative;"><input
                                                            type="radio" class="flat" name="member_type"
                                                            style="position: absolute; opacity: 0;"><ins class="iCheck-helper"
                                                            style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                    </div> General
                                                </label>
                                            </div>
                                            <div class="radio">
                                                <label class="hover">
                                                    <div class="iradio_flat-green hover" style="position: relative;"><input
                                                            type="radio" class="flat" name="member_type"
                                                            style="position: absolute; opacity: 0;"><ins class="iCheck-helper"
                                                            style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                    </div> Hifz
                                                </label>
                                            </div>
                                            <div class="radio">
                                                <label class="hover">
                                                    <div class="iradio_flat-green hover" style="position: relative;"><input
                                                            type="radio" class="flat" name="member_type"
                                                            style="position: absolute; opacity: 0;"><ins class="iCheck-helper"
                                                            style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                    </div> Kariyana
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-4 col-sm-4 col-xs-12" for="last-name">Trained Imam?
                                        </label>
                                        <div class="col-md-8 col-sm-8 col-xs-12 d-flex">
                                            <div class="radio">
                                                <label class="hover">
                                                    <div class="iradio_flat-green hover" onclick="yesCheck();" style="position: relative;"><input
                                                            type="radio" class="flat" id="trainedImam" name="member_type" value="yes"
                                                            style="position: absolute; opacity: 0;"><ins class="iCheck-helper"
                                                            style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                    </div> Yes
                                                </label>
                                            </div>
                                            <div class="radio">
                                                <label class="hover">
                                                    <div class="iradio_flat-green hover" onclick="noCheck();" style="position: relative;"><input
                                                            type="radio" class="flat" name="member_type" value="no"
                                                            style="position: absolute; opacity: 0;"><ins class="iCheck-helper"
                                                            style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                    </div> No
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group" id="trainingName">
                                        <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                            for="traning_center_name">Training Center Name
                                        </label>
                                        <div class="col-md-8 col-sm-8 col-xs-12">
                                            <input type="text" class="form-control" readonly>
                                            <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                        </div>
                                    </div>
                                    <div class="form-group" id="teamNumber">
                                        <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                            for="training_team_member">Team Number
                                        </label>
                                        <div class="col-md-8 col-sm-8 col-xs-12">
                                            <input type="text" class="form-control" readonly>
                                            <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                        </div>
                                    </div>
                                    <div class="form-group" id="trainingRoll">
                                        <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                            for="training_roll_number">Training Roll
                                        </label>
                                        <div class="col-md-8 col-sm-8 col-xs-12">
                                            <input type="text" class="form-control" readonly>
                                            <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                            for="training_team_member">Education Qualification
                                            <span class="required">*</span>
                                            <input type="hidden" value="0" id="totalEd">
                                        </label>
                                        <div class="col-md-8 col-sm-8 col-xs-12">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>Exam Name</th>
                                                        <th>Board/University</th>
                                                        <th>Pass Year</th>
                                                        <th>Result</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="data">
                                                    <tr>
                                                        <td>
                                                            <input type="text" class="form-control" readonly>
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control" readonly>
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control" readonly>
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control" readonly>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div role="tabpanel" class="tab-pane fade" id="fees" aria-labelledby="fees-tab">
                                <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left"
                                    novalidate="">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="member_monthly_fees_start_date"
                                                    class="control-label col-md-4 col-sm-4 col-xs-12">Fees Payment Year</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <input type="text" class="form-control" value="" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="member_monthly_fees_start_date"
                                                    class="control-label col-md-4 col-sm-4 col-xs-12">Fees Payment Month</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <input type="text" class="form-control" value="" readonly>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                                    for="traning_center_name">Fees Leadger Number
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <input type="text" class="form-control" readonly>
                                                    <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                                    for="traning_center_name">Member fee amount
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <input type="text" class="form-control" readonly>
                                                    <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="member_monthly_fees_start_date"
                                                    class="control-label col-md-4 col-sm-4 col-xs-12">Fees Paid Date</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <input type="text" class="form-control" value="" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label col-md-4 col-sm-4 col-xs-12" for="last-name">Payment Method
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12 d-flex">
                                                    <div class="radio">
                                                        <label class="hover">
                                                            <div class="iradio_flat-green hover" style="position: relative;"><input
                                                                    type="radio" class="flat" name="member_type"
                                                                    style="position: absolute; opacity: 0;"><ins class="iCheck-helper"
                                                                    style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                            </div> Direct
                                                        </label>
                                                    </div>
                                                    <div class="radio">
                                                        <label class="hover">
                                                            <div class="iradio_flat-green hover" style="position: relative;"><input
                                                                    type="radio" class="flat" name="member_type"
                                                                    style="position: absolute; opacity: 0;"><ins class="iCheck-helper"
                                                                    style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                            </div> Online
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="ln_solid"></div>
                                    <div class="form-group">
                                        <div class="col-md-8 col-sm-8 col-xs-12 col-md-offset-3">
                                            <button class="btn btn-primary" type="button">Cancel</button>
                                            <button class="btn btn-primary" type="reset">Reset</button>
                                            <button type="submit" class="btn btn-success">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div role="tabpanel" class="tab-pane fade" id="loan" aria-labelledby="loan-tab">
                                <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left"
                                    novalidate="">
                                    <h4>Loan Information</h4>
                                    <div class="ln_solid"></div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="member_monthly_fees_start_date"
                                                    class="control-label col-md-4 col-sm-4 col-xs-12">Loan Start Date</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <input type="text" class="form-control" value="" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="member_monthly_fees_start_date"
                                                    class="control-label col-md-4 col-sm-4 col-xs-12">Loan End Date</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <input type="text" class="form-control" value="" readonly>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                                    for="training_roll_number">Fiscale Year
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12 d-flex">
                                                    <input type="text" class="form-control" readonly>
                                                    <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                    <span class="dividor">/</span>
                                                    <input type="text" class="form-control" readonly>
                                                    <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                                    for="training_roll_number">Total Loan Amount
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <input type="text" class="form-control" readonly>
                                                    <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                                    for="training_roll_number">Total EMI Count
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <input type="text" class="form-control" readonly>
                                                    <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                                    for="training_roll_number">Loan EMI Amount
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <input type="text" class="form-control" readonly>
                                                    <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                                    for="training_roll_number">Total EMI Amount
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <input type="text" id="training_roll_number" name="training_roll_number"
                                                        required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                                                        data-parsley-id="5" disabled>
                                                    <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
    
                                    <h4>Loan Histroy</h4>
                                    <div class="ln_solid"></div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="member_monthly_fees_start_date"
                                                    class="control-label col-md-4 col-sm-4 col-xs-12">Loan Payment Year</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <input type="text" class="form-control" value="" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="member_monthly_fees_start_date"
                                                    class="control-label col-md-4 col-sm-4 col-xs-12">Loan Payment Month</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <input type="text" class="form-control" value="" readonly>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                                    for="training_roll_number">Loan Payment Histroy Emi Amount
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <input type="text" class="form-control" readonly>
                                                    <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="member_monthly_fees_start_date"
                                                    class="control-label col-md-4 col-sm-4 col-xs-12">Loan Payment Month</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12 d-flex">
                                                    <div class="radio">
                                                        <label class="">
                                                            <div class="iradio_flat-green hover" style="position: relative;"><div class="iradio_flat-green" style="position: relative;"><input type="radio" class="flat" name="member_type" style="position: absolute; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                            </div> Direct
                                                        </label>
                                                    </div>
                                                    <div class="radio">
                                                        <label class="">
                                                            <div class="iradio_flat-green hover" style="position: relative;"><div class="iradio_flat-green" style="position: relative;"><input type="radio" class="flat" name="member_type" style="position: absolute; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                            </div> Online
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                                    for="training_roll_number">Payment Leadger Number
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <input type="text" class="form-control" readonly>
                                                    <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div role="tabpanel" class="tab-pane fade" id="donation" aria-labelledby="donation-tab">
                                <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left"
                                    novalidate="">
                                    <h4>Loan Information</h4>
                                    <div class="ln_solid"></div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                                    for="training_roll_number">Payment Leadger Number
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <input type="text" class="form-control" readonly>
                                                    <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="member_monthly_fees_start_date"
                                                    class="control-label col-md-4 col-sm-4 col-xs-12">Loan Start Date</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <input type="text" class="form-control" value="" readonly>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                                    for="training_roll_number">Fiscale Year
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12 d-flex">
                                                    <input type="text" class="form-control" readonly>
                                                    <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                    <span class="dividor">/</span>
                                                    <input type="text" class="form-control" readonly>
                                                    <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                                    for="training_roll_number">Donation Amount
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <input type="text" class="form-control" readonly>
                                                    <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('js')
    <script>
        $("#memberSearch").submit(function(event) {
            /* stop form from submitting normally */
            event.preventDefault();

            /* get the action attribute from the <form action=""> element */
            var $form = $(this),
                url = $form.attr('action');

 
            var nid = $('#member_nid').val();
            var mobile = $('#member_mobile').val();

            $.ajax({
                type:'GET',
                url:url,
                data: {
                    "_token": "{{ csrf_token() }}",
                    "nid": nid,
                    "mobile": mobile
                },
                success: function(response) {
                    console.log(response);
                },
            });
        });
    </script>
@endsection