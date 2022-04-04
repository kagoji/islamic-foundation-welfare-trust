@extends('layouts.master')
@section('Css')
<style type="text/css">
    .loan_content p{
        margin-bottom: 3px;
    }
    .profile_content {
        margin-top: 10px;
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
        {{-- Start of Search Panel --}}
        <div class="x_panel">
            <div class="x_title">
              <h2><i class="fa fa-search"></i> Search</h2>
              <div class="clearfix"></div>
            </div>
            <div class="x_content">
               <div class="row">
                    <form action="{{ url(Request()->route()->getPrefix().'/member/profile-search') }}" method="get" id="memberSearch">
                        @csrf
                        <div class="col-md-3">
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <select class="form-control" name="search_by" required>
                                    <option value="">Search By</option>
                                    <option {{isset($_REQUEST['search_by']) && ($_REQUEST['search_by']=='mobile')? 'selected':''}} value="mobile">Mobile</option>
                                    <option {{isset($_REQUEST['search_by']) && ($_REQUEST['search_by']=='reg_number')? 'selected':''}} value="reg_number">Reg. Number</option>
                                    <option {{isset($_REQUEST['search_by']) && ($_REQUEST['search_by']=='mobile')? 'selected':''}} value="nid">NID</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <input type="text" id="search" name="search" class="form-control" placeholder="search" value="{{isset($_REQUEST['search']) && !empty($_REQUEST['search'])?$_REQUEST['search']:''}}" required>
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
        {{-- End of Search Panel --}}
        @isset($profile->member_number)
            {{-- Start of Search Default Design --}}
            <div class="x_panel">
                <div class="x_title">
                    <h2><i class="fa fa-book"></i> Profile Information</h2>
                    <div class="text-right">
                        <button type="button" class="btn btn-danger btn-sm"  onclick="window.location='{{url($prefix.'/member/profile-search')}}'"><i class="fa fa-refresh" aria-hidden="true"></i> Clear All </button>
                    </div>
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
                                        @if(isset($profile->member_profile_image) && !empty($profile->member_profile_image))
                                            <img class="img-responsive avatar-view" src="{{ $profile->member_profile_image}}" alt="{{ $profile->member_name}}" title="Change the avatar">
                                        @else
                                            <img class="img-responsive avatar-view" src="{{ asset('images/user.png') }}" alt="Avatar" title="Change the avatar">
                                        @endif
                                    </div>
                                </div>
                                <div class="profile_content">
                                    <p><label class="">Member ID :  {{isset($profile->member_number)?$profile->member_number:''}}</label></p>
                                    <p><label class="">Member Name :  {{isset($profile->member_name)?$profile->member_name:''}}</label></p>
                                    <p><label class="">Member Type :  {{isset($profile->member_type)? Str::ucfirst($profile->member_type):''}}</label></p>
                                    <p><label class="">Mobile:  {{isset($profile->member_mobile_number)?$profile->member_mobile_number:''}}</label></p>
                                    <p><label class="">NID:  {{isset($profile->member_nid)?$profile->member_nid:''}}</label></p>
                                    <p><label class="">Registration Date: {{isset($profile->member_registration_date)?  \Carbon\Carbon::parse($profile->member_registration_date)->format('d F Y'):''}}</label></p>
                                </div>
                                
                            </div>
                        </div>
                        @if(isset($profile->member_profile_image) && !empty($profile->member_profile_image))
                        <div class="x_panel">
                            
                            <div class="x_content">
                            
                                <div class="profile_img">
                                    <div id="crop-avatar">
                                        {!! QrCode::size(250)->generate(url('/profile/qr-view',base64_encode($profile->id))) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        
                    </div>
            
                    <div class="col-md-9 col-sm-9 col-xs-12">

                        <div class="x_panel">
                            <div class="x_title">
                            <h2> Others Information</h2>
                            <div class="clearfix"></div>
                            </div>
                            <div class="x_content">
                                {{--<div class="col-md-12">--}}
                                    <div class="col-md-12">
                                        {{-- Start of CurrentWorking Address --}}
                                            <div class="x_panel">
                                                <div class="x_title">
                                                    <h2><i class="fa fa-book"></i> Current Working Address</h2>
                                                    <div class="clearfix"></div>
                                                </div>
                                                <div class="x_content">
                                                    
                                                    <div class="">
                                                        {{--<table class="table table-bordered">
                                                            <thead>
                                                                <tr>
                                                                    <th colspan="2">Masjid Name:</th>
                                                                    <th colspan="5">{{isset($current_working_details->exp_mosque_name)?$current_working_details->exp_mosque_name:''}}</th>
                                                                    
                                                                </tr>
                                                                <tr>
                                                                    <th>Division</th>
                                                                    <th>District</th>
                                                                    <th>Upazilla</th>
                                                                    <th>Union/Ward</th>
                                                                    <th>Thana</th>
                                                                    <th>Post Ofiice</th>
                                                                    <th>Village</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @if(isset($current_working_details) && count($current_working_details)>0)
                                                                    @foreach ($current_working_details as $address)
                                                                        <tr>
                                                                            <th>{{isset($address->exp_member_division)?$address->exp_member_division:''}}</th>
                                                                            <th>{{isset($address->exp_member_district)?$address->exp_member_district:''}}</th>
                                                                            <th>{{isset($address->exp_member_upazilla)?$address->exp_member_upazilla:''}}</th>
                                                                            <th>{{isset($address->exp_member_union)?$address->exp_member_union:''}}</th>
                                                                            <th>{{isset($address->exp_member_thana)?$address->exp_member_thana:''}}</th>
                                                                            <th>{{isset($address->exp_member_post_office)?$address->exp_member_post_office:''}}</th>
                                                                            <th>{{isset($address->exp_member_village)?$address->exp_member_village:''}}</th>
                                                                        </tr>
                                                                    @endforeach
                                                                @else
                                                                    <tr>
                                                                        <th colspan="6">No Data Available</th>
                                                                    </tr>
                                                                @endif
                                                            </tbody>
                                                        </table>--}}
                                                        <div class="col-md-12">
                                                            @if(isset($current_working_details) && count($current_working_details)>0)
                                                                @foreach ($current_working_details as $address)
                                                            <div class="x_panel">
                                                                <div class="x_title">
                                                                    <h2><i class="fa fa-history"></i> Masjid Name: {{isset($address->exp_mosque_name)?$address->exp_mosque_name:''}}   ({{isset($address->exp_member_start_at)?date('F j, Y',strtotime($address->exp_member_start_at)):''}} To {{($address->exp_is_current==1)?'Continue':(isset($address->exp_member_end_at)?date('F j, Y',strtotime($address->exp_member_end_at)):'')}})</h2><span></span>
                                                                    <div class="clearfix"></div>
                                                                </div>
                                                                <div class="x_content">

                                                                    <div class="col-md-12">
                                                                        <div class="col-md-3"><p><label class="">Position :  {{isset($address->exp_member_type)?$address->exp_member_type:''}}</label></p></div>
                                                                        <div class="col-md-3"><p><label class="">Division :  {{isset($address->exp_member_division)?$address->exp_member_division:''}}</label></p></div>
                                                                        <div class="col-md-3"><p><label class="">District :  {{isset($address->exp_member_district)?$address->exp_member_district:''}}</label></p></div>
                                                                        <div class="col-md-3"><p><label class="">Upazilla :  {{isset($address->exp_member_upazilla)?$address->exp_member_upazilla:''}}</label></p></div>

                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="col-md-3"><p><label class="">Union: {{isset($address->exp_member_union)?$address->exp_member_union:''}} </label></p></div>
                                                                        <div class="col-md-3"><p><label class="">Thana: {{isset($address->exp_member_thana)?$address->exp_member_thana:''}} </label></p></div>
                                                                        <div class="col-md-3"><p><label class="">Post Ofiice: {{isset($address->exp_member_post_office)?$address->exp_member_post_office:''}} </label></p></div>
                                                                        <div class="col-md-3"><p><label class="">Village: {{isset($address->exp_member_village)?$address->exp_member_village:''}} </label></p></div>
                                                                    </div>








                                                                </div>
                                                            </div>
                                                                @endforeach
                                                            @else
                                                                <div class="x_content">

                                                                    <div class="loan_content">
                                                                        <p><label class="">No Data Found</label></p>
                                                                    </div>
                                                                </div>
                                                            @endif

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        {{-- End of CurrentWorking Address --}}
                                        {{-- Start of Permanet Address --}}
                                            <div class="x_panel">
                                                <div class="x_title">
                                                    <h2><i class="fa fa-book"></i> Permanent Address</h2>
                                                    <div class="clearfix"></div>
                                                </div>
                                                <div class="x_content">
                                                    
                                                    <div class="">
                                                        <table class="table table-bordered">
                                                            <thead>
                                                            <tr>
                                                                <th>District</th>
                                                                <th>Upazilla</th>
                                                                <th>Thana</th>
                                                                <th>Union/Ward</th>
                                                                <th>Post Ofiice</th>
                                                                <th>Village</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                                @if(isset($permanent_address) && count($permanent_address)>0)
                                                                    @foreach ($permanent_address as $address)
                                                                        <tr>
                                                                            <th>{{$address->meta_member_district}}</th>
                                                                            <th>{{$address->meta_member_upazilla}}</th>
                                                                            <th>{{$address->meta_member_thana}}</th>
                                                                            <th>{{$address->meta_member_union}}</th>
                                                                            <th>{{$address->meta_member_post_office}}</th>
                                                                            <th>{{$address->meta_member_village}}</th>
                                                                        </tr>
                                                                    @endforeach
                                                                @else
                                                                    <tr>
                                                                        <th colspan="6">No Data Available</th>
                                                                    </tr>
                                                                @endif  
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        {{-- End of Permanet Address --}}
                                        {{-- Start of current Address --}}

                                        {{-- End of current Address --}}
                                        {{-- Start of Edicational Qualification --}}
                                        <div class="x_panel">
                                            <div class="x_title">
                                                <h2><i class="fa fa-book"></i> Educational Qualification</h2>
                                                <div class="clearfix"></div>
                                            </div>
                                            <div class="x_content">
                                                
                                                <div class="">
                                                    <table class="table table-bordered">
                                                        <thead>
                                                        <tr>
                                                            <th>Exam Name</th>
                                                            <th>Board/University</th>
                                                            <th>Pass Year</th>
                                                            <th>Reqult</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                            @if(isset($profile_education) && count($profile_education)>0)
                                                                @foreach ($profile_education as $education)
                                                                    <tr>
                                                                        <th>{{$education->education_exam_name}}</th>
                                                                        <th>{{$education->education_exam_board_or_university}}</th>
                                                                        <th>{{$education->exam_passed_year}}</th>
                                                                        <th>{{$education->exam_result}}</th>
                                                                    </tr>
                                                                @endforeach
                                                            @else
                                                                <tr>
                                                                    <th colspan="6">No Data Available</th>
                                                                </tr>
                                                            @endif
                                                        
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- End of current Address --}}

                                        <div class="x_panel">
                                            {{--<div class="x_title">--}}
                                                {{--<h2><i class="fa fa-book"></i> Educational Qualification</h2>--}}
                                                {{--<div class="clearfix"></div>--}}
                                            {{--</div>--}}
                                            <div class="x_content">

                                                <div class="">
                                                    {{-- Start of Loan Information --}}
                                                    <div class="col-md-4">
                                                        <div class="x_panel">
                                                            <div class="x_title">
                                                                <h2><i class="fa fa-book"></i> Monthly Fees Information</h2>
                                                                <div class="clearfix"></div>
                                                            </div>
                                                            <div class="x_content">

                                                                <div class="loan_content">
                                                                    <p><label class="">Fees Amount (Tk.) :  {{isset($profile->member_monthly_fees_amount)?$profile->member_monthly_fees_amount:''}}</label></p>
                                                                    <p><label class="">Fees due (month) :  {{isset($fees_month_diff_count)&& ($fees_month_diff_count-$fees_month_pay_count)>0?($fees_month_diff_count-$fees_month_pay_count):0}}</label></p>
                                                                    <p><label class="">Last pay date :  {{isset($fees_last_paid_date)? \Carbon\Carbon::parse($fees_last_paid_date)->format('d F Y'):''}}</label></p>
                                                                    <p><label class="">Total paid (Tk.): {{isset($total_paid_fees)? $total_paid_fees:0}} </label></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                        {{-- End of Loan Information --}}
                                                        {{-- Start of Loan Information --}}
                                                    <div class="col-md-4">
                                                        <div class="x_panel">
                                                            <div class="x_title">
                                                                <h2><i class="fa fa-book"></i> Laon Information</h2>
                                                                <div class="clearfix"></div>
                                                            </div>
                                                            <div class="x_content">

                                                                <div class="loan_content">
                                                                    {{-- Multiple Loan History --}}
                                                                    @if(isset($member_loans)&& count($member_loans)>0)
                                                                        @foreach ($member_loans as $key => $loan)

                                                                            @if($loan->loan_status=='due')
                                                                                @if(isset($loan_hostory[$loan->id][0]) && count($loan_hostory[$loan->id][0])>0)
                                                                                    @php
                                                                                        $last_payemnt_date= collect($loan_hostory[$loan->id][0])->last()->created_at;
                                                                                        $loan_due_month = App\System::getMonthsBetweenDates($loan->loan_start_date,date('Y-m-d'));
                                                                                        $total_loan_paid = collect($loan_hostory[$loan->id][0])->sum('loan_payment_emi_amount');
                                                                                    @endphp
                                                                                    <h2>{{$loan->loan_title}}</h2>
                                                                                    <div class="ln_solid"></div>
                                                                                    <p><label class="">Start at :  {{isset($loan->loan_start_date)?  \Carbon\Carbon::parse($loan->loan_start_date)->format('d F Y'):''}}</label></p>
                                                                                    <p><label class="">Duration :  {{isset($loan->total_emi_count)?$loan->total_emi_count.' month' :''}}</label></p>
                                                                                    <p><label class="">Last Pay : {{isset($last_payemnt_date)?  \Carbon\Carbon::parse($last_payemnt_date)->format('d F Y'):''}} </label></p>
                                                                                    <p><label class="">EMI due  : {{isset($loan_due_month)?$loan_due_month.' month' :''}}</label></p>
                                                                                    <p><label class="">Loan Amount:  {{isset($loan->total_loan_amount)?$loan->total_loan_amount.' (Tk.)' :''}}</label></p>
                                                                                    <p><label class="">Paid Amount :  {{isset($total_loan_paid)?$total_loan_paid.' (Tk.)' :''}}</label></p>
                                                                                    <p><label class="">Due Amount :  {{isset($loan->total_emi_count)?($loan->total_loan_amount-$total_loan_paid).' (Tk.)' :''}}</label></p>
                                                                                @else
                                                                                    <p>No loans available</p>
                                                                                @endif
                                                                            @else
                                                                                <p>No loans available</p>
                                                                            @endif

                                                                        @endforeach
                                                                    @else
                                                                        <p>No loans available</p>
                                                                    @endif

                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                        {{-- End of Loan Information --}}
                                                        {{-- Start of Loan Information --}}
                                                    <div class="col-md-4">
                                                        <div class="x_panel">
                                                            <div class="x_title">
                                                                <h2><i class="fa fa-book"></i> Donation Information</h2>
                                                                <div class="clearfix"></div>
                                                            </div>
                                                            <div class="x_content">

                                                                <div class="loan_content">
                                                                    <p><label class="">Last Donation :  {{isset($member_donations[0]->donation_title)?$member_donations[0]->donation_title:''}}</label></p>
                                                                    <p><label class="">Last pay date :  {{isset($member_donations[0]->donation_date)? \Carbon\Carbon::parse($member_donations[0]->donation_date)->format('d F Y'):''}} </label></p>
                                                                    <p><label class="">Total paid (Tk.): {{isset($member_donations[0]->donation_amount)?$member_donations[0]->donation_amount:''}} </label></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        {{-- End of Loan Information --}}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                    </div>

                                    
                                {{--</div>--}}
                                


                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- End of Search Default Design --}}
        @endisset
        
    </div>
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