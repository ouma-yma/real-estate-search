<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Connexion Admin — La Perle Immobilière</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500..800&family=Figtree:ital,wght@0,400..800;1,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/vendor/bootstrap.min.css') }}">
  <style>
    body {
      background-color: #17423a;
      background-image: linear-gradient(135deg, #17423a 0%, #1e5950 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      font-family: 'Figtree', sans-serif;
      margin: 0;
    }
    .login-card {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 24px 60px rgba(0, 0, 0, 0.3);
      width: 100%;
      max-width: 420px;
      padding: 3rem 2.5rem;
    }
    .brand-logo {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: .75rem;
      margin-bottom: 2rem;
      text-decoration: none;
      color: #17423a;
    }
    .brand-logo strong {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-size: 1.4rem;
      font-weight: 800;
    }
    .btn-key {
      background: #17423a;
      color: #fff;
      font-weight: 600;
      padding: 0.8rem;
      border-radius: 8px;
      border: 0;
      width: 100%;
      transition: all .2s;
    }
    .btn-key:hover {
      background: #d6a04a;
      color: #17423a;
    }
    .form-control {
      padding: 0.75rem 1rem;
      border-radius: 8px;
      border: 1px solid #dcdcd2;
    }
    .form-control:focus {
      border-color: #d6a04a;
      box-shadow: 0 0 0 3px rgba(214, 160, 74, 0.2);
    }
  </style>
</head>
<body>

  <div class="login-card">
    <a href="{{ route('home') }}" class="brand-logo">
      <svg width="40" height="40" viewBox="0 0 40 40" aria-hidden="true"><rect width="40" height="40" rx="10" fill="#d6a04a"/><g class="kh" fill="#17423a"><circle cx="20" cy="16" r="5.5"/><path d="M17.2 19.5h5.6l1.7 10.5h-9z"/></g></svg>
      <div>
        <strong>La Perle</strong><br>
        <small style="font-size:.7rem;text-transform:uppercase;letter-spacing:.1em;color:#6b6b60;">Espace Administration</small>
      </div>
    </a>

    @if ($errors->any())
      <div class="alert alert-danger mb-4" style="font-size:.85rem;border-radius:8px;">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
      @csrf
      <div class="mb-3">
        <label class="form-label" for="email" style="font-size:.85rem;font-weight:600;">Email</label>
        <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus>
      </div>
      
      <div class="mb-4">
        <label class="form-label" for="password" style="font-size:.85rem;font-weight:600;">Mot de passe</label>
        <input type="password" name="password" id="password" class="form-control" required>
      </div>

      <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="remember" id="remember">
          <label class="form-check-label" for="remember" style="font-size:.85rem;">Se souvenir de moi</label>
        </div>
      </div>

      <button type="submit" class="btn-key mb-3">Se connecter</button>
      
      <div class="text-center mt-3">
        <a href="{{ route('home') }}" style="font-size:.82rem;color:#8a8a7e;text-decoration:none;">← Retour au site</a>
      </div>
    </form>
  </div>

</body>
</html>