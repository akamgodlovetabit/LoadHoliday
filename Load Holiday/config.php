<?php
// return [
//     'apis' => [
//         'geolocation' => [
//             'endpoint' => 'http://ip-api.com/json/',
//             'fields' => 'status,message,countryCode,country,regionName,city,lat,lon,timezone'
//         ],
//         'holidays' => [
//             'endpoint' => 'https://calendarific.com/api/v2/holidays',
//             'key' => 'aje0StMUyoQINBAmc98VFBKvn7GZXR5K', // Register at calendarific.com
//             'year' => date('Y')
//         ]
//     ],
//     'cache' => [
//         'location' => __DIR__ . '/cache/location.json',
//         'holidays' => __DIR__ . '/cache/holidays.json',
//         'ttl' => 86400 // 24 hours
//     ],
//     'defaults' => [
//         'country' => 'US',
//         'theme' => 'classic',
//         'greeting' => 'Happy Holidays!'
//     ],
//     'themes' => [
//         'classic' => [
//             'background' => '#f8f9fa',
//             'primary' => '#2c3e50',
//             'secondary' => '#e74c3c'
//         ],
//         'modern' => [
//             'background' => '#ffffff',
//             'primary' => '#2980b9',
//             'secondary' => '#2ecc71'
//         ],
//         'minimal' => [
//             'background' => '#f5f5f5',
//             'primary' => '#333333',
//             'secondary' => '#666666'
//         ]
//     ]
// ];

// return [
//     'apis' => [
//         'geolocation' => [
//             'endpoint' => 'http://ip-api.com/json/',
//             'fields' => 'status,message,countryCode,country,regionName,city,lat,lon,timezone'
//         ],
//         'holidays' => [
//             'endpoint' => 'https://date.nager.at/api/v3/PublicHolidays/',
//             'key' => '',
//             'year' => date('Y')
//         ]
//     ],
//     'cache' => [
//         'location' => __DIR__ . '/cache/location.json',
//         'holidays' => __DIR__ . '/cache/holidays.json',
//         'ttl' => 86400 // 24 hours
//     ],
//     'defaults' => [
//         'country' => 'US',
//         'theme' => 'classic',
//         'greeting' => 'Happy Holidays!'
//     ]
// ];



return [
    'defaults' => [
        'country' => 'US',
        'theme' => 'classic',
        'greeting' => 'Happy Holidays!'
    ],
    'themes' => [
        'classic' => [
            'background' => '#f8f9fa',
            'primary' => '#2c3e50',
            'secondary' => '#e74c3c'
        ],
        'modern' => [
            'background' => '#ffffff',
            'primary' => '#2980b9',
            'secondary' => '#2ecc71'
        ],
        'minimal' => [
            'background' => '#f5f5f5',
            'primary' => '#333333',
            'secondary' => '#666666'
        ]
    ],
   'manual_holidays' => [
    'US' => [
    '2025-01-01' => [
      'name' => 'New Year\'s Day',
      'description' => 'Celebration of the new year',
      'type' => 'public',
      'locations' => 'All'
    ],
    '2025-01-20' => [
      'name' => 'Birthday of Martin Luther King, Jr.',
      'description' => 'Honors the civil rights leader Dr. Martin Luther King Jr.',
      'type' => 'public',
      'locations' => 'All'
    ],
    '2025-02-17' => [
      'name' => 'Washington’s Birthday (Presidents’ Day)',
      'description' => 'Honors George Washington and all U.S. presidents',
      'type' => 'public',
      'locations' => 'All'
    ],
    '2025-05-26' => [
      'name' => 'Memorial Day',
      'description' => 'Honors U.S. military personnel who died in service',
      'type' => 'public',
      'locations' => 'All'
    ],
    '2025-06-19' => [
      'name' => 'Juneteenth National Independence Day',
      'description' => 'Commemorates emancipation of enslaved African Americans',
      'type' => 'public',
      'locations' => 'All'
    ],
    '2025-07-04' => [
      'name' => 'Independence Day',
      'description' => 'Anniversary of the Declaration of Independence',
      'type' => 'public',
      'locations' => 'All'
    ],
    '2025-09-01' => [
      'name' => 'Labor Day',
      'description' => 'Celebrates the contributions of workers',
      'type' => 'public',
      'locations' => 'All'
    ],
    '2025-10-13' => [
      'name' => 'Columbus Day (Indigenous Peoples’ Day)',
      'description' => 'Commemorates Christopher Columbus’s arrival; also recognized as Indigenous Peoples’ Day in many states',
      'type' => 'public',
      'locations' => 'All'
    ],
    '2025-11-11' => [
      'name' => 'Veterans Day',
      'description' => 'Honors military veterans',
      'type' => 'public',
      'locations' => 'All'
    ],
    '2025-11-27' => [
      'name' => 'Thanksgiving Day',
      'description' => 'Day of giving thanks and feasting',
      'type' => 'public',
      'locations' => 'All'
    ],
    '2025-12-25' => [
      'name' => 'Christmas Day',
      'description' => 'Celebration of the birth of Jesus Christ',
      'type' => 'public',
      'locations' => 'All'
    ],
  ],
     'CA' => [
    // 🇨🇦 Federal Statutory Holidays (nationwide)
    '2025-01-01' => [
      'name' => 'New Year’s Day',
      'description' => 'Celebration of the new year',
      'type' => 'public',
      'locations' => 'All'
    ],
    '2025-04-18' => [
      'name' => 'Good Friday',
      'description' => 'Commemoration of the crucifixion of Jesus Christ',
      'type' => 'public',
      'locations' => 'All'
    ],
    '2025-04-21' => [
      'name' => 'Easter Monday',
      'description' => 'Day after Easter Sunday (federal employees)',
      'type' => 'public',
      'locations' => 'Federal'
    ],
    '2025-05-19' => [
      'name' => 'Victoria Day',
      'description' => 'Honors Queen Victoria’s birthday (last Monday before May 25)',
      'type' => 'public',
      'locations' => 'All'
    ],
    '2025-07-01' => [
      'name' => 'Canada Day',
      'description' => 'Celebration of Confederation (1867)',
      'type' => 'public',
      'locations' => 'All'
    ],
    '2025-08-04' => [
      'name' => 'Civic Holiday',
      'description' => 'General mid‑summer holiday (known by various names)',
      'type' => 'public',
      'locations' => 'Most provinces'
    ],
    '2025-09-01' => [
      'name' => 'Labour Day',
      'description' => 'Honors workers and their achievements',
      'type' => 'public',
      'locations' => 'All'
    ],
    '2025-09-30' => [
      'name' => 'National Day for Truth and Reconciliation',
      'description' => 'Honors Indigenous children who did not return home from residential schools',
      'type' => 'public',
      'locations' => 'All'
    ],
    '2025-10-13' => [
      'name' => 'Thanksgiving Day',
      'description' => 'Day of giving thanks for harvest and blessings',
      'type' => 'public',
      'locations' => 'All'
    ],
    '2025-11-11' => [
      'name' => 'Remembrance Day',
      'description' => 'Honors veterans and those who died in service',
      'type' => 'public',
      'locations' => 'All'
    ],
    '2025-12-25' => [
      'name' => 'Christmas Day',
      'description' => 'Celebration of the birth of Jesus Christ',
      'type' => 'public',
      'locations' => 'All'
    ],
    '2025-12-26' => [
      'name' => 'Boxing Day',
      'description' => 'Day after Christmas',
      'type' => 'public',
      'locations' => 'All'
    ],

    // 🌐 Province/Territory-Specific Holidays (examples)
    '2025-02-17' => [
      'name' => 'Family/Louis Riel/Islander/Heritage Day',
      'description' => '3rd Monday in February – varies by province',
      'type' => 'public',
      'locations' => 'AB, BC, MB, NB, NS, ON, PE, SK'
    ],
    '2025-03-17' => [
      'name' => 'St. Patrick’s Day',
      'description' => 'Provincial holiday in Newfoundland and Labrador',
      'type' => 'public',
      'locations' => 'NL'
    ],
    '2025-06-21' => [
      'name' => 'National Indigenous Peoples Day',
      'description' => 'Celebration of Indigenous cultures',
      'type' => 'public',
      'locations' => 'NT, YT'
    ],
    '2025-06-24' => [
      'name' => 'Saint‑Jean‑Baptiste Day',
      'description' => 'Quebec’s national holiday',
      'type' => 'public',
      'locations' => 'QC'
    ],
    '2025-07-09' => [
      'name' => 'Nunavut Day',
      'description' => 'Anniversary of the Nunavut Act',
      'type' => 'public',
      'locations' => 'NU'
    ],
    '2025-07-14' => [
      'name' => 'Orangemen’s Day',
      'description' => 'Observed in Newfoundland and Labrador',
      'type' => 'public',
      'locations' => 'NL'
    ],
    '2025-08-18' => [
      'name' => 'Discovery Day',
      'description' => 'Commemorates Yukon’s Klondike Gold Rush',
      'type' => 'public',
      'locations' => 'YT'
    ],
    '2025-05-19' => [
      'name' => 'National Patriots’ Day',
      'description' => 'Observed on same day as Victoria Day in Quebec',
      'type' => 'public',
      'locations' => 'QC'
    ],
    '2025-04-21' => [
      'name' => 'St. George’s Day',
      'description' => 'Observed in Newfoundland and Labrador',
      'type' => 'public',
      'locations' => 'NL'
    ],
    // Additional optional observances like Easter Monday, Boxing Day, etc. can be included similarly...
  ],
    'GB' => [
        '2024-12-25' => [
            'name' => 'Christmas Day',
            'description' => 'Celebration of the birth of Jesus Christ',
            'type' => 'public',
            'locations' => 'All'
        ],
        '2024-01-01' => [
            'name' => 'New Year\'s Day',
            'description' => 'Celebration of the new year',
            'type' => 'public',
            'locations' => 'All'
        ],
        '2024-04-01' => [
            'name' => 'Easter Monday',
            'description' => 'Day after Easter Sunday',
            'type' => 'public',
            'locations' => 'All'
        ]
    ],
    'DE' => [
        '2024-10-03' => [
            'name' => 'German Unity Day',
            'description' => 'National day of Germany, commemorating the German reunification',
            'type' => 'public',
            'locations' => 'All'
        ],
        '2024-12-25' => [
            'name' => 'Weihnachtstag (Christmas)',
            'description' => 'Christmas Day in Germany',
            'type' => 'public',
            'locations' => 'All'
        ]
    ],
    'IN' => [
        '2024-08-15' => [
            'name' => 'Independence Day',
            'description' => 'Marks the independence of India from British rule in 1947',
            'type' => 'public',
            'locations' => 'All'
        ],
        '2024-01-26' => [
            'name' => 'Republic Day',
            'description' => 'Commemorates the date on which the Constitution of India came into effect',
            'type' => 'public',
            'locations' => 'All'
        ],
        '2024-10-02' => [
            'name' => 'Gandhi Jayanti',
            'description' => 'Birthday of Mahatma Gandhi',
            'type' => 'public',
            'locations' => 'All'
        ]
    ],
     'CM' => [
    // 🇨🇲 Fixed (Calendar) Holidays
    '2025-01-01' => [
      'name' => 'New Year’s Day',
      'description' => 'First day of the calendar year',
      'type' => 'public',
      'locations' => 'All'
    ],
    '2025-02-11' => [
      'name' => 'Youth Day',
      'description' => 'Commemorates unification of Cameroon and honours young people',
      'type' => 'public',
      'locations' => 'All'
    ],
    '2025-05-01' => [
      'name' => 'Labour Day',
      'description' => 'International Workers’ Day',
      'type' => 'public',
      'locations' => 'All'
    ],
    '2025-05-20' => [
      'name' => 'National Day (Unity Day)',
      'description' => 'Commemorates the creation of Cameroon’s unitary state in 1972',
      'type' => 'public',
      'locations' => 'All'
    ],
    '2025-08-15' => [
      'name' => 'Assumption Day',
      'description' => 'Christian feast of the Assumption of Mary',
      'type' => 'public',
      'locations' => 'All'
    ],
    '2025-10-01' => [
      'name' => 'Unification Day (Ambazonia)',
      'description' => 'Observed by Southern/Southwest Anglophone regions',
      'type' => 'observance',
      'locations' => 'NW, SW'
    ],
    '2025-12-25' => [
      'name' => 'Christmas Day',
      'description' => 'Celebration of the birth of Jesus Christ',
      'type' => 'public',
      'locations' => 'All'
    ],

    // 🕊️ Movable Christian Holidays
    '2025-04-18' => [
      'name' => 'Good Friday',
      'description' => 'Commemoration of the crucifixion of Jesus',
      'type' => 'public',
      'locations' => 'All'
    ],
    '2025-05-29' => [
      'name' => 'Ascension Day',
      'description' => 'Celebration of Jesus’ ascension 39 days after Easter',
      'type' => 'public',
      'locations' => 'All'
    ],

    // 🕌 Movable Islamic Holidays
    '2025-03-31' => [
      'name' => 'Eid al‑Fitr (Djouldé Soumaé)',
      'description' => 'Festival of Breaking the Fast (end of Ramadan)',
      'type' => 'public',
      'locations' => 'All'
    ],
    '2025-06-07' => [
      'name' => 'Eid al‑Adha (Tabaski / Feast of the Sacrifice)',
      'description' => 'Feast of the Sacrifice, 10th Dhu al‑Hijjah',
      'type' => 'public',
      'locations' => 'All'
    ],
  ],
    'AU' => [
        '2024-01-26' => [
            'name' => 'Australia Day',
            'description' => 'Marks the arrival of the First Fleet at Port Jackson in 1788',
            'type' => 'public',
            'locations' => 'All'
        ],
        '2024-04-25' => [
            'name' => 'ANZAC Day',
            'description' => 'Honors members of the Australian and New Zealand Army Corps',
            'type' => 'public',
            'locations' => 'All'
        ],
        '2024-12-25' => [
            'name' => 'Christmas Day',
            'description' => 'Celebration of the birth of Jesus Christ',
            'type' => 'public',
            'locations' => 'All'
        ]
    ]
]

];