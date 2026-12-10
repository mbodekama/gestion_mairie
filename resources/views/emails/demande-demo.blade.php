<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle demande de démonstration</title>
</head>
<body style="margin:0;padding:0;background-color:#f5f7fa;font-family:Arial,Helvetica,sans-serif;color:#3c4043;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f5f7fa;padding:24px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;background-color:#ffffff;border-radius:8px;overflow:hidden;border:1px solid #e3e6ea;">
                    <tr>
                        <td style="background-color:#1457d6;padding:20px 28px;color:#ffffff;font-size:18px;font-weight:bold;">
                            {{ config('app.name') }} — Nouvelle demande de démo
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <p style="margin:0 0 18px;font-size:14px;line-height:1.6;">
                                Une demande de démonstration vient d'être déposée sur la page commerciale
                                (n° <strong>{{ $demande->numero }}</strong>, le {{ $demande->created_at->timezone(config('app.timezone'))->format('d/m/Y à H:i') }}).
                            </p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                   style="background-color:#f5f7fa;border:1px solid #e3e6ea;border-radius:6px;margin:0 0 20px;font-size:14px;line-height:1.7;">
                                <tr><td style="padding:14px 20px;">
                                    <strong>Nom :</strong> {{ $demande->nom }}<br>
                                    <strong>Collectivité :</strong> {{ $demande->collectivite }}<br>
                                    @if ($demande->fonction)
                                        <strong>Fonction :</strong> {{ $demande->fonction }}<br>
                                    @endif
                                    <strong>Téléphone :</strong> {{ $demande->telephone }}<br>
                                    <strong>E-mail :</strong> {{ $demande->email }}
                                </td></tr>
                            </table>

                            @if ($demande->message)
                                <p style="margin:0 0 6px;font-size:13px;font-weight:bold;">Message :</p>
                                <p style="margin:0 0 20px;font-size:14px;line-height:1.6;white-space:pre-line;">{{ $demande->message }}</p>
                            @endif

                            <p style="margin:0;font-size:12px;color:#8a94a6;line-height:1.6;">
                                Répondez directement à cet e-mail pour écrire au demandeur.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color:#f9fafb;padding:16px 28px;font-size:11px;color:#8a94a6;border-top:1px solid #e3e6ea;">
                            Message automatique — {{ config('app.name') }}.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
