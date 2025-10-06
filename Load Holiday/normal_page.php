
<?php

// At the very top of your PHP file
header("Content-Security-Policy: style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com");

// normal_page.php
require_once __DIR__ . '/services/DeviceService.php';
require_once __DIR__ . '/services/ManualHolidayService.php';

$config = include __DIR__ . '/config.php';
$theme = $_COOKIE['preferred_theme'] ?? $config['defaults']['theme'];
$themeConfig = $config['themes'][$theme] ?? $config['themes']['classic'];

// Get device information
$deviceService = new DeviceService();
$location = $deviceService->getDeviceLocation();

// Get current date and time information (will be updated by JavaScript)
$currentDate = date('F j, Y');
$currentDay = date('l');
$currentTime = date('h:i A');
$currentTimezone = $location['timezone'];

// Set timezone based on location
date_default_timezone_set($location['timezone']);

// Get season based on current month
$month = date('n');
$season = match(true) {
    $month >= 3 && $month <= 5 => "Spring",
    $month >= 6 && $month <= 8 => "Summer",
    $month >= 9 && $month <= 11 => "Autumn",
    default => "Winter"
};

// Get upcoming holidays
$holidayService = new ManualHolidayService($config);
$upcomingHolidays = $holidayService->getUpcomingHolidays($location['country_code'], 3);

// Personalization
$userName = htmlspecialchars($_COOKIE['user_name'] ?? 'there');
$timeOfDay = match(true) {
    date('H') < 12 => 'morning',
    date('H') < 17 => 'afternoon',
    default => 'evening'
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="dynamic-styles.php">
</head>
<body>
    <div class="container">
        <div class="header-card">
            <div class="theme-selector">
                <form id="theme-form">
                    <select name="theme" onchange="document.getElementById('theme-form').submit()">
                        <option value="classic" <?= $theme === 'classic' ? 'selected' : '' ?>>Classic</option>
                        <option value="modern" <?= $theme === 'modern' ? 'selected' : '' ?>>Modern</option>
                        <option value="minimal" <?= $theme === 'minimal' ? 'selected' : '' ?>>Minimal</option>
                    </select>
                </form>
            </div>
            
            <div class="greeting">Good <?= $timeOfDay ?>, <?= $userName ?>!</div>
            <div class="date-display"><?= $currentDay ?>, <?= $currentDate ?></div>
            <div class="time-display" id="liveClock"><?= $currentTime ?></div>
            <div class="timezone" id="deviceTimezone"><?= $currentTimezone ?></div>
            <div class="location-source" id="locationSource" style="font-size: 0.8rem; color: var(--light-text); margin-top: 0.5rem;">
                Location: Detecting...
            </div>
        </div>
        
        <div class="card season-card">
            <div class="season-icon">
                <?= match($season) {
                    'Spring' => '🌸',
                    'Summer' => '☀️',
                    'Autumn' => '🍂',
                    'Winter' => '❄️'
                } ?>
            </div>
            <div class="season-text">
                <h3><?= $season ?> Season</h3>
                <p><?= match($season) {
                    'Spring' => "Nature awakens with blooming flowers and warmer days. Perfect time for new beginnings!",
                    'Summer' => "Long sunny days and warm nights. Enjoy outdoor activities and vacations!",
                    'Autumn' => "Leaves change colors and the air turns crisp. Cozy up with warm drinks!",
                    'Winter' => "Snowy landscapes and chilly weather. Time for warm blankets and hot cocoa!"
                } ?></p>
            </div>
        </div>
        
        <div class="card">
            <h2 class="card-title">Your Location</h2>
            <div class="location-grid">
                <div class="location-item">
                    <h4>City</h4>
                    <p id="locationCity"><?= htmlspecialchars($location['city']) ?></p>
                </div>
                <div class="location-item">
                    <h4>Region</h4>
                    <p id="locationRegion"><?= htmlspecialchars($location['region']) ?></p>
                </div>
                <div class="location-item">
                    <h4>Country</h4>
                    <p id="locationCountry"><?= htmlspecialchars($location['country_name']) ?></p>
                </div>
                <div class="location-item">
                    <h4>Coordinates</h4>
                    <p id="locationCoords"><?= htmlspecialchars($location['latitude']) ?>, <?= htmlspecialchars($location['longitude']) ?></p>
                </div>
            </div>
        </div>
        
        <?php if (!empty($upcomingHolidays)): ?>
        <div class="card holiday-card">
            <h2 class="card-title">Upcoming Holidays</h2>
            <?php foreach ($upcomingHolidays as $holiday): ?>
                <div class="holiday-item">
                    <div class="holiday-name"><?= htmlspecialchars($holiday['name']) ?></div>
                    <div class="holiday-date"><?= date('F j, Y', strtotime($holiday['date'])) ?></div>
                    <?php if (!empty($holiday['description'])): ?>
                        <div class="holiday-desc"><?= htmlspecialchars($holiday['description']) ?></div>
                    <?php endif; ?>
                    <div id="countdown-<?= htmlspecialchars(str_replace(' ', '-', $holiday['name'])) ?>" class="countdown"></div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <div class="card">
            <h2 class="card-title">Day Information</h2>
            <div class="day-info">
                <div class="day-info-item">
                    <p>Day of Year</p>
                    <p><?= date('z') + 1 ?></p>
                </div>
                <div class="day-info-item">
                    <p>Week of Year</p>
                    <p><?= date('W') ?></p>
                </div>
                <div class="day-info-item">
                    <p>Days Remaining</p>
                    <p><?= date('L') ? 366 - (date('z') + 1) : 365 - (date('z') + 1) ?></p>
                </div>
                <div class="day-info-item">
                    <p>Sun Status</p>
                    <p id="sunStatus"><?= date('H') >= 6 && date('H') < 18 ? '☀️ Day' : '🌙 Night' ?></p>
                </div>
            </div>
        </div>
        
        <div class="card">
            <h2 class="card-title">Customize</h2>
            <form class="preferences-form" method="post" action="save_preferences.php">
                <div>
                    <label for="user_name">Your Name:</label>
                    <input type="text" id="user_name" name="user_name" value="<?= $userName ?>" placeholder="Enter your name">
                </div>
                <div>
                    <label for="country">Country:</label>
                    <select id="country" name="country">
                        <option value="US" <?= $location['country_code'] === 'US' ? 'selected' : '' ?>>United States</option>
                        <option value="AU" <?= $location['country_code'] === 'AU' ? 'selected' : '' ?>>Australia</option>
                    </select>
                </div>
                <button type="submit">Save Preferences</button>
            </form>
        </div>
    </div>
    
    <script>
        // Device time detection
        function updateDeviceTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('en-US', { 
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
            const timezone = Intl.DateTimeFormat().resolvedOptions().timeZone;
            
            document.getElementById('liveClock').textContent = timeString;
            document.getElementById('deviceTimezone').textContent = timezone;
            
            // Update sun status based on device time
            const hours = now.getHours();
            const sunStatus = document.getElementById('sunStatus');
            sunStatus.textContent = (hours >= 6 && hours < 18) ? '☀️ Day' : '🌙 Night';
        }
        
        // Device location detection using browser API
        function detectDeviceLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        const lat = position.coords.latitude;
                        const lon = position.coords.longitude;
                        
                        // Update location display
                        document.getElementById('locationCoords').textContent = `${lat.toFixed(4)}, ${lon.toFixed(4)}`;
                        document.getElementById('locationSource').textContent = 'Location: GPS (Device)';
                        
                        // Reverse geocoding to get address (using OpenStreetMap Nominatim)
                        reverseGeocode(lat, lon);
                    },
                    function(error) {
                        console.log('GPS location not available, using IP-based location');
                        document.getElementById('locationSource').textContent = 'Location: IP-Based';
                    }
                );
            } else {
                document.getElementById('locationSource').textContent = 'Location: IP-Based (GPS not supported)';
            }
        }
        
        function reverseGeocode(lat, lon) {
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}`)
                .then(response => response.json())
                .then(data => {
                    if (data.address) {
                        if (data.address.city) {
                            document.getElementById('locationCity').textContent = data.address.city;
                        }
                        if (data.address.state) {
                            document.getElementById('locationRegion').textContent = data.address.state;
                        }
                        if (data.address.country) {
                            document.getElementById('locationCountry').textContent = data.address.country;
                        }
                    }
                })
                .catch(error => {
                    console.log('Reverse geocoding failed');
                });
        }
        
        // Live clock update
        setInterval(updateDeviceTime, 1000);
        updateDeviceTime(); // Initial call
        
        // Detect location on page load
        detectDeviceLocation();
        
        // Countdown timers for upcoming holidays
        <?php foreach ($upcomingHolidays as $holiday): ?>
            (function() {
                const holidayDate = new Date("<?= $holiday['date'] ?>T00:00:00");
                const countdownElement = document.getElementById("countdown-<?= htmlspecialchars(str_replace(' ', '-', $holiday['name'])) ?>");
                const holidayName = "<?= htmlspecialchars($holiday['name']) ?>";
                
                function updateCountdown() {
                    const now = new Date();
                    const diff = holidayDate - now;
                    
                    const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((diff % (1000 * 60)) / 1000);
                    
                    countdownElement.innerHTML = `<strong>Countdown:</strong> ${days}d ${hours}h ${minutes}m ${seconds}s`;
                    
                    if (diff < 0) {
                        clearInterval(interval);
                        countdownElement.innerHTML = `<strong>Today is ${holidayName}!</strong>`;
                    }
                }
                
                updateCountdown();
                const interval = setInterval(updateCountdown, 1000);
            })();
        <?php endforeach; ?>
    </script>
</body>
</html>