@extends('layouts.master')

@section('content')
    <div class="right_col" role="main">
        <div>
            @if (Session::has('message'))
                <div class="alert alert-info">{{ Session::get('message') }}</div>
            @endif
            @if (Session::has('errormessage'))
                <div class="alert alert-danger" role="alert">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    {{ Session::get('errormessage') }}
                </div>
            @endif
            @if ($errors->count() > 0 )
                <div class="alert alert-danger">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <h6>The following errors have occurred:</h6>
                    <ul>
                        @foreach( $errors->all() as $message )
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
        <div class="x_panel">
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
                        </ul>
                        <div id="myTabContent2" class="tab-content">
                            <div role="tabpanel" class="tab-pane fade active in" id="tab_content11" aria-labelledby="home-tab">
                                <form action="{{ url('/administrator/register/member') }}"
                                    class="form-horizontal form-label-left" method="post">
                                    @csrf
                                    <div class="col-md-6">
                                        <div class="x_panel">
                                            <div class="x_title">
                                                <h2><i class="fa fa-book"></i>Basic Information</h2>
                                                <div class="clearfix"></div>
                                            </div>
                                            <div class="x_content">
                                                <div class="form-group">
                                                    <label class="control-label"
                                                        for="member-name">Member Name
                                                        <span class="required">*</span>
                                                    </label>
                                                    <div class="">
                                                        <input type="text" id="member_name" name="member_name" required="required"
                                                            class="form-control col-md-7 col-xs-12 parsley-success"
                                                            value="{{ $member->member_name }}">
                                                        <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class=""
                                                        for="member_type">Member Type
                                                        <span class="required">*</span>
                                                    </label>
                                                    <div class="d-flex">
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
                                                    <label class="" for="member_id">Member
                                                        ID
                                                        <span class="required">*</span>
                                                    </label>
                                                    <div class="">
                                                        <input type="text" id="member_number" name="member_number"
                                                            required="required"
                                                            class="form-control col-md-7 col-xs-12 parsley-success"
                                                            value="{{ $member->member_number }}">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class=""
                                                        for="member_profile_image">Member Image
                                                    </label>
                                                    <div class="">
                                                        <div class="fileupload fileupload-new" data-provides="fileupload">
                                                            <div class="fileupload-new thumbnail"
                                                                style="width: 170px; height: 100px;">
                                                                <img src="{{ $member->member_profile_image ? $member->member_profile_image :  asset('assets/images/default.jpg') }}" alt="">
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
                                                    <label class=""
                                                        for="member_mobile_number">Member Mobile
                                                        <span class="required">*</span>
                                                    </label>
                                                    <div class="">
                                                        <input type="text" id="member_mobile_number" name="member_mobile_number"
                                                            required="required"
                                                            class="form-control col-md-7 col-xs-12 parsley-success"
                                                            data-parsley-id="5" value="{{ $member->member_mobile_number }}">
                                                        <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="" for="member_nid">Member
                                                        NID
                                                        <span class="required">*</span>
                                                    </label>
                                                    <div class="">
                                                        <input type="text" id="member_nid" name="member_nid" required="required"
                                                            class="form-control col-md-7 col-xs-12 parsley-success"
                                                            data-parsley-id="5" value="{{ $member->member_nid }}">
                                                        <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class=""
                                                        for="member_social_account">Social Media Account
                                                    </label>
                                                    <div class="">
                                                        <input type="text" id="member_social_account" name="member_social_account"
                                                            required="required"
                                                            class="form-control col-md-7 col-xs-12 parsley-success"
                                                            data-parsley-id="5" value="{{ $member->member_social_account }}">
                                                        <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class=""
                                                        for="member_social_account_link">Social Media Account Link
                                                    </label>
                                                    <div class="">
                                                        <input type="text" id="member_social_account_link"
                                                            name="member_social_account_link" required="required"
                                                            class="form-control col-md-7 col-xs-12 parsley-success"
                                                            data-parsley-id="5" value="{{ $member->member_social_account_link }}">
                                                        <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label for="member_registration_date"
                                                        class="">Member
                                                        Registration Date</label>
                                                    <div class="">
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
                                    </div>
                                    <div class="col-md-6">
                                        <div class="x_panel">
                                            <div class="x_title">
                                                <h2>
                                                    <h2><i class="fa fa-book"></i>Masjid Information (During Registration)</h2>
                                                    <div class="clearfix"></div>
                                                </h2>
                                            </div>
                                            <div class="form-group">
                                                <label class=""
                                                    for="current_work_mosque_name">Working Mosque Name(Current)
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="">
                                                    <input type="text" id="current_work_mosque_name" name="current_work_mosque_name"
                                                        required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                                                        data-parsley-id="5" value="{{ $member->current_work_mosque_name }}">
                                                    <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="">Member Current
                                                    Address</label>
                                                <div class="">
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
                                    </div>
                                </form>
                            </div>
                            <div role="tabpanel" class="tab-pane fade" id="address_tab" aria-labelledby="address_tab">
                                <form id="address-form" action="{{ url($prefix.'/member/profile/details', $member_id) }}" class="form-horizontal form-label-left" method="POST">
                                    @csrf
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
                                                            <td colspan="2">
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
                                                            <td colspan="2">
                                                                <select id="form-field-select-34"
                                                                    class="district_change form-control district_list"
                                                                    name="district[current_working_address]">
                                                                    <option value="0">District </option>
                                                                </select>
                                                            </td>
                                                            <td colspan="2">
                                                                <select id="form-field-select-35" class="upazila_change form-control  upazila_list"
                                                                name="upazila[current_working_address]">
                                                                    <option value="0">Upazila </option>
                                                                </select>
                                                            </td>
                                                            <td colspan="2">
                                                                <select id="form-field-select-36" class="union_change form-control union_list"name="union[current_working_address]">
                                                                    <option value="0">Union </option>
                                                                </select>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2">
                                                                <input type="text" class="form-control parsley-success" id="current-address-division" placeholder="Division" readonly>
                                                            </td>
                                                            <td colspan="2">
                                                                <input type="text" class="form-control" placeholder="District" readonly id="current-address-district">
                                                            </td>
                                                            <td colspan="2">
                                                                <input type="text" class="form-control" placeholder="Upazila" readonly id="current-address-upazila">
                                                            </td>
                                                            <td colspan="2">
                                                                <input type="text" class="form-control" placeholder="Union" readonly id="current-address-union">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="3">
                                                                <input type="text" id="current-mosque-name"
                                                                    name="thana[current_working_address]" 
                                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                                    placeholder="Thana">
                                                            </td>
                                                            <td colspan="3">
                                                                <input type="text" id="current-mosque-name"
                                                                    name="post_office[current_working_address]" 
                                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                                    placeholder="Post Office">
                                                            </td>
                                                            <td colspan="3">
                                                                <input type="text" id="current-mosque-name"
                                                                    name="village[current_working_address]" 
                                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                                    placeholder="Village">
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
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
                                                            <th colspan="2">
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
                                                            </th>
                                                            <th colspan="2">
                                                                <select id="form-field-select-34"
                                                                    class="permanent_district_change form-control permanent_district_list"
                                                                    name="district[permanent_address]">
                                                                    <option value="0">District </option>
                                                                </select>
                                                            </th>
                                                            <th colspan="2">
                                                                <select id="form-field-select-35" class="permanent_upazila_change form-control permanent_upazila_list"
                                                                name="upazila[permanent_address]">
                                                                    <option value="0">Upazila </option>
                                                                </select>
                                                            </th>
                                                            <th colspan="2">
                                                                <select id="form-field-select-36" class="permanent_union_change form-control permanent_union_list"name="union[permanent_address]">
                                                                    <option value="0">Union </option>
                                                                </select>
                                                            </th>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2">
                                                                <input type="text" class="form-control parsley-success" id="permanent-address-division" readonly>
                                                            </td>
                                                            <td colspan="2">
                                                                <input type="text" class="form-control" placeholder="District" readonly id="permanent-address-district">
                                                            </td>
                                                            <td colspan="2">
                                                                <input type="text" class="form-control" placeholder="Upazila" readonly id="permanent-address-upazila">
                                                            </td>
                                                            <td colspan="2">
                                                                <input type="text" class="form-control" placeholder="Union" readonly id="permanent-address-union">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="3">
                                                                <input type="text" id="current-mosque-name"
                                                                    name="thana[permanent_address]" 
                                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                                    placeholder="Thana">
                                                            </th>
                                                            <th colspan="3">
                                                                <input type="text" id="current-mosque-name"
                                                                    name="post_office[permanent_address]" 
                                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                                    placeholder="Post Office">
                                                            </th>
                                                            <th colspan="3">
                                                                <input type="text" id="current-mosque-name"
                                                                    name="village[permanent_address]" 
                                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                                    placeholder="Village">
                                                            </th>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
    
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
                                                            <th colspan="2">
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
                                                            </th>
                                                            <th colspan="2">
                                                                <select id="form-field-select-34"
                                                                    class="present_district_change form-control present_district_list"
                                                                    name="district[present_address]">
                                                                    <option value="0">District </option>
                                                                </select>
                                                            </th>
                                                            <th colspan="2">
                                                                <select id="form-field-select-35" class="present_upazila_change form-control  present_upazila_list"
                                                                    name="upazila[present_address]">
                                                                    <option value="0">Upazila </option>
                                                                </select>
                                                            </th>
                                                            <th colspan="2">
                                                                <select id="form-field-select-36" class="present_union_change form-control present_union_list"name="union['present_address']">
                                                                    <option value="0">Union </option>
                                                                </select>
                                                            </th>
                                                            
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2">
                                                                <input type="text" class="form-control parsley-success" id="present-address-division" readonly>
                                                            </td>
                                                            <td colspan="2">
                                                                <input type="text" class="form-control" placeholder="District" readonly id="present-address-district">
                                                            </td>
                                                            <td colspan="2">
                                                                <input type="text" class="form-control" placeholder="Upazila" readonly id="present-address-upazila">
                                                            </td>
                                                            <td colspan="2">
                                                                <input type="text" class="form-control" placeholder="Union" readonly id="present-address-union">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="3">
                                                                <input type="text" id="current-mosque-name"
                                                                    name="thana[present_address]"
                                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                                    placeholder="Thana">
                                                            </th>
                                                            <th colspan="3">
                                                                <input type="text" id="current-mosque-name"
                                                                    name="post_office[present_address]" 
                                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                                    placeholder="Post Office">
                                                            </th>
                                                            <th colspan="3">
                                                                <input type="text" id="current-mosque-name"
                                                                    name="village[present_address]" 
                                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                                    placeholder="Village">
                                                            </th>
                                                        </tr>
                                                    </tbody>
                                                </table>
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
                                    <div class="x_panel">
                                        <div class="x_title">
                                            <h2><i class="fa fa-book"></i> Education Information</h2>
                                            <div class="clearfix"></div>
                                        </div>
                                        <div class="x_content">
                                            <div class="form-group">
                                                <label class="" for="last-name">Education Type
                                                    <span class="required">*</span>
                                                </label>
                                                <p>
                                                   <input type="radio" name="member_education_type" class="flat" required/> Kaomi
                                                   <input type="radio" name="member_education_type" class="flat" required/> Alia
                                                   <input type="radio" name="member_education_type" class="flat" required/> General
                                                   <input type="radio" name="member_education_type" class="flat" required/> Hifz
                                                   <input type="radio" name="member_education_type" class="flat" required/> Kariyana
                                                </p>
                                            </div>
                                            <div class="form-group">
                                                <label for="last-name">Trained Imam?
                                                </label>
                                                <p>
                                                    <input type="radio" onclick="yesCheck()" name="member_is_trained_up" id="trainedImam" value="0" class="flat" />Yes
                                                    <input type="radio" onclick="noCheck()"  name="member_is_trained_up" value="1" class="flat"/>No
                                                </p>
                                            </div>
                                            <div class="form-group" id="trainingName">
                                                <label for="traning_center_name">Training Center Name</label>
                                                <div class="">
                                                    <input type="text" id="traning_center_name" name="traning_center_name"
                                                        required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                                                        data-parsley-id="5">
                                                    <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                </div>
                                            </div>
                                            <div class="form-group" id="teamNumber">
                                                <label for="training_team_member">Team Number</label>
                                                <div>
                                                    <input type="text" id="training_team_member" name="training_team_member"
                                                        required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                                                        data-parsley-id="5">
                                                    <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                </div>
                                            </div>
                                            <div class="form-group" id="trainingRoll">
                                                <label for="training_roll_number">Training Roll</label>
                                                <div>
                                                    <input type="text" id="training_roll_number" name="training_roll_number"
                                                        required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                                                        data-parsley-id="5">
                                                    <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="training_team_member">Education Qualification
                                                    <span class="required">*</span>
                                                    <input type="hidden" value="0" id="totalEd">
                                                </label>
                                                <div class="col-md-11 custom-pad">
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
                                                <div class="d-flex col-md-1">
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

            $("#loanPaymentHistoryYear").daterangepicker({
                singleDatePicker: !0,
                singleClasses: "picker_1"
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

            $("#donationDate").daterangepicker({
                singleDatePicker: !0,
                singleClasses: "picker_1"
            });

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
            console.log('Ok');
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

            console.log(divison_name);

            if (division_id != "0") {
                $.ajax({
                    type: 'GET',
                    url: site_url + site_prefix + '/get-district/by-division-' + division_id,
                }).done(function(response) {

                    let str = division_code.toString();
                    var digits = str.split("");
                    $('#digit-1').val(digits[0]);
                    $('#digit-2').val(digits[1]);
                    $('#current-address-division').val(divison_name.trim());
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
                    $('#permanent-address-division').val(divison_name.trim());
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
                    $('#present-address-division').val(divison_name.trim());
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

                    $('#current-address-district').val(district_name.trim());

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

                    $('#permanent-address-district').val(district_name.trim());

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

                    $('#present-address-district').val(district_name.trim());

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

                    $('#current-address-upazila').val(upazila_name.trim());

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

                    $('#permanent-address-upazila').val(upazila_name.trim());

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

                    $('#present-address-upazila').val(upazila_name.trim());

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

                $('#current-address-union').val(union_name);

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

                $('#permanent-address-union').val(union_name);

            }
        });

        /*Present address GetUnion by Upazila*/
        $('.present_union_change').on('change', function(e) {
            e.preventDefault();
            var optionSelected = $(this).find("option:selected");
            var union_id = optionSelected.val();
            var union_code = optionSelected.data('code');

            var union_name = optionSelected.text();

            if (union_id != "0") {

                let str = union_code.toString();
                var digits = str.split("");
                $('#digit-7').val(digits[0]);
                $('#digit-8').val(digits[1]);

                $('#present-address-union').val(union_name.trim());
            }
        });
    </script>
@endsection
