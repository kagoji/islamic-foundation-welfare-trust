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
                    <form action="{{ url(Request()->route()->getPrefix() . '/member/loan') }}" method="get"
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
            <div class="x_title" >
                <h2><i class="fa fa-book"></i> Loan Information</h2>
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
                                <h2><i class="fa fa-book"></i> EMI Collection</h2>
                                <div class="clearfix"></div>
                            </div>
                            <div class="x_content">
                                <form action="{{  url($prefix.'/member/loan/history', $member_id)  }}" method="post">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="loan_payment_way">
                                                    Loan Title
                                                </label>
                                                <div>
                                                    <select class="form-control" name="loan_info_id">
                                                        <option>Select loan</option>
                                                        @if (isset($due_loans) && count($due_loans) > 0)
                                                            @foreach ($due_loans as $loan)
                                                                <option value="{{ $loan->id }}">{{ $loan->loan_title }}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="loan_payment_emi_amount">Emi Amount
                                                    <span class="required">*</span>
                                                </label>
                                                <div>
                                                    <input type="text" id="loan_payment_emi_amount" name="loan_payment_emi_amount"
                                                        required="required"
                                                        class="form-control col-md-7 col-xs-12 parsley-success"
                                                        placeholder="Emi Amount">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-5">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="loan_payment_way">
                                                    Loan Payment Way
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="d-flex">
                                                    <div class="radio">
                                                        <div class="iradio_flat-green hover" style="position: relative;">
                                                            <input type="radio" class="flat"
                                                                    name="loan_payment_way"
                                                                    value="direct"
                                                                    style="position: absolute; opacity: 0;">
                                                        </div> Direct
                                                    </div>
                                                    <div class="radio" style="margin-top: 10px !important">
                                                        <label class="hover">
                                                            <div class="iradio_flat-green hover" style="position: relative;">
                                                                <input type="radio" class="flat"
                                                                    name="loan_payment_way"
                                                                    value="online"
                                                                    style="position: absolute; opacity: 0;">
                                                            </div>
                                                            Online
                                                        </label>
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="loan_payment_leadger_number">Payment Leadger Number
                                                    <span class="required">*</span>
                                                </label>
                                                <div>
                                                    <input type="text" id="loan_payment_leadger_number" name="loan_payment_leadger_number"
                                                        required="required"
                                                        class="form-control col-md-7 col-xs-12 parsley-success"
                                                        placeholder="Leadger number">
                                                    <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ln_solid"></div>
                                    <div class="form-group">
                                        <div class="col-md-9 col-sm-9 col-xs-12 col-md-offset-3">
                                            <button class="btn btn-primary" type="reset">Reset</button>
                                            <button type="submit" class="btn btn-success">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Loan info -->
                        <div class="x_panel">
                            <div class="x_title">
                                <div id="x_title">
                                    <h2><i class="fa fa-book"></i> Loan Info</h2>
                                    <div>
                                        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target=".bs-example-modal-lg">Add Loan</button>
                                    </div>
                                </div>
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
                                            <th>Loan Start Date</th>
                                            <th>Loan End Date</th>
                                            <th>Emi Count</th>
                                            <th>Emi Amount</th>
                                            <th>Loan Amount</th>
                                            <th>Fiscale Year</th>
                                            <th>Loan Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($loan_infos as $item)
                                            <tr onclick="window.location='{{ request()->getRequestUri().'&loan_info_id='.$item->id  }}'" >
                                                <td>{{ $item->id }}</td>
                                                <td>{{ $item->loan_member_name }}</td>
                                                <td>{{ $item->loan_start_date }}</td>
                                                <td>{{ $item->loan_end_date }}</td>
                                                <td>{{ $item->total_emi_count }}</td>
                                                <td>{{ $item->loan_emi_amount }}</td>
                                                <td>{{ $item->total_loan_amount }}</td>
                                                <td>{{ $item->loan_fiscale_year }}</td>
                                                <td>
                                                    @if ($item->loan_status == 'paid')
                                                        <span class="badge badge-pill btn-success">{{ $item->loan_status }}</span>
                                                    @else
                                                        <span class="badge badge-pill btn-warning">{{ $item->loan_status }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <th colspan="9">No data available</th>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Loan payement history -->
                        @isset($_GET['loan_info_id'])
                            <div class="x_panel">
                                <div class="x_title">
                                    <h2><i class="fa fa-book"></i> Loan Payment History</h2>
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
                                                <th>Leadger Number</th>
                                                <th>Payment Year</th>
                                                <th>Payment Month</th>
                                                <th>EMI Amount</th>
                                                <th>Payment Way</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($loan_history as $item)
                                                <tr>
                                                    <td>{{ $item->id }}</td>
                                                    <td>{{ $item->loan_payment_member_name }}</td>
                                                    <td>{{ $item->loan_payment_leadger_number }}</td>
                                                    <td>{{ $item->loan_payment_year }}</td>
                                                    <td>{{ $item->loan_payment_months }}</td>
                                                    <td>{{ $item->loan_payment_emi_amount }}</td>
                                                    <td>{{ $item->loan_payment_way }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <th colspan="7">No data available</th>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endisset
                    </div>

                    <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                          <div class="modal-content">
                            <form action="{{ url($prefix.'/member/loan', $member_id) }}" class="form-horizontal form-label-left" method="POST">
                                @csrf
                                <div class="modal-body">
                                    <div class="x_panel">
                                        <div class="x_title">
                                            <h2><i class="fa fa-book"></i>Add New Loan</h2>
                                            <div class="clearfix"></div>
                                        </div>
                                        <div class="x_content">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="training_roll_number">Loan Title
                                                            <span class="required">*</span>
                                                        </label>
                                                        <div class="">
                                                            <input type="text" id="loan_title" name="loan_title"
                                                                required="required" class="form-control parsley-success"
                                                                data-parsley-id="5">
                                                            <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="loan_fiscale_year">Fiscale Year
                                                            <span class="required">*</span>
                                                        </label>
                                                        <div class="d-flex">
                                                            <input type="text" name="loan_fiscale_year[]" required="required"
                                                                class="form-control col-md-7 col-xs-12 parsley-success"
                                                                id="fiscaleStart" placeholder="Fiscale Start">
                                                            <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                            <span class="dividor">/</span>
                                                            <input type="text" name="loan_fiscale_year[]" required="required"
                                                                class="form-control col-md-7 col-xs-12 parsley-success" id="fiscaleEnd"
                                                                placeholder="Fiscale End">
                                                            <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="loan_start_date">Loan Start Date</label>
                                                        <div>
                                                            <fieldset>
                                                                <div class="control-group">
                                                                    <div class="controls">
                                                                        <div class="input-prepend input-group">
                                                                            <span class="add-on input-group-addon"><i
                                                                                    class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                            <input type="text" name="loan_start_date" id="loanStartDate"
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
                                                        <label for="member_monthly_fees_start_date">Loan End Date</label>
                                                        <div>
                                                            <fieldset>
                                                                <div class="control-group">
                                                                    <div class="controls">
                                                                        <div class="input-prepend input-group">
                                                                            <span class="add-on input-group-addon"><i
                                                                                    class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                                                            <input type="text" class="form-control" id="loanEndDate"
                                                                                aria-describedby="loanEndDate"
                                                                                name="loan_end_date">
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
                                                        <label for="loan_emi_amount">EMI Amount
                                                            <span class="required">*</span>
                                                        </label>
                                                        <div>
                                                            <input type="text" id="loan_emi_amount" name="loan_emi_amount"
                                                                required="required"
                                                                class="form-control col-md-7 col-xs-12 parsley-success">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="training_roll_number">Total EMI Count
                                                            <span class="required">*</span>
                                                        </label>
                                                        <div>
                                                            <input type="text" id="total_emi_count" name="total_emi_count"
                                                                required="required" class="form-control parsley-success">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Save changes</button>
                                </div>
                            </form>
                          </div>
                        </div>
                    </div>
                @else
                    <p>Plese select a member for store data</p>
                @endif
            </div>
        </div>
    </div>
@endsection


@section('JScript')
    <script>
        $("#loanStartDate").daterangepicker({
            singleDatePicker: !0,
            singleClasses: "picker_1"
        });
        $("#loanEndDate").daterangepicker({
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