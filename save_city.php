<?php
// SkyCast - Save a favourite city to MySQL
require_once __DIR__ . '/config.php';

$city = isset($_POST['city']) ? trim($_POST['city']) : '';
$country = isset($_POST['country']) ? trim($_POST['country']) : '';
$redirect = 'index.php';

if ($city !== '') {
    $data = get_city($city);
    $city = $data['name'];
    $country = $country !== '' ? $country : $data['country'];
    if ($pdo) {
        try {
            $stmt = $pdo->prepare('INSERT INTO saved_cities (city, country) VALUES (?, ?) ON DUPLICATE KEY UPDATE country = VALUES(country)');
            $stmt->execute([$city, $country]);
        } catch (PDOException $e) {
            // Demo mode: the city is still shown from sample data.
        }
    }
    $redirect = 'index.php?city=' . urlencode($city);
}

header('Location: ' . $redirect);
exit;
