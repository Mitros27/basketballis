<?php
/**
 * Autoloader
 * Automatsko učitavanje klasa
 */

spl_autoload_register(function ($className) {
    // Putanje gde tražimo klase
    $directories = [
        APP_PATH . '/core/',
        APP_PATH . '/controllers/',
        APP_PATH . '/models/',
        ROOT_PATH . '/lib/helpers/',
        ROOT_PATH . '/lib/validators/'
    ];

    // Probaj pronaći klasu u svakom direktorijumu
    foreach ($directories as $directory) {
        $file = $directory . $className . '.php';

        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});
?>