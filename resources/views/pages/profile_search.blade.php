@extends('layouts.master')

@section('content')
    <div class="right_col" role="main">
        <div class="x_content">
            <form action="{{ url('/administrator/member/profile/search') }}" method="post" id="memberSearch">
                @csrf
                <div class="col-md-5">
                    <div class="form-group">
                        <label class="col-md-4 col-sm-4 col-xs-12" for="member_nid">Member NID
                            <span class="required">*</span>
                        </label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <input type="text" id="member_nid" name="member_nid" required="required"
                                class="form-control col-md-7 col-xs-12 parsley-success" placeholder="Mobile">
                            <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="form-group">
                        <label class="col-md-4 col-sm-4 col-xs-12" for="member_mobile">Member Mobile
                            <span class="required">*</span>
                        </label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <input type="text" id="member_mobile" name="member_mobile" required="required"
                                class="form-control col-md-7 col-xs-12 parsley-success" placeholder="NID">
                            <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-success" id="search_btn">Search</button>
                </div>
            </form>
        </div>


        <div class="x_panel">
            <div class="x_content">
                <div class="col-md-3 col-sm-3 col-xs-12 profile_left">
                    <div class="profile_img">
                        <div id="crop-avatar">
                            <!-- Current avatar -->
                            <img class="img-responsive avatar-view" src="{{ asset('images/picture.jpg') }}" alt="Avatar"
                                title="Change the avatar">
                        </div>
                    </div>
                    <h3>Samuel Doe</h3>
    
                    <ul class="list-unstyled user_data">
                        <li>
                            <i class="fa fa-map-marker user-profile-icon"></i> San Francisco, California, USA
                        </li>
                        <li>
                            <i class="fa fa-user user-profile-icon"></i>
                            <span>Khatib</span>
                        </li>
    
                        <li>
                            <i class="fa fa-mobile user-profile-icon"></i> 01922451022
                        </li>
    
                        <li class="m-top-xs">
                            <i class="fa fa-facebook-square user-profile-icon"></i>
                            <a href="http://www.kimlabs.com/profile/" target="_blank">Facebook</a>
                        </li>
                    </ul>
         
                </div>
                <div class="col-md-9 col-sm-9 col-xs-12">
                    <div class="" role="tabpanel" data-example-id="togglable-tabs">
                        <ul id="myTab1" class="nav nav-tabs bar_tabs left" role="tablist">
                            <li role="presentation" class="active"><a href="#profile_tab" id="profile-tabb" role="tab"
                                    data-toggle="tab" aria-controls="home" aria-expanded="true">Profile</a>
                            </li>
                            <li role="presentation" class=""><a href="#tab_content22" role="tab" id="profile-tabb"
                                    data-toggle="tab" aria-controls="profile" aria-expanded="false">Address</a>
                            </li>
                            <li role="presentation" class=""><a href="#tab_content33" role="tab" id="profile-tabb3"
                                    data-toggle="tab" aria-controls="profile" aria-expanded="false">Education</a>
                            </li>
                            <li role="presentation" class=""><a href="#fees" role="tab" id="fees-tab"
                                data-toggle="tab" aria-controls="profile" aria-expanded="false">Fees</a>
                            </li>
                            <li role="presentation" class=""><a href="#loan" role="tab" id="loan-tab"
                                    data-toggle="tab" aria-controls="profile" aria-expanded="false">Loan</a>
                            </li>
                            <li role="presentation" class=""><a href="#donation" role="tab" id="loan-donation"
                                data-toggle="tab" aria-controls="profile" aria-expanded="false">Donation</a>
                            </li>
                        </ul>
                        <div id="myTabContent2" class="tab-content">
                            <div role="tabpanel" class="tab-pane fade active in" id="profile_tab" aria-labelledby="profile-tab">
                                <form class="form-horizontal form-label-left">
                                    <div class="x_panel">
                                        <div class="x_title">
                                            <h2><i class="fa fa-book"></i> Basic Information</h2>
                                            <div class="clearfix"></div>
                                        </div>
                                        <div class="x_content">
                                            <div class="form-group">
                                                <label class="col-md-4 col-sm-4 col-xs-12" for="member-name">Member Name
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>Zahid Hasan</span>
                                                </div>
                                            </div>
                                            <div class="form-group mt-5">
                                                <label class="col-md-4 col-sm-4 col-xs-12" for="member_type">Member Type
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12 d-flex">
                                                    <strong class="required">:</strong>
                                                    <span>Khatib</span>
                                                </div>
                                            </div>
                                            <div class="form-group mt-5">
                                                <label class="col-md-4 col-sm-4 col-xs-12" for="member_id">Member ID</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>1234567890</span>
                                                </div>
                                            </div>
                                            <div class="form-group mt-5">
                                                <label class="col-md-4 col-sm-4 col-xs-12" for="member_nid">Member NID
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>1234567890</span>
                                                </div>
                                            </div>
                                            <div class="form-group mt-5">
                                                <label for="member_registration_date" class="col-md-4 col-sm-4 col-xs-12">Member
                                                    Registration Date:</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>12/12/2020</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="x_panel">
                                        <div class="x_title">
                                            <h2><i class="fa fa-book"></i> Masjid Information (During Registration)</h2>
                                            <div class="clearfix"></div>
                                        </div>
                                        <div class="x_content">
                                            <div class="form-group">
                                                <label class="col-md-4 col-sm-4 col-xs-12">Working Mosque Name(Current)
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>Bepari Bari Jame Masjid</span>
                                                </div>
                                            </div>
                                            <label class="col-md-4 col-sm-4 col-xs-12">Member Current Address</label>
                                            <div class="col-md-8">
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
                                                      <tr>
                                                        <th>Dhaka</th>
                                                        <th>Dhaka</th>
                                                        <th>Dhaka</th>
                                                        <th>Dhaka</th>
                                                        <th>Dhaka</th>
                                                        <th>Dhaka</th>
                                                      </tr>
                                                     
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div role="tabpanel" class="tab-pane fade" id="tab_content22" aria-labelledby="profile-tab">
                                <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left"
                                    novalidate="">
                                    <div class="x_panel">
                                        <div class="x_title">
                                            <h2><i class="fa fa-book"></i> Member Address (Current Working)</h2>
                                            <div class="clearfix"></div>
                                        </div>
                                        <div class="x_content">
                                            <div class="form-group mt-10">
                                                <label class="col-md-4 col-sm-4 col-xs-12">District</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>Dhaka</span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-4 col-sm-4 col-xs-12">Upazilla</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>Dhaka</span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-4 col-sm-4 col-xs-12">Thana</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>Dhaka</span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-4 col-sm-4 col-xs-12">Union/Ward</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>Dhaka</span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-4 col-sm-4 col-xs-12">Post Ofiice</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>Dhaka</span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-4 col-sm-4 col-xs-12">Village</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>Dhaka</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="x_panel">
                                        <div class="x_title">
                                            <h2><i class="fa fa-book"></i> Member Current Address</h2>
                                            <div class="clearfix"></div>
                                        </div>
                                        <div class="x_content">
                                            <div class="form-group mt-10">
                                                <label class="col-md-4 col-sm-4 col-xs-12">District</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>Dhaka</span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-4 col-sm-4 col-xs-12">Upazilla</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>Dhaka</span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-4 col-sm-4 col-xs-12">Thana</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>Dhaka</span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-4 col-sm-4 col-xs-12">Union/Ward</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>Dhaka</span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-4 col-sm-4 col-xs-12">Post Ofiice</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>Dhaka</span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-4 col-sm-4 col-xs-12">Village</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>Dhaka</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="x_panel">
                                        <div class="x_title">
                                            <h2><i class="fa fa-book"></i> Member Perment Address</h2>
                                            <div class="clearfix"></div>
                                        </div>
                                        <div class="x_content">
                                            <div class="form-group mt-10">
                                                <label class="col-md-4 col-sm-4 col-xs-12">District</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>Dhaka</span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-4 col-sm-4 col-xs-12">Upazilla</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>Dhaka</span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-4 col-sm-4 col-xs-12">Thana</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>Dhaka</span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-4 col-sm-4 col-xs-12">Union/Ward</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>Dhaka</span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-4 col-sm-4 col-xs-12">Post Ofiice</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>Dhaka</span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-4 col-sm-4 col-xs-12">Village</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>Dhaka</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div role="tabpanel" class="tab-pane fade" id="tab_content33" aria-labelledby="profile-tab">
                                <div class="x_panel">
                                    <div class="x_title">
                                        <h2><i class="fa fa-book"></i> Education Information</h2>
                                        <div class="clearfix"></div>
                                    </div>
                                    <div class="x_content">
                                        <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left"
                                            novalidate="">
                                            <div class="form-group">
                                                <label class="col-md-4 col-sm-4 col-xs-12" for="last-name">Education Type
                                                    
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12 d-flex">
                                                    <strong class="required">:</strong>
                                                    <span>Kaomi</span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-4 col-sm-4 col-xs-12" for="last-name">Trained Imam?
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12 d-flex">
                                                    <strong class="required">:</strong>
                                                    <span>Yes</span>
                                                </div>
                                            </div>
                                            <div class="form-group" id="trainingName">
                                                <label class="col-md-4 col-sm-4 col-xs-12"
                                                    for="traning_center_name">Training Center Name
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>Barisal</span>
                                                </div>
                                            </div>
                                            <div class="form-group" id="teamNumber">
                                                <label class="col-md-4 col-sm-4 col-xs-12"
                                                    for="training_team_member">Team Number
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>12</span>
                                                </div>
                                            </div>
                                            <div class="form-group" id="trainingRoll">
                                                <label class="col-md-4 col-sm-4 col-xs-12"
                                                    for="training_roll_number">Training Roll
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>10</span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-4 col-sm-4 col-xs-12">Education Qualification</label>
                                                <div class="col-md-8">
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
                                                          <tr>
                                                            <th>Dakhil</th>
                                                            <th>Dhaka</th>
                                                            <th>2012</th>
                                                            <th>4.12</th>
                                                          </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div role="tabpanel" class="tab-pane fade" id="fees" aria-labelledby="fees-tab">
                                <div class="x_panel">
                                    <div class="x_title">
                                        <h2><i class="fa fa-book"></i> Fees Information</h2>
                                        <div class="clearfix"></div>
                                    </div>
                                    <div class="x_content">
                                        <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left"
                                            novalidate="">
                                            <div class="form-group">
                                                <label for="member_monthly_fees_start_date"
                                                    class="col-md-4 col-sm-4 col-xs-12">Fees Payment Year</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>Khatib</span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="member_monthly_fees_start_date"
                                                    class="col-md-4 col-sm-4 col-xs-12">Fees Payment Month</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>Khatib</span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-4 col-sm-4 col-xs-12"
                                                    for="traning_center_name">Fees Leadger Number
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>Khatib</span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-4 col-sm-4 col-xs-12"
                                                    for="traning_center_name">Member fee amount
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>Khatib</span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="member_monthly_fees_start_date"
                                                    class="col-md-4 col-sm-4 col-xs-12">Fees Paid Date</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <strong class="required">:</strong>
                                                    <span>Khatib</span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-4 col-sm-4 col-xs-12" for="last-name">Payment Method</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12 d-flex">
                                                    <strong class="required">:</strong>
                                                    <span>Khatib</span>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div role="tabpanel" class="tab-pane fade" id="loan" aria-labelledby="loan-tab">
                                <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left"
                                    novalidate="">
                                    <div class="x_panel">
                                        <div class="x_title">
                                            <h2><i class="fa fa-book"></i> Loan Information</h2>
                                            <div class="clearfix"></div>
                                        </div>
                                        <div class="x_content">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="member_monthly_fees_start_date"
                                                            class="col-md-4 col-sm-4 col-xs-12">Loan Start Date</label>
                                                        <div class="col-md-8 col-sm-8 col-xs-12">
                                                            <strong class="required">:</strong>
                                                            <span>1/12/2020</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="member_monthly_fees_start_date"
                                                            class="col-md-4 col-sm-4 col-xs-12">Loan End Date</label>
                                                        <div class="col-md-8 col-sm-8 col-xs-12">
                                                            <strong class="required">:</strong>
                                                            <span>1/12/2020</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="col-md-4 col-sm-4 col-xs-12"
                                                            for="training_roll_number">Fiscale Year
                                                            <span class="required">*</span>
                                                        </label>
                                                        <div class="col-md-8 col-sm-8 col-xs-12 d-flex">
                                                            <input type="text" class="form-control" readonly>
                                                            <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                            <span class="dividor">/</span>
                                                            <input type="text" class="form-control" readonly>
                                                            <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="col-md-4 col-sm-4 col-xs-12"
                                                            for="training_roll_number">Total Loan Amount
                                                            <span class="required">*</span>
                                                        </label>
                                                        <div class="col-md-8 col-sm-8 col-xs-12">
                                                            <input type="text" class="form-control" readonly>
                                                            <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="col-md-4 col-sm-4 col-xs-12"
                                                            for="training_roll_number">Total EMI Count
                                                            <span class="required">*</span>
                                                        </label>
                                                        <div class="col-md-8 col-sm-8 col-xs-12">
                                                            <input type="text" class="form-control" readonly>
                                                            <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="col-md-4 col-sm-4 col-xs-12"
                                                            for="training_roll_number">Loan EMI Amount
                                                            <span class="required">*</span>
                                                        </label>
                                                        <div class="col-md-8 col-sm-8 col-xs-12">
                                                            <input type="text" class="form-control" readonly>
                                                            <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="col-md-4 col-sm-4 col-xs-12"
                                                            for="training_roll_number">Total EMI Amount
                                                            <span class="required">*</span>
                                                        </label>
                                                        <div class="col-md-8 col-sm-8 col-xs-12">
                                                            <input type="text" id="training_roll_number" name="training_roll_number"
                                                                required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                                                                data-parsley-id="5" disabled>
                                                            <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
    
                                    <h4>Loan Histroy</h4>
                                    <div class="ln_solid"></div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="member_monthly_fees_start_date"
                                                    class="col-md-4 col-sm-4 col-xs-12">Loan Payment Year</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <input type="text" class="form-control" value="" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="member_monthly_fees_start_date"
                                                    class="col-md-4 col-sm-4 col-xs-12">Loan Payment Month</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <input type="text" class="form-control" value="" readonly>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-4 col-sm-4 col-xs-12"
                                                    for="training_roll_number">Loan Payment Histroy Emi Amount
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <input type="text" class="form-control" readonly>
                                                    <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="member_monthly_fees_start_date"
                                                    class="col-md-4 col-sm-4 col-xs-12">Loan Payment Month</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12 d-flex">
                                                    <div class="radio">
                                                        <label class="">
                                                            <div class="iradio_flat-green hover" style="position: relative;"><div class="iradio_flat-green" style="position: relative;"><input type="radio" class="flat" name="member_type" style="position: absolute; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                            </div> Direct
                                                        </label>
                                                    </div>
                                                    <div class="radio">
                                                        <label class="">
                                                            <div class="iradio_flat-green hover" style="position: relative;"><div class="iradio_flat-green" style="position: relative;"><input type="radio" class="flat" name="member_type" style="position: absolute; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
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
                                                <label class="col-md-4 col-sm-4 col-xs-12"
                                                    for="training_roll_number">Payment Leadger Number
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <input type="text" class="form-control" readonly>
                                                    <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div role="tabpanel" class="tab-pane fade" id="donation" aria-labelledby="donation-tab">
                                <form id="demo-form2" data-parsley-validate="" class="form-horizontal form-label-left"
                                    novalidate="">
                                    <h4>Loan Information</h4>
                                    <div class="ln_solid"></div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-4 col-sm-4 col-xs-12"
                                                    for="training_roll_number">Payment Leadger Number
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <input type="text" class="form-control" readonly>
                                                    <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="member_monthly_fees_start_date"
                                                    class="col-md-4 col-sm-4 col-xs-12">Loan Start Date</label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <input type="text" class="form-control" value="" readonly>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-4 col-sm-4 col-xs-12"
                                                    for="training_roll_number">Fiscale Year
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12 d-flex">
                                                    <input type="text" class="form-control" readonly>
                                                    <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                    <span class="dividor">/</span>
                                                    <input type="text" class="form-control" readonly>
                                                    <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-4 col-sm-4 col-xs-12"
                                                    for="training_roll_number">Donation Amount
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="col-md-8 col-sm-8 col-xs-12">
                                                    <input type="text" class="form-control" readonly>
                                                    <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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