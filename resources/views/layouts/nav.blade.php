<div class="top_nav">
    <div class="nav_menu">
      <nav>
        <div class="nav toggle">
          <a id="menu_toggle"><i class="fa fa-bars"></i></a>
        </div>

        <ul class="nav navbar-nav navbar-right">
          <li class="">
            <a href="javascript:;" class="user-profile dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
              <img src="{{ asset('images/img.jpg') }}" alt="">{{ isset(Auth::user()->user_name) ? Auth::user()->user_name : '' }}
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
            </ul>
          </li>

          <li role="presentation" class="dropdown">
            <a href="javascript:;" class="dropdown-toggle info-number" data-toggle="dropdown" aria-expanded="false">
              <i class="fa fa-envelope-o"></i>
              <span class="badge bg-green">6</span>
            </a>
            <ul id="menu1" class="dropdown-menu list-unstyled msg_list" role="menu">
              <li>
                <a>
                  <span class="image"><img src="{{ asset('images/img.jpg') }}" alt="Profile Image" /></span>
                  <span>
                    <span>John Smith</span>
                    <span class="time">3 mins ago</span>
                  </span>
                  <span class="message">
                    Film festivals used to be do-or-die moments for movie makers. They were where...
                  </span>
                </a>
              </li>
              <li>
                <a>
                  <span class="image"><img src="{{ asset('images/img.jpg') }}" alt="Profile Image" /></span>
                  <span>
                    <span>John Smith</span>
                    <span class="time">3 mins ago</span>
                  </span>
                  <span class="message">
                    Film festivals used to be do-or-die moments for movie makers. They were where...
                  </span>
                </a>
              </li>
              <li>
                <a>
                  <span class="image"><img src="{{ asset('images/img.jpg') }}" alt="Profile Image" /></span>
                  <span>
                    <span>John Smith</span>
                    <span class="time">3 mins ago</span>
                  </span>
                  <span class="message">
                    Film festivals used to be do-or-die moments for movie makers. They were where...
                  </span>
                </a>
              </li>
              <li>
                <a>
                  <span class="image"><img src="{{ asset('images/img.jpg') }}" alt="Profile Image" /></span>
                  <span>
                    <span>John Smith</span>
                    <span class="time">3 mins ago</span>
                  </span>
                  <span class="message">
                    Film festivals used to be do-or-die moments for movie makers. They were where...
                  </span>
                </a>
              </li>
              <li>
                <div class="text-center">
                  <a>
                    <strong>See All Alerts</strong>
                    <i class="fa fa-angle-right"></i>
                  </a>
                </div>
              </li>
            </ul>
          </li>
        </ul>
      </nav>
    </div>
  </div>