<?php

return [
    // Your panel address, e.g. https://yourname.droplo.online
    'base_url' => env('DROPLOPAY_BASE_URL', ''),

    // Panel → Developers → API Keys (payment:checkout + payment:verify)
    'api_key' => env('DROPLOPAY_API_KEY', ''),

    // Request timeout in seconds
    'timeout' => env('DROPLOPAY_TIMEOUT', 30),
];
