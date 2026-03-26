<?php
/**
 * Teams Controller
 * Upravljanje timovima
 */

class TeamsController extends Controller
{
    private $teamModel;
    private $playerModel;
    private $seasonModel;

    public function __construct()
    {
        $this->teamModel = $this->model('Team');
        $this->playerModel = $this->model('Player');
        $this->seasonModel = $this->model('Season');
    }

    /**
     * Lista svih timova
     */
    public function index()
    {
        // Uzmi aktivnu sezonu
        $activeSeason = $this->seasonModel->getActiveSeason();
        $seasonId = $activeSeason['id'] ?? null;

        // Search parametri
        $search = $_GET['search'] ?? '';
        $city = $_GET['city'] ?? '';
        $orderBy = $_GET['order_by'] ?? 'name';
        $orderDir = $_GET['order_dir'] ?? 'ASC';

        // Pagination
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $perPage = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $perPage;

        // Search parametri
        $params = [
            'search' => $search,
            'city' => $city,
            'order_by' => $orderBy,
            'order_dir' => $orderDir,
            'limit' => $perPage,
            'offset' => $offset
        ];

        if (!empty($search) || !empty($city)) {
            $teams = $this->teamModel->search($params);
            $totalTeams = $this->teamModel->count();
        } else {
            $teams = $this->teamModel->getAllWithStats($seasonId);
            $totalTeams = count($teams);

            // Manual pagination for getAllWithStats
            $teams = array_slice($teams, $offset, $perPage);
        }

        $totalPages = ceil($totalTeams / $perPage);

        $data = [
            'title' => 'Timovi - Basketball League',
            'teams' => $teams,
            'activeSeason' => $activeSeason,
            'search' => $search,
            'city' => $city,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalTeams' => $totalTeams
        ];

        $this->render('teams/index', $data);
    }

    /**
     * Prikaz pojedinačnog tima
     */
    public function viewTeam($id)
    {
        // Uzmi aktivnu sezonu
        $activeSeason = $this->seasonModel->getActiveSeason();
        $seasonId = $activeSeason['id'] ?? null;

        // Uzmi tim sa detaljima
        $team = $this->teamModel->findByIdWithDetails($id, $seasonId);

        if (!$team) {
            $this->setFlash('Tim nije pronađen', 'danger');
            $this->redirect('/teams');
        }

        // Uzmi igrače tima
        $players = $this->teamModel->getPlayers($id);

        // Uzmi formu tima (poslednjih 5 utakmica)
        $form = $this->teamModel->getTeamForm($id, 5, $seasonId);

        // Uzmi predstojeće utakmice
        $upcomingMatches = $this->teamModel->getUpcomingMatches($id, 5);

        $data = [
            'title' => $team['name'] . ' - Basketball League',
            'team' => $team,
            'players' => $players,
            'form' => $form,
            'upcomingMatches' => $upcomingMatches,
            'activeSeason' => $activeSeason
        ];

        $this->render('teams/view', $data);
    }

    /**
     * Kreiranje novog tima (samo admin)
     */
    public function create()
    {
        $this->requireAdmin();

        $data = [
            'title' => 'Kreiraj novi tim - Basketball League',
            'team' => [],
            'errors' => []
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();

            // Validacija
            $errors = $this->validateTeamData($_POST);

            if (empty($errors)) {
                // Upload loga ako postoji
                $logoPath = null;
                if (isset($_FILES['logo']) && $_FILES['logo']['error'] === 0) {
                    $logoPath = $this->uploadTeamLogo($_FILES['logo']);
                }

                $teamData = [
                    'name' => trim($_POST['name']),
                    'short_name' => trim($_POST['short_name']),
                    'city' => trim($_POST['city']),
                    'founded_year' => $_POST['founded_year'] ?? null,
                    'arena' => trim($_POST['arena'] ?? ''),
                    'capacity' => $_POST['capacity'] ?? null,
                    'coach' => trim($_POST['coach'] ?? ''),
                    'website' => trim($_POST['website'] ?? ''),
                    'logo' => $logoPath
                ];

                $teamId = $this->teamModel->create($teamData);

                if ($teamId) {
                    $this->setFlash('Tim je uspešno kreiran!', 'success');
                    $this->redirect('/teams/view/' . $teamId);
                } else {
                    $errors[] = 'Greška pri kreiranju tima';
                }
            }

            $data['team'] = $_POST;
            $data['errors'] = $errors;
        }

        $data['csrf_token'] = $this->generateCSRF();
        $this->render('teams/create', $data);
    }

    /**
     * Editovanje tima (admin ili manager tima)
     */
    public function edit($id)
    {
        $this->requireLogin();

        $team = $this->teamModel->findById($id);

        if (!$team) {
            $this->setFlash('Tim nije pronađen', 'danger');
            $this->redirect('/teams');
        }

        // Proveri prava pristupa
        if (!$this->isAdmin() && (!$this->isManager() || $_SESSION['team_id'] != $id)) {
            $this->setFlash('Nemate ovlašćenja za editovanje ovog tima', 'danger');
            $this->redirect('/teams');
        }

        $data = [
            'title' => 'Edituj tim - ' . $team['name'],
            'team' => $team,
            'errors' => []
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();

            $errors = $this->validateTeamData($_POST, $id);

            if (empty($errors)) {
                $teamData = [
                    'name' => trim($_POST['name']),
                    'short_name' => trim($_POST['short_name']),
                    'city' => trim($_POST['city']),
                    'founded_year' => $_POST['founded_year'] ?? null,
                    'arena' => trim($_POST['arena'] ?? ''),
                    'capacity' => $_POST['capacity'] ?? null,
                    'coach' => trim($_POST['coach'] ?? ''),
                    'website' => trim($_POST['website'] ?? '')
                ];

                // Upload novog loga ako postoji
                if (isset($_FILES['logo']) && $_FILES['logo']['error'] === 0) {
                    $logoPath = $this->uploadTeamLogo($_FILES['logo']);
                    if ($logoPath) {
                        $teamData['logo'] = $logoPath;
                    }
                }

                if ($this->teamModel->update($id, $teamData)) {
                    $this->setFlash('Tim je uspešno ažuriran!', 'success');
                    $this->redirect('/teams/view/' . $id);
                } else {
                    $errors[] = 'Greška pri ažuriranju tima';
                }
            }

            $data['team'] = array_merge($team, $_POST);
            $data['errors'] = $errors;
        }

        $data['csrf_token'] = $this->generateCSRF();
        $this->render('teams/edit', $data);
    }

    /**
     * Brisanje tima (samo admin)
     */
    public function delete($id)
    {
        $this->requireAdmin();

        $team = $this->teamModel->findById($id);

        if (!$team) {
            $this->setFlash('Tim nije pronađen', 'danger');
            $this->redirect('/teams');
        }

        // Proveri da li ima igrača
        $players = $this->teamModel->getPlayers($id);

        if (count($players) > 0) {
            $this->setFlash('Ne možete obrisati tim koji ima igrače. Prvo obrišite ili premestite sve igrače.', 'danger');
            $this->redirect('/teams/view/' . $id);
        }

        if ($this->teamModel->delete($id)) {
            $this->setFlash('Tim je uspešno obrisan!', 'success');
        } else {
            $this->setFlash('Greška pri brisanju tima', 'danger');
        }

        $this->redirect('/teams');
    }

    /**
     * AJAX - Search timova
     */
    public function search()
    {
        header('Content-Type: application/json');

        $query = $_GET['q'] ?? '';

        if (strlen($query) < 2) {
            echo json_encode([]);
            exit;
        }

        $teams = $this->teamModel->search(['search' => $query, 'limit' => 10]);

        $results = array_map(function ($team) {
            return [
                'id' => $team['id'],
                'name' => $team['name'],
                'city' => $team['city'],
                'logo' => $team['logo']
            ];
        }, $teams);

        echo json_encode($results);
        exit;
    }

    /**
     * Export timova
     */
    public function export()
    {
        $this->requireLogin();

        $format = $_GET['format'] ?? 'json';
        $seasonId = $_GET['season_id'] ?? null;

        $data = $this->teamModel->exportData($format, $seasonId);
        $filename = 'teams_export_' . date('Y-m-d') . '.' . $format;

        switch ($format) {
            case 'json':
                header('Content-Type: application/json');
                header('Content-Disposition: attachment; filename="' . $filename . '"');
                echo $data;
                break;

            case 'xml':
                header('Content-Type: application/xml');
                header('Content-Disposition: attachment; filename="' . $filename . '"');
                echo $data;
                break;

            case 'csv':
                header('Content-Type: text/csv');
                header('Content-Disposition: attachment; filename="' . $filename . '"');
                echo $data;
                break;
        }

        exit;
    }

    /**
     * Validacija podataka o timu
     */
    private function validateTeamData($data, $excludeId = null)
    {
        $errors = [];

        // Ime tima
        if (empty($data['name'])) {
            $errors[] = 'Ime tima je obavezno';
        } elseif (strlen($data['name']) < 3) {
            $errors[] = 'Ime tima mora imati najmanje 3 karaktera';
        } elseif ($this->teamModel->isNameTaken($data['name'], $excludeId)) {
            $errors[] = 'Tim sa ovim imenom već postoji';
        }

        // Kratko ime
        if (empty($data['short_name'])) {
            $errors[] = 'Kratko ime je obavezno';
        } elseif (strlen($data['short_name']) > 10) {
            $errors[] = 'Kratko ime može imati maksimalno 10 karaktera';
        }

        // Grad
        if (empty($data['city'])) {
            $errors[] = 'Grad je obavezan';
        }

        // Godina osnivanja
        if (!empty($data['founded_year'])) {
            $year = (int) $data['founded_year'];
            if ($year < 1900 || $year > date('Y')) {
                $errors[] = 'Neispravna godina osnivanja';
            }
        }

        // Kapacitet
        if (!empty($data['capacity'])) {
            if (!is_numeric($data['capacity']) || $data['capacity'] < 0) {
                $errors[] = 'Kapacitet mora biti pozitivan broj';
            }
        }

        return $errors;
    }

    /**
     * Upload logo tima
     */
    private function uploadTeamLogo($file)
    {
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $maxSize = 5 * 1024 * 1024; // 5MB

        if (!in_array($file['type'], $allowedTypes)) {
            return null;
        }

        if ($file['size'] > $maxSize) {
            return null;
        }

        // Kreiraj upload direktorijum ako ne postoji
        if (!is_dir(TEAM_LOGO_PATH)) {
            mkdir(TEAM_LOGO_PATH, 0755, true);
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'team_' . uniqid() . '.' . $extension;
        $destination = TEAM_LOGO_PATH . '/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return 'uploads/teams/' . $filename;
        }

        return null;
    }
}
?>