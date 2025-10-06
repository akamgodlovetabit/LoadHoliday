<?php

// Enable full error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);


// require_once __DIR__ . '/config.php';
// require_once __DIR__ . '/services/GeoService.php';
// require_once __DIR__ . '/services/HolidayService.php';

// header("Content-Security-Policy: default-src 'self'");
// header("X-Frame-Options: DENY");
// header("X-Content-Type-Options: nosniff");

// // Start session securely
// session_start([
//     'cookie_httponly' => true,
//     'cookie_secure' => true,
//     'cookie_samesite' => 'Strict'
// ]);
// try {
//     $config = include __DIR__ . '/config.php';
    
//     // Get user location
//     $ip = $_SERVER['REMOTE_ADDR'];
//     $geoService = new GeoService($config['apis']['geolocation']);
//     $location = $geoService->getLocation($ip);
    
//     // Check for holidays
//     $holidayService = new HolidayService($config['apis']['holidays']);
//     $holiday = $holidayService->isTodayHoliday($location['country_code'], $location['region']);
    
//     if ($holiday) {
//         $_SESSION['holiday_data'] = [
//             'holiday' => $holiday,
//             'location' => $location,
//             'theme' => $_COOKIE['preferred_theme'] ?? $config['defaults']['theme']
//         ];
//         header('Location: holiday_greeting.php');
//         exit();
//     }
    
// } catch (Exception $e) {
//     error_log('Holiday check error: ' . $e->getMessage());
//     http_response_code(500);
//     // Continue to normal page
//     include 'error_page.php';
//     exit();
// }

// // If no holiday or error occurred, continue to normal page
// include 'normal_page.php';


require_once __DIR__ . '/config.php';
require_once __DIR__ . '/services/ManualHolidayService.php';

header("Content-Security-Policy: default-src 'self'");
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");

// Start session securely
session_start([
    'cookie_httponly' => true,
    'cookie_secure' => isset($_SERVER['HTTPS']),
    'cookie_samesite' => 'Strict'
]);

try {
    $config = include __DIR__ . '/config.php';
    
    // Use default country or allow user to select one
    $country = $_GET['country'] ?? $config['defaults']['country'];
    
    // Check for holidays
    $holidayService = new ManualHolidayService($config);
    $holiday = $holidayService->isTodayHoliday($country);
    
    if ($holiday) {
        $_SESSION['holiday_data'] = [
            'holiday' => $holiday,
            'location' => ['country_code' => $country, 'country_name' => $country],
            'theme' => $_COOKIE['preferred_theme'] ?? $config['defaults']['theme']
        ];
        header('Location: holiday_greeting.php');
        exit();
    }
    
} catch (Exception $e) {
    error_log('Holiday check error: ' . $e->getMessage());
    // Continue to normal page even if there's an error
}

// If no holiday or error occurred, continue to normal page
include 'normal_page.php';