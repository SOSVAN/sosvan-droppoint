@component('mail::message')
# Užsakymas pristatyas ir įteiktas sėkmingai

Sveiki. 
Jūsų užsakymas Nr.: <strong>{{$order_code}}</strong> sėkmingai pristatytas ir įteiktas gavėjui.

Projektas ŽMOGUS ŽNOGUI VISADA PAGELBĖS su vežėjų bendruomenė Sosvan dėkoja Jums už tai kad dalinatės pervežimais su mumis.

Pagalbos Numeris: +37069432000<br>
El. Paštas: hello@sosvan.com

Dėkojame,
{{ config('app.name') }} komanda
@endcomponent