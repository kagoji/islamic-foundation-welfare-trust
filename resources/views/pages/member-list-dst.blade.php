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
        {{-- Start of Search Panel --}}
        <div class="x_panel">
            <div class="x_title">
                <h2><i class="fa fa-search"></i> Search</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <div class="row">
                    {{--<form action="{{ url(Request()->route()->getPrefix().'/member/profile-search') }}" method="get" id="memberSearch">--}}
                    <form action="" method="get" id="memberSearch">
                        @csrf
                        <div class="col-md-3">
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <?php
                                $member_type = isset($_GET['member_type'])?$_GET['member_type']:'' ;
                                ?>
                                <select id="form-field-select-34" class="form-control " name="member_type">
                                    <option value="">Type </option>
                                    <option value="{{ old('member_type','khatib') }}" {{ $member_type == 'khatib' ? 'selected' : '' }}>Khatib</option>
                                    <option value="{{ old('member_type','imam') }}" {{ $member_type == 'imam' ? 'selected' : '' }}>Imam</option>
                                    <option value="{{ old('member_type','muazzin') }}" {{ $member_type == 'muazzin' ? 'selected' : '' }}>Muazzin</option>


                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <?php
                                $upazila = isset($_GET['upazila'])?$_GET['upazila']:'' ;
                                ?>
                                <select id="form-field-select-34" class="form-control" name="upazila">
                                    <option value="">Upazilla</option>

                                    @if(isset($all_upazillas) && !empty($all_upazillas) && count($all_upazillas)>0)
                                        @foreach($all_upazillas as $key =>$upazillas)
                                            {{-- <option data-code="{{$districts->division_code}}"  value="{{$districts->id}}">{{$districts->division_name}}-{{$districts->division_code}}</option> --}}
                                            <option data-code="{{$upazillas->upazila_code}}"  value="{{ old('district',$upazillas->id) }}" {{ $upazila == $upazillas->id ? 'selected' : '' }}>{{$upazillas->upazila_name}}</option>
                                        @endforeach
                                    @endif

                                </select>
                            </div>
                        </div>
                        {{--<div class="col-md-2">
                            <div class="form-group">
                                <select id="form-field-select-35 upazila_change" class="upazila_change form-control  upazila_list" name="upazila">
                                    <option value="">Upazila </option>
                                </select>
                            </div>
                        </div>--}}

                        <div class="col-md-2">
                            <button type="submit" class="btn btn-success" id="search_btn">Search</button>
                        </div>
                        <div class="">
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="x_content">
            <div class="x_panel">
                <div class="x_title">
                    <h2>
                        <i class="fa fa-list-alt"></i>
                        Member List
                    </h2>
                    <?php
                        $date = date("Y-m-d-H:i:s");
                    $member = isset($_GET['member_type'])?$_GET['member_type']:'' ;
                    //                    $pdf_url = 'ext=pdf&file_name=Khatib Report&district='.$district.'&upazila='.$upazila;
                    $excel_url = 'ext=excel&file_name=member-list-'.$date.'&member_type='.$member.'&district='.Auth::user()->assign_district_id.'&upazila='.$upazila;

                    ?>
                    <div class="text-right">
                        @if(count($all_member_list)>0)
                        {{--<button type="button" class="btn btn-primary btn-sm"  onclick="window.location='{{url($prefix.'/member/export?'.$pdf_url)}}'"><i class="fa fa-file-pdf-o" aria-hidden="true"></i> PDF </button>--}}
                        <button type="button" class="btn btn-primary btn-sm"  onclick="window.location='{{url($prefix.'/member/export?'.$excel_url)}}'"><i class="fa fa-file-excel-o" aria-hidden="true"></i> EXCEL </button>
                        @endif
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <table id="datatable-responsive2"
                        class="table jambo_table table-striped table-bordered dt-responsive nowrap" cellspacing="0"
                        width="100%">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Reg.No</th>
                                <th>Name</th>
                                <th>Image</th>
                                <th>Mobile</th>
                                <th>District</th>
                                <th>Reg. Dates</th>
                                <th>Monthly Fees.</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(isset($all_member_list) && count($all_member_list)>0)
                                <?php $page = isset($_GET['page']) ? ($_GET['page'] - 1) : 0;?>
                                @foreach($all_member_list as $key => $member)
                                    <tr>
                                        <td>{{ ($key+1+($perPage*$page)) }}</td>
                                        <td>{{ isset($member->member_number)?$member->member_number:'' }}</td>
                                        <td>{{ isset($member->member_name)?$member->member_name:'' }}</td>
                                        <td><img width="50px" height="50px" src="{{ isset($member->member_profile_image)?$member->member_profile_image:'' }}" alt="{{$member->member_name}}"></td>
                                        <td>{{ isset($member->member_mobile_number)?$member->member_mobile_number:'' }}</td>
                                        <td>{{ isset($member->member_registration_district)?$member->member_registration_district:'' }}</td>
                                        <td>{{ isset($member->member_registration_date)?$member->member_registration_date:'' }}</td>
                                        <td>{{ isset($member->member_monthly_fees_amount)?$member->member_monthly_fees_amount:'' }}</td>
                                        <td>
                                            @if ($member->membership_status == 'active')
                                                <span class="badge badge-pill btn-success">{{ Str::ucfirst($member->membership_status) }}</span>
                                            @else
                                                <span class="badge badge-pill btn-warning">{{ Str::ucfirst($member->membership_status) }}</span>
                                            @endif
                                        </td>
                                                    
                                        <td>
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-purple">
                                                    <i class="fa fa-wrench"></i>
                                                    Setting
                                                </button>
                                                <button data-toggle="dropdown" class="btn btn-purple dropdown-toggle">
                                                    <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu" role="menu">
                                                    <li>
                                                        <a target="_blank" href="{{url($prefix.'/member/profile/details/'.Crypt::encryptString($member->id))}}">
                                                            <i class="fa fa-pencil"></i> Edit
                                                        </a>
                                                    </li>
                                                    
                                                    <li>
                                                        <a target="_blank" href="{{url($prefix.'/member/profile-search?search_by=reg_number&search='.$member->member_number)}}">
                                                            <i class="fa fa-file-image-o"></i> View Details
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>

                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="10">No data available</td>
                                </tr>
                            @endif
                           
                        </tbody>
                    </table>
                    {!! isset($pagination)?$pagination:'' !!}
                </div>
            </div>
          
        </div>
    </div>
@endsection

@section('JScript')

@endsection
