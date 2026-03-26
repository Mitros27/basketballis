<?php
/**
 * Basketball League Management System
 * Main Entry Point
 */

// Pokreni sesiju
session_start();

// Definiši osnovne konstante
define('DS', DIRECTORY_SEPARATOR);
define('ROOT', dirname(__FILE__));

// Učitaj konfiguraciju
require_once ROOT . DS . 'config' . DS . 'config.php';
require_once ROOT . DS . 'config' . DS . 'database.php';
require_once ROOT . DS . 'config' . DS . 'autoloader.php';

// Učitaj Core klase
require_once APP_PATH . DS . 'core' . DS . 'Model.php';
require_once APP_PATH . DS . 'core' . DS . 'Controller.php';
require_once APP_PATH . DS . 'core' . DS . 'Router.php';
require_once APP_PATH . DS . 'core' . DS . 'App.php';

// Pokreni aplikaciju
try {
    $app = App::getInstance();
    $app->run();
} catch (Exception $e) {
    if (ENVIRONMENT === 'development') {
        echo '<h1>Error:</h1>';
        echo '<p>' . $e->getMessage() . '</p>';
        echo '<pre>' . $e->getTraceAsString() . '</pre>';
    } else {
        echo '<h1>Something went wrong</h1>';
        echo '<p>Please try again later.</p>';
    }
}
?>