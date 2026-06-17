  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a class="nav-link" href="#" title="System">
          <p>MyApp Information System</p>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ route('welcome') }}" title="Home">
          <i class="fas fa-home"></i>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ route('logout') }}" title="Logout">
          <i class="fas fa-sign-out-alt"></i>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
      <img src="{{ asset('images/logo.png') }}" alt="Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">MyApp</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{ asset('images/profile.jpg') }}" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">{{ Auth::user()->firstname . ' ' . Auth::user()->lastname }}</a>
          <a href="#" class="d-block">{{ ucfirst(Auth::user()->role) }}</a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link @if(Route::currentRouteName() == 'dashboard') active @endif">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Dashboard
              </p>
            </a>
          </li>
          @if(Auth::user()->isSuperadmin() || Auth::user()->isAdmin())
          <li class="nav-item @if(Route::currentRouteName() == 'user-management.index' || Route::currentRouteName() == 'activity-logs.index' || Route::currentRouteName() == 'table-management-one.index' || Route::currentRouteName() == 'table-management-two.index') menu-open @endif">
            <a href="#" class="nav-link @if(Route::currentRouteName() == 'user-management.index' || Route::currentRouteName() == 'activity-logs.index' || Route::currentRouteName() == 'table-management-one.index' || Route::currentRouteName() == 'table-management-two.index') active @endif">
              <i class="nav-icon fas fa-user-shield"></i>
              <p>
                Administrator
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('user-management.index') }}" class="nav-link @if(Route::currentRouteName() == 'user-management.index') active @endif">
                  <i class="fas fa-users-cog nav-icon"></i>
                  <p>User Management</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('activity-logs.index') }}" class="nav-link @if(Route::currentRouteName() == 'activity-logs.index') active @endif">
                  <i class="fas fa-list nav-icon"></i>
                  <p>Activity Logs</p>
                </a>
              </li>
              <li class="nav-item @if(Route::currentRouteName() == 'table-management-one.index' || Route::currentRouteName() == 'table-management-two.index') menu-open @endif">
                <a href="#" class="nav-link @if(Route::currentRouteName() == 'table-management-one.index' || Route::currentRouteName() == 'table-management-two.index') active @endif">
                  <i class="nav-icon fas fa-database"></i>
                  <p>
                    Table Management
                    <i class="right fas fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{ route('table-management-one.index') }}" class="nav-link @if(Route::currentRouteName() == 'table-management-one.index') active @endif">
                      <i class="far fa-circle nav-icon"></i>
                      <p>Table 1</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ route('table-management-two.index') }}" class="nav-link @if(Route::currentRouteName() == 'table-management-two.index') active @endif">
                      <i class="far fa-circle nav-icon"></i>
                      <p>Table 2</p>
                    </a>
                  </li>
                </ul>
              </li>
            </ul>
          </li>
          @endif
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>