@include('layouts.header')
<body>
<div class="sidebar-overlay"></div>
<div class="dash-wrapper">
    @include('layouts.sidebar')
  <!-- ===== MAIN AREA ===== -->
  <div class="main-area" id="mainArea">
        @include('layouts.navbar')
        @yield('content')
        @include('layouts.footer')
  </div><!-- /main-area -->

</div><!-- /dash-wrapper -->

{{--<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">
  @csrf
</form>--}}
@include('layouts.footerscripts')
