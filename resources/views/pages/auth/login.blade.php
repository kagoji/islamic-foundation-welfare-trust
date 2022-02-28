@extends('layouts.auth')

@section('content')
    <div class="main-login ">
        <div class="loginMain">
            <div class="loginMainInner">
                <!-- <h1 class="text-center loginTitle">Log in to your account</h1> -->
                <div class="loginBody">
                    <div class="loginContent">
                        <div class="box-login btn-squared" style="display: block;">
                            <img src="{{ asset('assets/images/Main.png') }}"
                                class="img-responsive">
                        </div>
                        <div class="box-login btn-squared loginData" style="display: block;">
                            <p>
                                Please enter your email.
                            </p>
                            <form class="form-login" action="{{ url('login') }}" method="post" novalidate="novalidate">
                                @csrf
                                <fieldset>
                                    <div class="form-group input-parent">
                                        <span class="input-icon">
                                            <input type="email" class="form-control" name="email" placeholder="Email"
                                                autocomplete="off">
                                            <span for="email" class="help-block valid"></span>
                                            <i class="fa fa-user"></i> </span>
                                    </div>
                                    <div class="form-group input-parent">
                                        <p>Please enter password.</p>
                                        <span class="input-icon">
                                            <input type="password" class="form-control password" name="password"
                                                placeholder="Password">
                                            <span for="password" class="help-block valid"></span>
                                            <i class="fa fa-lock"></i>
                                            <a class="forgot" href="#">I forgot my password</a>
                                        </span>

                                    </div>
                                    <div class="form-actions">
                                        <button type="submit" class="btn btn-success pull-right btn-squared">
                                            Login <i class="fa fa-arrow-circle-right"></i>
                                        </button>
                                    </div>
                                </fieldset>
                            </form>
                        </div>
                    </div>
                    <div class="loginShape"></div>
                </div>

                <div class="copyright">
                    <span style="color: #fff">© Copyright 2022 by Islamic Foundation.Powered by</span> <a href="#"
                        target="_blank">Live Technologies Ltd.</a>
                </div>
                <!-- end: COPYRIGHT -->
            </div>
        </div>
    </div>
@endsection
