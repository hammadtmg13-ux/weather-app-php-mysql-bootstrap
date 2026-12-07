// SkyCast - live city suggestions and small dashboard helpers.
// The city list is injected by search.php as window.SKYCAST_CITIES.
// A fallback list keeps suggestions working on the dashboard too.
(function () {
    'use strict';

    var fallbackCities = [
        { name: 'Peshawar', country: 'Pakistan', temp: 24, condition: 'Sunny', icon: '☀️' },
        { name: 'Lahore', country: 'Pakistan', temp: 27, condition: 'Hazy', icon: '🌤️' },
        { name: 'Karachi', country: 'Pakistan', temp: 29, condition: 'Humid', icon: '🌤️' },
        { name: 'Islamabad', country: 'Pakistan', temp: 22, condition: 'Partly Cloudy', icon: '⛅' },
        { name: 'Dubai', country: 'UAE', temp: 31, condition: 'Sunny', icon: '☀️' },
        { name: 'London', country: 'United Kingdom', temp: 11, condition: 'Rainy', icon: '🌧️' },
        { name: 'New York', country: 'USA', temp: 14, condition: 'Cloudy', icon: '☁️' },
        { name: 'Tokyo', country: 'Japan', temp: 18, condition: 'Clear', icon: '🌤️' },
        { name: 'Paris', country: 'France', temp: 13, condition: 'Cloudy', icon: '☁️' },
        { name: 'Sydney', country: 'Australia', temp: 23, condition: 'Sunny', icon: '☀️' }
    ];

    var cities = window.SKYCAST_CITIES || fallbackCities;

    function findCities(query) {
        var q = query.trim().toLowerCase();
        if (!q) {
            return [];
        }
        return cities.filter(function (city) {
            return city.name.toLowerCase().indexOf(q) !== -1 ||
                city.country.toLowerCase().indexOf(q) !== -1;
        });
    }

    function renderSuggestions(box, matches) {
        box.innerHTML = '';
        matches.slice(0, 6).forEach(function (city) {
            var button = document.createElement('button');
            button.type = 'button';
            button.className = 'suggestion';
            button.textContent = city.icon + ' ' + city.name + '  ';
            var small = document.createElement('small');
            small.textContent = city.country + ' · ' + city.temp + '°C · ' + city.condition;
            button.appendChild(small);
            button.addEventListener('click', function () {
                window.location.href = 'index.php?city=' + encodeURIComponent(city.name);
            });
            box.appendChild(button);
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        var input = document.getElementById('citySearch');
        var box = document.getElementById('suggestions');
        if (input && box) {
            input.addEventListener('input', function () {
                renderSuggestions(box, findCities(input.value));
            });
            input.addEventListener('focus', function () {
                renderSuggestions(box, findCities(input.value));
            });
            document.addEventListener('click', function (event) {
                if (!box.contains(event.target) && event.target !== input) {
                    box.innerHTML = '';
                }
            });
        }

        // Fahrenheit toggle for the hero temperature, if a toggle button exists.
        var heroTemp = document.querySelector('.hero-temp');
        var toggle = document.getElementById('unitToggle');
        if (heroTemp && toggle) {
            var celsius = parseInt(heroTemp.textContent, 10);
            var showingF = false;
            toggle.addEventListener('click', function () {
                showingF = !showingF;
                heroTemp.textContent = showingF
                    ? Math.round(celsius * 9 / 5 + 32) + '°F'
                    : celsius + '°C';
                toggle.textContent = showingF ? 'Show °C' : 'Show °F';
            });
        }
    });
})();
