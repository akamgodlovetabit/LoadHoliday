<?php
class HolidayService {
    private $config;
    
    public function __construct(array $config) {
        if (!isset($config['apis']['holidays'])) {
            throw new Exception('Missing holidays configuration');
        }
        if (!isset($config['cache'])) {
            throw new Exception('Missing cache configuration');
        }
        
        $this->config = $config;
        
        // Ensure cache directory exists
        $cacheDir = dirname($config['cache']['holidays']);
        if (!file_exists($cacheDir)) {
            mkdir($cacheDir, 0755, true);
        }
    }
    
    // public function getHolidays(string $country, ?string $region = null): array {

    //       // Validate country code
    //       if (!preg_match('/^[A-Z]{2}$/', $country)) {
    //         throw new InvalidArgumentException('Invalid country code');
    //     }
        
    //     $cacheKey = $country . ($region ? '_' . $region : '');

        
    //     // Check cache first
    //     if ($cached = $this->getCachedHolidays($cacheKey)) {
    //         return $cached;
    //     }
        
    //     // Build API URL
    //     $url = $this->config['apis']['holidays']['endpoint'] . 
    //            '?api_key=' . $this->config['apis']['holidays']['key'] . 
    //            '&country=' . $country . 
    //            '&year=' . $this->config['apis']['holidays']['year'];
        
    //     if ($region) {
    //         $url .= '&location=' . urlencode($region);
    //     }
        
    //     // Make API request
    //     $context = stream_context_create([
    //         'http' => ['timeout' => 5] // 5 second timeout
    //     ]);
        
    //     $response = @file_get_contents($url, false, $context);
    //     if ($response === false) {
    //         throw new Exception('Failed to fetch holidays data');
    //     }
        
    //     $data = json_decode($response, true);
    //     if (json_last_error() !== JSON_ERROR_NONE) {
    //         throw new Exception('Invalid JSON response from holidays API');
    //     }
        
    //     if (empty($data['meta']['code']) || $data['meta']['code'] !== 200) {
    //         throw new Exception('Holiday API error: ' . ($data['meta']['error'] ?? 'Unknown error'));
    //     }
        
    //     $holidays = [];
    //     foreach ($data['response']['holidays'] ?? [] as $holiday) {
    //         $date = $holiday['date']['iso'] ?? '';
    //         if ($date) {
    //             $holidays[$date] = [
    //                 'name' => $holiday['name'] ?? 'Unknown Holiday',
    //                 'description' => $holiday['description'] ?? '',
    //                 'type' => $holiday['type'][0] ?? 'public',
    //                 'locations' => $holiday['locations'] ?? 'All',
    //                 'date' => $date
    //             ];
    //         }
    //     }
        
    //     $this->cacheHolidays($cacheKey, $holidays);
    //     return $holidays;
    // }
    
    // public function isTodayHoliday(string $country, ?string $region = null): ?array {
    //     try {
    //         $holidays = $this->getHolidays($country, $region);
    //         $today = date('Y-m-d');
    //         return $holidays[$today] ?? null;
    //     } catch (Exception $e) {
    //         error_log('Holiday check error: ' . $e->getMessage());
    //         return null;
    //     }
    // }
    


 public function getHolidays(string $country, ?string $region = null): array {
        $today = date('Y-m-d');
        return [
            $today => [
                'name' => 'Test Holiday',
                'description' => 'This is a test holiday for development',
                'type' => 'public',
                'locations' => 'All',
                'date' => $today
            ],
            date('Y-m-d', strtotime('+1 day')) => [
                'name' => 'Future Holiday',
                'description' => 'Upcoming test holiday',
                'type' => 'public',
                'locations' => 'All',
                'date' => date('Y-m-d', strtotime('+1 day'))
            ]
        ];
    }

    public function isTodayHoliday(string $country, ?string $region = null): ?array {
        $holidays = $this->getHolidays($country, $region);
        $today = date('Y-m-d');
        return $holidays[$today] ?? null;
    }

    
    private function getCachedHolidays(string $key): ?array {
        if (!file_exists($this->config['cache']['holidays'])) {
            return null;
        }
        
        $cacheContent = @file_get_contents($this->config['cache']['holidays']);
        if ($cacheContent === false) {
            return null;
        }
        
        $cache = json_decode($cacheContent, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return null;
        }
        
        if (isset($cache[$key]) && 
            (time() - $cache[$key]['timestamp']) < $this->config['cache']['ttl']) {
            return $cache[$key]['data'];
        }
        
        return null;
    }
    private function cacheHolidays(string $key, array $data): void {
        // Atomic file write
        $file = $this->config['cache']['holidays'];
        $cache = [];
        
        if (file_exists($file)) {
            $cache = json_decode(file_get_contents($file), true) ?: [];
        }
        
        $cache[$key] = [
            'data' => $data,
            'timestamp' => time()
        ];
        
        $tempFile = tempnam(dirname($file), 'tmp');
        file_put_contents($tempFile, json_encode($cache));
        rename($tempFile, $file);
    }
    // private function cacheHolidays(string $key, array $data): void {
    //     $cache = [];
        
    //     if (file_exists($this->config['cache']['holidays'])) {
    //         $cacheContent = file_get_contents($this->config['cache']['holidays']);
    //         if ($cacheContent !== false) {
    //             $existingCache = json_decode($cacheContent, true);
    //             if (json_last_error() === JSON_ERROR_NONE) {
    //                 $cache = $existingCache;
    //             }
    //         }
    //     }
        
    //     $cache[$key] = [
    //         'data' => $data,
    //         'timestamp' => time()
    //     ];
        
    //     file_put_contents($this->config['cache']['holidays'], json_encode($cache));
    // }
}