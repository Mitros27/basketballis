<?php
/**
 * Admin Controller
 * Admin panel za upravljanje sistemom
 */

class AdminController extends Controller
{
    private $userModel;
    private $teamModel;
    private $playerModel;
    private $matchModel;
    private $seasonModel;

    public function __construct()
    {
        // Zahtevaj admin privilegije za sve akcije
        $this->requireAdmin();

        $this->userModel = $this->model('User');
        $this->teamModel = $this->model('Team');
        $this->playerModel = $this->model('Player');
        $this->matchModel = $this->model('MatchModel');
        $this->seasonModel = $this->model('Season');
    }

    /**
     * Admin dashboard
     */
    public function index()
    {
        // Osnovne statistike
        $stats = [
            'total_users' => $this->userModel->count(),
            'total_teams' => $this->teamModel->count(),
            'total_players' => $this->playerModel->count(),
            'total_matches' => $this->matchModel->count(),
            'active_users' => $this->userModel->count(['is_active' => 1]),
            'scheduled_matches' => $this->matchModel->count(['status' => 'scheduled']),
            'live_matches' => $this->matchModel->count(['status' => 'live'])
        ];

        // Poslednje aktivnosti
        $recentUsers = $this->userModel->findAll([], 'created_at DESC', 5);
        $recentMatches = $this->matchModel->getAllWithDetails(null, null);
        $recentMatches = array_slice($recentMatches, 0, 10);

        $data = [
            'title' => 'Admin Panel - Basketball League',
            'stats' => $stats,
            'recentUsers' => $recentUsers,
            'recentMatches' => $recentMatches
        ];

        $this->render('admin/index', $data);
    }

    /**
     * Upravljanje korisnicima
     */
    public function users()
    {
        // Paginacija
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $perPage = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $perPage;

        $users = $this->userModel->findAll([], 'created_at DESC', "$offset, $perPage");
        $totalUsers = $this->userModel->count();
        $totalPages = ceil($totalUsers / $perPage);

        $data = [
            'title' => 'Upravljanje korisnicima - Admin',
            'users' => $users,
            'currentPage' => $page,
            'totalPages' => $totalPages
        ];

        $this->render('admin/users', $data);
    }

    /**
     * Kreiranje novog korisnika
     */
    public function createUser()
    {
        $teams = $this->teamModel->findAll();

        $data = [
            'title' => 'Kreiraj korisnika - Admin',
            'teams' => $teams,
            'user' => [],
            'errors' => []
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();

            $errors = [];

            // Validacija
            if (empty($_POST['username'])) {
                $errors[] = 'Korisničko ime je obavezno';
            } elseif ($this->userModel->isUsernameTaken($_POST['username'])) {
                $errors[] = 'Korisničko ime je zauzeto';
            }

            if (empty($_POST['email'])) {
                $errors[] = 'Email je obavezan';
            } elseif ($this->userModel->isEmailTaken($_POST['email'])) {
                $errors[] = 'Email je zauzet';
            }

            if (empty($_POST['password'])) {
                $errors[] = 'Lozinka je obavezna';
            }

            if (empty($errors)) {
                $userData = [
                    'username' => trim($_POST['username']),
                    'email' => trim($_POST['email']),
                    'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
                    'full_name' => trim($_POST['full_name'] ?? ''),
                    'role' => $_POST['role'] ?? 'user',
                    'team_id' => $_POST['team_id'] ?? null,
                    'is_active' => isset($_POST['is_active']) ? 1 : 0
                ];

                if ($this->userModel->create($userData)) {
                    $this->setFlash('Korisnik je uspešno kreiran!', 'success');
                    $this->redirect('/admin/users');
                } else {
                    $errors[] = 'Greška pri kreiranju korisnika';
                }
            }

            $data['user'] = $_POST;
            $data['errors'] = $errors;
        }

        $data['csrf_token'] = $this->generateCSRF();
        $this->render('admin/create_user', $data);
    }

    /**
     * Editovanje korisnika
     */
    public function editUser($id)
    {
        $user = $this->userModel->findById($id);

        if (!$user) {
            $this->setFlash('Korisnik nije pronađen', 'danger');
            $this->redirect('/admin/users');
        }

        $teams = $this->teamModel->findAll();

        $data = [
            'title' => 'Edituj korisnika - Admin',
            'user' => $user,
            'teams' => $teams,
            'errors' => []
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();

            $errors = [];

            if (empty($_POST['username'])) {
                $errors[] = 'Korisničko ime je obavezno';
            } elseif ($this->userModel->isUsernameTaken($_POST['username'], $id)) {
                $errors[] = 'Korisničko ime je zauzeto';
            }

            if (empty($_POST['email'])) {
                $errors[] = 'Email je obavezan';
            } elseif ($this->userModel->isEmailTaken($_POST['email'], $id)) {
                $errors[] = 'Email je zauzet';
            }

            if (empty($errors)) {
                $userData = [
                    'username' => trim($_POST['username']),
                    'email' => trim($_POST['email']),
                    'full_name' => trim($_POST['full_name'] ?? ''),
                    'role' => $_POST['role'] ?? 'user',
                    'team_id' => $_POST['team_id'] ?? null,
                    'is_active' => isset($_POST['is_active']) ? 1 : 0
                ];

                // Ažuriraj lozinku samo ako je nova uneta
                if (!empty($_POST['password'])) {
                    $userData['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
                }

                if ($this->userModel->update($id, $userData)) {
                    $this->setFlash('Korisnik je uspešno ažuriran!', 'success');
                    $this->redirect('/admin/users');
                } else {
                    $errors[] = 'Greška pri ažuriranju korisnika';
                }
            }

            $data['user'] = array_merge($user, $_POST);
            $data['errors'] = $errors;
        }

        $data['csrf_token'] = $this->generateCSRF();
        $this->render('admin/edit_user', $data);
    }

    /**
     * Brisanje korisnika
     */
    public function deleteUser($id)
    {
        // Ne dozvoli brisanje sopstvenog naloga
        if ($id == $_SESSION['user_id']) {
            $this->setFlash('Ne možete obrisati sopstveni nalog', 'danger');
            $this->redirect('/admin/users');
        }

        if ($this->userModel->delete($id)) {
            $this->setFlash('Korisnik je uspešno obrisan!', 'success');
        } else {
            $this->setFlash('Greška pri brisanju korisnika', 'danger');
        }

        $this->redirect('/admin/users');
    }

    /**
     * Upravljanje sezonama
     */
    public function seasons()
    {
        $seasons = $this->seasonModel->getAllWithStats();

        $data = [
            'title' => 'Upravljanje sezonama - Admin',
            'seasons' => $seasons
        ];

        $this->render('admin/seasons', $data);
    }

    /**
     * Kreiranje nove sezone
     */
    public function createSeason()
    {
        $data = [
            'title' => 'Kreiraj sezonu - Admin',
            'season' => [],
            'errors' => []
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();

            $errors = [];

            if (empty($_POST['name'])) {
                $errors[] = 'Naziv sezone je obavezan';
            }

            if (empty($_POST['year_start']) || empty($_POST['year_end'])) {
                $errors[] = 'Godina početka i kraja su obavezne';
            }

            if (empty($errors)) {
                $seasonData = [
                    'name' => trim($_POST['name']),
                    'year_start' => $_POST['year_start'],
                    'year_end' => $_POST['year_end'],
                    'start_date' => $_POST['start_date'] ?? null,
                    'end_date' => $_POST['end_date'] ?? null,
                    'is_active' => isset($_POST['is_active']) ? 1 : 0
                ];

                $seasonId = $this->seasonModel->create($seasonData);

                if ($seasonId) {
                    // Ako je označena kao aktivna, deaktiviraj ostale
                    if ($seasonData['is_active']) {
                        $this->seasonModel->setActiveSeason($seasonId);
                    }

                    $this->setFlash('Sezona je uspešno kreirana!', 'success');
                    $this->redirect('/admin/seasons');
                } else {
                    $errors[] = 'Greška pri kreiranju sezone';
                }
            }

            $data['season'] = $_POST;
            $data['errors'] = $errors;
        }

        $data['csrf_token'] = $this->generateCSRF();
        $this->render('admin/create_season', $data);
    }

    /**
     * Postavi aktivnu sezonu
     */
    public function setActiveSeason($id)
    {
        if ($this->seasonModel->setActiveSeason($id)) {
            $this->setFlash('Aktivna sezona je postavljena!', 'success');
        } else {
            $this->setFlash('Greška pri postavljanju aktivne sezone', 'danger');
        }

        $this->redirect('/admin/seasons');
    }

    /**
     * Sistemske postavke
     */
    public function settings()
    {
        $data = [
            'title' => 'Sistemske postavke - Admin'
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();

            // Ovde možeš dodati čuvanje postavki u config fajl ili bazu

            $this->setFlash('Postavke su sačuvane!', 'success');
            $this->redirect('/admin/settings');
        }

        $data['csrf_token'] = $this->generateCSRF();
        $this->render('admin/settings', $data);
    }

    /**
     * Backup baze podataka
     */
    public function backup()
    {
        // Jednostavan backup - export svih podataka
        $backupData = [
            'timestamp' => date('Y-m-d H:i:s'),
            'teams' => $this->teamModel->findAll(),
            'players' => $this->playerModel->findAll(),
            'matches' => $this->matchModel->findAll(),
            'users' => $this->userModel->findAll(),
            'seasons' => $this->seasonModel->findAll()
        ];

        $filename = 'backup_' . date('Y-m-d_H-i-s') . '.json';

        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo json_encode($backupData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * System info
     */
    public function systemInfo()
    {
        $data = [
            'title' => 'Informacije o sistemu - Admin',
            'php_version' => phpversion(),
            'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
            'database' => 'MySQL/MariaDB',
            'app_version' => APP_VERSION,
            'environment' => ENVIRONMENT
        ];

        $this->render('admin/system_info', $data);
    }
}
?>