<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; color: #333; margin: 0; padding: 0; background: #f5f5f5; }
        .container { max-width: 560px; margin: 30px auto; background: #fff; border-radius: 12px; overflow: hidden; }
        .header { background: #075985; color: #fff; padding: 28px 32px; }
        .header h1 { margin: 0; font-size: 20px; font-weight: 700; }
        .header p { margin: 4px 0 0; font-size: 13px; opacity: 0.8; }
        .body { padding: 28px 32px; }
        .tracking { background: #f0f9ff; border: 1px solid #bae6fd; border-radius: 8px;
                    padding: 16px 20px; margin-bottom: 24px; text-align: center; }
        .tracking .label { font-size: 11px; color: #0369a1; text-transform: uppercase;
                           letter-spacing: 0.05em; margin-bottom: 6px; }
        .tracking .number { font-family: monospace; font-size: 22px; font-weight: 700;
                            color: #075985; letter-spacing: 0.1em; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px; }
        .info-item .label { font-size: 11px; color: #888; text-transform: uppercase; margin-bottom: 3px; }
        .info-item .value { font-size: 14px; color: #222; font-weight: 500; }
        .badge { display: inline-block; background: #dcfce7; color: #166534;
                 font-size: 12px; font-weight: 600; padding: 4px 12px; border-radius: 20px; }
        .footer { background: #f9fafb; padding: 16px 32px; font-size: 11px; color: #aaa; text-align: center; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Dem Dikk — Colis enregistré</h1>
        <p>Votre colis a bien été pris en charge</p>
    </div>
    <div class="body">
        <p style="font-size:14px; margin-bottom:20px;">
            Bonjour <strong>{{ $parcel->recipient_name }}</strong>,<br>
            Un colis vous est destiné. Voici les informations de suivi :
        </p>

        <div class="tracking">
            <div class="label">Numéro de suivi</div>
            <div class="number">{{ $parcel->tracking_number }}</div>
        </div>

        <div class="info-grid">
            <div class="info-item">
                <div class="label">Départ</div>
                <div class="value">{{ $parcel->originAgency->city->name }}</div>
                <div style="font-size:12px;color:#888;">{{ $parcel->originAgency->name }}</div>
            </div>
            <div class="info-item">
                <div class="label">Destination</div>
                <div class="value">{{ $parcel->destinationAgency->city->name }}</div>
                <div style="font-size:12px;color:#888;">{{ $parcel->destinationAgency->name }}</div>
            </div>
            <div class="info-item">
                <div class="label">Type</div>
                <div class="value" style="text-transform:capitalize;">{{ $parcel->type }}</div>
            </div>
            <div class="info-item">
                <div class="label">Statut</div>
                <div><span class="badge">Enregistré</span></div>
            </div>
        </div>

        <p style="font-size:13px;color:#555;">
            Conservez ce numéro de suivi. Vous pouvez suivre votre colis en temps réel sur notre site.
        </p>
    </div>
    <div class="footer">
        Dem Dikk — Transport &amp; Messagerie · Sénégal<br>
        Cet email est envoyé automatiquement, merci de ne pas y répondre.
    </div>
</div>
</body>
</html>