<?php

// Path to the front controller (this is the same as CodeIgniter's index.php)
require_once 'public/index.php';

// Get the migration service
$migrate = \Config\Services::migrations();

try {
    // Run the migrations
    if ($migrate->latest()) {
        echo 'Migrations ran successfully!';
    } else {
        echo 'No migrations to run.';
    }
} catch (\Throwable $e) {
    // An error occurred
    echo 'Error running migrations: ' . $e->getMessage();
}
