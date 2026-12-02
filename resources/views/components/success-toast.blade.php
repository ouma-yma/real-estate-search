@if(session('status'))
  <div id="kh-success-toast"
       style="position:fixed;top:20px;left:50%;transform:translateX(-50%);z-index:99999;max-width:560px;width:calc(100% - 40px);animation:khToastSlide 0.4s ease-out;">
    <div style="background:#fff;border-radius:14px;box-shadow:0 24px 60px rgba(0,0,0,.25),0 0 0 1px rgba(0,0,0,.04);padding:1.25rem 1.5rem;display:flex;align-items:flex-start;gap:1rem;">

      {{-- Icon --}}
      <div style="flex-shrink:0;width:44px;height:44px;background:{{ session('wa_url') ? '#25D366' : '#17423a' }};border-radius:50%;display:flex;align-items:center;justify-content:center;">
        <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width:22px;height:22px;">
          <path d="M20 6 9 17l-5-5"/>
        </svg>
      </div>

      {{-- Content --}}
      <div style="flex:1;min-width:0;">
        <strong style="display:block;color:#17423a;font-size:1rem;margin-bottom:.25rem;">
          {{ session('status') }}
        </strong>

        @if(session('wa_url'))
          <p style="font-size:.88rem;color:#6b6b60;line-height:1.5;margin:.5rem 0 .85rem;">
            Pour accélérer le traitement, continuez la conversation sur WhatsApp — nous vous répondrons en quelques minutes.
          </p>
          <a href="{{ session('wa_url') }}"
             target="_blank"
             rel="noopener"
             style="display:inline-flex;align-items:center;gap:.5rem;background:#25D366;color:#fff;text-decoration:none;padding:.65rem 1.25rem;border-radius:8px;font-weight:600;font-size:.9rem;transition:all .15s;">
            <svg viewBox="0 0 24 24" fill="currentColor" style="width:18px;height:18px;">
              <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884"/>
            </svg>
            Continuer sur WhatsApp
          </a>
        @endif
      </div>

      {{-- Close --}}
      <button onclick="document.getElementById('kh-success-toast').remove()"
              aria-label="Fermer"
              style="background:none;border:0;cursor:pointer;color:#999;font-size:1.5rem;line-height:1;padding:0;flex-shrink:0;margin-top:-4px;">
        ×
      </button>
    </div>
  </div>

  <style>
    @keyframes khToastSlide {
      from { opacity: 0; transform: translateX(-50%) translateY(-20px); }
      to   { opacity: 1; transform: translateX(-50%) translateY(0); }
    }
  </style>

  <script>
    // Auto-dismiss after 20 seconds (only if user hasn't interacted)
    setTimeout(function () {
      const toast = document.getElementById('kh-success-toast');
      if (toast) {
        toast.style.transition = 'opacity 0.5s';
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 500);
      }
    }, 20000);
  </script>
@endif