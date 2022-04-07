@extends('layouts.master')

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
        <!-- Start of Search Panel -->
        <div class="x_panel">
            <div class="x_title">
                <h2><i class="fa fa-search"></i> Search</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <div class="row">
                    <form action="{{ url(Request()->route()->getPrefix() . '/member/fees') }}" method="GET">
                        @csrf
                        <div class="col-md-3">
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <select class="form-control" name="search_by" required>
                                    <option value="">Search By</option>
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
                        
                    </form>
                </div>
            </div>
        </div>
        <!-- End of Search Panel -->
        @isset($profile->member_number)
            <div class="x_panel">
                <div class="x_title">
                    <h2><i class="fa fa-book"></i> Fees Information</h2>
                    <div class="text-right">
                        <button type="button" class="btn btn-danger btn-sm"  onclick="window.location='{{url($prefix.'/member/fees')}}'"><i class="fa fa-refresh" aria-hidden="true"></i> Clear All </button>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <div class="col-md-3 col-sm-3 col-xs-12 profile_left">
                        <div class="x_panel">
                            <div class="x_title">
                                <h2> Member Information</h2>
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
                    
                    <div class="col-md-9 col-sm-9 col-xs-12">
                        <div class="x_panel">
                            <div class="x_title">
                                <h2><i class="fa fa-book"></i> Fees Payment</h2>
                                <div class="clearfix"></div>
                            </div>
                            <div class="x_content">
                                <form action="{{ url($prefix . '/member/fees') }}"
                                    class="form-horizontal form-label-left" method="POST">
                                    @csrf
                                    @php
                                        if(isset($all_fees[0]['fees_payment_year'])){
                                            $date_formate = $all_fees[0]['fees_payment_year'].'-'.$all_fees[0]['fees_payment_month'].'-01';
                                            $date_formate = strtotime($date_formate);
                                            $last_paid_date = isset($all_fees[0]['fees_payment_year'])? date('m/d/Y',strtotime("+1 month",$date_formate)):""; 
                                        }
                                        
                                    @endphp
                                    <input type="hidden" name="encrypt_member_id" value="{{isset($member_id)?$member_id:''}}" />
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="member_monthly_fees_start_date">Fees Paid From</label>
                                                <fieldset>
                                                    <div class="control-group">
                                                        <div class="controls">
                                                            <div class="input-prepend input-group">
                                                                <span class="add-on input-group-addon"><i
                                                                        class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                <input type="text" class="form-control feesDate" id="feesPaidDate"
                                                                value="{{isset($last_paid_date)?$last_paid_date:date('m/d/Y')}}" name="fees_payment_from" readonly>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </fieldset>
                                            </div>
                                            <div class="form-group">
                                                <label for="traning_center_name">Total Paid Fees Amount
                                                    <span class="required">*</span>
                                                </label>
                                                <input type="number" min="{{ isset($profile->member_monthly_fees_amount) ? $profile->member_monthly_fees_amount : '' }}" step="{{ isset($profile->member_monthly_fees_amount) ? $profile->member_monthly_fees_amount : '' }}" id="traning_center_name" name="total_fees_payment_amount"
                                                        required="required"
                                                        class="form-control col-md-7 col-xs-12 parsley-success" placeholder="Total fees amount" required>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label for="traning_center_name">Monthly fee amount
                                                    <span class="required">*</span>
                                                </label>
                                                <input type="text" id="traning_center_name" name="fees_payment_amount"
                                                        required="required" value=" {{ isset($profile->member_monthly_fees_amount) ? $profile->member_monthly_fees_amount : '' }}"
                                                        class="form-control col-md-7 col-xs-12 parsley-success" placeholder="Member fee amount" readonly required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="member_monthly_fees_start_date">Fees Paid To</label>
                                                <fieldset>
                                                    <div class="control-group">
                                                        <div class="controls">
                                                            <div class="input-prepend input-group">
                                                                <span class="add-on input-group-addon"><i
                                                                        class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                <input type="text" class="form-control feesDate" id="feesPaidDate"
                                                                    name="fees_payment_to"  value="{{isset($last_paid_date)?date('m/d/Y',strtotime($last_paid_date."+1 months")):date('m/d/Y',strtotime("+1 months"))}}" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </fieldset>
                                            </div>
                                            <div class="form-group">
                                                <label for="traning_center_name">Fees Leadger Number
                                                    <span class="required">*</span>
                                                </label>
                                                <input type="text" name="fees_leadger_number" required="required"
                                                        class="form-control parsley-success" placeholder="Fees leadger number" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="fees_payment_way">Payment
                                                    Method
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="d-flex">
                                                    {{--<div class="radio">
                                                        <div class="iradio_flat-green hover" style="position: relative;">
                                                            <input type="radio" class="flat"
                                                                name="fees_payment_way" value="direct"
                                                                style="position: absolute; opacity: 0;" required>
                                                        </div> Direct
                                                    </div>
                                                    <div class="radio">
                                                        <label class="hover">
                                                            <div class="iradio_flat-green hover" style="position: relative;">
                                                                <input type="radio" class="flat" name="fees_payment_way"
                                                                    value="online" style="position: absolute; opacity: 0;" required><ins
                                                                    class="iCheck-helper"
                                                                    style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                            </div> Online
                                                        </label>
                                                    </div>--}}

                                                    <label class="radio-inline">
                                                        <input value="direct" type="radio" name="fees_payment_way" checked>Direct
                                                    </label>
                                                    <label class="radio-inline">
                                                        <input value="online" type="radio" name="fees_payment_way">Online
                                                    </label>


                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                    <div class="ln_solid"></div>
                                    <div class="form-group">
                                        <div class="col-md-8 col-sm-8 col-xs-12 col-md-offset-3">
                                            <button onClick="history.go(0);" class="btn btn-primary" >Reset</button>
                                            <button type="submit" class="btn btn-success">Payment</button>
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
                                            <th>Name</th>
                                            <th>Date</th>
                                            <th>Leadger No.</th>
                                            <th>Year</th>
                                            <th>Month</th>
                                            <th>Amount</th>
                                            <th>Payment way</th>
                                            <th>Approver Name</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @isset($all_fees)
                                            @forelse ($all_fees as $fees)
                                                <tr>
                                                    <td>{{ $fees->id }}</td>
                                                    <td>{{ $fees->fees_member_name }}</td>
                                                    <td>{{ $fees->fees_paid_date }}</td>
                                                    <td>{{ $fees->fees_leadger_number }}</td>
                                                    <td>{{ $fees->fees_payment_year }}</td>
                                                    <td>{{ \App\System::getMonthListByNumber($fees->fees_payment_month) }}</td>
                                                    <td>{{ $fees->fees_payment_amount }}</td>
                                                    <td>{{ Str::ucfirst($fees->fees_payment_way) }}</td>
                                                    <td>{{ Str::ucfirst($fees->created_by) }}</td>

                                                    {{-- <td>
                                                        @if ($fees->fees_status == 'paid')
                                                            <span class="badge badge-pill btn-success">{{ $fees->fees_status }}</span>
                                                        @else
                                                            <span class="badge badge-pill btn-warning">{{ $fees->fees_status }}</span>
                                                        @endif
                                                    </td> --}}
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
                    
                    
                </div>
            </div>
        @endisset

        
    </div>
@endsection



@section('JScript')
    <script>
        $("#memberFeesYear").daterangepicker();
        $(".feesDate").daterangepicker({
            singleDatePicker: !0,
            singleClasses: "picker_1"
        });
    </script>
@endsection