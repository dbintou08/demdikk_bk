<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; color: #333; margin: 0; padding: 0; background: #f5f5f5; }
        .container { max-width: 560px; margin: 30px auto; background: #fff; border-radius: 12px; overflow: hidden; }
        .header { padding: 28px 32px; color: #fff; }
        .header.transit { background: #c2410c; }
        .header.arrive  { background: #15803d; }
        .header h1 { margin: 0; font-size: 20px; font-weight: 700; }
        .header p  { margin: 4px 0 0; font-size: 13px; opacity: 0.85; }
        .body { padding: 28px 32px; }
        .tracking { background: #f0f9ff; border: 1px solid #bae6fd; border-radius: 8px;
                    padding: 14px 20px; margin-bottom: 24px; text-align: center; }
        .tracking .number { font-family: monospace; font-size: 20px; font-weight: 700; color: #075985; }
        .status-block { border-radius: 8px; padding: 16px 20px; margin-bottom: 20px; }
        .status-block.transit { background: #fff7ed; border: 1px solid #fed7aa; }
        .status-block.arrive  { background: #f0fdf4; border: 1px solid #bbf7d0; }
        .status-block p { margin: 0; font-size: 14px; }
        .footer { background: #f9fafb; padding: 16px 32px; font-size: 11px; color: #aaa; text-align: center; }
    </style>
</head>
<body>
<div class="container">
    @php
        $isTransit = $newStatus === 'en_transit';
        $headerClass = $isTransit ? 'transit' : 'arrive';
        $title = $isTransit ? 'Votre colis est en route !' : 'Votre colis est arrivé !';
        $subtitle = $isTransit
            ? 'Il est en cours de transport vers votre agence'
            : 'Il est disponible à votre agence de destination';
    @endphp

    <div class="header {{ $headerClass }}">
        <h1>{{ $title }}</h1>
        <p>{{ $subtitle }}</p>
    </div>

    <div class="body">
        <p style="font-size:14px;margin-bottom:20px;">
            Bonjour <strong>{{ $parcel->recipient_name }}</strong>,
        </p>

        <div class="tracking">
            <div style="font-size:11px;color:#0369a1;text-transform:uppercase;margin-bottom:4px;">Numéro de suivi</div>
            <div class="number">{{ $parcel->tracking_number }}</div>
        </div>

        <div class="status-block {{ $headerClass }}">
            @if($isTransit)
                <p>Votre colis a quitté <strong>{{ $parcel->originAgency->city->name }}</strong>
                   et est en route vers <strong>{{ $parcel->destinationAgency->city->name }}</strong>.</p>
            @else
                <p>Votre colis est disponible à <strong>{{ $parcel->destinationAgency->name }}</strong>
                   — <strong>{{ $parcel->destinationAgency->city->name }}</strong>.<br>
                   Vous pouvez vous présenter avec une pièce d'identité pour le retirer.</p>
            @endif
        </div>
    </div>

    <div class="footer">
        Dem Dikk — Transport &amp; Messagerie · Sénégal<br>
        Cet email est envoyé automatiquement, merci de ne pas y répondre.
    </div>
</div>
</body>
</html>