<div class="col-md-3 left_col">
    <div class="left_col scroll-view">
        <div class="navbar nav_title" style="border: 0;">
            <a href="index.html" class="site_title">
                <img src="{{ asset('assets/images/card/Header.svg') }}" width="200px">
            </a>
        </div>

        <div class="clearfix"></div>

        <!-- menu profile quick info -->
        <div class="profile clearfix">
            <div class="profile_pic">
                <img src="{{ asset('assets/images/card/user.svg') }}" alt="..." class="img-circle profile_img">
            </div>
            <div class="profile_info">
                <span>Welcome,</span>
                <h2>{{ isset(Auth::user()->user_name) ? Auth::user()->user_name : '' }}</h2>
            </div>
        </div>
        <!-- /menu profile quick info -->

        <br />

        <!-- sidebar menu -->
        <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
            <div class="menu_section">
                <h3>General</h3>
                <ul class="nav side-menu" style="margin-bottom: 10px;">
                    <li>
                        <a href="{{ url(Request()->route()->getPrefix() . '/dashboard') }}"><i class="fa fa-home"></i>Dashboard</a>
                    </li>
                    <li>
                        <a href="{{ url(Request()->route()->getPrefix() . '/member/profile-search') }}"><i class="fa fa-windows"></i>Profile search<span class="label label-default pull-right">View</span></a>
                    </li>
                    @if( Auth::user()->user_type == 'administrator')
                    <li>
                        <a href="{{ url(Request()->route()->getPrefix() . '/member/list') }}"><i class="fa fa-cube"></i>Member List<span class="label label-info pull-right">List</span></a>
                    </li>
                    @else
                    <li>
                        <a href="{{ url(Request()->route()->getPrefix() . '/member/list/dst') }}"><i class="fa fa-cube"></i>Member List<span class="label label-info pull-right">List</span></a>
                    </li>
                    @endif

                    {{--<li>
                        <a href="{{ url(Request()->route()->getPrefix() . '/member/khatib/list') }}"><i class="fa fa-cube"></i>Khatib<span class="label label-info pull-right">List</span></a>
                    </li>
                    <li>
                        <a href="{{ url(Request()->route()->getPrefix() . '/member/imam/list') }}"><i class="fa fa-cubes"></i>Imam<span class="label label-info pull-right">List</span></a>
                    </li>
                    <li>
                        <a href="{{ url(Request()->route()->getPrefix() . '/member/muazzin/list') }}"><i class="fa fa-microphone"></i>Muazzin<span class="label label-info pull-right">List</span></a>
                    </li>
                    <li>
                        
                    </li>--}}
                </ul>
                <h3>Member</h3>
                <ul class="nav side-menu">
                    <li class="{{ isset($page_title) && $page_title == 'Member Registration' ? 'active' : '' }}">
                        <a href="{{ url(Request()->route()->getPrefix() . '/member/registration') }}">
                            <i class="fa fa-laptop"></i>Member<span class="label label-success pull-right">Registration</span>
                        </a>
                    </li>
                    <li class="{{ isset($page_title) && $page_title == 'Member Fees' ? 'active' : '' }}">
                        <a href="{{ url(Request()->route()->getPrefix() . '/member/fees') }}"><i class="fa fa-tags"></i> Fees <span class="label label-warning pull-right">Collect</span></a>
                    </li>
                    </li>
                    <li class="{{ isset($page_title) && $page_title == 'Member Loan Allocation' ? 'active' : '' }}">
                        <a href="{{ url(Request()->route()->getPrefix() . '/member/loan-allocation') }}"><i class="fa fa-credit-card"></i> Loan Allocation<span class="label label-info pull-right">Given</span></a>
                    </li>
                    <li class="{{ isset($page_title) && $page_title == 'Member Loan Recovery' ? 'active' : '' }}">
                        <a href="{{ url(Request()->route()->getPrefix() . '/member/loan-recovery') }}"><i class="fa fa-btc"></i> Loan Recovery<span class="label label-info pull-right">EMI</span></a>
                    </li>
                    <li class="{{ isset($page_title) && $page_title == 'Member Donation' ? 'active' : '' }}">
                        <a href="{{ url(Request()->route()->getPrefix() . '/member/donation') }}"><i class="fa fa-money"></i> Donation <span class="label label-danger pull-right">Given</span></a>
                    </li>
                </ul>
                @if( Auth::user()->user_type == 'administrator')
                <h3>User Management</h3>
                <ul class="nav side-menu">
                    <li class="{{ isset($page_title) && $page_title == 'User Management' ? 'active' : '' }}">
                        <a href="{{ url(Request()->route()->getPrefix() . '/user/management?tab=create_user') }}">
                            <i class="fa fa-laptop"></i>Create User<span class="label label-success pull-right">Create User</span>
                        </a>
                    </li>
                    <li class="{{ isset($page_title) && $page_title == 'User Management' ? 'active' : '' }}">
                        <a href="{{ url(Request()->route()->getPrefix() . '/user/management?tab=blocked_user') }}"><i class="fa fa-tags"></i> Block User <span class="label label-warning pull-right">Collect</span></a>
                    </li>
                    </li>
                    <li class="{{ isset($page_title) && $page_title == 'User Management' ? 'active' : '' }}">
                        <a href="{{ url(Request()->route()->getPrefix() . '/user/management?tab=active_user') }}"><i class="fa fa-credit-card"></i> Active User<span class="label label-info pull-right">Given</span></a>
                    </li>
                </ul>
                    @endif
            </div>
        </div>

        <!-- /sidebar menu -->
    </div>
</div>
