<?php
/**
 * Auth Controller
 * Kontroler za autentifikaciju
 */

class AuthController extends Controller
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = $this->model('User');
    }

    // Prikaz login forme
    public function login()
    {
        // Ako je već ulogovan, redirect na početnu
        if ($this->isLoggedIn()) {
            $this->redirect('/');
        }

        $data = [
            'title' => 'Prijava - Basketball League System',
            'username' => '',
            'password' => '',
            'error' => ''
        ];

        // Ako je POST request
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Sanitizacija podataka
            $data['username'] = trim($_POST['username'] ?? '');
            $data['password'] = $_POST['password'] ?? '';

            // Validacija
            if (empty($data['username'])) {
                $data['error'] = 'Unesite korisničko ime';
            } elseif (empty($data['password'])) {
                $data['error'] = 'Unesite lozinku';
            } else {
                // Pronađi korisnika
                $user = $this->userModel->findByUsername($data['username']);

                if ($user && $this->userModel->verifyPassword($data['password'], $user['password'])) {
                    // Uspešna prijava
                    $this->createUserSession($user);

                    // Ažuriraj last_login
                    $this->userModel->updateLastLogin($user['id']);

                    // Redirect na osnovu role
                    if ($user['role'] === 'admin') {
                        $this->redirect('/admin');
                    } elseif ($user['role'] === 'manager') {
                        $this->redirect('/teams');
                    } else {
                        $this->redirect('/');
                    }
                } else {
                    $data['error'] = 'Neispravno korisničko ime ili lozinka';
                }
            }
        }

        $this->render('auth/login', $data);
    }

    // Logout
    public function logout()
    {
        // Uništi sesiju
        unset($_SESSION['user_id']);
        unset($_SESSION['username']);
        unset($_SESSION['email']);
        unset($_SESSION['role']);
        unset($_SESSION['full_name']);

        session_destroy();

        $this->setFlash('Uspešno ste se odjavili', 'success');
        $this->redirect('/login');
    }

    // Registracija (opciono)
    public function register()
    {
        $data = [
            'title' => 'Registracija - Basketball League System',
            'username' => '',
            'email' => '',
            'password' => '',
            'confirm_password' => '',
            'full_name' => '',
            'errors' => []
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Sanitizacija
            $data['username'] = trim($_POST['username'] ?? '');
            $data['email'] = trim($_POST['email'] ?? '');
            $data['password'] = $_POST['password'] ?? '';
            $data['confirm_password'] = $_POST['confirm_password'] ?? '';
            $data['full_name'] = trim($_POST['full_name'] ?? '');

            // Validacija
            if (empty($data['username'])) {
                $data['errors'][] = 'Korisničko ime je obavezno';
            } elseif (strlen($data['username']) < 3) {
                $data['errors'][] = 'Korisničko ime mora imati najmanje 3 karaktera';
            } elseif ($this->userModel->isUsernameTaken($data['username'])) {
                $data['errors'][] = 'Korisničko ime je zauzeto';
            }

            if (empty($data['email'])) {
                $data['errors'][] = 'Email je obavezan';
            } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $data['errors'][] = 'Email nije validan';
            } elseif ($this->userModel->isEmailTaken($data['email'])) {
                $data['errors'][] = 'Email je već registrovan';
            }

            if (empty($data['password'])) {
                $data['errors'][] = 'Lozinka je obavezna';
            } elseif (strlen($data['password']) < 3) {
                $data['errors'][] = 'Lozinka mora imati najmanje 3 karaktera';
            }

            if ($data['password'] !== $data['confirm_password']) {
                $data['errors'][] = 'Lozinke se ne poklapaju';
            }

            if (empty($data['full_name'])) {
                $data['errors'][] = 'Ime i prezime su obavezni';
            }

            // Ako nema grešaka, registruj korisnika
            if (empty($data['errors'])) {
                $userData = [
                    'username' => $data['username'],
                    'email' => $data['email'],
                    'password' => $data['password'], // Za sada plain, kasnije hash
                    'full_name' => $data['full_name'],
                    'role' => 'user',
                    'is_active' => 1
                ];

                if ($this->userModel->create($userData)) {
                    $this->setFlash('Registracija uspešna! Možete se prijaviti.', 'success');
                    $this->redirect('/login');
                } else {
                    $data['errors'][] = 'Greška pri registraciji. Pokušajte ponovo.';
                }
            }
        }

        $this->render('auth/register', $data);
    }

    // Kreiraj korisničku sesiju
    private function createUserSession($user)
    {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['team_id'] = $user['team_id'] ?? null;
    }
}
?>