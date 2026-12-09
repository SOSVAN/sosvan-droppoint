# Vertimų valdymo sistema

## Apžvalga

Sukūrėme pilną vertimų valdymo sistemą su Filament admin paneliu, kuri leidžia valdyti `ltm_translations` lentelės duomenis.

## Sukurti failai

### Modeliai
- `app/Models/Translation.php` - Translation modelis

### Filament resursai
- `app/Filament/Resources/TranslationResource.php` - Pagrindinis vertimų resursas
- `app/Filament/Resources/TranslationResource/Pages/ListTranslations.php` - Vertimų sąrašas
- `app/Filament/Resources/TranslationResource/Pages/CreateTranslation.php` - Naujo vertimo kūrimas
- `app/Filament/Resources/TranslationResource/Pages/ViewTranslation.php` - Vertimo peržiūra
- `app/Filament/Resources/TranslationResource/Pages/EditTranslation.php` - Vertimo redagavimas

### Widgetai
- `app/Filament/Widgets/TranslationStatsWidget.php` - Vertimų statistikos widgetas

### Komandos
- `app/Console/Commands/UpdateTranslationsFromJson.php` - Vertimų importavimas iš JSON
- `app/Console/Commands/ExportTranslations.php` - Vertimų eksportavimas į JSON

## Funkcionalumas

### Pagrindinės funkcijos
1. **CRUD operacijos** - Sukurti, skaityti, atnaujinti, ištrinti vertimus
2. **Filtravimas** - Pagal kalbą, grupę, statusą
3. **Paieška** - Pagal raktą ar vertimą
4. **Masinės operacijos** - Eksportavimas, statuso atnaujinimas, dubliavimas

### Papildomos funkcijos
1. **Greitas pridėjimas** - Kelis vertimus iš karto
2. **Importavimas** - Iš JSON failo su skirtingais režimais
3. **Eksportavimas** - Pasirinktų vertimų eksportavimas
4. **Dubliavimas** - Vertimų kopijavimas į kitas kalbas
5. **Statistika** - Vertimų statistikos widgetas

## Naudojimas

### Admin panelis
1. Eikite į `/admin/translations`
2. Naudokite "Pridėti vertimą" arba "Greitas pridėjimas"
3. Filtruokite ir ieškokite vertimų
4. Redaguokite ar ištrinkite vertimus

### Komandos

#### Importavimas
```bash
# Importuoti iš JSON failo
php artisan translations:update-from-json storage/translations.json

# Importavimas su režimais
php artisan translations:update-from-json storage/translations.json --mode=update
php artisan translations:update-from-json storage/translations.json --mode=replace
php artisan translations:update-from-json storage/translations.json --skip-existing
```

#### Eksportavimas
```bash
# Eksportuoti visus vertimus
php artisan translations:export storage/export.json

# Eksportuoti su filtrais
php artisan translations:export storage/lt_translations.json --locale=lt
php artisan translations:export storage/frontend.json --group=frontend
php artisan translations:export storage/active.json --status=1
```

## JSON formatas

### Importavimo formatas
```json
[
    {
        "locale": "lt",
        "group": "frontend",
        "key": "login",
        "value": "Prisijungti",
        "status": 1
    },
    {
        "locale": "en",
        "group": "frontend",
        "key": "login",
        "value": "Login",
        "status": 1
    }
]
```

### Greito pridėjimo formatas
```
login=Prisijungti
register=Registruotis
logout=Atsijungti
```

## Kalbos ir grupės

### Kalbos
- `lt` - Lietuvių
- `en` - English
- `ru` - Русский

### Grupės
- `frontend` - Frontend
- `auth` - Autentifikacija
- `validation` - Validacija
- `passwords` - Slaptažodžiai
- `pagination` - Puslapiavimas

## Masinės operacijos

### Eksportavimas
1. Pasirinkite vertimus sąraše
2. Spauskite "Eksportuoti"
3. Atsisiųskite JSON failą

### Statuso atnaujinimas
1. Pasirinkite vertimus
2. Spauskite "Atnaujinti statusą"
3. Nustatykite naują statusą

### Dubliavimas
1. Pasirinkite vertimus
2. Spauskite "Dublikuoti į kitas kalbas"
3. Pasirinkite tikslines kalbas

## Statistikos widgetas

Widgetas rodo:
- Iš viso vertimų
- Aktyvius/neaktyvius vertimus
- Vertimus pagal kalbas
- Vertimus pagal grupes

## Pastabos

- Sistema automatiškai praleidžia dublikatus
- Importavimo metu galima pasirinkti režimą (append/update/replace)
- Eksportuojami failai automatiškai ištrinami po atsisiuntimo
- Visos operacijos rodo pranešimus apie sėkmę/klaidas 