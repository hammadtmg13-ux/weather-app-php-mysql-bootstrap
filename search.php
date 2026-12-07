<?php
// SkyCast - Search cities with live suggestions
require_once __DIR__ . '/config.php';

$query = isset($_GET['q']) ? trim($_GET['q']) : '';
$cities = get_cities();
$results = [];
if ($query !== '') {
    foreach ($cities as $name => $data) {
        if (stripos($name, $query) !== false || stripos($data['country'], $query) !== false) {
            $data['name'] = $name;
            $results[] = $data;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SkyCast - Search Cities</title>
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
            <a href="search.php" class="nav-link active">Search</a>
            <a href="forecast.php" class="nav-link">7 Day Forecast</a>
            <span class="user-chip"><span class="avatar">HK</span> Hammad Khan</span>
        </nav>
    </div>
</header>

<main class="container pb-5">
    <section class="hero-card">
        <h1 class="mb-2">Search the sky</h1>
        <p class="mb-3">Type a city name and pick a suggestion to see its weather.</p>
        <form method="get" action="search.php" class="search-box" autocomplete="off">
            <input type="text" id="citySearch" name="q" class="form-control form-control-lg" placeholder="Try Peshawar, London or Tokyo..." value="<?php echo e($query); ?>">
            <button class="btn btn-light btn-lg fw-bold" type="submit">Search</button>
        </form>
        <div id="suggestions" class="suggestions"></div>
    </section>

    <?php if ($query !== ''): ?>
    <section class="mt-4">
        <h2 class="section-title">Results for "<?php echo e($query); ?>" (<?php echo count($results); ?> found)</h2>
        <?php if (empty($results)): ?>
        <div class="alert alert-info mt-3">No city matches "<?php echo e($query); ?>". Try Peshawar, Lahore, Karachi, Islamabad, Dubai, London, New York, Tokyo, Paris or Sydney.</div>
        <?php else: ?>
        <div class="row g-3 mt-1">
            <?php foreach ($results as $data): ?>
            <div class="col-md-6">
                <div class="city-card">
                    <div>
                        <div class="city-name"><?php echo $data['icon']; ?> <?php echo e($data['name']); ?></div>
                        <div class="city-country"><?php echo e($data['country']); ?> · <?php echo e($data['condition']); ?> · 💧 <?php echo $data['humidity']; ?>% · 💨 <?php echo $data['wind']; ?> km/h</div>
                    </div>
                    <div class="city-temp"><?php echo $data['temp']; ?>°</div>
                    <div class="city-actions">
                        <a class="btn btn-sm btn-primary" href="index.php?city=<?php echo urlencode($data['name']); ?>">View weather</a>
                        <a class="btn btn-sm btn-outline-primary" href="forecast.php?city=<?php echo urlencode($data['name']); ?>">7 day forecast</a>
                        <?php if (!is_saved($pdo, $data['name'])): ?>
                        <form method="post" action="save_city.php" class="d-inline">
                            <input type="hidden" name="city" value="<?php echo e($data['name']); ?>">
                            <input type="hidden" name="country" value="<?php echo e($data['country']); ?>">
                            <button class="btn btn-sm btn-success" type="submit">Save city</button>
                        </form>
                        <?php else: ?>
                        <span class="btn btn-sm btn-outline-success disabled">✓ Saved</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </section>
    <?php endif; ?>

    <section class="mt-4">
        <h2 class="section-title">Popular cities</h2>
        <div class="d-flex flex-wrap gap-2">
            <?php foreach ($cities as $name => $data): ?>
            <a class="chip" href="index.php?city=<?php echo urlencode($name); ?>"><?php echo $data['icon']; ?> <?php echo e($name); ?> <?php echo $data['temp']; ?>°C</a>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<footer class="text-center py-4 text-muted small">SkyCast by Hammad Khan · Sample weather data, no API key needed</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
window.SKYCAST_CITIES = <?php echo json_encode(array_map(function ($name, $data) {
    return ['name' => $name, 'country' => $data['country'], 'temp' => $data['temp'], 'condition' => $data['condition'], 'icon' => $data['icon']];
}, array_keys($cities), array_values($cities))); ?>;
</script>
<script src="assets/js/script.js"></script>
</body>
</html>
