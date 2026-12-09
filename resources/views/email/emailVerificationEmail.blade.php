@component('mail::message')
# El. pašto patvirtinimas

Prašome patvirtinti savo el. paštą, paspauskite nuorodą esančią žemiau.


@php
    $baseUrl = rtrim(config('app.url'), '/');
@endphp
@component('mail::button', ['url' => $baseUrl . '/api/account/verify/' . $token])
Patvirtinti
@endcomponent
   
Dėkojame,
{{ config('app.name') }} komanda
@endcomponent