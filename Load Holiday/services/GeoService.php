<?php
class GeoService {
    private $config;
    
    public function __construct(array $config) {

        if (!isset($config['apis']['geolocation'])) {
            throw new Exception('Missing geolocation configuration');
        }
        if (!isset($config['cache'])) {
            throw new Exception('Missing cache configuration');
        }
        
        $this->config = $config;
        
        // Ensure cache directory exists
        $cacheDir = dirname($config['cache']['location']);
        if (!file_exists($cacheDir)) {
            mkdir($cacheDir, 0755, true);
        }
    }
    
    public function getLocation(string $ip): array {
        // Validate IP address
        // if (!filter_var($ip, FILTER_VALIDATE_IP)) {
        //     throw new Exception('Invalid IP address');
        // }
         // Add IP validation
         if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            throw new InvalidArgumentException('Invalid or private IP address');
        }

        // Check cache first
        if ($cached = $this->getCachedLocation($ip)) {
            return $cached;
        }
        
        // Build API URL
        $url = $this->config['apis']['geolocation']['endpoint'] . $ip;
        if (!empty($this->config['apis']['geolocation']['fields'])) {
            $url .= '?fields=' . $this->config['apis']['geolocation']['fields'];
        }
        
        // Make API request
        $context = stream_context_create([
            'http' => ['timeout' => 3] // 3 second timeout
        ]);
        
        $response = @file_get_contents($url, false, $context);
        if ($response === false) {
            throw new Exception('Failed to fetch geolocation data');
        }
        
        $data = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception('Invalid JSON response');
        }
        
        if (empty($data['status']) || $data['status'] !== 'success') {
            throw new Exception('Geolocation failed: ' . ($data['message'] ?? 'Unknown error'));
        }
        
        $location = [
            'country_code' => $data['countryCode'] ?? '',
            'country_name' => $data['country'] ?? '',
            'region' => $data['regionName'] ?? '',
            'city' => $data['city'] ?? '',
            'latitude' => $data['lat'] ?? 0,
            'longitude' => $data['lon'] ?? 0,
            'timezone' => $data['timezone'] ?? 'UTC',
            'source' => 'ip-api'
        ];
        
        $this->cacheLocation($ip, $location);
        return $location;
    }
    
    private function getCachedLocation(string $ip): ?array {
        if (!file_exists($this->config['cache']['location'])) {
            return null;
        }
        
        $cacheContent = @file_get_contents($this->config['cache']['location']);
        if ($cacheContent === false) {
            return null;
        }
        
        $cache = json_decode($cacheContent, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return null;
        }
        
        if (!isset($cache['ip'], $cache['data'], $cache['timestamp'])) {
            return null;
        }
        
        if ($cache['ip'] === $ip && 
            (time() - $cache['timestamp']) < $this->config['cache']['ttl']) {
            return $cache['data'];
        }
        
        return null;
    }
    private function cacheLocation(string $ip, array $data): void {
        // Add file locking for concurrent access safety
        $file = $this->config['cache']['location'];
        $tempFile = tempnam(dirname($file), 'tmp');
        file_put_contents($tempFile, json_encode([
            'ip' => $ip,
            'data' => $data,
            'timestamp' => time()
        ]));
        rename($tempFile, $file);
    }
    // private function cacheLocation(string $ip, array $data): void {
    //     $cacheData = [
    //         'ip' => $ip,
    //         'data' => $data,
    //         'timestamp' => time()
    //     ];
        
    //     file_put_contents(
    //         $this->config['cache']['location'],
    //         json_encode($cacheData)
    //     );
    // }
}