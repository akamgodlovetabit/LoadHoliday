<?php
// services/DeviceService.php
class DeviceService {
    public function getDeviceTime() {
        // This will be populated by JavaScript
        return [
            'time' => date('h:i A'), // Fallback to server time
            'timezone' => date_default_timezone_get(), // Fallback to server timezone
            'timestamp' => time()
        ];
    }
    
    public function getDeviceLocation() {
        // Try to get location from multiple sources
        $location = $this->getLocationFromIP();
        
        // If IP location fails, use defaults
        if (!$location) {
            $location = [
                'city' => 'Unknown',
                'region' => 'Unknown',
                'country_name' => 'United States',
                'country_code' => 'US',
                'latitude' => '40.7128',
                'longitude' => '-74.0060',
                'timezone' => 'America/New_York'
            ];
        }
        
        return $location;
    }
    
    private function getLocationFromIP() {
        try {
            $ip = $this->getClientIP();
            
            // Use ip-api.com (free service)
            $url = "http://ip-api.com/json/{$ip}?fields=status,message,countryCode,country,regionName,city,lat,lon,timezone";
            $response = file_get_contents($url);
            $data = json_decode($response, true);
            
            if ($data && $data['status'] === 'success') {
                return [
                    'city' => $data['city'] ?? 'Unknown',
                    'region' => $data['regionName'] ?? 'Unknown',
                    'country_name' => $data['country'] ?? 'Unknown',
                    'country_code' => $data['countryCode'] ?? 'US',
                    'latitude' => $data['lat'] ?? '0',
                    'longitude' => $data['lon'] ?? '0',
                    'timezone' => $data['timezone'] ?? 'America/New_York'
                ];
            }
        } catch (Exception $e) {
            error_log('Location detection error: ' . $e->getMessage());
        }
        
        return null;
    }
    
    private function getClientIP() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            return $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            return $_SERVER['REMOTE_ADDR'];
        }
    }
}
?>