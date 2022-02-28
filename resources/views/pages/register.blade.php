@extends('layouts.master')

@section('content')
    <div class="right_col" role="main">
        <div class="x_content">
            <div class="col-md-12">
                <div class="" role="tabpanel" data-example-id="togglable-tabs">
                    <ul id="myTab1" class="nav nav-tabs bar_tabs" role="tablist">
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
                                <div class="x_panel">
                                    <div class="x_title">
                                        <h2><i class="fa fa-book"></i>Basic Information</h2>
                                        <div class="clearfix"></div>
                                    </div>
                                    <div class="x_content">
                                        <div class="form-group">
                                            <div class="col-md-8 col-sm-8 col-xs-12">
                                                <label for="member-name">Member Name
                                                    <span class="required">*</span>
                                                </label>
                                                <input type="text" id="member_name" name="member_name" required="required"
                                                    class="form-control col-md-7 col-xs-12 parsley-success">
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
                                                <div class="row">
                                                    <div class="col-md-3 col-sm-3 col-xs-12">
                                                        <select class="form-control">
                                                            <option>Division</option>
                                                            <option value="dhaka">Dhaka</option>
                                                            <option value="chattogram">Chattogram</option>
                                                            <option value="barishal">Barishal</option>
                                                            <option value="khulna">Khulna</option>
                                                            <option value="rajshahi">Rajshahi</option>
                                                            <option value="rangpur">Rangpur</option>
                                                            <option value="sylhet">Sylhet</option>
                                                            <option value="mymensingh">Mymensingh</option>
                                                        </select>
                                                        <div class="row mt-5">
                                                            <div class="col-md-6">
                                                                <input type="text" id="social-media-account"
                                                                    name="member_social_account" required="required"
                                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                                    data-parsley-id="5">
                                                            </div>
                                                            <div class="col-md-6">
                                                                <input type="text" id="social-media-account"
                                                                    name="member_social_account" required="required"
                                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                                    data-parsley-id="5">
                                                            </div>
                                                        </div>
        
                                                    </div>
                                                    <div class="col-md-3 col-sm-3 col-xs-12">
                                                        <select class="form-control">
                                                            <option>District</option>
                                                            <option value="dhaka">Dhaka</option>
                                                            <option value="shariatpur">Shariatpur</option>
                                                            <option value="gopalganj">Gopalganj</option>
                                                            <option value="rajbari">Rajbari</option>
                                                        </select>
                                                        <div class="row mt-5">
                                                            <div class="col-md-6">
                                                                <input type="text" id="social-media-account"
                                                                    name="member_social_account" required="required"
                                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                                    data-parsley-id="5">
                                                            </div>
                                                            <div class="col-md-6">
                                                                <input type="text" id="social-media-account"
                                                                    name="member_social_account" required="required"
                                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                                    data-parsley-id="5">
                                                            </div>
                                                        </div>
        
                                                    </div>
                                                    <div class="col-md-3 col-sm-3 col-xs-12">
                                                        <select class="form-control">
                                                            <option>Upazilla</option>
                                                            <option value="dhanmondi">Dhanmondi</option>
                                                            <option value="naria">Naria</option>
                                                            <option value="tungipara">Tungipara</option>
                                                            <option value="gopalganj-sadar">Gopalganj Sadar</option>
                                                        </select>
                                                        <div class="row mt-5">
                                                            <div class="col-md-6">
                                                                <input type="text" id="social-media-account"
                                                                    name="member_social_account" required="required"
                                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                                    data-parsley-id="5">
                                                            </div>
                                                            <div class="col-md-6">
                                                                <input type="text" id="social-media-account"
                                                                    name="member_social_account" required="required"
                                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                                    data-parsley-id="5">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3 col-sm-3 col-xs-12">
                                                        <select class="form-control">
                                                            <option>Union</option>
                                                            <option value="nashasan">Nashasan</option>
                                                            <option value="rajabazar">Rajabazar</option>
                                                            <option value="tungipara-uniion">Tungipara Union</option>
                                                            <option value="gopalganj-union">Gopalganj Union</option>
                                                        </select>
                                                        <div class="row mt-5">
                                                            <div class="col-md-6">
                                                                <input type="text" id="social-media-account"
                                                                    name="member_social_account" required="required"
                                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                                    data-parsley-id="5">
                                                            </div>
                                                            <div class="col-md-6">
                                                                <input type="text" id="social-media-account"
                                                                    name="member_social_account" required="required"
                                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                                    data-parsley-id="5">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                                for="member_profile_image">Member Image
                                            </label>
                                            <div class="col-md-8 col-sm-8 col-xs-12">
                                                <div class="fileupload fileupload-new" data-provides="fileupload">
                                                    <div class="fileupload-new thumbnail" style="width: 170px; height: 100px;">
                                                        <img src="{{ asset('assets/images/default.jpg') }}" alt="">
                                                    </div>
                                                    <div class="fileupload-preview fileupload-exists"
                                                        style="max-width: 150px; max-height: 150px; line-height: 20px;">
                                                    </div>
                                                    <div class="user-edit-image-buttons">
                                                        <span class="btn btn-dark btn-file">
                                                            <span class="fileupload-new"><i class="fa fa-picture"></i>
                                                                Select image
                                                            </span>
                                                            <span class="fileupload-exists"><i class="fa fa-picture"></i>
                                                                Change
                                                            </span>
                                                            <input type="file" name="member_profile_image">
                                                        </span>
                                                        <a href="#" class="btn fileupload-exists btn-black"
                                                            data-dismiss="fileupload">
                                                            <i class="fa fa-times"></i> Remove
                                                        </a>
                                                    </div>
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
                                                    data-parsley-id="5">
                                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-md-4 col-sm-4 col-xs-12" for="member_nid">Member NID
                                                <span class="required">*</span>
                                            </label>
                                            <div class="col-md-8 col-sm-8 col-xs-12">
                                                <input type="text" id="member_nid" name="member_nid" required="required"
                                                    class="form-control col-md-7 col-xs-12 parsley-success" data-parsley-id="5">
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
                                                    data-parsley-id="5">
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
                                                    data-parsley-id="5">
                                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="member_registration_date" class="control-label col-md-4 col-sm-4 col-xs-12">Member
                                                Registration Date</label>
                                            <div class="col-md-8 col-sm-8 col-xs-12">
                                                <fieldset>
                                                    <div class="control-group">
                                                        <div class="controls">
                                                            <div class="input-prepend input-group">
                                                                <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                <input type="text" class="form-control" id="single_cal1" name="member_registration_date">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </fieldset>
                                            </div>
                                        </div>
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
                                            data-parsley-id="5">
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
                                                            <select class="form-control" name="member_registration_district">
                                                                <option>District</option>
                                                            </select>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Upazilla</th>
                                                    <td>
                                                        <select class="form-control" name="member_registration_upazilla">
                                                            <option>Upazilla</option>
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Thana</th>
                                                    <td>
                                                        <select class="form-control">
                                                            <option>Thana</option>
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Union/Ward</th>
                                                    <td>
                                                        <input type="text" id="current-mosque-name" name="current_work_mosque_name" required="required" class="form-control col-md-7 col-xs-12 parsley-success" placeholder="Union/Ward">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Post Office</th>
                                                    <td>
                                                        <input type="text" id="current-mosque-name" name="current_work_mosque_name" required="required" class="form-control col-md-7 col-xs-12 parsley-success" placeholder="Post Office">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Village</th>
                                                    <td>
                                                        <input type="text" id="current-mosque-name" name="member_registration_union" required="required" class="form-control col-md-7 col-xs-12 parsley-success" placeholder="Village">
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
                                                            <select class="form-control">
                                                                <option>District</option>
                                                            </select>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Upazilla</th>
                                                    <td>
                                                        <select class="form-control">
                                                            <option>Upazilla</option>
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Thana</th>
                                                    <td>
                                                        <select class="form-control">
                                                            <option>Thana</option>
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Union/Ward</th>
                                                    <td>
                                                        <input type="text" id="current-mosque-name" name="current_work_mosque_name" required="required" class="form-control col-md-7 col-xs-12 parsley-success" placeholder="Union/Ward">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Post Office</th>
                                                    <td>
                                                        <input type="text" id="current-mosque-name" name="current_work_mosque_name" required="required" class="form-control col-md-7 col-xs-12 parsley-success" placeholder="Post Office">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Village</th>
                                                    <td>
                                                        <input type="text" id="current-mosque-name" name="current_work_mosque_name" required="required" class="form-control col-md-7 col-xs-12 parsley-success" placeholder="Village">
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
                                                            <select class="form-control">
                                                                <option>District</option>
                                                            </select>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Upazilla</th>
                                                    <td>
                                                        <select class="form-control">
                                                            <option>Upazilla</option>
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Thana</th>
                                                    <td>
                                                        <select class="form-control">
                                                            <option>Thana</option>
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Union/Ward</th>
                                                    <td>
                                                        <input type="text" id="current-mosque-name" name="current_work_mosque_name" required="required" class="form-control col-md-7 col-xs-12 parsley-success" placeholder="Union/Ward">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Post Office</th>
                                                    <td>
                                                        <input type="text" id="current-mosque-name" name="current_work_mosque_name" required="required" class="form-control col-md-7 col-xs-12 parsley-success" placeholder="Post Office">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Village</th>
                                                    <td>
                                                        <input type="text" id="current-mosque-name" name="current_work_mosque_name" required="required" class="form-control col-md-7 col-xs-12 parsley-success" placeholder="Village">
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
                                                            <select class="form-control">
                                                                <option>District</option>
                                                            </select>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Upazilla</th>
                                                    <td>
                                                        <select class="form-control">
                                                            <option>Upazilla</option>
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Thana</th>
                                                    <td>
                                                        <select class="form-control">
                                                            <option>Thana</option>
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Union/Ward</th>
                                                    <td>
                                                        <input type="text" id="current-mosque-name" name="current_work_mosque_name" required="required" class="form-control col-md-7 col-xs-12 parsley-success" placeholder="Union/Ward">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Post Office</th>
                                                    <td>
                                                        <input type="text" id="current-mosque-name" name="current_work_mosque_name" required="required" class="form-control col-md-7 col-xs-12 parsley-success" placeholder="Post Office">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Village</th>
                                                    <td>
                                                        <input type="text" id="current-mosque-name" name="current_work_mosque_name" required="required" class="form-control col-md-7 col-xs-12 parsley-success" placeholder="Village">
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
                                        <input type="text" id="traning_center_name" name="traning_center_name"
                                            required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                                            data-parsley-id="5">
                                        <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                    </div>
                                </div>
                                <div class="form-group" id="teamNumber">
                                    <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                        for="training_team_member">Team Number
                                    </label>
                                    <div class="col-md-8 col-sm-8 col-xs-12">
                                        <input type="text"  id="training_team_member" name="training_team_member"
                                            required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                                            data-parsley-id="5">
                                        <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                    </div>
                                </div>
                                <div class="form-group" id="trainingRoll">
                                    <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                        for="training_roll_number">Training Roll
                                    </label>
                                    <div class="col-md-8 col-sm-8 col-xs-12">
                                        <input type="text" id="training_roll_number" name="training_roll_number"
                                            required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                                            data-parsley-id="5">
                                        <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                        for="training_team_member">Education Qualification
                                        <span class="required">*</span>
                                        <input type="hidden" value="0" id="totalEd">
                                    </label>
                                    <div class="col-md-7 col-sm-7 col-xs-12">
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
                                                        <input type="text" id="training_team_member"
                                                            name="training_team_member" required="required"
                                                            class="form-control col-md-7 col-xs-12 parsley-success"
                                                            data-parsley-id="5" placeholder="Exam name">
                                                    </td>
                                                    <td>
                                                        <input type="text" id="training_team_member"
                                                            name="training_team_member" required="required"
                                                            class="form-control col-md-7 col-xs-12 parsley-success"
                                                            data-parsley-id="5" placeholder="Board/University">
                                                    </td>
                                                    <td>
                                                        <input type="text" id="training_team_member"
                                                            name="training_team_member" required="required"
                                                            class="form-control col-md-7 col-xs-12 parsley-success"
                                                            data-parsley-id="5" placeholder="Pass year">
                                                    </td>
                                                    <td>
                                                        <input type="text" id="training_team_member"
                                                            name="training_team_member" required="required"
                                                            class="form-control col-md-7 col-xs-12 parsley-success"
                                                            data-parsley-id="5" placeholder="Result">
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-md-1 col-sm-12 col-xs-12 d-flex">
                                        <div class="btn btn-success add">+</div>
                                        <div class="btn btn-warning remove">-</div>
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
                        <div role="tabpanel" class="tab-pane fade" id="fees" aria-labelledby="fees-tab">
                            <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left"
                                novalidate="">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="member_monthly_fees_start_date"
                                                class="control-label col-md-4 col-sm-4 col-xs-12">Fees Payment Year</label>
                                            <div class="col-md-8 col-sm-8 col-xs-12">
                                                <fieldset>
                                                    <div class="control-group">
                                                        <div class="controls">
                                                            <div class="input-prepend input-group">
                                                                <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                <input type="text" class="form-control" id="memberFeesYear" name="member_monthly_fees_start_date" placeholder="Fees Payment Month">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </fieldset>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="member_monthly_fees_start_date"
                                                class="control-label col-md-4 col-sm-4 col-xs-12">Fees Payment Month</label>
                                            <div class="col-md-8 col-sm-8 col-xs-12">
                                                <fieldset>
                                                    <div class="control-group">
                                                        <div class="controls">
                                                            <div class="input-prepend input-group">
                                                                <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                <input type="text" class="form-control" id="memberFeesMonth" name="member_monthly_fees_start_date" placeholder="Fees Payment Month">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </fieldset>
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
                                                <input type="text" id="traning_center_name" name="traning_center_name"
                                                    required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                                                    data-parsley-id="5">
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
                                                <input type="text" id="traning_center_name" name="traning_center_name"
                                                    required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                                                    data-parsley-id="5" placeholder="Member fee amount">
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
                                                <fieldset>
                                                    <div class="control-group">
                                                        <div class="controls">
                                                            <div class="input-prepend input-group">
                                                                <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                <input type="text" class="form-control" id="feesPaidDate" name="member_monthly_fees_start_date">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </fieldset>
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
                                                <fieldset>
                                                    <div class="control-group">
                                                      <div class="controls">
                                                        <div class="input-prepend input-group">
                                                          <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                          <input type="text" name="reservation" id="reservation" class="form-control">
                                                        </div>
                                                      </div>
                                                    </div>
                                                </fieldset>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="member_monthly_fees_start_date"
                                                class="control-label col-md-4 col-sm-4 col-xs-12">Loan End Date</label>
                                            <div class="col-md-8 col-sm-8 col-xs-12">
                                                <fieldset>
                                                    <div class="control-group">
                                                        <div class="controls">
                                                            <div class="input-prepend input-group">
                                                                <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                <input type="text" class="form-control"
                                                                    id="loanEndDate" aria-describedby="loanEndDate"
                                                                    name="member_monthly_fees_start_date">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </fieldset>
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
                                                <input type="text" name="training_roll_number"
                                                    required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                                                    id="fiscaleStart" placeholder="Fiscale Start">
                                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                <span class="dividor">/</span>
                                                <input type="text" name="training_roll_number"
                                                    required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                                                    id="fiscaleEnd" placeholder="Fiscale End">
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
                                                <input type="text" id="training_roll_number" name="training_roll_number"
                                                    required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                                                    data-parsley-id="5">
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
                                                <input type="text" id="training_roll_number" name="training_roll_number"
                                                    required="required" class="form-control parsley-success"
                                                    data-parsley-id="5">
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
                                                <input type="text" id="training_roll_number" name="training_roll_number"
                                                    required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                                                    data-parsley-id="5">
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
                                                <fieldset>
                                                    <div class="control-group">
                                                        <div class="controls">
                                                            <div class="input-prepend input-group">
                                                                <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                <input type="text" class="form-control" id="loanPaymentHistoryYear" name="member_monthly_fees_start_date" placeholder="Loan Payment Year">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </fieldset>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="member_monthly_fees_start_date"
                                                class="control-label col-md-4 col-sm-4 col-xs-12">Loan Payment Month</label>
                                            <div class="col-md-8 col-sm-8 col-xs-12">
                                                <fieldset>
                                                    <div class="control-group">
                                                        <div class="controls">
                                                            <div class="input-prepend input-group">
                                                                <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                <input type="text" class="form-control" id="loanPaymentHistoryMonth" name="member_monthly_fees_start_date" placeholder="Loan Payment Month">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </fieldset>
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
                                                <input type="text" id="training_roll_number" name="training_roll_number"
                                                    required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                                                    placeholder="Fees Payment Emi Amount">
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
                                                <input type="text" id="training_roll_number" name="training_roll_number"
                                                    required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                                                    placeholder="Fees Payment Emi Amount">
                                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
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
                                                <input type="text" id="training_roll_number" name="training_roll_number"
                                                    required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                                                    placeholder="Fees Payment Emi Amount">
                                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                                for="training_roll_number">Fiscale Year
                                                <span class="required">*</span>
                                            </label>
                                            <div class="col-md-8 col-sm-8 col-xs-12 d-flex">
                                                <input type="text" name="training_roll_number"
                                                    required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                                                    id="fiscaleStart2" placeholder="Fiscale Start">
                                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                <span class="dividor">/</span>
                                                <input type="text" name="training_roll_number"
                                                    required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                                                    id="fiscaleEnd2" placeholder="Fiscale End">
                                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="member_monthly_fees_start_date"
                                                class="control-label col-md-4 col-sm-4 col-xs-12">Loan Start Date</label>
                                            <div class="col-md-8 col-sm-8 col-xs-12">
                                                <fieldset>
                                                    <div class="control-group">
                                                        <div class="controls">
                                                            <div class="controls">
                                                                <div class="input-prepend input-group">
                                                                    <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                    <input type="text" class="form-control" id="loanStartDate" name="member_registration_date">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </fieldset>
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
                                                <input type="text" id="training_roll_number" name="training_roll_number"
                                                    required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                                                    data-parsley-id="5">
                                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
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
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker.css" rel="stylesheet"/>
    <script>
        $(document).ready(function() {

            $("#memberFeesYear").daterangepicker();

            $("#memberFeesMonth").datepicker({
                format: "mm",
                viewMode: "months", 
                minViewMode: "months"
            });

            $("#loanPaymentHistoryYear").datepicker({
                format: "yyyy",
                viewMode: "years", 
                minViewMode: "years"
            });

            $("#loanPaymentHistoryMonth").datepicker({
                format: "mm",
                viewMode: "months", 
                minViewMode: "months"
            });

            $("#fiscaleStart").datepicker({
                format: "yyyy",
                viewMode: "years", 
                minViewMode: "years"
            });

            $("#fiscaleEnd").datepicker({
                format: "yyyy",
                viewMode: "years", 
                minViewMode: "years"
            });

            $("#fiscaleStart2").datepicker({
                format: "yyyy",
                viewMode: "years", 
                minViewMode: "years"
            });

            $("#fiscaleEnd2").datepicker({
                format: "yyyy",
                viewMode: "years", 
                minViewMode: "years"
            });

            $("#feesPaidDate").daterangepicker({
                singleDatePicker: !0,
                singleClasses: "picker_1"
            });

            $("#loanStartDate").daterangepicker({
                singleDatePicker: !0,
                singleClasses: "picker_1"
            });

            $("#loanEndDate").daterangepicker({
                singleDatePicker: !0,
                singleClasses: "picker_1"
            });

            $("#donationDate").daterangepicker();

            //Append new input elemnt
            $('.add').on('click', add);
            function add() {
                var newEd = parseInt($('#totalEd').val()) + 1;
                var new_input = `
                    <tr id="newEd${newEd}">
                        <td>
                            <input type="text" id="training_team_member"
                                name="training_team_member" required="required"
                                class="form-control col-md-7 col-xs-12 parsley-success"
                                data-parsley-id="5" placeholder="Exam name">
                        </td>
                        <td>
                            <input type="text" id="training_team_member"
                                name="training_team_member" required="required"
                                class="form-control col-md-7 col-xs-12 parsley-success"
                                data-parsley-id="5" placeholder="Board/University">
                        </td>
                        <td>
                            <input type="text" id="training_team_member"
                                name="training_team_member" required="required"
                                class="form-control col-md-7 col-xs-12 parsley-success"
                                data-parsley-id="5" placeholder="Pass year">
                        </td>
                        <td>
                            <input type="text" id="training_team_member"
                                name="training_team_member" required="required"
                                class="form-control col-md-7 col-xs-12 parsley-success"
                                data-parsley-id="5" placeholder="Result">
                        </td>
                    </tr>
                `;
                $('#data').append(new_input);
                $('#totalEd').val(newEd);
            }

            $('.remove').on('click', remove);

            function remove() {
                var lastEd = $('#totalEd').val();
                console.log(lastEd);
                if (lastEd >= 1) {
                    $('#newEd' + lastEd).remove();
                    $('#totalEd').val(lastEd - 1);
                }
            }

        });

        window.onload = function() {
            document.getElementById('trainingName').style.display = 'none';
            document.getElementById('teamNumber').style.display = 'none';
            document.getElementById('trainingRoll').style.display = 'none';
        }

        function yesCheck() {
            document.getElementById('trainingName').style.display = 'block';
            document.getElementById('teamNumber').style.display = 'block';
            document.getElementById('trainingRoll').style.display = 'block';
        }

        function noCheck() {
            document.getElementById('trainingName').style.display = 'none';
            document.getElementById('teamNumber').style.display = 'none';
            document.getElementById('trainingRoll').style.display = 'none';
        }

    </script>
@endsection
