<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Vairuotojas nepaėmė siuntos</title>
</head>
<body>
    <h2>Vairuotojas nepaėmė rezervuotos siuntos</h2>
    
    <p><strong>Bandymas:</strong> {{ $attemptNumber }}</p>
    
    <h3>Užsakymo informacija:</h3>
    <ul>
        <li><strong>Siuntos kodas:</strong> {{ $order->shipment_code }}</li>
        <li><strong>Užsakymo ID:</strong> {{ $order->id }}</li>
    </ul>
    
    <h3>Vairuotojo informacija:</h3>
    <ul>
        <li><strong>Vardas:</strong> {{ $driver->user->name }} {{ $driver->user->surname }}</li>
        <li><strong>El. paštas:</strong> {{ $driver->user->email }}</li>
        <li><strong>Telefonas:</strong> {{ $driver->user->phone }}</li>
        <li><strong>Vairuotojo kodas:</strong> {{ $driver->driver_code }}</li>
    </ul>
    
    <p><strong>Veiksmas:</strong> Vairuotojas užblokuotas ir negali rezervuoti naujų užsakymų.</p>
    <p><strong>Užsakymas:</strong> Grąžintas į skelbimų sąrašą.</p>
</body>
</html>

