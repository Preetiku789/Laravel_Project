<!DOCTYPE html>
<html lang="en">
<head>
    @include('Admin.Layouts.Head')
</head>
<body class="hold-transition sidebar-mini">
<!-- <div id="preloader">
         <div id="status"></div>
      </div> -->
      <!-- Site wrapper -->
      <div class="wrapper">
@include('Admin.Layouts.Header')
@include('Admin.Layouts.Sidebar')

@yield('content') 
@include('Admin.Layouts.Footer') 
</div>
</body>
</html>