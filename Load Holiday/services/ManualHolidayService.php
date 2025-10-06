<?php
class ManualHolidayService {
    private $config;
    
    public function __construct(array $config) {
        $this->config = $config;
    }
    
    public function getHolidays(string $country, ?string $region = null): array {
        if (!isset($this->config['manual_holidays'][$country])) {
            return [];
        }
        
        return $this->config['manual_holidays'][$country];
    }
    
    // public function isTodayHoliday(string $country, ?string $region = null): ?array {
    //     $holidays = $this->getHolidays($country, $region);
    //     $today = date('Y-m-d');
    //     return $holidays[$today] ?? null;
    // }
    
    public function getNextHoliday(array $holidays): ?array {
        $today = date('Y-m-d');
        foreach ($holidays as $date => $holiday) {
            if ($date > $today) {
                return $holiday;
            }
        }
        return null;
    }

     public function isTodayHoliday($country = 'US') {
        $today = date('Y-m-d');
        
        if (isset($this->config['manual_holidays'][$country])) {
            foreach ($this->config['manual_holidays'][$country] as $date => $holiday) {
                if ($date === $today) {
                    return $holiday;
                }
            }
        }
        
        return null;
    }
    
    public function getUpcomingHolidays($country = 'US', $limit = 3) {
        $today = date('Y-m-d');
        $upcoming = [];
        
        if (isset($this->config['manual_holidays'][$country])) {
            foreach ($this->config['manual_holidays'][$country] as $date => $holiday) {
                if ($date > $today && count($upcoming) < $limit) {
                    $holiday['date'] = $date;
                    $upcoming[] = $holiday;
                }
            }
        }
        
        return $upcoming;
    }
}