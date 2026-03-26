<?php
/**
 * Base Controller Class
 * Osnovna klasa za sve kontrolere
 */

class Controller
{
    protected $data = [];

    // Učitaj model
    protected function model($model)
    {
        $modelFile = APP_PATH . '/models/' . $model . '.php';

        if (file_exists($modelFile)) {
            require_once $modelFile;
            return new $model();
        }

        throw new Exception("Model $model not found");
    }

    // Prikaži view
    protected function view($view, $data = [])
    {
        // Extract data za lakši pristup u view-u
        extract($data);

        $viewFile = VIEWS_PATH . '/' . str_replace('.', '/', $view) . '.php';

        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            throw new Exception("View $view not found");
        }
    }

    // Prikaži view sa layout-om
    protected function render($view, $data = [], $layout = 'layouts/main')
    {
        // Extract data
        $this->data = $data;
        extract($data);

        // Capture view content
        ob_start();
        $this->view($view, $data);
        $content = ob_get_clean();

        // Include layout
        $layoutFile = VIEWS_PATH . '/' . str_replace('.', '/', $layout) . '.php';

        if (file_exists($layoutFile)) {
            require $layoutFile;
        } else {
            throw new Exception("Layout $layout not found");
        }
    }

    // Redirect
    protected function redirect($url)
    {
        if (strpos($url, 'http') !== 0) {
            $url = BASE_URL . '/' . ltrim($url, '/');
        }
        header("Location: $url");
        exit;
    }

    // Proveri da li je korisnik ulogovan
    protected function isLoggedIn()
    {
        return isset($_SESSION['user_id']);
    }

    // Proveri da li je korisnik admin
    protected function isAdmin()
    {
        return isset($_SESSION['role']) && $_SESSION['role'] === ROLE_ADMIN;
    }

    // Proveri da li je korisnik manager
    protected function isManager()
    {
        return isset($_SESSION['role']) && $_SESSION['role'] === ROLE_MANAGER;
    }

    // Zahtevaj login
    protected function requireLogin()
    {
        if (!$this->isLoggedIn()) {
            $_SESSION['flash_message'] = 'Morate biti ulogovani za pristup ovoj stranici.';
            $_SESSION['flash_type'] = 'warning';
            $this->redirect('/login');
        }
    }

    // Zahtevaj admin privilegije
    protected function requireAdmin()
    {
        $this->requireLogin();

        if (!$this->isAdmin()) {
            $_SESSION['flash_message'] = 'Nemate ovlašćenja za pristup ovoj stranici.';
            $_SESSION['flash_type'] = 'danger';
            $this->redirect('/');
        }
    }

    // Zahtevaj manager privilegije
    protected function requireManager()
    {
        $this->requireLogin();

        if (!$this->isManager() && !$this->isAdmin()) {
            $_SESSION['flash_message'] = 'Nemate ovlašćenja za pristup ovoj stranici.';
            $_SESSION['flash_type'] = 'danger';
            $this->redirect('/');
        }
    }

    // Postavi flash poruku
    protected function setFlash($message, $type = 'info')
    {
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = $type;
    }

    // Uzmi flash poruku
    protected function getFlash()
    {
        if (isset($_SESSION['flash_message'])) {
            $flash = [
                'message' => $_SESSION['flash_message'],
                'type' => $_SESSION['flash_type'] ?? 'info'
            ];

            unset($_SESSION['flash_message']);
            unset($_SESSION['flash_type']);

            return $flash;
        }

        return null;
    }

    // JSON response
    protected function json($data, $statusCode = 200)
    {
        header('Content-Type: application/json');
        http_response_code($statusCode);
        echo json_encode($data);
        exit;
    }

    // 404 stranica
    protected function notFound()
    {
        http_response_code(404);
        $this->render('errors/404');
        exit;
    }

    // Validacija CSRF tokena
    protected function validateCSRF()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                $this->setFlash('Neispravna sesija. Pokušajte ponovo.', 'danger');
                $this->redirect($_SERVER['HTTP_REFERER'] ?? '/');
            }
        }
    }

    // Generiši CSRF token
    protected function generateCSRF()
    {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        return $_SESSION['csrf_token'];
    }
}
?>