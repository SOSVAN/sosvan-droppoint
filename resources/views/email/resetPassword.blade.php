@component('mail::message')
# Slaptažodžio atstatymas
    
Norint atstatyti slaptažodį, paspauskite mygtuką esantį žemiau.
    

@php
    $baseUrl = rtrim(config('app.url'), '/');
@endphp
@component('mail::button', ['url' => $baseUrl . '/reset-password?token=' . $token . '&email=' . $email])
Atstatyti slaptažodį
@endcomponent

Dėkojame,
{{ config('app.name') }} komanda
@endcomponent