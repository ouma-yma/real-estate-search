@extends('layouts.admin')

@section('title', 'Mon profil')

@section('content')
  <div class="admin-topbar">
    <h1>Mon profil</h1>
  </div>

  <div class="row g-3">
    {{-- Left column: account info + password --}}
    <div class="col-lg-7">

      {{-- Account info --}}
      <div class="form-section">
        <h2>Informations du compte</h2>
        <div class="row g-3">
          <div class="col-sm-6">
            <label class="form-label small text-muted">Nom</label>
            <div class="form-control bg-light" readonly>{{ $user->name }}</div>
          </div>
          <div class="col-sm-6">
            <label class="form-label small text-muted">Email</label>
            <div class="form-control bg-light" readonly>{{ $user->email }}</div>
          </div>
        </div>
      </div>

      {{-- Change password --}}
      <div class="form-section">
        <h2>Changer le mot de passe</h2>

        @if(session('status_password'))
          <div class="alert alert-success mb-3">{{ session('status_password') }}</div>
        @endif

        @if($errors->has('current_password') || $errors->has('password'))
          <div class="alert alert-danger mb-3">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.profile.password') }}">
          @csrf
          @method('PUT')

          <div class="mb-3">
            <label class="form-label" for="current_password">Mot de passe actuel *</label>
            <input type="password" name="current_password" id="current_password" class="form-control" required autocomplete="current-password">
          </div>

          <div class="mb-3">
            <label class="form-label" for="password">Nouveau mot de passe *</label>
            <input type="password" name="password" id="password" class="form-control" required autocomplete="new-password">
            <small class="text-muted d-block mt-1">Minimum 10 caractères, avec au moins une lettre et un chiffre.</small>
          </div>

          <div class="mb-3">
            <label class="form-label" for="password_confirmation">Confirmer le nouveau mot de passe *</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required autocomplete="new-password">
          </div>

          <button type="submit" class="btn-admin-primary">Mettre à jour le mot de passe</button>
        </form>
      </div>

    </div>

    {{-- Right column: 2FA --}}
    <div class="col-lg-5">
      <div class="form-section">
        <h2>Double authentification (2FA)</h2>

        @if(session('status_2fa'))
          <div class="alert alert-success mb-3" style="font-size:.9rem;">{{ session('status_2fa') }}</div>
        @endif

        <div class="d-flex align-items-center gap-3 mb-3">
          <div style="width:56px;height:56px;background:{{ $user->two_factor_enabled ? '#d6a04a' : '#e8e8e2' }};border-radius:12px;display:flex;align-items:center;justify-content:center;">
            <svg viewBox="0 0 24 24" fill="none" stroke="{{ $user->two_factor_enabled ? '#17423a' : '#8a8a7e' }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:26px;height:26px;">
              <rect x="3" y="11" width="18" height="11" rx="2"/>
              <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
          </div>
          <div>
            <strong style="display:block;font-size:1rem;color:#17423a;">
              {{ $user->two_factor_enabled ? 'Activée' : 'Désactivée' }}
            </strong>
            <span class="text-muted small">
              {{ $user->two_factor_enabled
                  ? 'Vous recevez un code par email à chaque connexion.'
                  : 'Recommandé pour la sécurité de votre compte.' }}
            </span>
          </div>
        </div>

        <p class="text-muted" style="font-size:.88rem;line-height:1.6;">
          Quand la double authentification est activée, une fois votre mot de passe validé, un code à 6 chiffres est envoyé à <strong>{{ $user->email }}</strong>. Vous devez saisir ce code pour terminer la connexion.
        </p>

        <form method="POST" action="{{ route('admin.profile.2fa') }}">
          @csrf
          @if($user->two_factor_enabled)
            <button type="submit" class="btn btn-outline-danger w-100"
                    onclick="return confirm('Désactiver la double authentification ? Votre compte sera moins sécurisé.')">
              Désactiver la 2FA
            </button>
          @else
            <button type="submit" class="btn btn-key w-100">
              Activer la 2FA
            </button>
          @endif
        </form>

        <hr class="my-4">

        <p class="text-muted small mb-0">
          <strong style="color:#17423a;">Conseil :</strong> changez votre mot de passe tous les 3 mois, et n'utilisez jamais le même que sur d'autres sites.
        </p>
      </div>
    </div>
  </div>
@endsection