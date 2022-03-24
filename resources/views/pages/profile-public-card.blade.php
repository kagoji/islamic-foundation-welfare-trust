@extends('layouts.card-master')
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
        

        {{-- Start of Search Default Design --}}
        <div class="x_panel">
            <div class="x_title">
                <h2><i class="fa fa-book"></i> Profile Information</h2>
                
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <div class="col-md-3 col-sm-3 col-xs-12 profile_left">

                    <div class="x_panel">
                        {{-- <div class="x_title">
                          <h2> Basic Information</h2>
                          <div class="clearfix"></div>
                        </div> --}}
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
                    
                    
                </div>
           
                <div class="col-md-9 col-sm-9 col-xs-12">

                    <div class="x_panel">
                      
                        <div class="x_content">
                            <div class="col-md-12">
                                
                                <div class="col-md-4">
                                    {{-- Start of Loan Information --}}
                                        
                                        <div class="x_content">
                                            <h2><i class="fa fa-book"></i>Fees Information</h2>
                                            <div class="ln_solid"></div>
                                            <div class="loan_content">
                                                <p><label class="">Fees Amount (Tk.) :  {{isset($profile->member_monthly_fees_amount)?$profile->member_monthly_fees_amount:''}}</label></p>
                                                <p><label class="">Fees due (month) :  {{isset($fees_month_diff_count)&& ($fees_month_diff_count-$fees_month_pay_count)>0?($fees_month_diff_count-$fees_month_pay_count):0}}</label></p>
                                                <p><label class="">Last pay date :  {{isset($fees_last_paid_date)? \Carbon\Carbon::parse($fees_last_paid_date)->format('d F Y'):''}}</label></p>
                                                <p><label class="">Total paid (Tk.): {{isset($total_paid_fees)? $total_paid_fees:0}} </label></p>
                                            </div>
                                        </div>
                                    {{-- End of Loan Information --}}
                                    {{-- Start of Loan Information --}}
                                        <div class="x_content">
                                            <h2><i class="fa fa-book"></i> Loan Information</h2>
                                            <div class="ln_solid"></div>   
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
                                    
                                    {{-- End of Loan Information --}}
                                    {{-- Start of Loan Information --}}
                                    
                                        <div class="x_content">
                                            <h2><i class="fa fa-book"></i> Donation Information</h2>
                                            <div class="ln_solid"></div>    
                                            <div class="loan_content">
                                                <p><label class="">Last Donation :  {{isset($member_donations[0]->donation_title)?$member_donations[0]->donation_title:''}}</label></p>
                                                <p><label class="">Last pay date :  {{isset($member_donations[0]->donation_date)? \Carbon\Carbon::parse($member_donations[0]->donation_date)->format('d F Y'):''}} </label></p>
                                                <p><label class="">Total paid (Tk.): {{isset($member_donations[0]->donation_amount)?$member_donations[0]->donation_amount:''}} </label></p>
                                            </div>
                                        </div>
                                    {{-- End of Loan Information --}}
                                </div>
                                
                            </div>
                            


                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- End of Search Default Design --}}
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