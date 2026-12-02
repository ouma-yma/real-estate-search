<!DOCTYPE html>
<html lang="en">
<head>
  <script>document.documentElement.classList.add('js')</script>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Keyhold Realty')</title>
  <meta name="description" content="@yield('meta_description', 'Residential real estate for buyers and sellers in Port Alder.')">
  <meta name="theme-color" content="#17423a">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500..800&family=Figtree:ital,wght@0,400..800;1,400&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/vendor/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  @stack('head')
</head>
<body class="@yield('body_class')">
  <a class="skip-link" href="#main">Skip to main content</a>

  @include('partials.topbar')
  @include('partials.navbar')

  <main id="main">
    @yield('content')
  </main>

  @include('partials.footer')

  <div class="toast-note" role="status" aria-live="polite" id="toast"></div>

  <script src="{{ asset('js/vendor/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('js/main.js') }}"></script>
  @stack('scripts')
</body>
</html>