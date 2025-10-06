<?php
session_start();

if (empty($_SESSION['holiday_data'])) {
    header('Location: index.php');
    exit();
}

$data = $_SESSION['holiday_data'];
$holiday = $data['holiday'];
$location = $data['location'];
$theme = $data['theme'];

$config = include __DIR__ . '/config.php';
$themeConfig = $config['themes'][$theme] ?? $config['themes']['classic'];

// Get next holiday for countdown
$holidayService = new HolidayService($config['apis']['holidays']);
$allHolidays = $holidayService->getHolidays($location['country_code'], $location['region']);
$nextHoliday = $this->getNextHoliday($allHolidays);

// Personalization
$userName = htmlspecialchars($_COOKIE['user_name'] ?? 'Friend');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($holiday['name']) ?> Greetings</title>
    <style>
        :root {
            --bg-color: <?= $themeConfig['background'] ?>;
            --primary-color: <?= $themeConfig['primary'] ?>;
            --secondary-color: <?= $themeConfig['secondary'] ?>;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--bg-color);
            color: var(--primary-color);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        
        .greeting-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            width: 90%;
            max-width: 800px;
            padding: 2rem;
            margin: 2rem 0;
            position: relative;
            overflow: hidden;
        }
        
        h1 {
            color: var(--secondary-color);
            margin-bottom: 1.5rem;
        }
        
        .holiday-image {
            max-width: 100%;
            border-radius: 8px;
            margin: 1rem 0;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .countdown {
            font-size: 1.2rem;
            margin: 1rem 0;
            padding: 1rem;
            background: var(--primary-color);
            color: white;
            border-radius: 8px;
        }
        
        .social-share {
            margin: 1rem 0;
        }
        
        .theme-selector {
            position: absolute;
            top: 10px;
            right: 10px;
        }
    </style>
</head>
<body>
    <div class="greeting-card">
        <div class="theme-selector">
            <form id="theme-form">
                <select name="theme" onchange="document.getElementById('theme-form').submit()">
                    <option value="classic" <?= $theme === 'classic' ? 'selected' : '' ?>>Classic</option>
                    <option value="modern" <?= $theme === 'modern' ? 'selected' : '' ?>>Modern</option>
                    <option value="minimal" <?= $theme === 'minimal' ? 'selected' : '' ?>>Minimal</option>
                </select>
            </form>
        </div>
        
        <h1>Happy <?= htmlspecialchars($holiday['name']) ?>, <?= $userName ?>!</h1>
        
        <p>Wishing you a wonderful <?= htmlspecialchars($holiday['name']) ?> from <?= htmlspecialchars($location['city'] ?? $location['country_name']) ?>!</p>
        
        <?php if (!empty($holiday['description'])): ?>
            <p><?= htmlspecialchars($holiday['description']) ?></p>
        <?php endif; ?>
        
        <img src="assets/images/holidays/<?= strtolower(str_replace(' ', '_', $holiday['name'])) ?>.jpg" 
             alt="<?= htmlspecialchars($holiday['name']) ?>" class="holiday-image">
        
        <?php if ($nextHoliday): ?>
            <div class="countdown" id="countdown">
                Countdown to <?= htmlspecialchars($nextHoliday['name']) ?>: 
                <span id="countdown-timer"></span>
            </div>
            
            <script>
                const nextHolidayDate = new Date("<?= $nextHoliday['date'] ?>").getTime();
                
                function updateCountdown() {
                    const now = new Date().getTime();
                    const distance = nextHolidayDate - now;
                    
                    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                    
                    document.getElementById("countdown-timer").innerHTML = 
                        `${days}d ${hours}h ${minutes}m ${seconds}s`;
                    
                    if (distance < 0) {
                        clearInterval(countdownInterval);
                        document.getElementById("countdown").innerHTML = 
                            "Happy <?= htmlspecialchars($nextHoliday['name']) ?>!";
                    }
                }
                
                updateCountdown();
                const countdownInterval = setInterval(updateCountdown, 1000);
            </script>
        <?php endif; ?>
        
        <div class="social-share">
            <p>Share the holiday spirit!</p>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode("https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]") ?>" 
               target="_blank" class="social-button">Facebook</a>
            <a href="https://twitter.com/intent/tweet?text=<?= urlencode("Happy " . $holiday['name'] . " from " . $location['country_name'] . "!") ?>&url=<?= urlencode("https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]") ?>" 
               target="_blank" class="social-button">Twitter</a>
        </div>
        
        <div class="user-preferences">
            <form method="post" action="save_preferences.php">
                <input type="text" name="user_name" placeholder="Your name" value="<?= $userName ?>">
                <button type="submit">Save</button>
            </form>
        </div>
    </div>
    
    <?php if ($holiday['name'] === 'Christmas'): ?>
        <script src="assets/js/snowfall.js"></script>
    <?php elseif ($holiday['name'] === "New Year's Day"): ?>
        <script src="assets/js/fireworks.js"></script>
    <?php endif; ?>
</body>
</html>

<?php
// function getNextHoliday(array $holidays): ?array {
//     $today = date('Y-m-d');
//     foreach ($holidays as $date => $holiday) {
//         if ($date > $today) {
//             return $holiday;
//         }
//     }
//     return null;
// }

// Fix the $this reference by making getNextHoliday a regular function
function getNextHoliday(array $holidays): ?array {
    $today = date('Y-m-d');
    foreach ($holidays as $date => $holiday) {
        if ($date > $today) {
            return $holiday;
        }
    }
    return null;
}

$allHolidays = $holidayService->getHolidays($location['country_code'], $location['region']);
$nextHoliday = getNextHoliday($allHolidays);

?>