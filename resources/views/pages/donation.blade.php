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
    <!-- Start of Search Panel -->
    <div class="x_panel">
        <div class="x_title">
            <h2><i class="fa fa-search"></i> Search</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <div class="row">
                <form action="{{ url(Request()->route()->getPrefix() . '/member/donation') }}" method="get"
                    id="memberSearch">
                    @csrf
                    <div class="col-md-3">
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <select class="form-control" name="search_by" required>
                                <option value="0">Search By</option>
                                <option
                                    {{ isset($_REQUEST['search_by']) && $_REQUEST['search_by'] == 'mobile' ? 'selected' : '' }}
                                    value="mobile">Mobile</option>
                                <option
                                    {{ isset($_REQUEST['search_by']) && $_REQUEST['search_by'] == 'reg_number' ? 'selected' : '' }}
                                    value="reg_number">Reg. Number</option>
                                <option
                                    {{ isset($_REQUEST['search_by']) && $_REQUEST['search_by'] == 'mobile' ? 'selected' : '' }}
                                    value="nid">NID</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <input type="text" id="search" name="search" class="form-control" placeholder="search"
                                value="{{ isset($_REQUEST['search']) && !empty($_REQUEST['search']) ? $_REQUEST['search'] : '' }}"
                                required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success" id="search_btn">Search</button>
                    </div>
                    <div class="">
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End of Search Panel -->

    <div class="x_panel">
        <div class="x_title">
            <h2><i class="fa fa-book"></i> Donation</h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <div class="col-md-3 col-sm-3 col-xs-12 profile_left">
                <div class="x_panel">
                    <div class="x_title">
                        <h2> Basic Information</h2>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">

                        <div class="profile_img">
                            <div id="crop-avatar">
                                @if (isset($profile->member_profile_image) && !empty($profile->member_profile_image))
                                    <img class="img-responsive avatar-view" src="{{ $profile->member_profile_image }}"
                                        alt="{{ $profile->member_name }}" title="Change the avatar">
                                @else
                                    <img class="img-responsive avatar-view" src="{{ asset('images/user.png') }}"
                                        alt="Avatar" title="Change the avatar">
                                @endif
                            </div>
                        </div>
                        <div class="profile_content">
                            <p><label class="">Member ID :
                                    {{ isset($profile->member_number) ? $profile->member_number : '' }}</label></p>
                            <p><label class="">Member Name :
                                    {{ isset($profile->member_name) ? $profile->member_name : '' }}</label></p>
                            <p><label class="">Member Type :
                                    {{ isset($profile->member_type) ? Str::ucfirst($profile->member_type) : '' }}</label>
                            </p>
                            <p><label class="">Mobile:
                                    {{ isset($profile->member_mobile_number) ? $profile->member_mobile_number : '' }}</label>
                            </p>
                            <p><label class="">NID:
                                    {{ isset($profile->member_nid) ? $profile->member_nid : '' }}</label></p>
                            <p><label class="">Registration Date:
                                    {{ isset($profile->member_registration_date)? \Carbon\Carbon::parse($profile->member_registration_date)->format('d F Y'): '' }}</label>
                            </p>
                        </div>

                    </div>
                </div>
            </div>

            @if (isset($profile))
                <div class="col-md-9 col-sm-9 col-xs-12">
                    <div class="x_panel">
                        <div class="x_title">
                            <h2><i class="fa fa-book"></i> New Donation</h2>
                            <div class="clearfix"></div>
                        </div>
                        <div class="x_content">
                            <form action="{{ url($prefix.'/member/donation',$member_id) }}" class="form-horizontal form-label-left" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="donation_title">Donation Title
                                                <span class="required">*</span>
                                            </label>
                                            <input class="form-control" name="donation_title" id="donation_title" placeholder="Donation title">
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="training_roll_number">Fiscale Year
                                                <span class="required">*</span>
                                            </label>
                                            <div class="d-flex">
                                                <input type="text" name="donation_fiscale_year[]" required="required"
                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                    id="fiscaleStart" placeholder="Fiscale Start">
                                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                <span class="dividor">/</span>
                                                <input type="text" name="donation_fiscale_year[]" required="required"
                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                    id="fiscaleEnd" placeholder="Fiscale End">
                                                <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="member_monthly_fees_start_date">Donation Date</label>
                                            <fieldset>
                                                <div class="control-group">
                                                    <div class="controls">
                                                        <div class="controls">
                                                            <div class="input-prepend input-group">
                                                                <span class="add-on input-group-addon"><i
                                                                        class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                <input type="text" class="form-control"
                                                                    id="donationDate" name="donation_date">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </fieldset>
                                        </div>
                    
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="training_roll_number">Donation Amount
                                                <span class="required">*</span>
                                            </label>
                                            <input type="text" id="donation_amount" name="donation_amount"
                                            required="required"
                                            class="form-control col-md-7 col-xs-12 parsley-success">
                                        </div>
                                    </div>
                                </div>
                    
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="training_roll_number">Donation Leadger Number
                                                <span class="required">*</span>
                                            </label>
                                            <input type="text" id="donation_member_leadger_number" name="donation_member_leadger_number"
                                                    required="required"
                                                    class="form-control col-md-7 col-xs-12 parsley-success"
                                                    placeholder="Donation leadger number">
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

                    <!-- Donation info -->
                    <div class="x_panel">
                        <div class="x_title">
                            <div id="x_title">
                                <h2><i class="fa fa-book"></i> Donation Info</h2>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                        <div class="x_content">
                            <table id="datatable-responsive"
                                class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0"
                                width="100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Donation Title</th>
                                        <th>Member name</th>
                                        <th>Leadger Number</th>
                                        <th>Donation Amount</th>
                                        <th>Fiscale Year</th>
                                        <th>Donation Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @isset($donations)
                                        @forelse ($donations as $donation)
                                            <tr>
                                                <td>{{ $donation->id }}</td>
                                                <td>{{ $donation->donation_title }}</td>
                                                <td>{{ $donation->donation_member_name }}</td>
                                                <td>{{ $donation->donation_member_leadger_number }}</td>
                                                <td>{{ $donation->donation_amount }}</td>
                                                <td>{{ $donation->donation_fiscale_year }}</td>
                                                <td>{{ $donation->donation_date }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <th colspan="9">No data available</th>
                                            </tr>
                                        @endforelse
                                    @endisset
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @else
                <p>Please select profile first for store data</p>
            @endif
        </div>
    </div>
</div>
@endsection


@section('JScript')
    <script>
         $("#donationDate").daterangepicker({
            singleDatePicker: !0,
            singleClasses: "picker_1"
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
    </script>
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