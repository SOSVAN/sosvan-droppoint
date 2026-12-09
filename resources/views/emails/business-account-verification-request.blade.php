<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nauja verslo paskyra reikalauja patvirtinimo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #e11d2e;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            background-color: #f9f9f9;
            padding: 30px;
            border-radius: 0 0 8px 8px;
        }
        .info-section {
            background-color: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
            border-left: 4px solid #e11d2e;
        }
        .label {
            font-weight: bold;
            color: #555;
        }
        .value {
            margin-bottom: 10px;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Nauja verslo paskyra reikalauja patvirtinimo</h1>
    </div>
    
    <div class="content">
        <p>Sveiki,</p>
        
        <p>Nauja verslo paskyra buvo sukurta sistemoje ir reikalauja jūsų patvirtinimo.</p>
        
        <div class="info-section">
            <h3>Verslo informacija:</h3>
            <div class="value">
                <span class="label">Verslo pavadinimas:</span> {{ $businessSender->business_name }}
            </div>
            <div class="value">
                <span class="label">Verslo kodas:</span> {{ $businessSender->business_code }}
            </div>
            <div class="value">
                <span class="label">PVM numeris:</span> {{ $businessSender->vat_number }}
            </div>
            <div class="value">
                <span class="label">Verslo adresas:</span> {{ $businessSender->business_address }}, {{ $businessSender->business_city }} {{ $businessSender->business_zip_code }}
            </div>
            <div class="value">
                <span class="label">Verslo tipas:</span> {{ $businessSender->business_type }}
            </div>
        </div>
        
        <div class="info-section">
            <h3>Kontaktinė informacija:</h3>
            <div class="value">
                <span class="label">Vardas, pavardė:</span> {{ $user->name }} {{ $user->surname }}
            </div>
            <div class="value">
                <span class="label">El. paštas:</span> {{ $user->email }}
            </div>
            <div class="value">
                <span class="label">Telefonas:</span> {{ $user->phone }}
            </div>
        </div>
        
        <p><strong>Prašome prisijungti prie administravimo sistemos ir patvirtinti šią verslo paskyrą.</strong></p>
        
        <p>Patvirtinus paskyrą, verslo siuntėjas galės naudotis visomis sistemos funkcijomis.</p>
    </div>
    
    <div class="footer">
        <p>Šis el. laiškas buvo išsiųstas automatiškai iš SOSVAN sistemos.</p>
        <p>Jei turite klausimų, susisiekite su mumis: sosvanltd@gmail.com</p>
    </div>
</body>
</html>
