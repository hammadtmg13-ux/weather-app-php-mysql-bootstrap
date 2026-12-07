<?php
// SkyCast - Detailed 7 day forecast for one city
require_once __DIR__ . '/config.php';

$selected = isset($_GET['city']) ? $_GET['city'] : 'Peshawar';
$city = get_city($selected);
$forecast = get_forecast($city['name']);
$saved = get_saved_cities($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SkyCast - 7 Day Forecast for <?php echo e($city['name']); ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="sky">
    <div class="sun"></div>
    <div class="cloud cloud-1">☁️</div>
    <div class="cloud cloud-2">☁️</div>
</div>

<header class="topbar">
    <div class="container d-flex align-items-center justify-content-between py-3">
        <a href="index.php" class="brand">🌤️ SkyCast</a>
        <nav class="d-flex gap-3 align-items-center">
            <a href="index.php" class="nav-link">Dashboard</a>
            <a href="search.php" class="nav-link">Search</a>
            <a href="forecast.php?city=<?php echo urlencode($city['name']); ?>" class="nav-link active">7 Day Forecast</a>
            <span class="user-chip"><span class="avatar">HK</span> Hammad Khan</span>
        </nav>
    </div>
</header>

<main class="container pb-5">
    <section class="hero-card">
        <p class="hero-location">📍 <?php echo e($city['name']); ?>, <?php echo e($city['country']); ?></p>
        <h1 class="mb-1">7 day forecast</h1>
        <p class="mb-0">Today in <?php echo e($city['name']); ?> it is <?php echo $city['temp']; ?>°C and <?php echo strtolower(e($city['condition'])); ?>, with a high of <?php echo $forecast[0]['high']; ?>°C and a low of <?php echo $forecast[0]['low']; ?>°C.</p>
    </section>

    <section class="mt-4">
        <?php foreach ($forecast as $day): ?>
        <div class="forecast-row">
            <div class="forecast-day"><strong><?php echo e($day['day']); ?></strong><span><?php echo e($day['date']); ?></span></div>
            <div class="forecast-icon"><?php echo $day['icon']; ?> <?php echo e($day['condition']); ?></div>
            <div class="forecast-rain">💧 <?php echo $day['rain']; ?>% rain</div>
            <div class="forecast-wind">💨 <?php echo $day['wind']; ?> km/h</div>
            <div class="forecast-humidity">💧 <?php echo $day['humidity']; ?>% humidity</div>
            <div class="forecast-temps"><span class="low"><?php echo $day['low']; ?>°</span> <span class="temp-bar"></span> <strong><?php echo $day['high']; ?>°</strong></div>
        </div>
        <?php endforeach; ?>
    </section>

    <section class="mt-4">
        <h2 class="section-title">Switch city</h2>
        <div class="d-flex flex-wrap gap-2">
            <?php foreach (get_cities() as $name => $data): ?>
            <a class="chip <?php echo $name === $city['name'] ? 'chip-active' : ''; ?>" href="forecast.php?city=<?php echo urlencode($name); ?>"><?php echo $data['icon']; ?> <?php echo e($name); ?> <?php echo $data['temp']; ?>°C</a>
            <?php endforeach; ?>
        </div>
        <p class="mt-3"><a href="index.php?city=<?php echo urlencode($city['name']); ?>" class="btn btn-primary fw-bold">Back to dashboard</a></p>
    </section>
</main>

<footer class="text-center py-4 text-muted small">SkyCast by Hammad Khan · Sample weather data, no API key needed</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
