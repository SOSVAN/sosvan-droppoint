@component('mail::message')
# Naujas užsakymas sukurtas ir apmokėtas siuntėjo (laukiama kol pristatys į drop point)

Sveiki.
Gautas naujas užsakymas NR: <strong>{{ $order_code }}</strong>

---

## Paėmimo informacija:
@if($pickupInfo['type'] === 'office')
**Tipas:** Biuras (Office)<br>
**Adresas:** {{ $pickupInfo['address'] }}, {{ $pickupInfo['city'] }}
@if($pickupInfo['zip_code']), {{ $pickupInfo['zip_code'] }}@endif
@if($order->pickup_deadline_note)
<br>**⏰ Iki kada paimti:** {{ $order->pickup_deadline_note }}
@endif
@else
**Tipas:** Drop Point<br>
**Adresas:** {{ $pickupInfo['address'] }}, {{ $pickupInfo['city'] }}
@if($pickupInfo['dropPoint'])
<br>**Tel.Nr:** {{ $pickupInfo['dropPoint']->user->phone ?? 'Nenurodyta' }}
@if(isset($pickupInfo['dropPoint']->work_hours) && is_array($pickupInfo['dropPoint']->work_hours))
<br>**Darbo laikas:**<br>
I-V: {{ $pickupInfo['dropPoint']->work_hours['mondayFriday'] ?? 'Nenurodyta' }}<br>
VI: {{ $pickupInfo['dropPoint']->work_hours['saturday'] ?? 'Nenurodyta' }}<br>
VII: {{ $pickupInfo['dropPoint']->work_hours['sunday'] ?? 'Nenurodyta' }}
@endif
@endif
@endif

---

## Pristatymo informacija:
@if($deliveryInfo['type'] === 'address')
**Tipas:** Adresas<br>
**Adresas:** {{ $deliveryInfo['address'] }}, {{ $deliveryInfo['city'] }}
@if($deliveryInfo['zip_code']), {{ $deliveryInfo['zip_code'] }}@endif
@if(!empty($deliveryInfo['apartment']))
<br>**Buto numeris:** {{ $deliveryInfo['apartment'] }}
@endif
@else
**Tipas:** {{ isset($deliveryInfo['is_udrop']) && $deliveryInfo['is_udrop'] ? 'Udrop Pastomatas' : 'Drop Point' }}<br>
**Adresas:** {{ $deliveryInfo['address'] }}, {{ $deliveryInfo['city'] }}
@if($deliveryInfo['dropPoint'])
<br>**Tel.Nr:** {{ $deliveryInfo['dropPoint']->user->phone ?? 'Nenurodyta' }}
@if(isset($deliveryInfo['dropPoint']->work_hours) && is_array($deliveryInfo['dropPoint']->work_hours))
<br>**Darbo laikas:**<br>
I-V: {{ $deliveryInfo['dropPoint']->work_hours['mondayFriday'] ?? 'Nenurodyta' }}<br>
VI: {{ $deliveryInfo['dropPoint']->work_hours['saturday'] ?? 'Nenurodyta' }}<br>
VII: {{ $deliveryInfo['dropPoint']->work_hours['sunday'] ?? 'Nenurodyta' }}
@endif
@endif
@endif

---

## Siuntos informacija:
**Siuntėjo Tel.Nr:** {{ $senderPhone }}<br>
**Siuntėjo kodas:** {{ $orderCodes->sender_code }}

**Gavėjo Tel.Nr:** {{ $recipientPhone }}<br>
**Gavėjo atsiėmimo kodas:** {{ $orderCodes->recipient_code }}

---

Šiuo metu siunta laukia vežėjo.

**Pagalbos Numeris:** +37069432000<br>
**El. Paštas:** hello@sosvan.com

Dėkojame,<br>
{{ config('app.name') }} komanda
@endcomponent
