@extends('layouts.master')

@section('content')
    <div class="right_col" role="main">
        <div class="x_content">
            <div class="x_panel">
                <div class="x_title">
                    <h2>
                        <i class="fa fa-list-alt"></i>
                        Muazzin List
                    </h2>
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
                            @if(isset($all_muazzin_list) && count($all_muazzin_list)>0)
                                <?php $page = isset($_GET['page']) ? ($_GET['page'] - 1) : 0;?>
                                @foreach($all_muazzin_list as $key => $member)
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
