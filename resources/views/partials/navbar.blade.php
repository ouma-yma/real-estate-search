<header class="site-nav">
  <nav class="navbar navbar-expand-lg" aria-label="Navigation principale">
    <div class="container">
      <!-- Logo / Brand -->
      <a class="brand" href="{{ route('home') }}" aria-label="La Perle Immobilière, accueil">
        <img class="brand-mark" src="{{ asset('img/logo.png') }}" alt="" style="width:99px;height:89px;object-fit:contain;object-position:center;">
        <span>
          <span class="brand-name">La Perle</span>
          <span class="brand-sub">Immobilière</span>
        </span>
      </a>
      
      <!-- Mobile Toggle -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#primary-nav" aria-controls="primary-nav" aria-expanded="false" aria-label="Ouvrir le menu">
        <span class="toggler-bar"></span><span class="toggler-bar"></span><span class="toggler-bar"></span>
      </button>
      
      <!-- Nav Links -->
      <div class="collapse navbar-collapse" id="primary-nav">
        <ul class="navbar-nav nav-menu ms-auto align-items-lg-center">
          
          <li class="nav-item">
            <a class="nav-link" href="{{ route('properties.index') }}"
               @if(request()->routeIs('properties.*')) aria-current="page" @endif>Nos Biens</a>
          </li>
          
          {{-- Uncomment these when your pages are ready --}}
          {{-- 
          <li class="nav-item">
            <a class="nav-link" href="{{ route('sell') }}"
               @if(request()->routeIs('sell')) aria-current="page" @endif>Vendre</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('about') }}"
               @if(request()->routeIs('about')) aria-current="page" @endif>L'Agence</a>
          </li> 
          --}}
          
          <li class="nav-item">
            <a class="nav-link" href="{{ route('contact') }}"
               @if(request()->routeIs('contact')) aria-current="page" @endif>Contact</a>
          </li>
          
          <!-- CTA Button -->
          <li class="nav-item">
            <a class="btn btn-key nav-cta" href="{{ route('sell') }}#valuation">Estimation gratuite</a>
          </li>
          
        </ul>
      </div>
    </div>
  </nav>
</header>
