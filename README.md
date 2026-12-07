# SkyCast - Beautiful Weather App

A beautiful weather app with a gradient sky theme, animated clouds and sun, a current weather hero card, a 7 day forecast, an hourly forecast row, live city search and a My Cities list saved in MySQL.

Built by Hammad Khan as project 25. Tech stack: HTML, CSS, JavaScript, Bootstrap 5, MySQL and PHP (PDO).

## Features

- Dashboard with a big current weather hero card: temperature, condition with icon, feels like, humidity, wind, sunrise and sunset
- 7 day forecast strip on the dashboard and a detailed forecast page with high and low, rain chance, wind and humidity per day
- Hourly forecast row from 6 AM to 11 PM
- Search by city name with live suggestions as you type
- Save favourite cities to MySQL and remove them from My Cities
- Each saved city shows its current temperature on the dashboard
- Realistic built in sample weather data for 10 cities, so no live API key is needed
- The same sample data drives the dashboard, search and forecast page, so a city always shows the same temperature everywhere

## Sample cities

Peshawar 24C sunny, Lahore 27C hazy, Karachi 29C humid, Islamabad 22C partly cloudy, Dubai 31C sunny, London 11C rainy, New York 14C cloudy, Tokyo 18C clear, Paris 13C cloudy, Sydney 23C sunny.

## Dashboard stats

10 cities tracked, 7 day forecast, 6 saved cities, 98% accuracy.

## Setup

1. Import the database:
   `mysql -u root -p < database.sql`
2. Check the database settings in `config.php` (host, database name, user and password).
3. Serve the folder with PHP, for example:
   `php -S localhost:8000`
4. Open `http://localhost:8000/index.php` in the browser.

If MySQL is not connected, the app still works in demo mode with the built in sample data and the 6 seeded saved cities.

## Files

- `index.php` - Dashboard: hero card, stats, hourly forecast, 7 day forecast strip and My Cities
- `forecast.php` - Detailed 7 day forecast for a chosen city
- `search.php` - Search cities by name with live suggestions
- `save_city.php` - Save a favourite city to MySQL
- `delete_city.php` - Remove a city from My Cities
- `config.php` - PDO database connection plus all sample weather data and helpers
- `database.sql` - Creates the `skycast_db` database and `saved_cities` table with 6 seeded cities
- `README.md` - This file
- `assets/css/style.css` - Gradient sky theme with animated clouds and sun
- `assets/js/script.js` - Live search suggestions and dashboard helpers

## Database

Table `saved_cities`: id, city, country, created_at. Seeded with Peshawar, Lahore, London, Tokyo, Dubai and New York.
