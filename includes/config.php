<?php
// includes/config.php

/**
 * ENVIRONMENT SETTINGS
 * Change 'development' to 'production' when you upload to your live hosting.
 */
define('APP_ENV', 'development'); 

if (APP_ENV === 'development') {
    // --- LOCALHOST SETTINGS (Your local XAMPP/Herd) ---
    define('BASE_URL', 'http://localhost/WorkConnect');
    
    // Database
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', ''); 
    define('DB_NAME', 'workconnect_db'); 
    
} else {
    // --- LIVE SERVER SETTINGS (When you deploy for ITlympics) ---
    define('BASE_URL', 'https://your-live-domain.com');
    
    // Database
    define('DB_HOST', 'localhost'); 
    define('DB_USER', 'your_live_db_user');
    define('DB_PASS', 'your_live_db_password');
    define('DB_NAME', 'your_live_db_name');
}

/**
 * ==========================================
 * PUT YOUR GMAIL AND APP PASSWORD HERE
 * ==========================================
 */
define('MAIL_USERNAME', 'dizonjustinangelo16@gmail.com');
define('MAIL_PASSWORD', 'kmrkjbtyrbvyxtxq'); // No spaces!
define('MAIL_FROM_NAME', 'WorkConnect Valenzuela');

?>