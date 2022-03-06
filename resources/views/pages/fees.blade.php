@extends('layouts.master')

@section('content')
    <div class="right_col" role="main">
        <!-- Start of Search Panel -->
        <div class="x_panel">
            <div class="x_title">
                <h2><i class="fa fa-search"></i> Search</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <div class="row">
                    <form action="{{ url(Request()->route()->getPrefix() . '/member/fees') }}" method="get"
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
                <h2><i class="fa fa-book"></i> Fees Information</h2>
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
                                <h2><i class="fa fa-book"></i> Fees Payment</h2>
                                <div class="clearfix"></div>
                            </div>
                            <div class="x_content">
                                <form action="{{ url($prefix . '/member/fees', $member_id) }}"
                                    class="form-horizontal form-label-left" method="POST">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="member_monthly_fees_start_date" >Fees Payment Year</label>
                                                <fieldset>
                                                    <div class="control-group">
                                                        <div class="controls">
                                                            <div class="input-prepend input-group">
                                                                <span class="add-on input-group-addon"><i
                                                                        class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                <input type="text" class="form-control"
                                                                    id="memberFeesYear" name="fees_payment_year"
                                                                    placeholder="Fees Payment Month">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </fieldset>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="fees_payment_way">Payment
                                                    Method
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="d-flex">
                                                    <div class="radio">
                                                        <div class="iradio_flat-green hover" style="position: relative;">
                                                            <input type="radio" class="flat"
                                                                name="fees_payment_way" value="direct"
                                                                style="position: absolute; opacity: 0;">
                                                        </div> Direct
                                                    </div>
                                                    <div class="radio">
                                                        <label class="hover">
                                                            <div class="iradio_flat-green hover" style="position: relative;">
                                                                <input type="radio" class="flat" name="fees_payment_way"
                                                                    value="online" style="position: absolute; opacity: 0;"><ins
                                                                    class="iCheck-helper"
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
                                                <label for="traning_center_name">Fees Leadger Number
                                                    <span class="required">*</span>
                                                </label>
                                                <input type="text" name="fees_leadger_number" required="required"
                                                        class="form-control parsley-success" placeholder="Fees leadger number">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="traning_center_name">Member fee amount
                                                    <span class="required">*</span>
                                                </label>
                                                <input type="text" id="traning_center_name" name="fees_payment_amount"
                                                        required="required"
                                                        class="form-control col-md-7 col-xs-12 parsley-success" placeholder="Member fee amount">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="member_monthly_fees_start_date">Fees Paid Date</label>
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

                        <div class="x_panel">
                            <div class="x_title">
                                <h2><i class="fa fa-book"></i> Fees History</h2>
                                <div class="clearfix"></div>
                            </div>
                            <div class="x_content">
                                <table id="datatable-responsive"
                                    class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0"
                                    width="100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Member name</th>
                                            <th>Leadger number</th>
                                            <th>Payment year</th>
                                            <th>Payment month</th>
                                            <th>Payment amount</th>
                                            <th>Payment way</th>
                                            <th>Paid date</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @isset($all_fees)
                                            @forelse ($all_fees as $fees)
                                                <tr>
                                                    <td>{{ $fees->id }}</td>
                                                    <td>{{ $fees->fees_member_name }}</td>
                                                    <td>{{ $fees->fees_leadger_number }}</td>
                                                    <td>{{ $fees->fees_payment_year }}</td>
                                                    <td>{{ $fees->fees_payment_month }}</td>
                                                    <td>{{ $fees->fees_payment_amount }}</td>
                                                    <td>{{ $fees->fees_payment_way }}</td>
                                                    <td>{{ $fees->fees_paid_date }}</td>
                                                    <td>
                                                        @if ($fees->fees_status == 'paid')
                                                            <span class="badge badge-pill btn-success">{{ $fees->fees_status }}</span>
                                                        @else
                                                            <span class="badge badge-pill btn-warning">{{ $fees->fees_status }}</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <th colspan="8">No data available</th>
                                                </tr>
                                            @endforelse
                                        @endisset
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @else
                    <p>Please find member first for add data</p>
                @endif
                
            </div>
        </div>
    </div>
@endsection



@section('JScript')
    <script>
        $("#memberFeesYear").daterangepicker();
        $("#feesPaidDate").daterangepicker({
            singleDatePicker: !0,
            singleClasses: "picker_1"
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