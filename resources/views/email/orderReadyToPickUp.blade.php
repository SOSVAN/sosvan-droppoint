@component('mail::message')
# Siunta paruošta paėmimui vežėjo

Sveiki.
Jūsų užsakymas priimtas į surinkimo punktą. Užsakymo numeris: <strong>{{$order_code}}</strong>.
Šiuo metu siuntą laukia vežėjo.

Projektas ŽMOGUS ŽNOGUI VISADA PAGELBĖS su vežėjų bendruomenė Sosvan dėkoja Jums už tai kad dalinatės pervežimais su mumis.

Pagalbos Numeris: +37069432000<br>
El. Paštas: hello@sosvan.com

Dėkojame,
{{ config('app.name') }} komanda
@endcomponent