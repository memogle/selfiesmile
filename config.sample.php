<?php
// Copy this file to config.php (install.php does it for you) and fill in the database details
// from Hostinger hPanel > Databases > MySQL Databases.
return [
    'db' => [
        'driver' => 'mysql',          // 'mysql' on Hostinger, 'sqlite' for local testing
        'host' => 'localhost',
        'port' => 3306,
        'name' => 'u123456789_selfiesmile',
        'user' => 'u123456789_selfie',
        'pass' => 'CHANGE_ME',
        // 'path' => __DIR__ . '/data/site.sqlite',   // only for sqlite
    ],
    'debug' => false,
    // 'base_path' => '',   // set only if the site lives in a subfolder, e.g. '/new'
];
