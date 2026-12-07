<?php
// SkyCast - Beautiful Weather App
// Database configuration (PDO, MySQL)

define('DB_HOST', 'localhost');
define('DB_NAME', 'skycast_db');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    // Demo mode: the dashboard still works with sample data when MySQL is not available.
    $pdo = null;
}

// Built in sample weather data. No live API key is needed.
// The same data drives the dashboard, the search page and the forecast page,
// so a city always shows the same temperature everywhere.
function get_cities() {
    return [
        'Peshawar' => [
            'country' => 'Pakistan', 'temp' => 24, 'feels_like' => 25,
            'condition' => 'Sunny', 'icon' => '☀️', 'humidity' => 38,
            'wind' => 12, 'wind_dir' => 'NW', 'sunrise' => '5:48 AM', 'sunset' => '6:52 PM',
            'pressure' => 1012, 'visibility' => 10, 'uv' => 7, 'rain' => 0,
        ],
        'Lahore' => [
            'country' => 'Pakistan', 'temp' => 27, 'feels_like' => 29,
            'condition' => 'Hazy', 'icon' => '🌤️', 'humidity' => 52,
            'wind' => 9, 'wind_dir' => 'SE', 'sunrise' => '5:35 AM', 'sunset' => '6:47 PM',
            'pressure' => 1009, 'visibility' => 6, 'uv' => 6, 'rain' => 5,
        ],
        'Karachi' => [
            'country' => 'Pakistan', 'temp' => 29, 'feels_like' => 32,
            'condition' => 'Humid', 'icon' => '🌤️', 'humidity' => 68,
            'wind' => 18, 'wind_dir' => 'SW', 'sunrise' => '6:05 AM', 'sunset' => '7:02 PM',
            'pressure' => 1008, 'visibility' => 8, 'uv' => 8, 'rain' => 10,
        ],
        'Islamabad' => [
            'country' => 'Pakistan', 'temp' => 22, 'feels_like' => 23,
            'condition' => 'Partly Cloudy', 'icon' => '⛅', 'humidity' => 45,
            'wind' => 11, 'wind_dir' => 'N', 'sunrise' => '5:42 AM', 'sunset' => '6:50 PM',
            'pressure' => 1013, 'visibility' => 9, 'uv' => 6, 'rain' => 10,
        ],
        'Dubai' => [
            'country' => 'UAE', 'temp' => 31, 'feels_like' => 34,
            'condition' => 'Sunny', 'icon' => '☀️', 'humidity' => 41,
            'wind' => 14, 'wind_dir' => 'NW', 'sunrise' => '6:32 AM', 'sunset' => '5:58 PM',
            'pressure' => 1010, 'visibility' => 10, 'uv' => 9, 'rain' => 0,
        ],
        'London' => [
            'country' => 'United Kingdom', 'temp' => 11, 'feels_like' => 9,
            'condition' => 'Rainy', 'icon' => '🌧️', 'humidity' => 82,
            'wind' => 19, 'wind_dir' => 'W', 'sunrise' => '7:41 AM', 'sunset' => '4:12 PM',
            'pressure' => 1001, 'visibility' => 5, 'uv' => 1, 'rain' => 80,
        ],
        'New York' => [
            'country' => 'USA', 'temp' => 14, 'feels_like' => 13,
            'condition' => 'Cloudy', 'icon' => '☁️', 'humidity' => 61,
            'wind' => 16, 'wind_dir' => 'NE', 'sunrise' => '6:58 AM', 'sunset' => '4:45 PM',
            'pressure' => 1015, 'visibility' => 9, 'uv' => 3, 'rain' => 20,
        ],
        'Tokyo' => [
            'country' => 'Japan', 'temp' => 18, 'feels_like' => 18,
            'condition' => 'Clear', 'icon' => '🌤️', 'humidity' => 55,
            'wind' => 10, 'wind_dir' => 'E', 'sunrise' => '6:12 AM', 'sunset' => '4:38 PM',
            'pressure' => 1018, 'visibility' => 10, 'uv' => 4, 'rain' => 5,
        ],
        'Paris' => [
            'country' => 'France', 'temp' => 13, 'feels_like' => 12,
            'condition' => 'Cloudy', 'icon' => '☁️', 'humidity' => 70,
            'wind' => 13, 'wind_dir' => 'SW', 'sunrise' => '8:05 AM', 'sunset' => '5:21 PM',
            'pressure' => 1011, 'visibility' => 8, 'uv' => 2, 'rain' => 30,
        ],
        'Sydney' => [
            'country' => 'Australia', 'temp' => 23, 'feels_like' => 24,
            'condition' => 'Sunny', 'icon' => '☀️', 'humidity' => 49,
            'wind' => 15, 'wind_dir' => 'SE', 'sunrise' => '5:52 AM', 'sunset' => '7:48 PM',
            'pressure' => 1016, 'visibility' => 10, 'uv' => 8, 'rain' => 0,
        ],
    ];
}

function get_city($name) {
    $cities = get_cities();
    foreach ($cities as $key => $city) {
        if (strcasecmp($key, (string) $name) === 0) {
            $city['name'] = $key;
            return $city;
        }
    }
    $city = $cities['Peshawar'];
    $city['name'] = 'Peshawar';
    return $city;
}

// Deterministic 7 day forecast built from the city base temperature,
// so the dashboard strip and the forecast page always agree.
function get_forecast($name) {
    $city = get_city($name);
    $base = $city['temp'];
    $seed = 0;
    foreach (str_split(strtolower($city['name'])) as $ch) {
        $seed += ord($ch);
    }
    $conditions = ['Sunny', 'Partly Cloudy', 'Cloudy', 'Rainy', 'Clear', 'Hazy'];
    $icons = ['Sunny' => '☀️', 'Partly Cloudy' => '⛅', 'Cloudy' => '☁️', 'Rainy' => '🌧️', 'Clear' => '🌤️', 'Hazy' => '🌤️'];
    $days = ['Today', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
    $forecast = [];
    for ($i = 0; $i < 7; $i++) {
        $swing = (($seed + $i * 7) % 5) - 2;
        $high = $base + $swing + ($i === 0 ? 2 : 0);
        $low = $high - 6 - (($seed + $i) % 3);
        $cond = $i === 0 ? $city['condition'] : $conditions[($seed + $i * 2) % count($conditions)];
        $rain = $cond === 'Rainy' ? 70 + (($seed + $i) % 25) : (($seed + $i * 3) % 30);
        $forecast[] = [
            'day' => $days[$i],
            'date' => date('M j', strtotime('+' . $i . ' days')),
            'high' => $high,
            'low' => $low,
            'condition' => $cond,
            'icon' => $icons[$cond],
            'rain' => $rain,
            'wind' => max(5, $city['wind'] + (($seed + $i) % 7) - 3),
            'humidity' => max(25, min(90, $city['humidity'] + (($seed + $i * 2) % 15) - 7)),
        ];
    }
    return $forecast;
}

// Hourly forecast for today, from 6 AM to 11 PM.
function get_hourly($name) {
    $city = get_city($name);
    $hours = ['6 AM', '9 AM', '12 PM', '3 PM', '6 PM', '9 PM', '11 PM'];
    $offsets = [-4, -1, 3, 2, -1, -3, -4];
    $icons = ['6 AM' => '🌅', '9 AM' => '🌤️', '12 PM' => '☀️', '3 PM' => '☀️', '6 PM' => '🌇', '9 PM' => '🌙', '11 PM' => '🌙'];
    $hourly = [];
    foreach ($hours as $i => $hour) {
        $hourly[] = [
            'hour' => $hour,
            'temp' => $city['temp'] + $offsets[$i],
            'icon' => $icons[$hour],
            'rain' => max(0, $city['rain'] + ($i % 3) * 5 - 5),
        ];
    }
    return $hourly;
}

// Saved cities from MySQL when connected, otherwise the seeded sample list.
function sample_saved_cities() {
    $cities = get_cities();
    $saved = [];
    foreach (['Peshawar', 'Lahore', 'London', 'Tokyo', 'Dubai', 'New York'] as $name) {
        $saved[] = ['id' => array_search($name, array_keys($cities)) + 1, 'city' => $name, 'country' => $cities[$name]['country']];
    }
    return $saved;
}

function get_saved_cities($pdo) {
    if ($pdo) {
        try {
            $stmt = $pdo->query('SELECT * FROM saved_cities ORDER BY created_at DESC');
            $rows = $stmt->fetchAll();
            if ($rows) {
                return $rows;
            }
        } catch (PDOException $e) {
            // Fall through to sample data.
        }
    }
    return sample_saved_cities();
}

function is_saved($pdo, $name) {
    foreach (get_saved_cities($pdo) as $row) {
        if (strcasecmp($row['city'], (string) $name) === 0) {
            return true;
        }
    }
    return false;
}

// Dashboard stats shown on the home page.
function get_stats($pdo) {
    return [
        'cities_tracked' => count(get_cities()),
        'forecast_days' => 7,
        'saved_cities' => count(get_saved_cities($pdo)),
        'accuracy' => 98,
    ];
}

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
