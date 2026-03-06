<?php
/**
 * Application Configuration
 */
return [
    'name' => 'Vyabari - Kuri Management System',
    'url' => getenv('APP_URL') ?: 'http://localhost/vapp',
    'timezone' => 'Asia/Kolkata',
    'currency' => 'INR',
    'currency_symbol' => '₹',
    'debug' => getenv('APP_DEBUG') ?: false,
    'session_lifetime' => 120, // minutes
    'jwt_secret' => getenv('JWT_SECRET') ?: 'vyabari-secret-key-change-in-production',
    'per_page' => 20,
];
