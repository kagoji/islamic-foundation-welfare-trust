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
                  <h2><i class="fa fa-book"></i> Registration</h2>
                  <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <form action="{{ url($prefix.'/member/registration') }}" class="form-horizontal"
                                method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <div class="x_panel">
                                <div class="x_title">
                                  <h2><i class="fa fa-bookmark"></i> Member Number <span class="required">*</span></h2>
                                  <div class="clearfix"></div>
                                </div>
                                <div class="x_content">
                                    <table class="table table-hover table-bordered digit-group" data-group-name="digits"
                                        data-autosubmit="false" autocomplete="off">
                                        <thead>
                                        <tr>
                                            <th colspan="2">
                                                <select id="form-field-select-33" class="division_change form-control search-select"
                                                name="division">
                                                    
                                                        <option value="0">Division </option>
                                                    @if(isset($all_divisions) && !empty($all_divisions) && count($all_divisions)>0)
                                                        @foreach($all_divisions as $key =>$divisions)
                                                            {{-- <option data-code="{{$divisions->division_code}}"  value="{{$divisions->id}}">{{$divisions->division_name}}-{{$divisions->division_code}}</option> --}}
                                                            <option data-code="{{$divisions->division_code}}"  value="{{$divisions->id}}">{{$divisions->division_name}}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </th>
                                            <th colspan="2">
                                                <select id="form-field-select-34"  class="district_change form-control district_list"
                                                name="district">
                                                    <option value="0">District </option>

                                                </select>
                                            </th>
                                            <th colspan="2">
                                                <select id="form-field-select-35" class="upazila_change form-control  upazila_list"
                                                name="upazila">
                                                    <option value="0">Upazila </option>
                                                </select>
                                            </th>
                                            <th colspan="2">
                                                <select id="form-field-select-36" class="union_change form-control union_list"
                                                name="union">
                                                    <option value="0">Union </option>
                                                </select>
                                            </th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td><input type="text" id="digit-1" name="digits[]" data-next="digit-2" required/></td>
                                            <td><input type="text" id="digit-2" name="digits[]" data-next="digit-3"
                                                    data-previous="digit-1" required/></td>
                                            <td><input type="text" id="digit-3" name="digits[]" data-next="digit-4"
                                                    data-previous="digit-2" required/></td>
                                            <td><input type="text" id="digit-4" name="digits[]" data-next="digit-5"
                                                    data-previous="digit-3" required/></td>
                                            <td><input type="text" id="digit-5" name="digits[]" data-next="digit-6"
                                                    data-previous="digit-4" required/></td>
                                            <td><input type="text" id="digit-6" name="digits[]" data-next="digit-7"
                                                    data-previous="digit-5" required/></td>
                                            <td><input type="text" id="digit-7" name="digits[]" data-next="digit-8"
                                                    data-previous="digit-6" required/></td>
                                            <td><input type="text" id="digit-8" name="digits[]" data-next="digit-9"
                                                    data-previous="digit-7" required/></td>

                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                        </div>
                        <div class="col-md-4">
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
                                                    <img src="{{ asset('assets/images/user.png') }}" alt="">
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
                                </div>
                            </div>
                        </div>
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
                                                
                                                    <input type="text" id="member_name" name="member_name" value="{{old('member_name')}}"  class="form-control ">
                                                   
                                            </div>
                                            <div class="form-group">
                                                
                                                <label class="" for="member_type">Member Type
                                                    <span class="required">*</span>
                                                </label>
                                                <p>
                                                    <input type="radio" class="flat" name="member_type"  value="khatib"  required/>  Khatib
                                                    <input type="radio" class="flat" name="member_type"  value="imam"   required/>  Imam
                                                    <input type="radio" class="flat" name="member_type" value="muazzin"    required/>  Muazzin
                                                    
                                                </p>
                                            </div>
                                            <div class="form-group">
                                                <label class=""
                                                    for="member_mobile_number">Member Mobile
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="">
                                                    <input type="text" id="member_mobile_number" name="member_mobile_number" value="{{old('member_mobile_number')}}"  class="form-control" required>
                                                    
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="" for="member_nid">Member NID
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="">
                                                    <input type="text" id="member_nid" name="member_nid" value="{{old('member_nid')}}" class="form-control " required>
                                               
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="member_registration_date" class="">Member
                                                    Registration Date <span class="required">*</span></label>
                                
                                                <fieldset>
                                                    <div class="control-group">
                                                        <div class="controls">
                                                            <div class="input-prepend input-group">
                                                                <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                <input type="text" class="form-control" id="single_cal1" name="member_registration_date" value="{{old('member_registration_date')}}" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </fieldset>
                                                
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label" for="current_work_mosque_name"> Masjid Name ( current working)
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="">
                                                    <input type="text" id="current_work_mosque_name" name="current_work_mosque_name" value="{{old('current_work_mosque_name')}}" class="form-control" required>
                                               
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="member_monthly_fees_start_date" class="">Monthly Fees Start at<span class="required">*</span></label>
                            
                                                <fieldset>
                                                    <div class="control-group">
                                                        <div class="controls">
                                                            <div class="input-prepend input-group">
                                                                <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                <input type="text" class="form-control" id="member_monthly_fees_start_date" name="member_monthly_fees_start_date" value="{{isset($profile->member_monthly_fees_start_date)? \Carbon\Carbon::parse($profile->member_monthly_fees_start_date)->format('m/d/Y'):''}}" required>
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
                                            
                                            
                                        </div>
                                    </div>
                                    
                                </div>
                                {{-- End of Basic Panel --}}
                                {{-- Start of MasjidInfo  --}}
                                <div class="col-md-6">
                                    <div class="x_panel">
                                        <div class="x_title">
                                          <h2><i class="fa fa-book"></i> Masjid Information (During Registration)</h2>
                                          <div class="clearfix"></div>
                                        </div>
                                        <div class="x_content">
                                            
                                            <div class="form-group">
                                                <label class="control-label" for="membership_registration_mosque_name"> Masjid Name ( as Registration Period)
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="">
                                                    <input type="text" id="membership_registration_mosque_name" name="membership_registration_mosque_name" value="{{old('membership_registration_mosque_name')}}" class="form-control" required>
                                               
                                                </div>
                                            </div>
    
                                            <div class="form-group">
                                                <label class="control-label">Member Registration Address</label>
                                                <div class="">
                                                    <table class="table">
                                                        <tbody>
                                                            <tr>
                                                                <th>Division</th>
                                                                <td>
                                                                    <input type="text" id="current-division" name="member_registration_division" required="required" class="form-control  parsley-success" required readonly>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>District</th>
                                                                <td>
                                                                    <input type="text" id="current-district" name="member_registration_district" required="required" class="form-control  parsley-success" required readonly>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Upazilla</th>
                                                                <td>
                                                                    <input type="text" id="current-upazila" name="member_registration_upazilla" required="required" class="form-control  parsley-success" required readonly>
                                                                </td>
                                                            </tr>
                                                           
                                                            <tr>
                                                                <th>Union/Ward</th>
                                                                <td>
                                                                    <input type="text" id="current-union" name="member_registration_union" required="required" class="form-control  parsley-success" required readonly>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Thana</th>
                                                                <td>
                                                                    <input type="text" id="current-mosque-name" name="meta_member_thana" value="{{old('meta_member_thana')}}" required="required" class="form-control  parsley-success" placeholder="Post Office" required >
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Post Office</th>
                                                                <td>
                                                                    <input type="text" id="current-mosque-name" name="meta_member_post_office" value="{{old('meta_member_post_office')}}" required="required" class="form-control  parsley-success" placeholder="Post Office" required >
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Village</th>
                                                                <td>
                                                                    <input type="text" id="current-mosque-name" name="meta_member_village" value="{{old('meta_member_village')}}" required="required" class="form-control  parsley-success" placeholder="Village" required >
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                      
                                        </div>
                                    </div>
                                </div>
                                {{-- End of MasjidInfo --}}
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <div class="ln_solid"></div>
                            <div class="form-group">
                                <div class=" col-md-offset-3">
                                    <button onClick="window.location.reload();" class="btn btn-primary" type="reset">Reset</button>
                                    <button type="submit" class="btn btn-success">Submit</button>
              
                                </div>
                            </div>
                        </div>
                        

                    </form>
                </div>
              </div>
        </div>
        
    </div>
@endsection
@section('JScript')
    <script>

        
        $(function () {

            $("#member_monthly_fees_start_date").daterangepicker({
                singleDatePicker: !0,
                singleClasses: "picker_1"
            });

            var site_url = $('.site_url').val();
            var site_prefix = $('.site_prefix').val();
            //InputfieldMarker
            $('.digit-group').find('input').each(function () {
                $(this).attr('maxlength', 1);
                $(this).on('keyup', function (e) {
                    var parent = $($(this).parent());

                    if (e.keyCode === 8 || e.keyCode === 37) {
                        var prev = parent.find('input#' + $(this).data('previous'));

                        if (prev.length) {
                            $(prev).select();
                        }
                    } else if ((e.keyCode >= 48 && e.keyCode <= 57) || (e.keyCode >= 65 && e.keyCode <= 90) || (e.keyCode >= 96 && e.keyCode <= 105) || e.keyCode === 39) {
                        var next = parent.find('input#' + $(this).data('next'));

                        if (next.length) {
                            $(next).select();
                        } else {
                            if (parent.data('autosubmit')) {
                                parent.submit();
                            }
                        }
                    }
                });
            });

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

            /*GetUpazila By District*/
            $('.district_change').on('change', function (e) {
                e.preventDefault();
                var optionSelected = $(this).find("option:selected");
                var district_id = optionSelected.val();
                var district_code = optionSelected.data('code');
                var district_name = optionSelected.text();

                console.log('Dis ID '+district_id);
                console.log('Dis CODE'+district_code);
                if (district_id != "0") {
                    $.ajax({
                        type: 'GET',
                        url: site_url + site_prefix + '/get-upazila/by-district-'+district_id,
                    }).done(function (response) {

                        let str = district_code.toString();
                        var digits = str.split("");
                        $('#digit-3').val(digits[0]);
                        $('#digit-4').val(digits[1]);

                        $('#current-district').val(district_name);

                        $('.upazila_list').html(response)
                    }).fail(function (response) {

                    })
                }
            });

            /*GetUnion by Upazila*/
            $('.upazila_change').on('change', function (e) {
                e.preventDefault();
                var optionSelected = $(this).find("option:selected");
                var upazila_id = optionSelected.val();
                var upazila_code = optionSelected.data('code');
                var upazila_name = optionSelected.text();

                console.log('Upz ID '+upazila_id);
                console.log('Upz CODE'+upazila_code);
                if (upazila_id != "0") {
                    $.ajax({
                        type: 'GET',
                        url: site_url + site_prefix + '/get-union/by-upazila-'+upazila_id,
                    }).done(function (response) {

                        let str = upazila_code.toString();
                        var digits = str.split("");
                        $('#digit-5').val(digits[0]);
                        $('#digit-6').val(digits[1]);

                        $('#current-upazila').val(upazila_name);

                        $('.union_list').html(response)
                    }).fail(function (response) {

                    })
                }
            });

            /*GetUnion by Upazila*/
            $('.union_change').on('change', function (e) {
                e.preventDefault();
                var optionSelected = $(this).find("option:selected");
                var union_id = optionSelected.val();
                var union_code = optionSelected.data('code');

                var union_name = optionSelected.text();

                console.log('Uni ID '+union_id);
                console.log('Uni CODE'+union_code);
                if (union_id != "0") {

                    let str = union_code.toString();
                    var digits = str.split("");
                    $('#digit-7').val(digits[0]);
                    $('#digit-8').val(digits[1]);

                    $('#current-union').val(union_name);

                }
            });


        });

    </script>

@endsection