<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Vėluojantis pristatymas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .warning {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        h2 {
            color: #dc3545;
        }
        ul {
            list-style-type: none;
            padding-left: 0;
        }
        li {
            margin: 5px 0;
        }
        strong {
            color: #000;
        }
    </style>
</head>
<body>
    <h2>⚠️ VĖLUOJANTIS PRISTATYMAS</h2>
    
    <div class="warning">
        <p><strong>⏰ Praėjo {{ $hoursLate }} val. nuo pristatymo pradžios, bet siunta dar nepristatyta!</strong></p>
    </div>
    
    <h3>Užsakymo informacija:</h3>
    <ul>
        <li><strong>Siuntos kodas:</strong> {{ $order->shipment_code }}</li>
        <li><strong>Užsakymo ID:</strong> {{ $order->id }}</li>
        <li><strong>Pristatymo pradžia:</strong> {{ $order->delivery_started_at->format('Y-m-d H:i') }}</li>
    </ul>
    
    <h3>Vairuotojo informacija:</h3>
    @if($order->driver)
    <ul>
        <li><strong>Vardas:</strong> {{ $order->driver->user->name }} {{ $order->driver->user->surname }}</li>
        <li><strong>El. paštas:</strong> {{ $order->driver->user->email }}</li>
        <li><strong>Telefonas:</strong> {{ $order->driver->user->phone }}</li>
        <li><strong>Vairuotojo kodas:</strong> {{ $order->driver->driver_code }}</li>
    </ul>
    @else
    <p><em>Vairuotojas nerastas</em></p>
    @endif
    
    <h3>Maršruto informacija:</h3>
    <ul>
        <li><strong>Paėmimas:</strong> 
            @if($order->pickupDropPoint)
                {{ $order->pickupDropPoint->address ?? 'Nenurodyta' }}{{ $order->pickupCity ? ', ' . $order->pickupCity->name : '' }}
            @elseif($order->pickup_address)
                {{ $order->pickup_address }}@if($order->pickup_address_city), {{ $order->pickup_address_city }}@endif
            @else
                Nenurodyta
            @endif
        </li>
        
        <li><strong>Pristatymas:</strong> 
            @if($order->dropOffDropPoint)
                {{ $order->dropOffDropPoint->address ?? 'Nenurodyta' }}{{ $order->deliveryCity ? ', ' . $order->deliveryCity->name : '' }}
            @elseif($order->drop_off_address)
                {{ $order->formatted_drop_off_address }}
            @else
                Nenurodyta
            @endif
        </li>
    </ul>
    
    <h3>Kontaktai:</h3>
    <ul>
        <li><strong>Siuntėjas:</strong> {{ $order->sender_phone }}</li>
        <li><strong>Gavėjas:</strong> {{ $order->recipient_phone }}</li>
    </ul>
    
    <hr>
    <p style="color: #666; font-size: 12px;">
        Šis pranešimas išsiųstas automatiškai. Prašome nedelsiant susisiekti su vairuotoju ir išsiaiškinti vėlavimo priežastis.
    </p>
</body>
</html>

