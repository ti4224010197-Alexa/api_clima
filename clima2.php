<?php
$ciudad = "Ciudad del Carmen, Campeche";

$apiUrl = "http://www.7timer.info/bin/api.pl?lon=91.413&lat=18.453&product=civil&output=json";
$response = file_get_contents($apiUrl);
$data = json_decode($response, true);
$clima = $data['dataseries'][0];

$estado = strtolower($clima['weather']);
$icono="🌥";

if(strpos($estado,"clear")!==false) $icono="🌞";
if(strpos($estado,"rain")!==false) $icono="🌧";
if(strpos($estado,"snow")!==false) $icono="❄";
if(strpos($estado,"cloud")!==false) $icono="☁";
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Dashboard Clima</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:#1c1c1c;
    color:white;
}

.dashboard{
    max-width:900px;
    margin:30px auto;
    padding:10px;
}

.weather-card{
    background:linear-gradient(135deg,#ff6a00,#ffb347);
    border-radius:30px;
    padding:35px;
    text-align:center;
    box-shadow:0 12px 30px rgba(255,140,0,.5);
}

.weather-card h2{
    letter-spacing:2px;
}

.icon{
    font-size:65px;
}

.temp{
    font-size:70px;
    font-weight:bold;
}

.status{
    font-size:22px;
}

.details{
    display:flex;
    flex-wrap:wrap;
    justify-content:space-around;
    margin-top:25px;
    gap:12px;
}

.detail-box{
    background:rgba(0,0,0,.25);
    padding:15px;
    border-radius:18px;
    width:150px;
}

button{
    margin-top:20px;
    padding:10px 30px;
    border:none;
    border-radius:25px;
    background:#1c1c1c;
    color:#ffb347;
    cursor:pointer;
    font-weight:bold;
}

.map-box{
    background:#111;
    margin-top:25px;
    border-radius:25px;
    overflow:hidden;
    box-shadow:0 10px 20px rgba(0,0,0,.6);
}

.map-box h3{
    text-align:center;
    padding:12px;
    color:#ffb347;
}

iframe{
    width:100%;
    height:280px;
    border:none;
}

footer{
    text-align:center;
    margin-top:15px;
    color:#888;
}

</style>
</head>

<body>

<div class="dashboard">

<div class="weather-card">

<h2><?php echo strtoupper($ciudad); ?></h2>

<div class="icon"><?php echo $icono; ?></div>

<div class="temp"><?php echo $clima['temp2m']; ?>°C</div>

<div class="status"><?php echo $clima['weather']; ?></div>

<div class="details">

<div class="detail-box">
💧 Humedad<br><?php echo $clima['rh2m']; ?>%
</div>

<div class="detail-box">
🌬 Viento<br><?php echo $clima['wind10m']['speed']; ?> km/h
</div>

<div class="detail-box">
☁ Nubes<br><?php echo $clima['cloudcover']; ?>
</div>

<div class="detail-box">
🌧 Lluvia<br><?php echo $clima['prec_type']; ?>
</div>

</div>

<button onclick="location.reload()">Actualizar</button>

</div>

<div class="map-box">

<h3>Mapa Meteorológico Alternativo</h3>

<iframe 
src="https://embed.windy.com/embed2.html?lat=18.45&lon=-91.41&zoom=7&overlay=clouds&level=surface">
</iframe>

</div>

<footer>
Mashup SOA - Clima Web
</footer>

</div>

</body>
</html>
