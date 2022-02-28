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

        <div class="x_panel">
            <div class="x_title">
              <h2><i class="fa fa-book"></i> Heading</h2>
              <div class="clearfix"></div>
            </div>
            <div class="x_content">
                @if (Auth::check() && Auth::user()->user_type == 'administrator')
                        <p>Administrator comming soon..........</p>
                    @elseif(Auth::check() && Auth::user()->user_type == 'divisional-administrator')
                        <p>Divisional administrator comming soon..........</p>
                    @else
                        <p>District administrator comming soon..........</p>
                    @endif
            </div>
        </div>

        <div class="x_panel">
            <div class="x_title">
              <h2><i class="fa fa-book"></i> Masjid Information (During Registration)</h2>
              <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <div class="form-group">
                    <label for="member_registration_date" class="">Member
                        Registration Date</label>
    
                    <fieldset>
                        <div class="control-group">
                            <div class="controls">
                                <div class="input-prepend input-group">
                                    <span class="add-on input-group-addon"><i class="glyphicon glyphicon-calendar fa fa-calendar"></i></span>
                                    <input type="text" class="form-control" id="single_cal1" name="member_registration_date">
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    
                </div>
                <div class="form-group">
                    <label class="control-label" for="current_work_mosque_name">Working Mosque Name(Current)
                        <span class="required">*</span>
                    </label>
                    <div class="">
                        <input type="text" id="current_work_mosque_name" name="current_work_mosque_name"
                            required="required" class="form-control col-md-7 col-xs-12 parsley-success"
                            data-parsley-id="5">
                        <ul class="parsley-errors-list" id="parsley-id-5"></ul>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label ">Member Current Address</label>
                    <div class="">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th>District</th>
                                    <td>
                                        <div class="form-group">
                                            <select class="form-control" name="member_registration_district">
                                                <option>District</option>
                                            </select>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Upazilla</th>
                                    <td>
                                        <select class="form-control" name="member_registration_upazilla">
                                            <option>Upazilla</option>
                                        </select>
                                    </td>
                                </tr>
                               
                                <tr>
                                    <th>Union/Ward</th>
                                    <td>
                                        <input type="text" id="current-mosque-name" name="current_work_mosque_name" required="required" class="form-control col-md-7 col-xs-12 parsley-success" placeholder="Union/Ward">
                                    </td>
                                </tr>
                                <tr>
                                    <th>Post Office</th>
                                    <td>
                                        <input type="text" id="current-mosque-name" name="current_work_mosque_name" required="required" class="form-control col-md-7 col-xs-12 parsley-success" placeholder="Post Office">
                                    </td>
                                </tr>
                                <tr>
                                    <th>Village</th>
                                    <td>
                                        <input type="text" id="current-mosque-name" name="member_registration_union" required="required" class="form-control col-md-7 col-xs-12 parsley-success" placeholder="Village">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
            </div>
        </div>


        
    </div>
@endsection