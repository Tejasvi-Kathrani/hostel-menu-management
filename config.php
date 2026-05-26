<?php
// Tejasvi Kathrani 2086 FA1

class Config {
    private static $settings = [];

    // Store a key-value pair
    public static function set($key, $value) {
        self::$settings[$key] = $value;
    }

    // Retrieve a stored setting
    public static function get($key, $default = null) {
        return isset(self::$settings[$key]) ? self::$settings[$key] : $default;
    }
}

// ✅ Set all your DB credentials here
Config::set('db_host', 'localhost');
Config::set('db_name', 'hostel_feedback_db');
Config::set('db_user', 'root');
Config::set('db_password', '');
Config::set('db_charset', 'utf8mb4');

// Optional: define your base path (root of your project)
Config::set('base_path', __DIR__ . '/../');
?>
