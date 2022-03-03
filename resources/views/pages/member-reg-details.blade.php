@extends('layouts.master')

@section('content')
    <div class="right_col" role="main">
        <div class="x_content">
            <div class="col-md-12">
                <div class="" role="tabpanel" data-example-id="togglable-tabs">
                    <ul id="myTab1" class="nav nav-tabs bar_tabs" role="tablist">
                        <li role="presentation" class="active"><a href="#tab_content11" id="home-tabb" role="tab" data-toggle="tab"
                                aria-controls="home" aria-expanded="true">Profile</a>
                        </li>
                        <li role="presentation">
                            <a href="#address_tab" role="tab" id="address" data-toggle="tab" aria-controls="address"
                                aria-expanded="false">Address
                            </a>
                        </li>
                        <li role="presentation" class="">
                            <a href="#tab_content33" role="tab" id="profile-tabb3" data-toggle="tab" aria-controls="profile"
                                aria-expanded="false">Education</a>
                        </li>
                        <li role="presentation" class="">
                            <a href="#fees" role="tab" id="fees-tab" data-toggle="tab" aria-controls="profile"
                                aria-expanded="false">Fees</a>
                        </li>
                        <li role="presentation" class=""><a href="#loan" role="tab" id="loan-tab"
                                data-toggle="tab" aria-controls="profile" aria-expanded="false">Loan</a>
                        </li>
                        <li role="presentation" class="">
                            <a href="#donation" role="tab" id="loan-donation" data-toggle="tab" aria-controls="profile"
                                aria-expanded="false">Donation</a>
                        </li>
                    </ul>
                    <div id="myTabContent2" class="tab-content">
                        <div role="tabpanel" class="tab-pane fade active in" id="tab_content11" aria-labelledby="home-tab">
                            <form action="{{ url('/administrator/register/member') }}"
                                class="form-horizontal form-label-left" method="post">
                                @csrf
                                <div class="x_panel">
                                    <div class="x_title">
                                        <h2><i class="fa fa-book"></i>Basic Information</h2>
                                        <div class="clearfix"></div>
                                    </div>
                                    <div class="x_content">
                                        <div class="form-group">
                                            <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                                for="member-name">Member Name
                                                <span class="required">*</span>
                                            </label>
                                            <div class="col-md-8 col-sm-8 col-xs-12">
                                                <input type="text" id="member_name" name="member_name" required="required"
                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                    value="{{ $member->member_name }}">
                                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                                for="member_type">Member Type
                                                <span class="required">*</span>
                                            </label>
                                            <div class="col-md-8 col-sm-8 col-xs-12 d-flex">
                                                <div class="radio">
                                                    <label class="hover">
                                                        <div class="iradio_flat-green hover" style="position: relative;">
                                                            <input type="radio" class="flat" value="Khatib"
                                                                name="member_type" style="position: absolute; opacity: 0;"
                                                                @if ($member->member_type == 'khatib') checked @endif>
                                                            <ins class="iCheck-helper"
                                                                style="position: absolute; top: 0%; left: 0%; display: block; width: 100%;  height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
                                                            </ins>
                                                        </div> Khatib
                                                    </label>
                                                </div>
                                                <div class="radio">
                                                    <label class="hover">
                                                        <div class="iradio_flat-green hover" style="position: relative;">
                                                            <input type="radio" class="flat" name="member_type"
                                                                style="position: absolute; opacity: 0;"
                                                                @if ($member->member_type == 'imam') checked @endif>
                                                            <ins class="iCheck-helper"
                                                                style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                        </div> Imam
                                                    </label>
                                                </div>
                                                <div class="radio">
                                                    <label class="hover">
                                                        <div class="iradio_flat-green hover" style="position: relative;">
                                                            <input type="radio" class="flat" name="member_type"
                                                                style="position: absolute; opacity: 0;"
                                                                @if ($member->member_type == 'muazzin') checked @endif><ins
                                                                class="iCheck-helper"
                                                                style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                        </div> Muazzin
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-md-4 col-sm-4 col-xs-12" for="member_id">Member
                                                ID
                                                <span class="required">*</span>
                                            </label>
                                            <div class="col-md-8 col-sm-8 col-xs-12">
                                                <input type="text" id="member_number" name="member_number"
                                                    required="required"
                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                    value="{{ $member->member_number }}">
                                            </div>
                                            {{-- <div class="col-md-8 col-sm-8 col-xs-12">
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
                                            </div> --}}
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                                for="member_profile_image">Member Image
                                            </label>
                                            <div class="col-md-8 col-sm-8 col-xs-12">
                                                <div class="fileupload fileupload-new" data-provides="fileupload">
                                                    <div class="fileupload-new thumbnail"
                                                        style="width: 170px; height: 100px;">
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
                                                    required="required"
                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                    data-parsley-id="5" value="{{ $member->member_mobile_number }}">
                                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-md-4 col-sm-4 col-xs-12" for="member_nid">Member
                                                NID
                                                <span class="required">*</span>
                                            </label>
                                            <div class="col-md-8 col-sm-8 col-xs-12">
                                                <input type="text" id="member_nid" name="member_nid" required="required"
                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                    data-parsley-id="5" value="{{ $member->member_nid }}">
                                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                                for="member_social_account">Social Media Account
                                            </label>
                                            <div class="col-md-8 col-sm-8 col-xs-12">
                                                <input type="text" id="member_social_account" name="member_social_account"
                                                    required="required"
                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                    data-parsley-id="5" value="{{ $member->member_social_account }}">
                                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                                for="member_social_account_link">Social Media Account Link
                                            </label>
                                            <div class="col-md-8 col-sm-8 col-xs-12">
                                                <input type="text" id="member_social_account_link"
                                                    name="member_social_account_link" required="required"
                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                    data-parsley-id="5" value="{{ $member->member_social_account_link }}">
                                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="member_registration_date"
                                                class="control-label col-md-4 col-sm-4 col-xs-12">Member
                                                Registration Date</label>
                                            <div class="col-md-8 col-sm-8 col-xs-12">
                                                <fieldset>
                                                    <div class="control-group">
                                                        <div class="controls">
                                                            <div class="input-prepend input-group">
                                                                <span class="add-on input-group-addon"><i
                                                                        class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                <input type="text" class="form-control" id="single_cal1"
                                                                    name="member_registration_date"
                                                                    value="{{ \Carbon\Carbon::parse($member->member_registration_date)->format('d/m/Y') }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </fieldset>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="x_panel">
                                    <div class="x_title">
                                        <h2>
                                            <h2><i class="fa fa-book"></i>Masjid Information (During Registration)</h2>
                                            <div class="clearfix"></div>
                                        </h2>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                            for="current_work_mosque_name">Working Mosque Name(Current)
                                            <span class="required">*</span>
                                        </label>
                                        <div class="col-md-8 col-sm-8 col-xs-12">
                                            <input type="text" id="current_work_mosque_name" name="current_work_mosque_name"
                                                required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                                                data-parsley-id="5" value="{{ $member->current_work_mosque_name }}">
                                            <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-4 col-sm-4 col-xs-12">Member Current
                                            Address</label>
                                        <div class="col-md-8 col-sm-8 col-xs-12">
                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr>
                                                        <th>Division</th>
                                                        <td>
                                                            <div class="form-group">
                                                                <select class="form-control"
                                                                    name="member_registration_district">
                                                                    <option>
                                                                        {{ $member_registration_address->meta_member_division }}
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>District</th>
                                                        <td>
                                                            <div class="form-group">
                                                                <select class="form-control"
                                                                    name="member_registration_district">
                                                                    <option>
                                                                        {{ $member_registration_address->meta_member_district }}
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Upazilla</th>
                                                        <td>
                                                            <select class="form-control"
                                                                name="member_registration_upazilla">
                                                                <option>
                                                                    {{ $member_registration_address->meta_member_upazilla }}
                                                                </option>
                                                            </select>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Thana</th>
                                                        <td>
                                                            <select class="form-control">
                                                                <option>
                                                                    {{ $member_registration_address->meta_member_union }}
                                                                </option>
                                                            </select>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Union/Ward</th>
                                                        <td>
                                                            <input type="text" id="current-mosque-name"
                                                                name="member_registration_union" required="required"
                                                                class="form-control col-md-7 col-xs-12 parsley-success"
                                                                placeholder="Village"
                                                                value="{{ $member_registration_address->meta_member_thana }}">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Post Office</th>
                                                        <td>
                                                            <input type="text" id="current-mosque-name"
                                                                name="member_registration_union" required="required"
                                                                class="form-control col-md-7 col-xs-12 parsley-success"
                                                                placeholder="Village"
                                                                value="{{ $member_registration_address->meta_member_post_office }}">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Village</th>
                                                        <td>
                                                            <input type="text" id="current-mosque-name"
                                                                name="member_registration_union" required="required"
                                                                class="form-control col-md-7 col-xs-12 parsley-success"
                                                                placeholder="Village"
                                                                value="{{ $member_registration_address->meta_member_village }}">
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                            </form>
                        </div>
                        <div role="tabpanel" class="tab-pane fade" id="address_tab" aria-labelledby="address_tab">
                            <form id="address-form" action="{{ url($prefix.'/member/profile/details', $member_id) }}" class="form-horizontal form-label-left" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="x_panel">
                                            <div class="x_title">
                                                <h2><i class="fa fa-book"></i> Member Current Address</h2>
                                                <div class="clearfix"></div>
                                            </div>
                                            <div class="x_content">
                                                <div class="form-group">
                                                    <label class="control-label col-md-2 col-sm-2 col-xs-12"></label>
                                                    <table class="table table-bordered">
                                                        <tbody>
                                                            <tr>
                                                                <th>Division</th>
                                                                <td>
                                                                    <input type="hidden" name="meta_member_address_key[]" value="current_working_address">
                                                                    <select id="form-field-select-33"
                                                                        class="division_change form-control search-select"
                                                                        name="division[current_working_address]">
                                                                        <option value="0">Division </option>
                                                                        @if (isset($all_divisions) && !empty($all_divisions) && count($all_divisions) > 0)
                                                                            @foreach ($all_divisions as $key => $divisions)
                                                                                <option
                                                                                    data-code="{{ $divisions->division_code }}"
                                                                                    value="{{ $divisions->id }}">
                                                                                    {{ $divisions->division_name }}
                                                                                </option>
                                                                            @endforeach
                                                                        @endif
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>District</th>
                                                                <td>
                                                                    <select id="form-field-select-34"
                                                                        class="district_change form-control district_list"
                                                                        name="district[current_working_address]">
                                                                        <option value="0">District </option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Upazilla</th>
                                                                <td>
                                                                    <select id="form-field-select-35" class="upazila_change form-control  upazila_list"
                                                                    name="upazila[current_working_address]">
                                                                        <option value="0">Upazila </option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Union</th>
                                                                <td>
                                                                    <select id="form-field-select-36" class="union_change form-control union_list"name="union[current_working_address]">
                                                                        <option value="0">Union </option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Thana</th>
                                                                <td>
                                                                    <input type="text" id="current-mosque-name"
                                                                        name="thana[current_working_address]" required="required"
                                                                        class="form-control col-md-7 col-xs-12 parsley-success"
                                                                        placeholder="Thana">
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Post Office</th>
                                                                <td>
                                                                    <input type="text" id="current-mosque-name"
                                                                        name="post_office[current_working_address]" required="required"
                                                                        class="form-control col-md-7 col-xs-12 parsley-success"
                                                                        placeholder="Post Office">
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Village</th>
                                                                <td>
                                                                    <input type="text" id="current-mosque-name"
                                                                        name="village[current_working_address]" required="required"
                                                                        class="form-control col-md-7 col-xs-12 parsley-success"
                                                                        placeholder="Village">
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="x_panel">
                                            <div class="x_title">
                                                <h2><i class="fa fa-book"></i> Member Permanent Address</h2>
                                                <div class="clearfix"></div>
                                            </div>
                                            <div class="x_content">
                                                <div class="form-group">
                                                    <label class="control-label col-md-2 col-sm-2 col-xs-12"></label>
                                                    <table class="table table-bordered">
                                                        <tbody>
                                                            <tr>
                                                                <th>Division</th>
                                                                <td>
                                                                    <input type="hidden" name="meta_member_address_key[]" value="permanent_address">
                                                                    <select id="form-field-select-33"
                                                                        class="permanent_division_change form-control search-select"
                                                                        name="division[permanent_address]">

                                                                        <option value="0">Division </option>
                                                                        @if (isset($all_divisions) && !empty($all_divisions) && count($all_divisions) > 0)
                                                                            @foreach ($all_divisions as $key => $divisions)
                                                                                <option
                                                                                    data-code="{{ $divisions->division_code }}"
                                                                                    value="{{ $divisions->id }}">
                                                                                    {{ $divisions->division_name }}
                                                                                </option>
                                                                            @endforeach
                                                                        @endif
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>District</th>
                                                                <td>
                                                                    <select id="form-field-select-34"
                                                                        class="permanent_district_change form-control permanent_district_list"
                                                                        name="district[permanent_address]">
                                                                        <option value="0">District </option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Upazilla</th>
                                                                <td>
                                                                    <select id="form-field-select-35" class="permanent_upazila_change form-control permanent_upazila_list"
                                                                    name="upazila[permanent_address]">
                                                                        <option value="0">Upazila </option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Union</th>
                                                                <td>
                                                                    <select id="form-field-select-36" class="permanent_union_change form-control permanent_union_list"name="union[permanent_address]">
                                                                        <option value="0">Union </option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Thana</th>
                                                                <td>
                                                                    <input type="text" id="current-mosque-name"
                                                                        name="thana[permanent_address]" required="required"
                                                                        class="form-control col-md-7 col-xs-12 parsley-success"
                                                                        placeholder="Thana">
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Post Office</th>
                                                                <td>
                                                                    <input type="text" id="current-mosque-name"
                                                                        name="post_office[permanent_address]" required="required"
                                                                        class="form-control col-md-7 col-xs-12 parsley-success"
                                                                        placeholder="Post Office">
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Village</th>
                                                                <td>
                                                                    <input type="text" id="current-mosque-name"
                                                                        name="village[permanent_address]" required="required"
                                                                        class="form-control col-md-7 col-xs-12 parsley-success"
                                                                        placeholder="Village">
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="x_panel">
                                            <div class="x_title">
                                                <h2><i class="fa fa-book"></i>Member Current Masjid Address</h2>
                                                <div class="clearfix"></div>
                                            </div>
                                            <div class="x_content">

                                                <div class="form-group">
                                                    <label class="control-label col-md-2 col-sm-2 col-xs-12"></label>
                                                    <table class="table table-bordered">
                                                        <tbody>
                                                            <tr>
                                                                <th>Division</th>
                                                                <td>
                                                                    <input type="hidden" name="meta_member_address_key[]" value="present_address">
                                                                    <select id="form-field-select-33"
                                                                        class="present_division_change form-control permanent-search-select"
                                                                        name="division[present_address]">

                                                                        <option value="0">Division </option>
                                                                        @if (isset($all_divisions) && !empty($all_divisions) && count($all_divisions) > 0)
                                                                            @foreach ($all_divisions as $key => $divisions)
                                                                                <option
                                                                                    data-code="{{ $divisions->division_code }}"
                                                                                    value="{{ $divisions->id }}">
                                                                                    {{ $divisions->division_name }}
                                                                                </option>
                                                                            @endforeach
                                                                        @endif
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>District</th>
                                                                <td>
                                                                    <select id="form-field-select-34"
                                                                        class="present_district_change form-control present_district_list"
                                                                        name="district[present_address]">
                                                                        <option value="0">District </option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Upazilla</th>
                                                                <td>
                                                                    <select id="form-field-select-35" class="present_upazila_change form-control  present_upazila_list"
                                                                    name="upazila[present_address]">
                                                                        <option value="0">Upazila </option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Union</th>
                                                                <td>
                                                                    <select id="form-field-select-36" class="present_union_change form-control present_union_list"name="union['present_address']">
                                                                        <option value="0">Union </option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Thana</th>
                                                                <td>
                                                                    <input type="text" id="current-mosque-name"
                                                                        name="thana[present_address]" required="required"
                                                                        class="form-control col-md-7 col-xs-12 parsley-success"
                                                                        placeholder="Thana">
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Post Office</th>
                                                                <td>
                                                                    <input type="text" id="current-mosque-name"
                                                                        name="post_office[present_address]" required="required"
                                                                        class="form-control col-md-7 col-xs-12 parsley-success"
                                                                        placeholder="Post Office">
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Village</th>
                                                                <td>
                                                                    <input type="text" id="current-mosque-name"
                                                                        name="village[present_address]" required="required"
                                                                        class="form-control col-md-7 col-xs-12 parsley-success"
                                                                        placeholder="Village">
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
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
                        <div role="tabpanel" class="tab-pane fade" id="tab_content33" aria-labelledby="profile-tab">
                            <form action="{{ url($prefix.'/member/profile/education', $member_id) }}" class="form-horizontal form-label-left" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label class="control-label col-md-4 col-sm-4 col-xs-12" for="last-name">Education Type
                                        <span class="required">*</span>
                                    </label>
                                    <div class="col-md-8 col-sm-8 col-xs-12 d-flex">
                                        <div class="radio">
                                            <label class="hover">
                                                <div class="iradio_flat-green hover" style="position: relative;">
                                                    <input
                                                        type="radio" class="flat" name="member_education_type"
                                                        style="position: absolute; opacity: 0;" value="kaomi">
                                                        <ins class="iCheck-helper"
                                                        style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                </div> Kaomi
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label class="hover">
                                                <div class="iradio_flat-green hover" style="position: relative;"><input
                                                        type="radio" class="flat" name="member_education_type"
                                                        style="position: absolute; opacity: 0;" value="alia"><ins class="iCheck-helper"
                                                        style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                </div> Alia
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label class="hover">
                                                <div class="iradio_flat-green hover" style="position: relative;"><input
                                                        type="radio" class="flat" name="member_education_type"
                                                        style="position: absolute; opacity: 0;" value="general"><ins class="iCheck-helper"
                                                        style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                </div> General
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label class="hover">
                                                <div class="iradio_flat-green hover" style="position: relative;"><input
                                                        type="radio" class="flat" name="member_education_type"
                                                        style="position: absolute; opacity: 0;" value="hifz"><ins class="iCheck-helper"
                                                        style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                </div> Hifz
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label class="hover">
                                                <div class="iradio_flat-green hover" style="position: relative;"><input
                                                        type="radio" class="flat" name="member_education_type"
                                                        style="position: absolute; opacity: 0;" value="kariyana"><ins class="iCheck-helper"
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
                                                <div class="iradio_flat-green hover" onclick="yesCheck();"
                                                    style="position: relative;"><input type="radio" class="flat"
                                                        id="trainedImam" name="member_is_trained_up" value="0"
                                                        style="position: absolute; opacity: 0;"><ins class="iCheck-helper"
                                                        style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                </div> Yes
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label class="hover">
                                                <div class="iradio_flat-green hover" onclick="noCheck();"
                                                    style="position: relative;"><input type="radio" class="flat"
                                                        name="member_is_trained_up" value="1"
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
                                        <input type="text" id="training_team_member" name="training_team_member"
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
                                                    <input type="hidden" name="eduation_qualication[]">
                                                    <td>
                                                        <input type="text" id="education_exam_name"
                                                            name="education_exam_name[]" required="required"
                                                            class="form-control col-md-7 col-xs-12 parsley-success"
                                                            data-parsley-id="5" placeholder="Exam name">
                                                    </td>
                                                    <td>
                                                        <input type="text" id="education_exam_board_or_university"
                                                            name="education_exam_board_or_university[]" required="required"
                                                            class="form-control col-md-7 col-xs-12 parsley-success"
                                                            data-parsley-id="5" placeholder="Board/University">
                                                    </td>
                                                    <td>
                                                        <input type="number" id="exam_passed_year"
                                                            name="exam_passed_year[]" required="required"
                                                            class="form-control col-md-7 col-xs-12 parsley-success"
                                                            data-parsley-id="5" placeholder="Pass year">
                                                    </td>
                                                    <td>
                                                        <input type="text" id="exam_result"
                                                            name="exam_result[]" required="required"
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
                            <form action="{{ url($prefix.'/member/profile/fees', $member_id) }}" class="form-horizontal form-label-left"
                                method="POST">
                                @csrf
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
                                                                <span class="add-on input-group-addon"><i
                                                                        class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                <input type="text" class="form-control"
                                                                    id="memberFeesYear"
                                                                    name="fees_payment_year"
                                                                    placeholder="Fees Payment Month">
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
                                                class="control-label col-md-4 col-sm-4 col-xs-12">Fees Payment
                                                Month</label>
                                            <div class="col-md-8 col-sm-8 col-xs-12">
                                                <fieldset>
                                                    <div class="control-group">
                                                        <div class="controls">
                                                            <div class="input-prepend input-group">
                                                                <span class="add-on input-group-addon"><i
                                                                        class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                <input type="text" class="form-control"
                                                                    id="memberFeesMonth"
                                                                    name="fees_payment_month"
                                                                    placeholder="Fees Payment Month">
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
                                                <input type="text" id="traning_center_name" name="fees_leadger_number"
                                                    required="required"
                                                    class="form-control col-md-7 col-xs-12 parsley-success"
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
                                                <input type="text" id="traning_center_name" name="fees_payment_amount"
                                                    required="required"
                                                    class="form-control col-md-7 col-xs-12 parsley-success"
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
                                                                <span class="add-on input-group-addon"><i
                                                                        class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                <input type="text" class="form-control" id="feesPaidDate"
                                                                    name="fees_paid_date">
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
                                                for="last-name">Payment Method
                                                <span class="required">*</span>
                                            </label>
                                            <div class="col-md-8 col-sm-8 col-xs-12 d-flex">
                                                <div class="radio">
                                                    <label class="hover">
                                                        <div class="iradio_flat-green hover" style="position: relative;">
                                                            <input type="radio" class="flat" name="fees_payment_way"
                                                                value="direct"
                                                                style="position: absolute; opacity: 0;"><ins
                                                                class="iCheck-helper"
                                                                style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                        </div> Direct
                                                    </label>
                                                </div>
                                                <div class="radio">
                                                    <label class="hover">
                                                        <div class="iradio_flat-green hover" style="position: relative;">
                                                            <input type="radio" class="flat" name="member_type"
                                                                value="online"
                                                                style="position: absolute; opacity: 0;"><ins
                                                                class="iCheck-helper"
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
                                                                <span class="add-on input-group-addon"><i
                                                                        class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                <input type="text" name="reservation" id="reservation"
                                                                    class="form-control">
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
                                                                <span class="add-on input-group-addon"><i
                                                                        class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                <input type="text" class="form-control" id="loanEndDate"
                                                                    aria-describedby="loanEndDate"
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
                                                <input type="text" name="training_roll_number" required="required"
                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                    id="fiscaleStart" placeholder="Fiscale Start">
                                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                <span class="dividor">/</span>
                                                <input type="text" name="training_roll_number" required="required"
                                                    class="form-control col-md-7 col-xs-12 parsley-success" id="fiscaleEnd"
                                                    placeholder="Fiscale End">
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
                                                    required="required"
                                                    class="form-control col-md-7 col-xs-12 parsley-success"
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
                                                    required="required"
                                                    class="form-control col-md-7 col-xs-12 parsley-success"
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
                                                    required="required"
                                                    class="form-control col-md-7 col-xs-12 parsley-success"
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
                                                                <span class="add-on input-group-addon"><i
                                                                        class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                <input type="text" class="form-control"
                                                                    id="loanPaymentHistoryYear"
                                                                    name="member_monthly_fees_start_date"
                                                                    placeholder="Loan Payment Year">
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
                                                class="control-label col-md-4 col-sm-4 col-xs-12">Loan Payment
                                                Month</label>
                                            <div class="col-md-8 col-sm-8 col-xs-12">
                                                <fieldset>
                                                    <div class="control-group">
                                                        <div class="controls">
                                                            <div class="input-prepend input-group">
                                                                <span class="add-on input-group-addon"><i
                                                                        class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                <input type="text" class="form-control"
                                                                    id="loanPaymentHistoryMonth"
                                                                    name="member_monthly_fees_start_date"
                                                                    placeholder="Loan Payment Month">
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
                                                    required="required"
                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                    placeholder="Fees Payment Emi Amount">
                                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="member_monthly_fees_start_date"
                                                class="control-label col-md-4 col-sm-4 col-xs-12">Loan Payment
                                                Month</label>
                                            <div class="col-md-8 col-sm-8 col-xs-12 d-flex">
                                                <div class="radio">
                                                    <label class="">
                                                        <div class="iradio_flat-green hover" style="position: relative;">
                                                            <div class="iradio_flat-green" style="position: relative;">
                                                                <input type="radio" class="flat"
                                                                    name="member_type"
                                                                    style="position: absolute; opacity: 0;"><ins
                                                                    class="iCheck-helper"
                                                                    style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                            </div><ins class="iCheck-helper"
                                                                style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                        </div> Direct
                                                    </label>
                                                </div>
                                                <div class="radio">
                                                    <label class="">
                                                        <div class="iradio_flat-green hover" style="position: relative;">
                                                            <div class="iradio_flat-green" style="position: relative;">
                                                                <input type="radio" class="flat"
                                                                    name="member_type"
                                                                    style="position: absolute; opacity: 0;"><ins
                                                                    class="iCheck-helper"
                                                                    style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                            </div><ins class="iCheck-helper"
                                                                style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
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
                                                    required="required"
                                                    class="form-control col-md-7 col-xs-12 parsley-success"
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
                            <form action="{{ url($prefix.'/member/profile/donation', $member_id) }}" class="form-horizontal form-label-left" method="POST">
                                @csrf
                                <h4>Donation Information</h4>
                                <div class="ln_solid"></div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label col-md-4 col-sm-4 col-xs-12"
                                                for="training_roll_number">Donation Leadger Number
                                                <span class="required">*</span>
                                            </label>
                                            <div class="col-md-8 col-sm-8 col-xs-12">
                                                <input type="text" id="donation_member_leadger_number" name="donation_member_leadger_number"
                                                    required="required"
                                                    class="form-control col-md-7 col-xs-12 parsley-success"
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
                                                <input type="text" name="donation_fiscale_year[]" required="required"
                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                    id="fiscaleStart2" placeholder="Fiscale Start">
                                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                <span class="dividor">/</span>
                                                <input type="text" name="donation_fiscale_year[]" required="required"
                                                    class="form-control col-md-7 col-xs-12 parsley-success"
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
                                                class="control-label col-md-4 col-sm-4 col-xs-12">Donation Date</label>
                                            <div class="col-md-8 col-sm-8 col-xs-12">
                                                <fieldset>
                                                    <div class="control-group">
                                                        <div class="controls">
                                                            <div class="controls">
                                                                <div class="input-prepend input-group">
                                                                    <span class="add-on input-group-addon"><i
                                                                            class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                    <input type="text" class="form-control"
                                                                        id="loanStartDate" name="donation_date">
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
                                                <input type="text" id="donation_amount" name="donation_amount"
                                                    required="required"
                                                    class="form-control col-md-7 col-xs-12 parsley-success"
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


@section('JScript')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker.css"
        rel="stylesheet" />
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
                        <input type="hidden" name="eduation_qualication[]">
                        <td>
                            <input type="text" id="training_team_member"
                                name="education_exam_name[]" required="required"
                                class="form-control col-md-7 col-xs-12 parsley-success"
                                data-parsley-id="5" placeholder="Exam name">
                        </td>
                        <td>
                            <input type="text" id="education_exam_board_or_university"
                                name="education_exam_board_or_university[]" required="required"
                                class="form-control col-md-7 col-xs-12 parsley-success"
                                data-parsley-id="5" placeholder="Board/University">
                        </td>
                        <td>
                            <input type="text" id="exam_passed_year"
                                name="exam_passed_year[]" required="required"
                                class="form-control col-md-7 col-xs-12 parsley-success"
                                data-parsley-id="5" placeholder="Pass year">
                        </td>
                        <td>
                            <input type="text" id="exam_result"
                                name="exam_result[]" required="required"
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
        var site_url = $('.site_url').val();
        var site_prefix = $('.site_prefix').val();


        /*GetDistrict By Division*/
        $('.division_change').on('change', function(e) {
            e.preventDefault();
            var optionSelected = $(this).find("option:selected");
            var division_id = optionSelected.val();
            var division_code = optionSelected.data('code');
            var divison_name = optionSelected.text();

            console.log('Div ID ' + division_id);
            console.log('Div CODE' + division_code);
            if (division_id != "0") {
                $.ajax({
                    type: 'GET',
                    url: site_url + site_prefix + '/get-district/by-division-' + division_id,
                }).done(function(response) {

                    let str = division_code.toString();
                    var digits = str.split("");
                    $('#digit-1').val(digits[0]);
                    $('#digit-2').val(digits[1]);
                    $('#current-division').val(divison_name);
                    $('.district_list').html(response);
                }).fail(function(response) {

                })
            }
        });

        /*Permanent Address GetDistrict By Division*/
        $('.permanent_division_change').on('change', function(e) {
            e.preventDefault();
            var optionSelected = $(this).find("option:selected");
            var division_id = optionSelected.val();
            var division_code = optionSelected.data('code');
            var divison_name = optionSelected.text();

            console.log('Div ID ' + division_id);
            console.log('Div CODE' + division_code);
            if (division_id != "0") {
                $.ajax({
                    type: 'GET',
                    url: site_url + site_prefix + '/get-district/by-division-' + division_id,
                }).done(function(response) {

                    let str = division_code.toString();
                    var digits = str.split("");
                    $('#digit-1').val(digits[0]);
                    $('#digit-2').val(digits[1]);
                    $('#current-division').val(divison_name);
                    $('.permanent_district_list').html(response);
                }).fail(function(response) {

                })
            }
        });

        /*Present Address GetDistrict By Division*/
        $('.present_division_change').on('change', function(e) {
            e.preventDefault();
            var optionSelected = $(this).find("option:selected");
            var division_id = optionSelected.val();
            var division_code = optionSelected.data('code');
            var divison_name = optionSelected.text();

            console.log('Div ID ' + division_id);
            console.log('Div CODE' + division_code);
            if (division_id != "0") {
                $.ajax({
                    type: 'GET',
                    url: site_url + site_prefix + '/get-district/by-division-' + division_id,
                }).done(function(response) {

                    let str = division_code.toString();
                    var digits = str.split("");
                    $('#digit-1').val(digits[0]);
                    $('#digit-2').val(digits[1]);
                    $('#current-division').val(divison_name);
                    $('.present_district_list').html(response);
                }).fail(function(response) {

                })
            }
        });

        /*GetUpazila By District*/
        $('.district_change').on('change', function(e) {
            e.preventDefault();
            var optionSelected = $(this).find("option:selected");
            var district_id = optionSelected.val();
            var district_code = optionSelected.data('code');
            var district_name = optionSelected.text();

            console.log('Dis ID ' + district_id);
            console.log('Dis CODE' + district_code);
            if (district_id != "0") {
                $.ajax({
                    type: 'GET',
                    url: site_url + site_prefix + '/get-upazila/by-district-' + district_id,
                }).done(function(response) {

                    let str = district_code.toString();
                    var digits = str.split("");
                    $('#digit-3').val(digits[0]);
                    $('#digit-4').val(digits[1]);

                    $('#current-district').val(district_name);

                    $('.upazila_list').html(response)
                }).fail(function(response) {

                })
            }
        });

        /*Permanent GetUpazila By District*/
        $('.permanent_district_change').on('change', function(e) {
            e.preventDefault();
            var optionSelected = $(this).find("option:selected");
            var district_id = optionSelected.val();
            var district_code = optionSelected.data('code');
            var district_name = optionSelected.text();

            console.log('Dis ID ' + district_id);
            console.log('Dis CODE' + district_code);
            if (district_id != "0") {
                $.ajax({
                    type: 'GET',
                    url: site_url + site_prefix + '/get-upazila/by-district-' + district_id,
                }).done(function(response) {

                    let str = district_code.toString();
                    var digits = str.split("");
                    $('#digit-3').val(digits[0]);
                    $('#digit-4').val(digits[1]);

                    $('#current-district').val(district_name);

                    $('.permanent_upazila_list').html(response)
                }).fail(function(response) {

                })
            }
        });

        /*Present address GetUpazila By District*/
        $('.present_district_change').on('change', function(e) {
            e.preventDefault();
            var optionSelected = $(this).find("option:selected");
            var district_id = optionSelected.val();
            var district_code = optionSelected.data('code');
            var district_name = optionSelected.text();

            console.log('Dis ID ' + district_id);
            console.log('Dis CODE' + district_code);
            if (district_id != "0") {
                $.ajax({
                    type: 'GET',
                    url: site_url + site_prefix + '/get-upazila/by-district-' + district_id,
                }).done(function(response) {

                    let str = district_code.toString();
                    var digits = str.split("");
                    $('#digit-3').val(digits[0]);
                    $('#digit-4').val(digits[1]);

                    $('#current-district').val(district_name);

                    $('.present_upazila_list').html(response)
                }).fail(function(response) {

                })
            }
        });

        /*GetUnion by Upazila*/
        $('.upazila_change').on('change', function(e) {
            e.preventDefault();
            var optionSelected = $(this).find("option:selected");
            var upazila_id = optionSelected.val();
            var upazila_code = optionSelected.data('code');
            var upazila_name = optionSelected.text();

            console.log('Upz ID ' + upazila_id);
            console.log('Upz CODE' + upazila_code);
            if (upazila_id != "0") {
                $.ajax({
                    type: 'GET',
                    url: site_url + site_prefix + '/get-union/by-upazila-' + upazila_id,
                }).done(function(response) {

                    let str = upazila_code.toString();
                    var digits = str.split("");
                    $('#digit-5').val(digits[0]);
                    $('#digit-6').val(digits[1]);

                    $('#current-upazila').val(upazila_name);

                    $('.union_list').html(response)
                }).fail(function(response) {

                })
            }
        });

        /*Permanent GetUnion by Upazila*/
        $('.permanent_upazila_change').on('change', function(e) {
            e.preventDefault();
            var optionSelected = $(this).find("option:selected");
            var upazila_id = optionSelected.val();
            var upazila_code = optionSelected.data('code');
            var upazila_name = optionSelected.text();

            console.log('Upz ID ' + upazila_id);
            console.log('Upz CODE' + upazila_code);
            if (upazila_id != "0") {
                $.ajax({
                    type: 'GET',
                    url: site_url + site_prefix + '/get-union/by-upazila-' + upazila_id,
                }).done(function(response) {

                    let str = upazila_code.toString();
                    var digits = str.split("");
                    $('#digit-5').val(digits[0]);
                    $('#digit-6').val(digits[1]);

                    $('#current-upazila').val(upazila_name);

                    $('.permanent_union_list').html(response)
                }).fail(function(response) {

                })
            }
        });

        /*Present GetUnion by Upazila*/
        $('.present_upazila_change').on('change', function(e) {
            e.preventDefault();
            var optionSelected = $(this).find("option:selected");
            var upazila_id = optionSelected.val();
            var upazila_code = optionSelected.data('code');
            var upazila_name = optionSelected.text();

            console.log('Upz ID ' + upazila_id);
            console.log('Upz CODE' + upazila_code);
            if (upazila_id != "0") {
                $.ajax({
                    type: 'GET',
                    url: site_url + site_prefix + '/get-union/by-upazila-' + upazila_id,
                }).done(function(response) {

                    let str = upazila_code.toString();
                    var digits = str.split("");
                    $('#digit-5').val(digits[0]);
                    $('#digit-6').val(digits[1]);

                    $('#current-upazila').val(upazila_name);

                    $('.present_union_list').html(response)
                }).fail(function(response) {

                })
            }
        });

    
        /*GetUnion by Upazila*/
        $('.union_change').on('change', function(e) {
            e.preventDefault();
            var optionSelected = $(this).find("option:selected");
            var union_id = optionSelected.val();
            var union_code = optionSelected.data('code');

            var union_name = optionSelected.text();

            console.log('Uni ID ' + union_id);
            console.log('Uni CODE' + union_code);
            if (union_id != "0") {

                let str = union_code.toString();
                var digits = str.split("");
                $('#digit-7').val(digits[0]);
                $('#digit-8').val(digits[1]);

                $('#current-union').val(union_name);

            }
        });

        /*Permanent address GetUnion by Upazila*/
        $('.permanent_union_change').on('change', function(e) {
            e.preventDefault();
            var optionSelected = $(this).find("option:selected");
            var union_id = optionSelected.val();
            var union_code = optionSelected.data('code');

            var union_name = optionSelected.text();

            console.log('Uni ID ' + union_id);
            console.log('Uni CODE' + union_code);
            if (union_id != "0") {

                let str = union_code.toString();
                var digits = str.split("");
                $('#digit-7').val(digits[0]);
                $('#digit-8').val(digits[1]);

                $('#current-union').val(union_name);

            }
        });

        /*Present address GetUnion by Upazila*/
        $('.presnet_union_change').on('change', function(e) {
            e.preventDefault();
            var optionSelected = $(this).find("option:selected");
            var union_id = optionSelected.val();
            var union_code = optionSelected.data('code');

            var union_name = optionSelected.text();

            console.log('Uni ID ' + union_id);
            console.log('Uni CODE' + union_code);
            if (union_id != "0") {

                let str = union_code.toString();
                var digits = str.split("");
                $('#digit-7').val(digits[0]);
                $('#digit-8').val(digits[1]);

                $('#current-union').val(union_name);

            }
        });
    </script>
@endsection
