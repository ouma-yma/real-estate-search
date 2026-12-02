<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Vérification en 2 étapes — La Perle Immobilière</title>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500..800&family=Figtree:ital,wght@0,400..800;1,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/vendor/bootstrap.min.css') }}">
  <style>
    body { background:linear-gradient(135deg,#17423a 0%,#1e5950 100%); display:flex; align-items:center; justify-content:center; min-height:100vh; font-family:'Figtree',sans-serif; margin:0; padding:1rem; }
    .login-card { background:#fff; border-radius:16px; box-shadow:0 24px 60px rgba(0,0,0,.3); width:100%; max-width:420px; padding:2.5rem; }
    .brand-logo { display:flex; align-items:center; justify-content:center; gap:.75rem; margin-bottom:1.5rem; text-decoration:none; color:#17423a; }
    .brand-logo strong { font-family:'Bricolage Grotesque',sans-serif; font-size:1.3rem; font-weight:800; }
    .code-input { text-align:center; font-size:1.8rem; letter-spacing:.5em; font-family:'Courier New',monospace; font-weight:700; padding:.75rem; }
    .btn-key { background:#17423a; color:#fff; font-weight:600; padding:.85rem; border-radius:8px; border:0; width:100%; transition:all .2s; }
    .btn-key:hover { background:#d6a04a; color:#17423a; }
    .form-control:focus { border-color:#d6a04a; box-shadow:0 0 0 3px rgba(214,160,74,.2); }
  </style>
</head>
<body>

<div class="login-card">
  <a href="{{ route('home') }}" class="brand-logo">
    <svg width="40" height="40" viewBox="0 0 40 40" aria-hidden="true"><rect width="40" height="40" rx="10" fill="#d6a04a"/><g fill="#17423a"><circle cx="20" cy="16" r="5.5"/><path d="M17.2 19.5h5.6l1.7 10.5h-9z"/></g></svg>
    <div><strong>La Perle</strong><br><small style="font-size:.7rem;text-transform:uppercase;letter-spacing:.1em;color:#6b6b60;">Vérification</small></div>
  </a>

  <h2 style="font-size:1.2rem;text-align:center;margin-bottom:.5rem;">Entrez votre code</h2>
  <p style="text-align:center;color:#6b6b60;font-size:.9rem;margin-bottom:1.5rem;">
    Un code à 6 chiffres a été envoyé à votre adresse email. Il est valable 10 minutes.
  </p>

  @if(session('status'))
    <div class="alert alert-success" style="font-size:.85rem;">{{ session('status') }}</div>
  @endif

  @if($errors->any())
    <div class="alert alert-danger" style="font-size:.85rem;">{{ $errors->first() }}</div>
  @endif

  <form method="POST" action="{{ route('2fa.verify.post') }}">
    @csrf
    <div class="mb-3">
      <label class="form-label" style="font-size:.85rem;font-weight:600;">Code de vérification</label>
      <input type="text" name="code" class="form-control code-input" maxlength="6" inputmode="numeric" pattern="[0-9]{6}" autocomplete="one-time-code" autofocus required>
    </div>
    <button type="submit" class="btn-key">Vérifier</button>
  </form>

  <form method="POST" action="{{ route('2fa.resend') }}" class="mt-3 text-center">
    @csrf
    <button type="submit" style="background:none;border:0;color:#8a8a7e;font-size:.82rem;cursor:pointer;text-decoration:underline;">
      Renvoyer un nouveau code
    </button>
  </form>

  <div class="text-center mt-3">
    <a href="{{ route('login') }}" style="font-size:.82rem;color:#8a8a7e;text-decoration:none;">← Retour à la connexion</a>
  </div>
</div>

</body>
</html>