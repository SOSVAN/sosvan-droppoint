@component('mail::message')
# Vežėjas atšaukė užsakymo rezervaciją

Sveiki.

Vežėjas atšaukė rezervaciją.<br> 
Užsakymo NR: <strong>{{ $order_code ?? 'Nesuteiktas' }}</strong>

Vežėjo informacija:

Vardas, Pavardė: <strong>{{ $driverInfo->user->name}} {{ $driverInfo->user->surname}}</strong><br>
Vežėjo kodas: <strong>{{ $driverInfo->driver_code }}</strong><br>
Tel.Nr: <strong>{{ $driverInfo->user->phone }}</strong><br>
El.paštas: <strong>{{ $driverInfo->user->email }}</strong>

<strong>Paėmimo adresas:</strong> 
@if($pickupInfo)
    {{ $pickupInfo->address ?? 'Nenurodyta' }}{{ $pickupCity ? ', ' . $pickupCity->name : '' }}
@elseif($order && $order->pickup_address)
    {{ $order->pickup_address }}@if($order->pickup_address_city), {{ $order->pickup_address_city }}@endif
@else
    Nenurodyta
@endif<br>
<strong>Tel.Nr:</strong> {{ $pickupInfo ? ($pickupInfo->user->phone ?? 'Nenurodyta') : ($order->sender_phone ?? 'Nenurodyta') }}<br>

<strong>Pristatymo adresas:</strong> 
@if($deliveryInfo)
    {{ $deliveryInfo->address ?? 'Nenurodyta' }}{{ $deliveryCity ? ', ' . $deliveryCity->name : '' }}
@elseif($order && $order->drop_off_address)
    {{ $order->formatted_drop_off_address }}
@else
    Nenurodyta
@endif<br>
<strong>Tel.Nr:</strong> {{ $deliveryInfo ? ($deliveryInfo->user->phone ?? 'Nenurodyta') : ($order->recipient_phone ?? 'Nenurodyta') }}<br>

@if($pickupInfo && is_array($pickupInfo->work_hours) && !empty($pickupInfo->work_hours))
Darbo laikas:<br>
I-V: <strong>{{ $pickupInfo->work_hours['mondayFriday'] ?? 'Nenurodyta' }}</strong><br>
VI: <strong>{{ $pickupInfo->work_hours['saturday'] ?? 'Nenurodyta' }}</strong><br>
VII: <strong>{{ $pickupInfo->work_hours['sunday'] ?? 'Nenurodyta' }}</strong>
@endif

Siuntos informacija:<br>
Siuntėjo Tel.Nr: <strong>{{ $senderPhone }}</strong><br>
Siuntėjo kodas: <strong>{{ $orderCodes->sender_code ?? 'Nesuteiktas' }}</strong>

Gavėjo informacija:<br>
Gavėjo Tel.Nr: <strong>{{ $recipientPhone }}</strong><br>
Gavėjo atsiemimo kodas:  <strong>{{ $orderCodes->recipient_code ?? 'Nesuteiktas' }}</strong>


Pagalbos Numeris: +37069432000<br>
El. Paštas: hello@sosvan.com

Dėkojame,
{{ config('app.name') }} komanda
@endcomponent
