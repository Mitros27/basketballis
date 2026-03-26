<?php
/**
 * Main Configuration File
 * Glavne postavke aplikacije
 */

// Osnovne postavke
define('APP_NAME', 'Basketball League System');
define('APP_VERSION', '1.0.0');

// Environment (development/production)
define('ENVIRONMENT', 'development');

// URL putanje
define('BASE_URL', 'http://localhost/basketball-league-system');
define('ASSETS_URL', BASE_URL . '/public');
define('CSS_URL', ASSETS_URL . '/css');
define('JS_URL', ASSETS_URL . '/js');
define('IMG_URL', ASSETS_URL . '/images');

// Sistemske putanje
define('ROOT_PATH', dirname(dirname(__FILE__))); // Jedan nivo iznad config foldera
define('APP_PATH', ROOT_PATH . '/app');
define('CONFIG_PATH', ROOT_PATH . '/config');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('STORAGE_PATH', ROOT_PATH . '/storage');
define('VIEWS_PATH', APP_PATH . '/views');

// Upload putanje
define('UPLOAD_PATH', STORAGE_PATH . '/uploads');
define('TEAM_LOGO_PATH', UPLOAD_PATH . '/teams');
define('PLAYER_PHOTO_PATH', UPLOAD_PATH . '/players');

// Session postavke
define('SESSION_NAME', 'basketball_league_session');

// Korisničke role
define('ROLE_ADMIN', 'admin');
define('ROLE_MANAGER', 'manager');
define('ROLE_USER', 'user');

// Paginacija
define('ITEMS_PER_PAGE', 10);

// Status utakmica
define('MATCH_SCHEDULED', 'scheduled');
define('MATCH_LIVE', 'live');
define('MATCH_FINISHED', 'finished');
define('MATCH_POSTPONED', 'postponed');
define('MATCH_CANCELLED', 'cancelled');

// Debug mode
if (ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Timezone
date_default_timezone_set('Europe/Belgrade');

// Start session ako nije počela
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}
?>