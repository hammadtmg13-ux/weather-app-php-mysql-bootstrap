<?php
// SkyCast - Dashboard
require_once __DIR__ . '/config.php';

$selected = isset($_GET['city']) ? $_GET['city'] : 'Peshawar';
$city = get_city($selected);
$forecast = get_forecast($city['name']);
$hourly = get_hourly($city['name']);
$saved = get_saved_cities($pdo);
$stats = get_stats($pdo);
$cities = get_cities();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SkyCast - Weather in <?php echo e($city['name']); ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="sky">
    <div class="sun"></div>
    <div class="cloud cloud-1">☁️</div>
    <div class="cloud cloud-2">☁️</div>
    <div class="cloud cloud-3">☁️</div>
</div>

<header class="topbar">
    <div class="container d-flex align-items-center justify-content-between py-3">
        <a href="index.php" class="brand">🌤️ SkyCast</a>
        <nav class="d-flex gap-3 align-items-center">
            <a href="index.php" class="nav-link active">Dashboard</a>
            <a href="search.php" class="nav-link">Search</a>
            <a href="forecast.php?city=<?php echo urlencode($city['name']); ?>" class="nav-link">7 Day Forecast</a>
            <span class="user-chip"><span class="avatar">HK</span> Hammad Khan</span>
        </nav>
    </div>
</header>

<main class="container pb-5">
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3"><div class="stat-card"><div class="stat-num"><?php echo $stats['cities_tracked']; ?></div><div class="stat-label">Cities tracked</div></div></div>
        <div class="col-6 col-md-3"><div class="stat-card"><div class="stat-num"><?php echo $stats['forecast_days']; ?> day</div><div class="stat-label">Forecast</div></div></div>
        <div class="col-6 col-md-3"><div class="stat-card"><div class="stat-num"><?php echo $stats['saved_cities']; ?></div><div class="stat-label">Saved cities</div></div></div>
        <div class="col-6 col-md-3"><div class="stat-card"><div class="stat-num"><?php echo $stats['accuracy']; ?>%</div><div class="stat-label">Accuracy</div></div></div>
    </div>

    <section class="hero-card">
        <div class="row align-items-center">
            <div class="col-md-7">
                <p class="hero-location">📍 <?php echo e($city['name']); ?>, <?php echo e($city['country']); ?></p>
                <div class="hero-temp"><?php echo $city['temp']; ?>°C</div>
                <p class="hero-condition"><span class="hero-icon"><?php echo $city['icon']; ?></span> <?php echo e($city['condition']); ?></p>
                <p class="hero-feels">Feels like <?php echo $city['feels_like']; ?>°C</p>
                <div class="d-flex gap-2 mt-3 flex-wrap">
                    <?php if (!is_saved($pdo, $city['name'])): ?>
                    <form method="post" action="save_city.php" class="d-inline">
                        <input type="hidden" name="city" value="<?php echo e($city['name']); ?>">
                        <input type="hidden" name="country" value="<?php echo e($city['country']); ?>">
                        <button class="btn btn-light fw-bold" type="submit">＋ Save this city</button>
                    </form>
                    <?php else: ?>
                    <span class="btn btn-light fw-bold disabled">✓ Saved in My Cities</span>
                    <?php endif; ?>
                    <a class="btn btn-outline-light fw-bold" href="forecast.php?city=<?php echo urlencode($city['name']); ?>">See 7 day forecast</a>
                </div>
            </div>
            <div class="col-md-5">
                <div class="detail-grid">
                    <div class="detail"><span>💧 Humidity</span><strong><?php echo $city['humidity']; ?>%</strong></div>
                    <div class="detail"><span>💨 Wind</span><strong><?php echo $city['wind']; ?> km/h <?php echo e($city['wind_dir']); ?></strong></div>
                    <div class="detail"><span>🌅 Sunrise</span><strong><?php echo e($city['sunrise']); ?></strong></div>
                    <div class="detail"><span>🌇 Sunset</span><strong><?php echo e($city['sunset']); ?></strong></div>
                    <div class="detail"><span>🌧️ Rain chance</span><strong><?php echo $city['rain']; ?>%</strong></div>
                    <div class="detail"><span>🔆 UV index</span><strong><?php echo $city['uv']; ?> / 10</strong></div>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-4">
        <h2 class="section-title">Hourly forecast</h2>
        <div class="hourly-row">
            <?php foreach ($hourly as $hour): ?>
            <div class="hour-card">
                <div class="hour-time"><?php echo e($hour['hour']); ?></div>
                <div class="hour-icon"><?php echo $hour['icon']; ?></div>
                <div class="hour-temp"><?php echo $hour['temp']; ?>°</div>
                <div class="hour-rain">💧 <?php echo $hour['rain']; ?>%</div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="mt-4">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="section-title mb-0">7 day forecast</h2>
            <a href="forecast.php?city=<?php echo urlencode($city['name']); ?>" class="btn btn-sm btn-outline-primary fw-bold">Full details</a>
        </div>
        <div class="forecast-strip mt-3">
            <?php foreach ($forecast as $day): ?>
            <a class="day-card" href="forecast.php?city=<?php echo urlencode($city['name']); ?>">
                <div class="day-name"><?php echo e($day['day']); ?></div>
                <div class="day-date"><?php echo e($day['date']); ?></div>
                <div class="day-icon"><?php echo $day['icon']; ?></div>
                <div class="day-temp"><?php echo $day['high']; ?>° / <?php echo $day['low']; ?>°</div>
                <div class="day-rain">💧 <?php echo $day['rain']; ?>%</div>
            </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="mt-4">
        <h2 class="section-title">My Cities</h2>
        <div class="row g-3">
            <?php foreach ($saved as $row): $savedCity = get_city($row['city']); ?>
            <div class="col-6 col-md-4">
                <div class="city-card">
                    <div>
                        <div class="city-name"><?php echo e($row['city']); ?></div>
                        <div class="city-country"><?php echo e($row['country']); ?> · <?php echo e($savedCity['condition']); ?></div>
                    </div>
                    <div class="city-temp"><?php echo $savedCity['temp']; ?>°</div>
                    <div class="city-actions">
                        <a class="btn btn-sm btn-primary" href="index.php?city=<?php echo urlencode($row['city']); ?>">View</a>
                        <form method="post" action="delete_city.php" class="d-inline" onsubmit="return confirm('Remove <?php echo e($row['city']); ?> from My Cities?');">
                            <input type="hidden" name="id" value="<?php echo (int) $row['id']; ?>">
                            <button class="btn btn-sm btn-outline-danger" type="submit">Remove</button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <p class="mt-3"><a href="search.php" class="btn btn-primary fw-bold">＋ Add a city</a></p>
    </section>

    <section class="mt-4">
        <h2 class="section-title">All cities</h2>
        <div class="d-flex flex-wrap gap-2">
            <?php foreach ($cities as $name => $data): ?>
            <a class="chip <?php echo $name === $city['name'] ? 'chip-active' : ''; ?>" href="index.php?city=<?php echo urlencode($name); ?>"><?php echo $data['icon']; ?> <?php echo e($name); ?> <?php echo $data['temp']; ?>°C</a>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<footer class="text-center py-4 text-muted small">SkyCast by Hammad Khan · Sample weather data, no API key needed · Built with HTML, CSS, JavaScript, Bootstrap 5, PHP and MySQL</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
