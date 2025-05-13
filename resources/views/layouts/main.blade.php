<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>@yield('title') | SMAN 1 Parmaksian</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>



  {{-- Styling --}}
  @include('includes.style')
  
  @stack('style')
</head>

@stack('script')
<body>
  <div id="app">
    <div class="main-wrapper">
      <div class="navbar-bg"></div>
        {{-- Navbar --}}
        @include('partials.nav')


        {{-- Sidebar --}}
        @include('partials.sidebar')

      <!-- Main Content -->
      <div class="main-content">
        @yield('content')
      </div>

      {{-- Footer --}}
      @include('partials.footer')
    </div>
  </div>

  {{-- Scripts --}}
  @include('includes.script')
  @stack('script')
  
</body>
</html>
