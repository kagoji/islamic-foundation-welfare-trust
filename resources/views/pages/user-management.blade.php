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
        .btn {
            display: inline-block;
            padding: 6px 12px;
            margin-bottom: 0;
            font-size: 14px;
            font-weight: 400;
            line-height: 1.42857143;
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
            cursor: pointer;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            background-image: none;
            border: 1px solid transparent;
            border-radius: 4px;
        }
        .btn-light-grey {
            background-color: #144429;
            border-color: #144429;
            color: #ffffff;
        }
        .btn-light-grey:hover, .btn-light-grey:focus, .btn-light-grey:active, .btn-light-grey.active {
            background-color: #8c8c8c;
            border-color: #808080;
            color: #ffffff;
        }
        .bootbox {
            left: auto !important;
            width: auto !important;
            margin-left: auto !important;
            background-color: transparent !important;
            border: none !important;
            -webkit-box-shadow: none !important;
            box-shadow: none !important;
            /*position: relative !important;*/
            top: 50% !important;
            padding-right: 25% !important;
            overflow: visible !important;
            transition: opacity 0.15s linear 0s !important;
        }
    </style>
@endsection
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

        <div class="row">
            <div class="x_panel">
                <div class="x_title">
                    <h2><i class="fa fa-book"></i> User Management</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">

                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <div class="x_panel">
                                {{--<div class="x_title">
                                  <h2><i class="fa fa-bookmark"></i> User Registration <span class="required">*</span></h2>
                                  <div class="clearfix"></div>
                                </div>--}}
                                <div class="x_content">
                                    <div class="tabbable">
                                        <ul class="nav nav-tabs tab-padding tab-space-3 tab-blue" id="myTab4">
                                            <li class="{{($tab=='create_user') ? 'active' : ''}}">
                                                <a data-toggle="tab" href="#create_user">
                                                    Create User
                                                </a>
                                            </li>
                                            <li class="{{$tab=='active_user' ? 'active':''}}">
                                                <a data-toggle="tab" href="#active_user">
                                                    Active User
                                                </a>
                                            </li>
                                            <li class="{{($tab=='blocked_user') ? 'active' : ''}}">
                                                <a data-toggle="tab" href="#blocked_user">
                                                    Blocked Users
                                                </a>
                                            </li>

                                            {{--<li class="{{$tab=='assign_permission' ? 'active':''}}">
                                                <a data-toggle="tab" href="#assign_permission">
                                                    Assign Permission
                                                </a>
                                            </li>--}}
                                        </ul>
                                        <div class="tab-content">
                                            <!-- PANEL FOR CREATE USER -->
                                            <div id="create_user" class="tab-pane {{$tab=='create_user' ? 'active':''}}">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <form id="user-form"  action="{{url(Request()->route()->getPrefix().'/user/management')}}" method="post"
                                                              enctype="multipart/form-data" class="user-form">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <h3>User Registration</h3>
                                                                    <hr>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="firstname2" class="control-label">
                                                                            Name
                                                                            <span class="symbol" aria-required="true"></span>
                                                                        </label>
                                                                        <input id="first_name" type="text" placeholder="Name"
                                                                               class="form-control" name="user_name"/>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label for="email2" class="control-label">
                                                                            Email Address
                                                                            <span class="symbol" aria-required="true"></span>
                                                                        </label>
                                                                        <input type="email" placeholder="email@example.com" class="form-control" name="email">
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label for="email2" class="control-label">
                                                                            Mobile
                                                                            <span class="symbol" aria-required="true"></span>
                                                                        </label>
                                                                        <input type="text" placeholder="017XXXXXXXX" class="form-control" name="user_mobile_number">
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label for="email2" class="control-label">
                                                                            NID
                                                                            <span class="symbol" aria-required="true"></span>
                                                                        </label>
                                                                        <input type="text" placeholder="XXXXXXXX" class="form-control" name="user_nid">
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label for="email2" class="control-label">
                                                                            Division
                                                                            <span class="symbol" aria-required="true"></span>
                                                                        </label>
                                                                        <select id="form-field-select-33" class="division_change form-control search-select"
                                                                                name="assign_division_id">

                                                                            <option value="0">Division </option>
                                                                            @if(isset($all_divisions) && !empty($all_divisions) && count($all_divisions)>0)
                                                                                @foreach($all_divisions as $key =>$divisions)
                                                                                    {{-- <option data-code="{{$divisions->division_code}}"  value="{{$divisions->id}}">{{$divisions->division_name}}-{{$divisions->division_code}}</option> --}}
                                                                                    <option data-code="{{$divisions->division_code}}"  value="{{$divisions->id}}">{{$divisions->division_name}}</option>
                                                                                @endforeach
                                                                            @endif
                                                                        </select>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label class="control-label">
                                                                            District
                                                                            <span class="symbol" aria-required="true"></span>
                                                                        </label>
                                                                        <select id="form-field-select-34"  class="district_change form-control district_list"
                                                                                name="assign_district_id">
                                                                            <option value="0">District </option>

                                                                        </select>
                                                                    </div>

                                                                </div>
                                                                <div class="col-md-6">

                                                                    {{--<div class="form-group">
                                                                        <label class="control-label">
                                                                            Password
                                                                            <span class="symbol" aria-required="true"></span>
                                                                        </label>
                                                                        <input type="password" name="password" placeholder="********"
                                                                               class="form-control" id="password" value="" />
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label class="control-label">
                                                                            Confirm Password
                                                                            <span class="symbol required" aria-required="true"></span>
                                                                        </label>
                                                                        <input type="password" id="confirm_password" class="form-control" name="confirm_password"
                                                                               placeholder="********" value=""   />
                                                                    </div>--}}
                                                                    <div class="form-group">
                                                                        <label class="control-label">
                                                                            User Type
                                                                            <span class="symbol required" aria-required="true"></span>
                                                                        </label>
                                                                        <select id="form-field-select-33" class="form-control search-select"
                                                                                name="user_type">
                                                                            <option value="0">Select Type</option>
                                                                            <option value="administrator">Administrator</option>
                                                                            <option value="divisional-administrator">Divisional Administrator</option>
                                                                            <option value="district-administrator">District Administrator</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label> User Profile Image </label>
                                                                        <div class="fileupload fileupload-new" data-provides="fileupload">
                                                                            <div class="fileupload-new thumbnail profile_img_size" >
                                                                                <img width="150px" height="150px" src="{{asset('images/profile.png')}}" alt="">
                                                                            </div>
                                                                            <div class="fileupload-preview fileupload-exists thumbnail profile_img_size"
                                                                                 style="line-height: 20px;">
                                                                            </div>
                                                                            <div class="user-edit-image-buttons">
                                                                            <span class="btn btn-light-grey btn-file">
                                                                                <span class="fileupload-new image-filechange">
                                                                                    <i class="fa fa-picture"></i> Select image
                                                                                </span>
                                                                                <span class="fileupload-exists image-filechange">
                                                                                    <i class="fa fa-picture"></i> Change
                                                                                </span>
                                                                                <input type="file" name="image_url" value="" />
                                                                            </span>
                                                                                <a href="#" class="btn fileupload-exists btn-light-grey"
                                                                                   data-dismiss="fileupload">
                                                                                    <i class="fa fa-times"></i> Remove
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                {{--<div class="col-md-6">
                                                                    <p>
                                                                        By clicking Register, you are agreeing to the Policy and Terms &amp; Conditions.
                                                                    </p>
                                                                </div>--}}
                                                                <div class="col-md-12">
                                                                    <input type="hidden" name="_token" value="{{csrf_token()}}">
                                                                    <button class="btn btn-teal btn-block" type="submit">
                                                                        Register <i class="fa fa-arrow-circle-right"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- END PANEL FOR CREATE USER -->
                                            <!-- PANEL FOR BLOCK USER -->
                                            <div id="blocked_user" class="tab-pane {{$tab=='blocked_user' ? 'active':''}}">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <h3>Block User Info</h3>
                                                        <hr>
                                                    </div>
                                                    <div class="col-md-12">

                                                        <div class="table-responsive">
                                                            <table class="table table-bordered table-hover" id="sample-table-1">
                                                                <thead>
                                                                <tr>
                                                                    <th>SL</th>
                                                                    <th>Name</th>
                                                                    <th>Mobile</th>
                                                                    <th>Email</th>
                                                                    <th>Status</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                @if (!empty($block_users) && count($block_users)>0)
                                                                    @foreach ($block_users as $key => $blocked_user_list)
                                                                        <tr>
                                                                            <td>{{ $key+1 }}</td>
                                                                            <td>{{ $blocked_user_list->user_name?$blocked_user_list->user_name:'' }}</td>
                                                                            <td>{{ $blocked_user_list->user_mobile_number?$blocked_user_list->user_mobile_number:'' }}</td>
                                                                            <td>{{ $blocked_user_list->email?$blocked_user_list->email:'' }}</td>
                                                                            <th>
                                                                                @if($blocked_user_list->user_status == "active")
                                                                                    <span class="label label-success btn-squared">{{ $blocked_user_list->user_status?$blocked_user_list->user_status:'' }}</span>
                                                                                @else
                                                                                    <span class="label label-danger btn-squared">{{ $blocked_user_list->user_status?$blocked_user_list->user_status:'' }}</span>
                                                                                @endif
                                                                            </th>
                                                                            <td>
                                                                                <button class="btn btn-success btn-xs user_status btn-squared"
                                                                                        data-user-id="{{$blocked_user_list->id}}" data-status="active">
                                                                                    Activate
                                                                                </button>
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                @else
                                                                    <tr>
                                                                        <td colspan="9">
                                                                            <div class="alert alert-success" role="alert">
                                                                                <center><h4>No Data Available !</h4></center>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                @endif
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- END PANEL FOR BLOCK USER -->
                                            <!-- PANEL FOR ADMINS -->
                                            <div id="active_user" class="tab-pane {{$tab=='active_user' ? 'active':''}}">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <h3>Active User Info</h3>
                                                        <hr>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="table-responsive">
                                                            <?php
//                                                            print_r($active_users);exit;
                                                            ?>
                                                            <table class="table table-bordered table-hover" id="sample-table-1">
                                                                <thead>
                                                                <tr>
                                                                    <th>SL</th>
                                                                    <th>Name</th>
                                                                    <th>Mobile</th>
                                                                    <th>Email</th>
                                                                    <th>Status</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                @if (!empty($active_users) && count($active_users)>0)
                                                                    @foreach ($active_users as $key => $active_users_list)
                                                                        <tr>
                                                                            <td>{{ $key+1 }}</td>
                                                                            <td>{{ $active_users_list->user_name? $active_users_list->user_name:''}}</td>
                                                                            <td>{{ $active_users_list->user_mobile_number?$active_users_list->user_mobile_number:''	 }}</td>
                                                                            <td>{{ $active_users_list->email?$active_users_list->email:'' }}</td>
                                                                            <td>
                                                                                @if($active_users_list->user_status == "active")
                                                                                    <span class="label label-success btn-squared">{{ $active_users_list->user_status?$active_users_list->user_status:'' }}</span>
                                                                                @else
                                                                                    <span class="label label-danger btn-squared">{{ $active_users_list->user_status?$active_users_list->user_status:'' }}</span>
                                                                                @endif
                                                                            </td>
                                                                            <td>
                                                                                @if ($active_users_list->user_status=="active")
                                                                                    <button class="btn btn-danger btn-xs user_status btn-squared"
                                                                                            data-user-id="{{$active_users_list->id}}" data-status="deactive">
                                                                                        Deactivate
                                                                                    </button>
                                                                                @else
                                                                                    <button class="btn btn-success btn-xs user_status btn-squared"
                                                                                            data-user-id="{{$active_users_list->id}}" data-status="active">
                                                                                        Activate
                                                                                    </button>
                                                                                @endif
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                @else
                                                                    <tr>
                                                                        <td colspan="9">
                                                                            <div class="alert alert-success" role="alert">
                                                                                <center><h4>No Data Available !</h4></center>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                @endif
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- PANEL FOR CREATE USER -->

                                            <!-- END PANEL FOR CREATE USER -->
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>



                        {{-- <div class="col-md-12">
                             <div class="ln_solid"></div>
                             <div class="form-group">
                                 <div class=" col-md-offset-5">
                                     <button onClick="window.location.reload();" class="btn btn-primary" type="reset">Reset</button>
                                     <button type="submit" class="btn btn-success">Submit</button>

                                 </div>
                             </div>
                         </div>--}}


                </div>
            </div>
        </div>

    </div>
@endsection
@section('JScript')
    <script src="{{ asset('assets/js/bootbox.min.js') }}"></script>
    <script>

        var site_url = $('.site_url').val();
        var site_prefix = $('.site_prefix').val();

        /*GetDistrict By Division*/
        $('.division_change').on('change', function (e) {
            e.preventDefault();
            var optionSelected = $(this).find("option:selected");
            var division_id = optionSelected.val();
            var division_code = optionSelected.data('code');
            var divison_name = optionSelected.text();

            console.log('Div ID '+division_id);
            console.log('Div CODE'+division_code);
            if (division_id != "0") {
                $.ajax({
                    type: 'GET',
                    url: site_url + site_prefix + '/get-district/by-division-'+division_id,
                }).done(function (response) {
                    let str = division_code.toString();
                    var digits = str.split("");
                    $('#digit-1').val(digits[0]);
                    $('#digit-2').val(digits[1]);
                    $('#current-division').val(divison_name);
                    $('.district_list').html(response);
                }).fail(function (response) {

                })
            }
        });


        $('.user_status').on('click', function (e) {
            e.preventDefault();
            var id = $(this).data('user-id');
            var value = $(this).data('status');
            if(value == "active") {
                bootbox.dialog({
                    message: "Are you sure you want to Active this user ?",
                    title: "<i class='glyphicon glyphicon-eye-open'></i> Active !",
                    buttons: {
                        danger: {
                            label: "No!",
                            className: "btn-danger btn-squared",
                            callback: function() {
                                $('.bootbox').modal('hide');
                            }
                        },
                        success: {
                            label: "Yes!",
                            className: "btn-success btn-squared",
                            callback: function() {
                                $.ajax({
                                    type: 'GET',
                                    url: site_url+site_prefix+'/change/user/status/'+id+'/'+value,
                                }).done(function(response){
                                    bootbox.alert(response,
                                        function(){
                                            location.reload(true);
                                        }
                                    );

                                }).fail(function(response){
                                    bootbox.alert(response);
                                })
                            }
                        }
                    }
                });
            } else {
                bootbox.dialog({
                    message: "Are you sure you want to Deactivate this user ?",
                    title: "<i class='glyphicon glyphicon-eye-close'></i> Deactivate !",
                    buttons: {
                        danger: {
                            label: "No!",
                            className: "btn-danger btn-squared",
                            callback: function() {
                                $('.bootbox').modal('hide');
                            }
                        },
                        success: {
                            label: "Yes!",
                            className: "btn-success btn-squared",
                            callback: function() {
                                $.ajax({
                                    type: 'GET',
                                    url: site_url+site_prefix+'/change/user/status/'+id+'/'+value,
                                }).done(function(response){
                                    bootbox.alert(response,
                                        function(){
                                            location.reload(true);
                                        }
                                    );
                                }).fail(function(response){
                                    bootbox.alert(response);
                                })
                            }
                        }
                    }
                });
            }
        });


    </script>

@endsection