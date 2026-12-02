<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Code de vérification</title>
</head>
<body style="margin:0;padding:0;background:#f4f4f0;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f0;padding:40px 20px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:480px;background:#fff;border-radius:16px;overflow:hidden;">
          <tr>
            <td style="background:#17423a;padding:32px 32px 24px;text-align:center;">
              <div style="display:inline-block;width:48px;height:48px;background:#d6a04a;border-radius:12px;margin-bottom:16px;"></div>
              <h1 style="margin:0;color:#fff;font-size:20px;font-weight:700;">La Perle Immobilière</h1>
            </td>
          </tr>
          <tr>
            <td style="padding:32px;">
              <p style="margin:0 0 16px;font-size:16px;color:#333;">Bonjour {{ $name }},</p>
              <p style="margin:0 0 24px;font-size:15px;color:#555;line-height:1.6;">
                Voici votre code de vérification pour accéder à l'espace administration. Il est valable <strong>10 minutes</strong>.
              </p>
              <div style="background:#fdf8ef;border:2px solid #d6a04a;border-radius:12px;padding:24px;text-align:center;margin:24px 0;">
                <div style="font-size:36px;font-weight:800;letter-spacing:8px;color:#17423a;font-family:'Courier New',monospace;">{{ $code }}</div>
              </div>
              <p style="margin:24px 0 0;font-size:13px;color:#888;line-height:1.6;">
                Si vous n'êtes pas à l'origine de cette demande, ignorez cet email. Votre compte n'est pas compromis tant que ce code n'est pas utilisé.
              </p>
            </td>
          </tr>
          <tr>
            <td style="background:#f9f9f5;padding:16px 32px;text-align:center;font-size:12px;color:#999;">
              © {{ date('Y') }} La Perle Immobilière · Hammamet, Tunisie
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>