<style>
  .navbar-expand .navbar-nav .nav-link {
    padding-right: 0px;
  }
</style>

<nav class="app-header navbar navbar-expand bg-body">
  <!--begin::Container-->
  <div class="container-fluid">
    <!--begin::Start Navbar Links-->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
          <i class="bi bi-list"></i>
        </a>
      </li>
    </ul>
    <!--end::Start Navbar Links-->
    <!--begin::End Navbar Links-->
    <ul class="navbar-nav ms-auto">
      <!--begin::User Menu Dropdown-->
      <li class="nav-item dropdown user-menu">
          <a href="#" class="nav-link dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown">
              <div class="avatar-initials d-flex align-items-center justify-content-center me-md-2" style="width: 35px;
                height: 35px;
                background-color: #ffffff; /* Putih */
                color: #007bff; /* Biru */
                font-weight: bold;
                font-size: 15px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 50%;
                border: 2px solid #0056b3; /* Biru tua */
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                  {{ strtoupper(substr(Auth::user()->fullname, 0, 1)) }}{{ strtoupper(substr(strstr(Auth::user()->fullname, ' '), 1, 1)) }}
              </div>
              <span class="d-none d-md-inline">Hi, {{ Auth::user()->fullname }}!</span>
          </a>
          <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
            <!--begin::User Image-->
            <li class="user-header text-bg-primary d-flex flex-column align-items-center justify-content-center text-center">
                <div class="avatar-initials d-flex align-items-center justify-content-center" style="width: 60px;
                      height: 60px;
                      background-color: #ffffff; /* Putih */
                      color: #007bff; /* Biru */
                      font-weight: bold;
                      font-size: 24px;
                      display: flex;
                      align-items: center;
                      justify-content: center;
                      border-radius: 50%;
                      border: 2px solid #0056b3; /* Biru tua */
                      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                    {{ strtoupper(substr(Auth::user()->fullname, 0, 1)) }}{{ strtoupper(substr(strstr(Auth::user()->fullname, ' '), 1, 1)) }}
                </div>
                <p class="text-center mt-2">
                    {{ Auth::user()->fullname }} - {{ ucwords(Auth::user()->role) }} <br>
                    <small>Member since {{ Auth::user()->created_at->format('M. Y') }}</small>
                </p>
            </li>
            <!--end::User Image-->
            <!--begin::Menu Footer-->
            <li class="user-footer float-end">
                <a href="{{ route('logout') }}" class="btn btn-default btn-flat">Logout</a>
            </li>
            <!--end::Menu Footer-->
        </ul>
      </li>
      <!--end::User Menu Dropdown-->
      <!--begin::Fullscreen Toggle-->
      <li class="nav-item">
        <a class="nav-link" href="#" data-lte-toggle="fullscreen">
          <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
          <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
        </a>
      </li>
      <!--end::Fullscreen Toggle-->
    </ul>
    <!--end::End Navbar Links-->
  </div>
  <!--end::Container-->
</nav>