<?php
/**
 * App Class
 * Glavna aplikacijska klasa
 */

class App
{
    private static $instance = null;
    private $router;

    private function __construct()
    {
        $this->router = new Router();
    }

    // Singleton pattern
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new App();
        }
        return self::$instance;
    }

    // Pokreni aplikaciju
    public function run()
    {
        // Učitaj rute
        $this->loadRoutes();

        // Dispatch request
        $url = $_SERVER['REQUEST_URI'] ?? '/';
        $this->router->dispatch($url);
    }

    // Učitaj rute
    private function loadRoutes()
    {
        $routesFile = CONFIG_PATH . '/routes.php';

        if (file_exists($routesFile)) {
            $router = $this->router;
            require $routesFile;
        }
    }

    // Vraća router
    public function getRouter()
    {
        return $this->router;
    }
}
?>