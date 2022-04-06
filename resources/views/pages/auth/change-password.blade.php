@extends('layouts.master')
@section('Css')
    <style type="text/css">
        .registration_number {
            margin: 0;
            font-family: 'Raleway', sans-serif;
            font-weight: 200;
        }

        .registration_number {
            background-color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .digit-group input {
            width: 30px;
            height: 50px;
            background-color: #73879C;
            border: none;
            line-height: 50px;
            text-align: center;
            font-size: 24px;
            font-family: 'Raleway', sans-serif;
            font-weight: 200;
            color: white;
            margin: 0 2px;
            font-weight: 700;
        }

        .digit-group .splitter {
            padding: 0 5px;
            color: white;
            font-size: 24px;
        }

        .prompt {
            margin-bottom: 20px;
            font-size: 20px;
            color: black;
        }
        .fileupload {
	        margin-bottom: 0px; 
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

        <div class="row">
            <div class="x_panel">
                <div class="x_title">
                  <h2><i class="fa fa-book"></i> Registration</h2>
                  <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <form action="{{ url($prefix.'/change-password') }}" class="form-horizontal"
                                method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                {{-- Start of Basic Panel  --}}
                                <div class="col-md-6 col-md-offset-3">
    
                                    <div class="x_panel">
                                        <div class="x_title">
                                          <h2><i class="fa fa-book"></i> Password Change</h2>
                                          <div class="clearfix"></div>
                                        </div>
                                        <div class="x_content">
                                            <div class="form-group">
                                                <label class="" for="member-name">Current Password
                                                    <span class="required">*</span>
                                                </label>
                                                
                                                    <input type="password" id="old_password" name="old_password" value="{{old('old_password')}}"  class="form-control" required>
                                                   
                                            </div>
                                            <div class="form-group">
                                                
                                                <label class="" for="member_type">New Password
                                                    <span class="required">*</span>
                                                </label>
                                                <input type="password" id="password" name="password" value="{{old('password')}}"  class="form-control" required>
                                            </div>
                                            <div class="form-group">
                                                <label class=""
                                                    for="member_mobile_number">Confirm Password
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="">
                                                    <input type="password" id="confirm_password" name="confirm_password" value="{{old('confirm_password')}}"  class="form-control" required>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                                {{-- End of Basic Panel --}}
                                {{-- Start of MasjidInfo  --}}

                                {{-- End of MasjidInfo --}}
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <div class="ln_solid"></div>
                            <div class="form-group">
                                <div class=" col-md-offset-5">
                                    <button onClick="window.location.reload();" class="btn btn-primary" type="reset">Reset</button>
                                    <button type="submit" class="btn btn-success">Submit</button>
              
                                </div>
                            </div>
                        </div>
                        

                    </form>
                </div>
              </div>
        </div>
        
    </div>
@endsection
@section('JScript')
    <script>

        


    </script>

@endsection