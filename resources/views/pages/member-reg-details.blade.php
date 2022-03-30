@extends('layouts.master')
@section('Css')
    <style type="text/css">
        .registration_number {
            margin: 0;
            font-family: 'Raleway', sans-serif;
            font-weight: 200;
        }

        .registration_number {
            background-color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .digit-group input {
            width: 30px;
            height: 50px;
            background-color: #73879C;
            border: none;
            line-height: 50px;
            text-align: center;
            font-size: 24px;
            font-family: 'Raleway', sans-serif;
            font-weight: 200;
            color: white;
            margin: 0 2px;
            font-weight: 700;
        }

        .digit-group .splitter {
            padding: 0 5px;
            color: white;
            font-size: 24px;
        }

        .prompt {
            margin-bottom: 20px;
            font-size: 20px;
            color: black;
        }
        .fileupload {
	        margin-bottom: 0px; 
        }

        #new_exp_0{
            margin-top: 0px !important;
        }
    </style>
@endsection
@section('content')
    <div class="right_col" role="main">
        <div class="row">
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
                            <li role="presentation" class="{{isset($tab) && ($tab=='profile') ? 'active' : ''}}"><a href="#profile_tab" id="home-tabb" role="tab" data-toggle="tab"
                                    aria-controls="home" aria-expanded="true">Profile</a>
                            </li>
                            <li role="presentation" class="{{isset($tab) && ($tab=='address') ? 'active' : ''}}">
                                <a href="#address_tab" role="tab" id="address" data-toggle="tab" aria-controls="address"
                                    aria-expanded="false">Address
                                </a>
                            </li>
                            <li role="presentation" class="{{isset($tab) && ($tab=='education') ? 'active' : ''}}">
                                <a href="#education_tab" role="tab" id="profile-tabb3" data-toggle="tab" aria-controls="profile"
                                    aria-expanded="false">Education</a>
                            </li>
                            <li role="presentation" class="{{isset($tab) && ($tab=='experience') ? 'active' : ''}}">
                                <a href="#experience_tab" role="tab" id="experience" data-toggle="tab" aria-controls="experience"
                                   aria-expanded="false">Experience</a>
                            </li>
                        </ul>
                        <div id="myTabContent2" class="tab-content">
                            <div role="tabpanel" class="tab-pane fade in {{isset($tab) && ($tab=='profile') ? 'active' : ''}}" id="profile_tab" aria-labelledby="home-tab">
                                <form action="{{ url($prefix.'/member/profile/details/basic') }}"
                                    class="form-horizontal form-label-left" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="encrypt_member_id" value="{{isset($member_id)?$member_id:''}}" />
                                    
                                    <div class="row">
                                        <div class="col-md-12">
                                            {{-- Start of Basic Panel  --}}
                                            <div class="col-md-6">
                
                                                <div class="x_panel">
                                                    <div class="x_title">
                                                      <h2><i class="fa fa-book"></i> Basic Information</h2>
                                                      <div class="clearfix"></div>
                                                    </div>
                                                    <div class="x_content">
                                                        <div class="form-group">
                                                            <label class="" for="member-name">Member Name
                                                                <span class="required">*</span>
                                                            </label>
                                                            
                                                                <input type="text" id="member_name" name="member_name" value="{{isset($profile->member_name)?$profile->member_name:''}}"  class="form-control ">
                                                               
                                                        </div>
                                                        <div class="form-group">
                                                            
                                                            <label class="" for="member_type">Member Type
                                                                <span class="required">*</span>
                                                            </label>
                                                            <p>
                                                                <input type="radio" class="flat" name="member_type" {{isset($profile->member_type)&&($profile->member_type=='khatib')? 'checked':''}}  value="khatib"  required/>  Khatib
                                                                <input type="radio" class="flat" name="member_type" {{isset($profile->member_type)&&($profile->member_type=='imam')? 'checked':''}}  value="imam"   required/>  Imam
                                                                <input type="radio" class="flat" name="member_type" {{isset($profile->member_type)&&($profile->member_type=='muazzin')? 'checked':''}} value="muazzin"    required/>  Muazzin
                                                                
                                                            </p>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class=""
                                                                for="member_mobile_number">Member Mobile
                                                                <span class="required">*</span>
                                                            </label>
                                                            <div class="">
                                                                <input type="text" id="member_mobile_number" name="member_mobile_number" value="{{isset($profile->member_mobile_number)?$profile->member_mobile_number:''}}"  class="form-control" required>
                                                                
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="" for="member_nid">Member NID
                                                                <span class="required">*</span>
                                                            </label>
                                                            <div class="">
                                                                <input type="text" id="member_nid" value="{{isset($profile->member_nid)?$profile->member_nid:''}}" class="form-control " readonly>
                                                           
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="member_registration_date" class="">Monthly Fees Start at<span class="required">*</span></label>
                                        
                                                            <fieldset>
                                                                <div class="control-group">
                                                                    <div class="controls">
                                                                        <div class="input-prepend input-group">
                                                                            <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                            <input type="text" class="form-control" id="single_cal1" name="member_monthly_fees_start_date" value="{{isset($profile->member_monthly_fees_start_date)? \Carbon\Carbon::parse($profile->member_monthly_fees_start_date)->format('m/d/Y'):''}}" required>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </fieldset>
                                                            
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="control-label" for="member_monthly_fees_amount"> Fees Amount
                                                                <span class="required">*</span>
                                                            </label>
                                                            <div class="">
                                                                <input type="number" id="member_monthly_fees_amount" name="member_monthly_fees_amount" value="{{isset($profile->member_monthly_fees_amount)?$profile->member_monthly_fees_amount:''}}" class="form-control" required>
                                                           
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="" for="member_social_account">Social Media Account </label>
                                                            <select class="form-control" name="member_social_account">
                                                                <option value="0">Social media </option>
                                                                <option  value="facebook" {{isset($profile->member_social_account)&&($profile->member_social_account=='facebook')? 'selected':''}}>Facebook</option>
                                                                <option  value="twitter" {{isset($profile->member_social_account)&&($profile->member_social_account=='twitter')? 'selected':''}}>Twitter</option>
                                                            </select>
                 
                                                        </div>
                                                        <div class="form-group">
                                                            <label class=""
                                                                for="member_social_account_link">Social Media Account Link
                                                            </label>
                                                            <div class="">
                                                                <input type="text" id="member_social_account_link" name="member_social_account_link" value="{{isset($profile->member_social_account_link)?$profile->member_social_account_link:''}}" class="form-control " >                                 
                                                            </div>
                                                        </div>
                                                        
                                                        
                                                    </div>
                                                </div>
                                                
                                            </div>
                                            {{-- End of Basic Panel --}}
                                            {{-- Start of Number  --}}
                                          
                                            <div class="col-md-6 col-sm-6">
                                                <div class="x_panel">
                                                    <div class="x_title">
                                                      <h2><i class="fa fa-bookmark"></i> Member Number <span class="required">*</span></h2>
                                                      <div class="clearfix"></div>
                                                    </div>
                                                    <div class="x_content">
                                                        <table class="table table-hover table-bordered digit-group" data-group-name="digits"
                                                            data-autosubmit="false" autocomplete="off" style="margin-bottom: 10px;">
                                                           
                                                            <tbody>
                                                                <tr>
                                                                    
                                                                    
                                                                    @if(isset($profile->member_number)&& !empty($profile->member_number))
                                                                        @php
                                                                            $member_number = str_split($profile->member_number);
                                                                        @endphp
                                                                        @foreach($member_number as $digit => $code)
                                                                            <td><input type="text" id="digit-{{($digit+1)}}" name="digits[]"
                                                                                    value="{{$code}}" readonly/>
                                                                            </td>
                                                                        @endforeach
                                                                    @endif
                            
                                                                </tr>
                                                               
                                                            </tbody>
                                                        </table>
                                                        <div class="form-group col-md-6" style="margin-bottom: -2px;">
                                                            <label for="member_registration_date" class="">Registration Date <span class="required">*</span></label>
                                            
                                                            <fieldset>
                                                                <div class="control-group">
                                                                    <div class="controls">
                                                                        <div class="input-prepend input-group">
                                                                            <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                            <input type="text" class="form-control" id="single_cal1" name="member_registration_date" value="{{isset($profile->member_registration_date)? \Carbon\Carbon::parse($profile->member_registration_date)->format('m/d/Y'):''}}" readonly>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </fieldset>
                                                            
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                            </div>
                                            <div class="col-md-6">
                                                <div class="x_panel">
                                                    <div class="x_title">
                                                      <h2><i class="fa fa-book"></i> Member Profile Image</h2>
                                                      <div class="clearfix"></div>
                                                    </div>
                                                    <div class="x_content">
                                                        <div class="form-group">
                                                            
                                                            <div class="">
                                                                <div class="fileupload fileupload-new" data-provides="fileupload">
                                                                    <div class="fileupload-new thumbnail" style="width: 170px; height: 100px;">
                                                                        <img src="{{isset($profile->member_profile_image) && !empty($profile->member_profile_image)?$profile->member_profile_image:asset('assets/images/user.png')}}" alt="">
                                                                    </div>
                                                                    <div class="fileupload-preview fileupload-exists"
                                                                        style="max-width: 150px; max-height: 100px; line-height: 20px;">
                                                                    </div>
                                                                    <div class="user-edit-image-buttons" >
                                                                        <span class="btn btn-dark btn-file">
                                                                            <span class="fileupload-new"><i class="fa fa-picture"></i>
                                                                                Select image
                                                                            </span>
                                                                            <span class="fileupload-exists"><i class="fa fa-picture"></i>
                                                                                Change
                                                                            </span>
                                                                            
                                                                            
                                                                            <input type="file" name="member_profile_image">
                                                                        </span>
                                                                        <a href="#" class="btn btn-danger fileupload-exists btn-black"
                                                                            data-dismiss="fileupload">
                                                                            <i class="fa fa-times"></i> Remove
                                                                        </a>
                                                                   
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- End of Number --}}
                                        </div>
                                        <div class="col-md-12">
                                            <div class="ln_solid"></div>
                                            <div class="form-group">
                                                <div class=" col-md-offset-3">
                                                    <button onClick="window.location.reload();" class="btn btn-primary" type="reset">Reset</button>
                                                    <button type="submit" class="btn btn-success">Update</button>
                              
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div role="tabpanel" class="tab-pane fade in {{isset($tab) && ($tab=='address') ? 'active' : ''}}" id="address_tab" aria-labelledby="address_tab">
                                <form id="address-form" action="{{ url($prefix.'/member/profile/details/address') }}" class="form-horizontal form-label-left" method="POST">
                                    @csrf
                                    <input type="hidden" name="encrypt_member_id" value="{{isset($member_id)?$member_id:''}}" />
                                
                                    {{-- Start of Masjid Information (During Registration) --}}
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="col-md-6">
                                                <div class="x_panel">
                                                    <div class="x_title">
                                                      <h2><i class="fa fa-book"></i> Masjid Information (During Registration)</h2>
                                                      <div class="clearfix"></div>
                                                    </div>
                                                    <div class="x_content">
                                                        
                                                        <div class="form-group">
                                                            <label class="control-label" for="membership_registration_mosque_name"> Masjid Name <span class="required">*</span>
                                                            </label>
                                                            <div class="">
                                                                <input type="text" id="membership_registration_mosque_name"  value="{{isset($profile->membership_registration_mosque_name)?$profile->membership_registration_mosque_name:''}}" class="form-control" readonly>
                                                           
                                                            </div>
                                                        </div>
                
                                                        <div class="form-group">
                                                            <label class="control-label"> Address </label>
                                                            <div class="">
                                                                <table class="table">
                                                                    <tbody>
                                                                        <tr>
                                                                            <th>Division</th>
                                                                            <td>
                                                                                <input type="text"  class="form-control" value="{{isset($registration_working_address[0]->meta_member_division)?$registration_working_address[0]->meta_member_division:''}}"  readonly>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>District</th>
                                                                            <td>
                                                                                <input type="text"  class="form-control" value="{{isset($registration_working_address[0]->meta_member_district)?$registration_working_address[0]->meta_member_district:''}}"  readonly>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Upazilla</th>
                                                                            <td>
                                                                                <input type="text"  class="form-control" value="{{isset($registration_working_address[0]->meta_member_upazilla)?$registration_working_address[0]->meta_member_upazilla:''}}"  readonly>
                                                                            </td>
                                                                        </tr>
                                                                       
                                                                        <tr>
                                                                            <th>Union/Ward</th>
                                                                            <td>
                                                                                <input type="text"  class="form-control" value="{{isset($registration_working_address[0]->meta_member_union)?$registration_working_address[0]->meta_member_union:''}}"  readonly>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Thana</th>
                                                                            <td>
                                                                                <input type="text"  class="form-control" value="{{isset($registration_working_address[0]->meta_member_thana)?$registration_working_address[0]->meta_member_thana:''}}"  readonly>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Post Office</th>
                                                                            <td>
                                                                                <input type="text"  class="form-control" value="{{isset($registration_working_address[0]->meta_member_post_office)?$registration_working_address[0]->meta_member_post_office:''}}"  readonly>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Village</th>
                                                                            <td>
                                                                                <input type="text"  class="form-control" value="{{isset($registration_working_address[0]->meta_member_village)?$registration_working_address[0]->meta_member_village:''}}"  readonly>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                  
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="x_panel">
                                                    <div class="x_title">
                                                        <h2><i class="fa fa-book"></i> Permanent Residence Address </h2>
                                                        <div class="clearfix"></div>
                                                    </div>
                                                    <div class="x_content">
                                                        <div class="form-group">
                                                            <label class="control-label"> Address </label>
                                                            <div class="">
                                                                <table class="table">
                                                                    <tbody>
                                                                    <tr>
                                                                        <th>Division</th>
                                                                        <td>
                                                                            <input type="hidden" name="meta_member_address_key[]" value="permanent_address">
                                                                            <select id="form-field-select-33"
                                                                                    class="permanent_division_change form-control permanent-search-select"
                                                                                    name="division[permanent_address]">

                                                                                <option value="">Division </option>
                                                                                @if (isset($all_divisions) && !empty($all_divisions) && count($all_divisions) > 0)
                                                                                    @foreach ($all_divisions as $key => $divisions)
                                                                                        <option
                                                                                                data-code="{{ $divisions->division_code }}"
                                                                                                value="{{ $divisions->id }}" {{isset($permanent_address[0]->meta_member_division_id) && ($permanent_address[0]->meta_member_division_id==$divisions->id)? 'selected':''}}>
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
                                                                                <option value="{{isset($permanent_address[0]->meta_member_district_id)?$permanent_address[0]->meta_member_district_id:''}}">{{isset($permanent_address[0]->meta_member_district)?$permanent_address[0]->meta_member_district:'District'}}</option>
                                                                            </select>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Upazilla</th>
                                                                        <td>
                                                                            <select id="form-field-select-35" class="permanent_upazila_change form-control  permanent_upazila_list"
                                                                                    name="upazila[permanent_address]">
                                                                                <option value="{{isset($permanent_address[0]->meta_member_upazilla_id)?$permanent_address[0]->meta_member_upazilla_id:''}}">{{isset($permanent_address[0]->meta_member_upazilla)?$permanent_address[0]->meta_member_upazilla:'Upazilla'}}</option>
                                                                            </select>
                                                                        </td>
                                                                    </tr>

                                                                    <tr>
                                                                        <th>Union/Ward</th>
                                                                        <td>
                                                                            <select id="form-field-select-36" class="permanent_union_change form-control permanent_union_list"name="union[permanent_address]">
                                                                                <option value="{{isset($permanent_address[0]->meta_member_union_id)?$permanent_address[0]->meta_member_union_id:''}}">{{isset($permanent_address[0]->meta_member_union)?$permanent_address[0]->meta_member_union:'Union/Ward'}}</option>
                                                                            </select>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Thana</th>
                                                                        <td>
                                                                            <input type="text" id="current-mosque-name"
                                                                                   name="thana[permanent_address]"
                                                                                   class="form-control col-md-7 col-xs-12 parsley-success"
                                                                                   placeholder="Thana" value="{{isset($permanent_address[0]->meta_member_thana)?$permanent_address[0]->meta_member_thana:''}}" >
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Post Office</th>
                                                                        <td>
                                                                            <input type="text" id="current-mosque-name"
                                                                                   name="post_office[permanent_address]"
                                                                                   class="form-control col-md-7 col-xs-12 parsley-success"
                                                                                   placeholder="Post Office" value="{{isset($permanent_address[0]->meta_member_post_office)?$permanent_address[0]->meta_member_post_office:''}}" >
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Village</th>
                                                                        <td>
                                                                            <input type="text" id="current-mosque-name"
                                                                                   name="village[permanent_address]"
                                                                                   class="form-control col-md-7 col-xs-12 parsley-success"
                                                                                   placeholder="Village" value="{{isset($permanent_address[0]->meta_member_village)?$permanent_address[0]->meta_member_village:''}}" >
                                                                        </td>
                                                                    </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- End of Masjid Information (During Registration) --}}
    
                                    <div class="col-md-12">
                                        <div class="ln_solid"></div>
                                        <div class="form-group">
                                            <div class=" col-md-offset-3">
                                                <button onClick="window.location.reload();" class="btn btn-primary" type="reset">Reset</button>
                                                <button type="submit" class="btn btn-success">Update</button>
                          
                                            </div>
                                        </div>
                                    </div>
    
                                </form>
                            </div>
                            <div role="tabpanel" class="tab-pane fade in {{isset($tab) && ($tab=='education') ? 'active' : ''}}" id="education_tab" aria-labelledby="profile-tab">
                                <form action="{{ url($prefix.'/member/profile/details/education') }}" class="form-horizontal form-label-left" method="POST">
                                    @csrf
                                    <input type="hidden" name="encrypt_member_id" value="{{isset($member_id)?$member_id:''}}" />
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
                                                   <input type="radio" name="member_education_type" class="flat" value="kaomi" {{isset($profile->member_education_type)&&($profile->member_education_type=='kaomi')? 'checked':''}} required/> Kaomi
                                                   <input type="radio" name="member_education_type" class="flat" value="alia" {{isset($profile->member_education_type)&&($profile->member_education_type=='alia')? 'checked':''}} required/> Alia
                                                   <input type="radio" name="member_education_type" class="flat" value="general" {{isset($profile->member_education_type)&&($profile->member_education_type=='general')? 'checked':''}} required/> General
                                                   <input type="radio" name="member_education_type" class="flat" value="hifz" {{isset($profile->member_education_type)&&($profile->member_education_type=='hifz')? 'checked':''}} required/> Hifz
                                                   <input type="radio" name="member_education_type" class="flat" value="kariyana" {{isset($profile->member_education_type)&&($profile->member_education_type=='kariyana')? 'checked':''}} required/> Kariyana
                                                </p>
                                            </div>
                                            <div class="form-group">
                                                <label for="last-name">Trained Imam?
                                                </label>
                                                
                                                <p>
                                                    <input type="radio"  name="member_is_trained_up" id="trainedImam" value="1" class="member_is_trained_up " {{isset($profile->member_is_trained_up)&&($profile->member_is_trained_up==1)? 'checked':''}} required/> Yes
                                                    <input type="radio"  name="member_is_trained_up" value="0" class="member_is_trained_up" {{isset($profile->member_is_trained_up)&&($profile->member_is_trained_up==0)? 'checked':''}} required/> No
                                                </p>
                                            </div>
                                            
                                            <div class="form-group col-md-12" id="trainingName" style="display: {{isset($profile->member_is_trained_up)&&($profile->member_is_trained_up==1)? 'block':'none'}}">
                                                <label for="traning_center_name">Training Center Name</label>
                                                <div class="">
                                                    <input type="text" id="traning_center_name" name="traning_center_name"
                                                         class="form-control col-md-7 col-xs-12 parsley-success"
                                                        value="{{isset($profile->traning_center_name)?$profile->traning_center_name:''}}"/>
                                             
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6" id="teamNumber" style="display: {{isset($profile->member_is_trained_up)&&($profile->member_is_trained_up==1)? 'block':'none'}}">
                                                <label for="training_team_number">Team Number</label>
                                                <div>
                                                    <input type="text" id="training_team_number" name="training_team_number"
                                                         class="form-control col-md-7 col-xs-12 "
                                                         value="{{isset($profile->training_team_number)?$profile->training_team_number:''}}"/>
                                             
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6" id="trainingRoll" style="display: {{isset($profile->member_is_trained_up)&&($profile->member_is_trained_up==1)? 'block':'none'}}">
                                                <label for="training_roll_number">Training Roll</label>
                                                <div>
                                                    <input type="text" id="training_roll_number" name="training_roll_number"
                                                        class="form-control col-md-7 col-xs-12 "
                                                        value="{{isset($profile->training_roll_number)?$profile->training_roll_number:''}}"/>
                                                    
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="training_team_member">Education Qualification
                                                    <span class="required">*</span>
                                                    <input type="hidden" value="{{isset($member_education)?count($member_education):0}}" id="totalEd">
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
                                                            @if(isset($member_education) && count($member_education)>0)
                                                                @foreach ($member_education as $key => $education)
                                                                <input type="hidden" name="member_educational_qualifications[]" value="{{isset($education->id)?$education->id:''}}">
                                                                    <tr id="newEd{{($key+1)}}">
                                                                        
                                                                        <td>
                                                                            <input type="text" id="education_exam_name"
                                                                                name="education_exam_name[]" required="required"
                                                                                class="form-control col-md-7 col-xs-12 parsley-success"
                                                                                data-parsley-id="5" placeholder="Exam name" value="{{isset($education->education_exam_name)?$education->education_exam_name:''}}">
                                                                        </td>
                                                                        <td>
                                                                            <input type="text" id="education_exam_board_or_university"
                                                                                name="education_exam_board_or_university[]" required="required"
                                                                                class="form-control col-md-7 col-xs-12 parsley-success"
                                                                                data-parsley-id="5" placeholder="Board/University" value="{{isset($education->education_exam_board_or_university)?$education->education_exam_board_or_university:''}}">
                                                                        </td>
                                                                        <td>
                                                                            <input type="number" id="exam_passed_year"
                                                                                name="exam_passed_year[]" required="required"
                                                                                class="form-control col-md-7 col-xs-12 parsley-success"
                                                                                data-parsley-id="5" placeholder="Pass year" value="{{isset($education->exam_passed_year)?$education->exam_passed_year:''}}">
                                                                        </td>
                                                                        <td>
                                                                            <input type="text" id="exam_result"
                                                                                name="exam_result[]" required="required"
                                                                                class="form-control col-md-7 col-xs-12 parsley-success"
                                                                                data-parsley-id="5" placeholder="Result" value="{{isset($education->exam_result)?$education->exam_result:''}}">
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            @else
                                                            <input type="hidden" name="member_educational_qualifications[]" value="">
                                                                <tr>
                                                                    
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
                                                            @endif
                                                            
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="d-flex col-md-1">
                                                    <div class="btn btn-success add">+</div>
                                                    <div class="btn btn-warning remove">-</div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="ln_solid"></div>
                                                <div class="form-group">
                                                    <div class=" col-md-offset-3">
                                                        <button onClick="window.location.reload();" class="btn btn-primary" type="reset">Reset</button>
                                                        <button type="submit" class="btn btn-success">Update</button>
                                  
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
    
                                </form>
                            </div>
                            <div role="tabpanel" class="tab-pane fade in {{isset($tab) && ($tab=='experience') ? 'active' : ''}}" id="experience_tab" aria-labelledby="experience_tab">
                                <form id="address-form" action="{{ url($prefix.'/member/profile/details/experience') }}" class="form-horizontal form-label-left" method="POST">
                                    @csrf
                                    <input type="hidden" name="encrypt_member_id" value="{{isset($member_id)?$member_id:''}}" />


                                    {{-- Start of Masjid Information (During Registration) --}}
                                    <div class="x_panel">
                                        <div class="x_title">
                                            <h2><i class="fa fa-book"></i> Professional Experience</h2>
                                            <div class="clearfix"></div>
                                        </div>
                                        <div class="x_content">

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="training_team_member">
                                                    <span class="required"></span>
                                                    <input type="hidden" value="{{isset($member_experience)?count($member_experience):0}}" id="totalExp">
                                                </label>
                                                <div class="col-md-11 custom-pad" id="exp_div">
                                                    @if(isset($member_experience) && count($member_experience)>0)
                                                        @foreach ($member_experience as $key => $experience)
                                                            <input type="hidden" name="member_experience_qualifications[]" value="{{isset($experience->id)?$experience->id:''}}">
                                                            <div class="row" id="new_exp_{{$key}}" style="border: 1px beige solid; margin-top: 5px; padding: 20px;">
                                                                <div class="col-md-12">
                                                                    <div class="form-group col-md-4" style="margin-bottom: -2px;">
                                                                        <label class="" for="exp_member_type">Working As
                                                                            <span class="required">*</span>
                                                                        </label>
                                                                        <p>
                                                                            <input type="radio" class="flat" name="exp_member_type[{{$key}}]" {{isset($experience->exp_member_type)&&($experience->exp_member_type=='khatib')? 'checked':''}}  value="khatib"  required/>  Khatib
                                                                            <input type="radio" class="flat" name="exp_member_type[{{$key}}]" {{isset($experience->exp_member_type)&&($experience->exp_member_type=='imam')? 'checked':''}}  value="imam"   required/>  Imam
                                                                            <input type="radio" class="flat" name="exp_member_type[{{$key}}]" {{isset($experience->exp_member_type)&&($experience->exp_member_type=='muazzin')? 'checked':''}} value="muazzin"    required/>  Muazzin

                                                                        </p>
                                                                    </div>
                                                                    <div class="form-group col-md-8" style="margin-bottom: -2px;">
                                                                        <label for="exp_mosque_name" class="">Mosque Name <span class="required">*</span></label>

                                                                        <input type="text" id="current-mosque-name"
                                                                               name="exp_mosque_name[]"
                                                                               class="form-control col-md-7 col-xs-12 parsley-success"
                                                                               placeholder="Mosque Name" value="{{isset($experience->exp_mosque_name)?$experience->exp_mosque_name:''}}" >
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-12" style="margin-top: 15px">

                                                                    <div class="form-group col-md-5" style="margin-bottom: -2px;">
                                                                        <label for="exp_member_start_at" class="">Start Date <span class="required">*</span></label>

                                                                        <fieldset>
                                                                            <div class="control-group">
                                                                                <div class="controls">
                                                                                    <div class="input-prepend input-group">
                                                                                        <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                                        <input type="date" class="form-control" id="single_cal1" name="exp_member_start_at[]" value="{{isset($experience->exp_member_start_at)? date('Y-m-d',strtotime($experience->exp_member_start_at)):''}}" required>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </fieldset>
                                                                    </div>
                                                                    <div class="form-group col-md-5" style="margin-bottom: -2px;">
                                                                        <label for="exp_member_end_at" class="">End Date <span class="required">*</span></label>

                                                                        <fieldset>
                                                                            <div class="control-group">
                                                                                <div class="controls">
                                                                                    <div class="input-prepend input-group">
                                                                                        <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                                        <input type="date" class="form-control" id="single_cal1" name="exp_member_end_at[]" value="{{isset($experience->exp_member_end_at)? date('Y-m-d',strtotime($experience->exp_member_end_at)):''}}">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </fieldset>
                                                                    </div>
                                                                    <div class="form-group col-md-2">
                                                                        <label for="member_registration_date" class="">Continue</label>

                                                                        <fieldset>
                                                                            <div class="control-group">
                                                                                <div class="">
                                                                                    <input type="checkbox" {{isset($experience->exp_is_current)&&($experience->exp_is_current==1)? 'checked':''}}
                                                                                        name="	exp_is_current[]"
                                                                                        class="col-md-2 ">
                                                                                </div>
                                                                            </div>
                                                                        </fieldset>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-12" style="margin-top: 15px">
                                                                    <div class="form-group col-md-3" style="margin-bottom: -2px;">
                                                                        <label for="member_registration_date" class="">Division <span class="required">*</span></label>

                                                                        <select id="form-field-select-33" data-myval="{{$key}}"
                                                                                class="experience_division_change form-control experience_division_list"
                                                                                name="exp_member_division_id[]">

                                                                            <option value="">Division </option>
                                                                            @if (isset($all_divisions) && !empty($all_divisions) && count($all_divisions) > 0)
                                                                                @foreach ($all_divisions as $key1 => $divisions)
                                                                                    <option
                                                                                            data-code="{{ $divisions->division_code }}"
                                                                                            value="{{ $divisions->id }}" {{isset($experience->exp_member_division_id) && ($experience->exp_member_division_id==$divisions->id)? 'selected':''}}>
                                                                                        {{ $divisions->division_name }}
                                                                                    </option>
                                                                                @endforeach
                                                                            @endif
                                                                        </select>
                                                                    </div>
                                                                    <div class="form-group col-md-3" style="margin-bottom: -2px;">
                                                                        <label for="exp_member_district_id" class="">District <span class="required">*</span></label>

                                                                        <select id="form-field-select-34" data-myval="{{$key}}"
                                                                                class="experience_district_change form-control experience_district_list_{{$key}}"
                                                                                name="exp_member_district_id[]">
                                                                            <option value="{{isset($experience->exp_member_district_id)?$experience->exp_member_district_id:''}}">{{isset($experience->exp_member_district)?$experience->exp_member_district:'District'}}</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="form-group col-md-3" style="margin-bottom: -2px;">
                                                                        <label for="exp_member_upazilla_id" class="">Upazilla <span class="required">*</span></label>

                                                                        <select id="form-field-select-35" data-myval="{{$key}}" class="experience_upazila_change form-control  experience_upazila_list_{{$key}}"
                                                                                name="exp_member_upazilla_id[]">
                                                                            <option value="{{isset($experience->exp_member_upazilla_id)?$experience->exp_member_upazilla_id:''}}">{{isset($experience->exp_member_upazilla)?$experience->exp_member_upazilla:'Upazilla'}}</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="form-group col-md-3" style="margin-bottom: -2px;">
                                                                        <label for="exp_member_union_id" class="">Union/Ward <span class="required">*</span></label>

                                                                        <select id="form-field-select-36" class="experience_union_change form-control experience_union_list_{{$key}}"name="exp_member_union_id[]">
                                                                            <option value="{{isset($experience->exp_member_union_id)?$experience->exp_member_union_id:''}}">{{isset($experience->exp_member_union)?$experience->exp_member_union:'Union/Ward'}}</option>
                                                                        </select>
                                                                    </div>

                                                                </div>
                                                                <div class="col-md-12" style="margin-top: 20px">
                                                                    <div class="form-group col-md-3" style="margin-bottom: -2px;">
                                                                        <label for="exp_member_thana" class="">Thana <span class="required">*</span></label>

                                                                        <input type="text" id="current-mosque-name"
                                                                            name="exp_member_thana[]"
                                                                            class="form-control col-md-7 col-xs-12 parsley-success"
                                                                            placeholder="Thana" value="{{isset($experience->exp_member_thana)?$experience->exp_member_thana:''}}" >
                                                                    </div>
                                                                    <div class="form-group col-md-3" style="margin-bottom: -2px;">
                                                                        <label for="exp_member_post_office" class="">Post Office <span class="required">*</span></label>

                                                                        <input type="text" id="current-mosque-name"
                                                                            name="exp_member_post_office[]"
                                                                            class="form-control col-md-7 col-xs-12 parsley-success"
                                                                            placeholder="Post Office" value="{{isset($experience->exp_member_post_office)?$experience->exp_member_post_office:''}}" >
                                                                    </div>
                                                                    <div class="form-group col-md-3" style="margin-bottom: -2px;">
                                                                        <label for="exp_member_village" class="">Village <span class="required">*</span></label>

                                                                        <input type="text" id="current-mosque-name"
                                                                            name="exp_member_village[]"
                                                                            class="form-control col-md-7 col-xs-12 parsley-success"
                                                                            placeholder="Village" value="{{isset($experience->exp_member_village)?$experience->exp_member_village:''}}" >
                                                                    </div>

                                                                </div>

                                                            </div>
                                                        @endforeach
                                                        @else
                                                            <input type="hidden" name="member_experience_qualifications[]">
                                                            <div class="row" id="new_exp_0"  style="border: 1px beige solid; padding: 20px; margin-top:5px;">
                                                                <div class="col-md-12">
                                                                    <div class="form-group col-md-4" style="margin-bottom: -2px;">
                                                                        <label class="" for="exp_member_type">Working As
                                                                            <span class="required">*</span>
                                                                        </label>
                                                                        <p>
                                                                            <input type="radio" class="flat" name="exp_member_type[]" value="khatib"  required/>  Khatib
                                                                            <input type="radio" class="flat" name="exp_member_type[]" value="imam"   required/>  Imam
                                                                            <input type="radio" class="flat" name="exp_member_type[]" value="muazzin"    required/>  Muazzin

                                                                        </p>
                                                                    </div>
                                                                    <div class="form-group col-md-8" style="margin-bottom: -2px;">
                                                                        <label for="exp_mosque_name" class="">Mosque Name <span class="required">*</span></label>

                                                                        <input type="text" id="current-mosque-name"
                                                                               name="exp_mosque_name[]"
                                                                               class="form-control col-md-7 col-xs-12 parsley-success"
                                                                               placeholder="Mosque Name" value="" >
                                                                    </div>

                                                                </div>
                                                                <div class="col-md-12" style="margin-top: 15px">

                                                                    <div class="form-group col-md-4" style="margin-bottom: -2px;">
                                                                        <label for="exp_member_start_at" class="">Start Date <span class="required">*</span></label>

                                                                        <fieldset>
                                                                            <div class="control-group">
                                                                                <div class="controls">
                                                                                    <div class="input-prepend input-group">
                                                                                        <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                                        <input type="date" class="form-control" id="single_cal1" name="exp_member_start_at" value="" required>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </fieldset>
                                                                    </div>
                                                                    <div class="form-group col-md-4" style="margin-bottom: -2px;">
                                                                        <label for="exp_member_end_at" class="">End Date <span class="required">*</span></label>

                                                                        <fieldset>
                                                                            <div class="control-group">
                                                                                <div class="controls">
                                                                                    <div class="input-prepend input-group">
                                                                                        <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                                        <input type="date" class="form-control" id="single_cal1" name="exp_member_end_at" value="">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </fieldset>
                                                                    </div>
                                                                    <div class="form-group col-md-4">
                                                                        <label for="member_registration_date" class="">Continue <span class="required">*</span></label>

                                                                        <fieldset>
                                                                            <div class="control-group">
                                                                                <div class="">
                                                                                    <input type="checkbox"
                                                                                           name="	exp_is_current[]" required="required"
                                                                                           class="col-md-2 ">
                                                                                </div>
                                                                            </div>
                                                                        </fieldset>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-12" style="margin-top: 15px">
                                                                    <div class="form-group col-md-3" style="margin-bottom: -2px;">
                                                                        <label for="member_registration_date" class="">Division <span class="required">*</span></label>

                                                                        <select id="form-field-select-33" data-myval="0"
                                                                                class="experience_division_change form-control permanent-search-select"
                                                                                name="exp_member_division_id[]">

                                                                            <option value="">Division </option>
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
                                                                    </div>
                                                                    <div class="form-group col-md-3" style="margin-bottom: -2px;">
                                                                        <label for="exp_member_district_id" class="">District <span class="required">*</span></label>

                                                                        <select id="form-field-select-34" data-myval="0"
                                                                                class="experience_district_change form-control experience_district_list_0"
                                                                                name="exp_member_district_id[]">
                                                                            <option value="">District</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="form-group col-md-3" style="margin-bottom: -2px;">
                                                                        <label for="exp_member_upazilla_id" class="">Upazilla <span class="required">*</span></label>

                                                                        <select id="form-field-select-35" data-myval="0" class="experience_upazila_change form-control  experience_upazila_list_0"
                                                                                name="exp_member_upazilla_id[]">
                                                                            <option value="">Upazilla</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="form-group col-md-3" style="margin-bottom: -2px;">
                                                                        <label for="exp_member_union_id" class="">Union/Ward <span class="required">*</span></label>

                                                                        <select id="form-field-select-36" data-myval="0" class="experience_union_change form-control experience_union_list_0"name="exp_member_union_id[]">
                                                                            <option value="">Union/Ward</option>
                                                                        </select>
                                                                    </div>

                                                                </div>
                                                                <div class="col-md-12" style="margin-top: 20px">
                                                                    <div class="form-group col-md-3" style="margin-bottom: -2px;">
                                                                        <label for="exp_member_thana" class="">Thana <span class="required">*</span></label>

                                                                        <input type="text" id="current-mosque-name"
                                                                               name="exp_member_thana[]"
                                                                               class="form-control col-md-7 col-xs-12 parsley-success"
                                                                               placeholder="Thana" value="" >
                                                                    </div>
                                                                    <div class="form-group col-md-3" style="margin-bottom: -2px;">
                                                                        <label for="exp_member_post_office" class="">Post Office <span class="required">*</span></label>

                                                                        <input type="text" id="current-mosque-name"
                                                                               name="exp_member_post_office[]"
                                                                               class="form-control col-md-7 col-xs-12 parsley-success"
                                                                               placeholder="Post Office" value="" >
                                                                    </div>
                                                                    <div class="form-group col-md-3" style="margin-bottom: -2px;">
                                                                        <label for="exp_member_village" class="">Village <span class="required">*</span></label>

                                                                        <input type="text" id="current-mosque-name"
                                                                               name="exp_member_village[]"
                                                                               class="form-control col-md-7 col-xs-12 parsley-success"
                                                                               placeholder="Village" value="" >
                                                                    </div>

                                                                </div>
                                                            </div>
                                                    @endif
                                                </div>
                                                <div class="d-flex col-md-1">
                                                    <div class="btn btn-success exp_add">+</div>
                                                    <div class="btn btn-warning exp_remove">-</div>
                                                </div>
                                            </div>

                                        </div>
                                            <div class="col-md-12">
                                                <div class="ln_solid"></div>
                                                <div class="form-group">
                                                    <div class=" col-md-offset-5">
                                                        <button onClick="window.location.reload();" class="btn btn-primary" type="reset">Reset</button>
                                                        <button type="submit" class="btn btn-success">Update</button>

                                                    </div>
                                                </div>
                                            </div>
                                    </div>
                                    </div>
                                    {{-- End of Masjid Information (During Registration) --}}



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

            $(".expDate").daterangepicker({
                singleDatePicker: !0,
                singleClasses: "picker_1"
            });

            //Append new input elemnt
            $('.add').on('click', add);

            function add() {
                var newEd = parseInt($('#totalEd').val()) + 1;
                var new_input = `
                    <tr id="newEd${newEd}">
                        <input type="hidden" name="member_educational_qualifications[]">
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
                                name="exa$('#totalEd').val(newEd);m_result[]" required="required"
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
                if (lastEd > 1) {
                    $('#newEd' + lastEd).remove();
                    $('#totalEd').val(lastEd - 1);
                }
            }

            $('.exp_add').on('click', exp_add);
            function exp_add() {
                var newExpVal = parseInt($('#totalExp').val()) + 1;
                var new_exp_input = `
                    <input type="hidden" name="member_experience_qualifications[]">
                    <div class="row" id="new_exp_${newExpVal}"  style="border: 1px beige solid; padding: 20px; margin-top:5px;">
                                                        <div class="col-md-12">
                                                        <div class="form-group col-md-4" style="margin-bottom: -2px;">
                                                                    <label class="" for="exp_member_type">Working As
                                                                        <span class="required">*</span>
                                                                    </label>
                                                                    <p>
                                                                        <input type="radio" class="flat" name="exp_member_type[${newExpVal}]" value="khatib"  required/>  Khatib
                                                                        <input type="radio" class="flat" name="exp_member_type[${newExpVal}]" value="imam"   required/>  Imam
                                                                        <input type="radio" class="flat" name="exp_member_type[${newExpVal}]" value="muazzin"    required/>  Muazzin

                                                                    </p>
                                                            </div>
                                                            <div class="form-group col-md-8" style="margin-bottom: -2px;">
                                                                <label for="exp_mosque_name" class="">Mosque Name <span class="required">*</span></label>

                                                                <input type="text" id="current-mosque-name"
                                                                       name="exp_mosque_name[]"
                                                                       class="form-control col-md-7 col-xs-12 parsley-success"
                                                                       placeholder="Mosque Name" value="" >
                                                            </div>

                                                        </div>
                                                        <div class="col-md-12" style="margin-top: 15px">

                                                            <div class="form-group col-md-4" style="margin-bottom: -2px;">
                                                                <label for="exp_member_start_at" class="">Start Date <span class="required">*</span></label>

                                                                <fieldset>
                                                                    <div class="control-group">
                                                                        <div class="controls">
                                                                            <div class="input-prepend input-group">
                                                                                <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                                <input type="date" class="form-control expDate" id="single_cal1" name="exp_member_start_at" value="" required>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </fieldset>
                                                            </div>
                                                            <div class="form-group col-md-4" style="margin-bottom: -2px;">
                                                                <label for="exp_member_end_at" class="">End Date <span class="required">*</span></label>

                                                                <fieldset>
                                                                    <div class="control-group">
                                                                        <div class="controls">
                                                                            <div class="input-prepend input-group">
                                                                                <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                                <input type="date" class="form-control expDate" id="single_cal1" name="exp_member_end_at" value="">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </fieldset>
                                                            </div>
                                                            <div class="form-group col-md-4">
                                                                <label for="member_registration_date" class="">Continue <span class="required">*</span></label>

                                                                <fieldset>
                                                                    <div class="control-group">
                                                                        <div class="">
                                                                            <input type="checkbox"
                                                                                   name="	exp_is_current[]" required="required"
                                                                                   class="col-md-2 ">
                                                                        </div>
                                                                    </div>
                                                                </fieldset>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12" style="margin-top: 15px">
                                                            <div class="form-group col-md-3" style="margin-bottom: -2px;">
                                                                <label for="member_registration_date" class="">Division <span class="required">*</span></label>

                                                                <select id="form-field-select-33" data-myval="${newExpVal}"
                                                                        class="experience_division_change form-control experience_division_list"
                                                                        name="exp_member_division_id[]">

                                                                    <option value="">Division </option>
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
                                                        </div>
                                                        <div class="form-group col-md-3" style="margin-bottom: -2px;">
                                                            <label for="exp_member_district_id" class="">District <span class="required">*</span></label>

                                                            <select id="form-field-select-34" data-myval="${newExpVal}"
                                                                    class="experience_district_change form-control experience_district_list_${newExpVal}"
                                                                    name="exp_member_district_id[]">
                                                                <option value="">District</option>
                                                            </select>
                                                            </div>
                                                            <div class="form-group col-md-3" style="margin-bottom: -2px;">
                                                                <label for="exp_member_upazilla_id" class="">Upazilla <span class="required">*</span></label>

                                                                <select id="form-field-select-35" data-myval="${newExpVal}" class="experience_upazila_change form-control  experience_upazila_list_${newExpVal}"
                                                                        name="exp_member_upazilla_id[]">
                                                                    <option value="">Upazilla</option>
                                                                </select>
                                                            </div>
                                                            <div class="form-group col-md-3" style="margin-bottom: -2px;">
                                                                <label for="exp_member_union_id" class="">Union/Ward <span class="required">*</span></label>

                                                                <select id="form-field-select-36" data-myval="${newExpVal}" class="experience_union_change form-control experience_union_list_${newExpVal}"name="exp_member_union_id[]">
                                                                    <option value="">Union/Ward</option>
                                                                </select>
                                                            </div>

                                                        </div>
                                                        <div class="col-md-12" style="margin-top: 20px">
                                                            <div class="form-group col-md-3" style="margin-bottom: -2px;">
                                                                <label for="exp_member_thana" class="">Thana <span class="required">*</span></label>

                                                                <input type="text" id="current-mosque-name"
                                                                       name="exp_member_thana[]"
                                                                       class="form-control col-md-7 col-xs-12 parsley-success"
                                                                       placeholder="Thana" value="" >
                                                            </div>
                                                            <div class="form-group col-md-3" style="margin-bottom: -2px;">
                                                                <label for="exp_member_post_office" class="">Post Office <span class="required">*</span></label>

                                                                <input type="text" id="current-mosque-name"
                                                                       name="exp_member_post_office[]"
                                                                       class="form-control col-md-7 col-xs-12 parsley-success"
                                                                       placeholder="Post Office" value="" >
                                                            </div>
                                                            <div class="form-group col-md-3" style="margin-bottom: -2px;">
                                                                <label for="exp_member_village" class="">Village <span class="required">*</span></label>

                                                                <input type="text" id="current-mosque-name"
                                                                       name="exp_member_village[]"
                                                                       class="form-control col-md-7 col-xs-12 parsley-success"
                                                                       placeholder="Village" value="" >
                                                            </div>

                                                        </div>
                                                    </div>`;
                $('#exp_div').append(new_exp_input);
                $('#totalExp').val(newExpVal);
            }

            $('.exp_remove').on('click', exp_remove);

            function exp_remove() {
                var lastExpVal = parseInt($('#totalExp').val());
                console.log(lastExpVal);
                if (lastExpVal > 1) {
                    $('#new_exp_' + lastExpVal).remove();
                    $('#totalExp').val(lastExpVal - 1);
                }
            }

        });
        @if(isset($profile->member_is_trained_up)&&($profile->member_is_trained_up !=1))
            window.onload = function() {
                console.log('EDUUD');
                document.getElementById('trainingName').style.display = 'none';
                document.getElementById('teamNumber').style.display = 'none';
                document.getElementById('trainingRoll').style.display = 'none';
            }
        @endif
        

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

        $(function() {
            $("input[name='member_is_trained_up']").click(function(){
                var member_is_trained_up = $(this).val();
                console.log('Train>>'+member_is_trained_up);
                if(member_is_trained_up=='1'){
                    document.getElementById('trainingName').style.display = 'block';
                    document.getElementById('teamNumber').style.display = 'block';
                    document.getElementById('trainingRoll').style.display = 'block';
                }else{
                    document.getElementById('trainingName').style.display = 'none';
                    document.getElementById('teamNumber').style.display = 'none';
                    document.getElementById('trainingRoll').style.display = 'none';
                }
                
            });
            // $('.member_is_trained_up').on('click', function() {
            //     alert($('input[name=member_is_trained_up]:checked').val()); 
            // });
        });

        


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


        $(document).ready(function() {
            /*Experience GetDistrict By Division*/
            // $('.experience_division_change').on('change', function (e) {
            //     e.preventDefault();
            //     var optionSelected = $(this).find("option:selected");
            //     var division_id = optionSelected.val();
            //     var division_code = optionSelected.data('code');
            //     var divison_name = optionSelected.text();
            //     var a = $(this).data('myval');
            //     var file_id = '.experience_district_list_' + a;
            //     alert(a);

            //     console.log('Div ID ' + division_id);
            //     console.log('Div CODE' + division_code);
            //     if (division_id != "0") {
            //         $.ajax({
            //             type: 'GET',
            //             url: site_url + site_prefix + '/get-district/by-division-' + division_id,
            //         }).done(function (response) {
            //             let str = division_code.toString();
            //             var digits = str.split("");
            //             $('#digit-1').val(digits[0]);
            //             $('#digit-2').val(digits[1]);
            //             $('#permanent-address-division').val(divison_name.trim());
            //             $(file_id).html(response);
            //         }).fail(function (response) {

            //         })
            //     }
            // });

            $('#exp_div').on('change', '.experience_division_change', function (e) {
                console.log('CLLLLL');
                e.preventDefault();
                var optionSelected = $(this).find("option:selected");
                var division_id = optionSelected.val();
                var division_code = optionSelected.data('code');
                var divison_name = optionSelected.text();
                var a = $(this).data('myval');
                var file_id = '.experience_district_list_' + a;
                alert(a);

                console.log('Div ID ' + division_id);
                console.log('Div CODE' + division_code);
                if (division_id != "0") {
                    $.ajax({
                        type: 'GET',
                        url: site_url + site_prefix + '/get-district/by-division-' + division_id,
                    }).done(function (response) {
                        let str = division_code.toString();
                        var digits = str.split("");
                        $('#digit-1').val(digits[0]);
                        $('#digit-2').val(digits[1]);
                        $('#permanent-address-division').val(divison_name.trim());
                        $(file_id).html(response);
                    }).fail(function (response) {

                    })
                }
            });

            /*Experience GetUpazila By District*/
            $('.experience_district_change').on('change', function (e) {
                e.preventDefault();
                var optionSelected = $(this).find("option:selected");
                var district_id = optionSelected.val();
                var district_code = optionSelected.data('code');
                var district_name = optionSelected.text();
                var a = $(this).data('myval');
                var file_id = '.experience_upazila_list_' + a;

                console.log('Dis ID ' + district_id);
                console.log('Dis CODE' + district_code);
                if (district_id != "0") {
                    $.ajax({
                        type: 'GET',
                        url: site_url + site_prefix + '/get-upazila/by-district-' + district_id,
                    }).done(function (response) {

                        let str = district_code.toString();
                        var digits = str.split("");
                        $('#digit-3').val(digits[0]);
                        $('#digit-4').val(digits[1]);

                        $('#current-address-district').val(district_name.trim());

                        $(file_id).html(response)
                    }).fail(function (response) {

                    })
                }
            });

            /*Experience GetUnion by Upazila*/
            $('.experience_upazila_change').on('change', function (e) {
                e.preventDefault();
                var optionSelected = $(this).find("option:selected");
                var upazila_id = optionSelected.val();
                var upazila_code = optionSelected.data('code');
                var upazila_name = optionSelected.text();
                var a = $(this).data('myval');
                var file_id = '.experience_union_list_' + a;

                console.log('Upz ID ' + upazila_id);
                console.log('Upz CODE' + upazila_code);
                if (upazila_id != "0") {
                    $.ajax({
                        type: 'GET',
                        url: site_url + site_prefix + '/get-union/by-upazila-' + upazila_id,
                    }).done(function (response) {

                        let str = upazila_code.toString();
                        var digits = str.split("");
                        $('#digit-5').val(digits[0]);
                        $('#digit-6').val(digits[1]);

                        $('#present-address-upazila').val(upazila_name.trim());

                        $(file_id).html(response)
                    }).fail(function (response) {

                    })
                }
            });
        });
    </script>
@endsection
