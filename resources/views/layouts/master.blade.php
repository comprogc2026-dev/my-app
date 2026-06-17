<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AdminLTE 3 | Dashboard</title>
  <!-- favicon -->
  <link rel="icon" type="image/x-icon" href="{{ asset('images/logo.png') }}">
  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('images/logo.png') }}">

  @include('layouts.header')

  @yield('links')

  @yield('css')

</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="{{ asset('images/logo.png') }}" alt="Logo" height="60" width="60">
  </div>

    @include('layouts.nav')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        @yield('breadcrumb')
        <section class="content">
            @yield('content')
        </section>
    </div>


    @include('layouts.footer')

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

    @include('layouts.script')

    @yield('scripts')

</body>
</html>