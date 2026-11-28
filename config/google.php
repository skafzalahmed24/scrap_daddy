<?php

return [
    // Server-side Google key (Places API New + Geocoding API). Keep it in .env only; restrict it to this server's IP in Google Cloud.
    'maps_key' => env('GOOGLE_MAPS_API_KEY'),
];
