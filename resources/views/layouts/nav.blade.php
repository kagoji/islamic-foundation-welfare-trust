<div class="top_nav">
    <div class="nav_menu">
      <nav>
        <div class="nav toggle">
          <a id="menu_toggle"><i class="fa fa-bars"></i></a>
        </div>

        <ul class="nav navbar-nav navbar-right">
          <li class="">
            <a href="javascript:;" class="user-profile dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
              <img src="{{ asset('assets/images/card/user.svg') }}" alt="">{{ isset(Auth::user()->user_name) ? Auth::user()->user_name : '' }}
              <span class=" fa fa-angle-down"></span>
            </a>
            <ul class="dropdown-menu dropdown-usermenu pull-right">
              <li>
                @if(\Auth::check() && \Auth::user()->user_type == "administrator")
                    <a class="dropdown-item" href="{{url('/administrator/logout',isset(\Auth::user()->email) ? \Auth::user()->email : '')}}">
                        <i class="clip-exit"></i>
                        &nbsp;Log Out
                    </a>
                @elseif(\Auth::check() && \Auth::user()->user_type == "divisional-administrator")
                    <a class="dropdown-item" href="{{url('/divisional-administrator/logout',isset(\Auth::user()->email) ? \Auth::user()->email : '')}}">
                        <i class="clip-exit"></i>
                        &nbsp;Log Out
                    </a>
                @elseif(\Auth::check() && \Auth::user()->user_type == "district-administrator")
                    <a class="dropdown-item" href="{{url('/district-administrator/logout',isset(\Auth::user()->email) ? \Auth::user()->email : '')}}">
                        <i class="clip-exit"></i>
                        &nbsp;Log Out
                    </a>
                @endif
              </li>
                <li>
                        <a class="dropdown-item" href="{{url('/administrator/logout',isset(\Auth::user()->email) ? \Auth::user()->email : '')}}">
                            <i class="clip-exit"></i>
                            &nbsp;Change Password
                        </a>

                </li>
            </ul>
          </li>

          
        </ul>
      </nav>
    </div>
  </div>