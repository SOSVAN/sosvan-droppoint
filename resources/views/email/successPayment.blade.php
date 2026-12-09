@component('mail::message')
# Sėkmingai apmokėta

Sveiki. Jūsų užsakymas priimtas. Užsakymo numeris: <strong>{{ $shipmentCode }}</strong>.
Prašome atlikti nurodytus veiksmus:
1. Ant siuntos aiškiai užrašykite siuntos kodą: <strong>{{ $shipmentCode }}</strong>.
2. Nuneškite siuntą į išsirinkta mūsų siuntų surinkimo punktą.
3. Nurodykite gautą pristatymo kodą atsakingam siuntų surinkimo asmeniui: <strong>{{ $shipmentCode }}</strong>.
4. Informuokite gavėją, kad apie pristatytą siuntą bus informuotas SMS žinute, kurioje bus nurodytas atsiėmimo kodas.

<strong>Atidavimo adresas:</strong> 
@if($pickupInfo)
    {{ $pickupInfo->address ?? 'Nenurodyta' }}{{ $pickupCity ? ', ' . $pickupCity->name : '' }}
@elseif($order && $order->pickup_address)
    {{ $order->pickup_address }}
    @if($order->pickup_address_city), {{ $order->pickup_address_city }}@endif
    @if($order->pickup_zip_code), {{ $order->pickup_zip_code }}@endif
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

Projektas ŽMOGUS ŽNOGUI VISADA PAGELBĖS su vežėjų bendruomenė Sosvan dėkoja Jums už tai kad dalinatės pervežimais su mumis.

Pagalbos Numeris: +37069432000<br>
El. Paštas: hello@sosvan.com

Dėkojame,
{{ config('app.name') }} komanda
@endcomponent
