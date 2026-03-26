<?php
/**
 * Players Controller
 * Upravljanje igračima
 */

class PlayersController extends Controller
{
    private $playerModel;
    private $teamModel;
    private $seasonModel;

    public function __construct()
    {
        $this->playerModel = $this->model('Player');
        $this->teamModel = $this->model('Team');
        $this->seasonModel = $this->model('Season');
    }

    /**
     * Lista svih igrača
     */
    public function index()
    {
        $activeSeason = $this->seasonModel->getActiveSeason();
        $seasonId = $activeSeason['id'] ?? null;

        // Filteri
        $search = $_GET['search'] ?? '';
        $teamId = $_GET['team_id'] ?? '';
        $position = $_GET['position'] ?? '';
        $status = $_GET['status'] ?? '';

        // Pagination
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $perPage = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $perPage;

        $params = [
            'search' => $search,
            'team_id' => $teamId,
            'position' => $position,
            'status' => $status,
            'limit' => $perPage,
            'offset' => $offset
        ];

        $players = $this->playerModel->search($params);
        $totalPlayers = $this->playerModel->count();
        $totalPages = ceil($totalPlayers / $perPage);

        // Uzmi sve timove za filter
        $teams = $this->teamModel->findAll();

        $data = [
            'title' => 'Igrači - Basketball League',
            'players' => $players,
            'teams' => $teams,
            'activeSeason' => $activeSeason,
            'filters' => $params,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalPlayers' => $totalPlayers
        ];

        $this->render('players/index', $data);
    }

    /**
     * Prikaz pojedinačnog igrača
     */
    public function viewPlayer($id)
    {
        $activeSeason = $this->seasonModel->getActiveSeason();
        $seasonId = $activeSeason['id'] ?? null;

        $player = $this->playerModel->findByIdWithDetails($id, $seasonId);

        if (!$player) {
            $this->setFlash('Igrač nije pronađen', 'danger');
            $this->redirect('/players');
        }

        // Uzmi statistiku po utakmicama
        $matchStats = $this->playerModel->getMatchStatistics($id, $seasonId, 10);

        // Uzmi trend performansi (zadnja 3 meseca)
        $performanceTrend = $this->playerModel->getPerformanceTrend($id, 3);

        $data = [
            'title' => $player['full_name'] . ' - Basketball League',
            'player' => $player,
            'matchStats' => $matchStats,
            'performanceTrend' => $performanceTrend,
            'activeSeason' => $activeSeason
        ];

        $this->render('players/view', $data);
    }

    /**
     * Kreiranje novog igrača (admin ili manager)
     */
    public function create()
    {
        $this->requireLogin();

        if (!$this->isAdmin() && !$this->isManager()) {
            $this->setFlash('Nemate ovlašćenja za dodavanje igrača', 'danger');
            $this->redirect('/players');
        }

        // Ako je manager, može dodavati samo za svoj tim
        $teams = [];
        if ($this->isAdmin()) {
            $teams = $this->teamModel->findAll();
        } elseif ($this->isManager() && isset($_SESSION['team_id'])) {
            $teams = [$this->teamModel->findById($_SESSION['team_id'])];
        }

        $data = [
            'title' => 'Dodaj novog igrača - Basketball League',
            'player' => [],
            'teams' => $teams,
            'errors' => []
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();

            $errors = $this->validatePlayerData($_POST);

            if (empty($errors)) {
                // Upload fotografije ako postoji
                $photoPath = null;
                if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
                    $photoPath = $this->uploadPlayerPhoto($_FILES['photo']);
                }

                $playerData = [
                    'team_id' => $_POST['team_id'],
                    'first_name' => trim($_POST['first_name']),
                    'last_name' => trim($_POST['last_name']),
                    'jersey_number' => $_POST['jersey_number'] ?? null,
                    'position' => $_POST['position'] ?? null,
                    'height' => $_POST['height'] ?? null,
                    'weight' => $_POST['weight'] ?? null,
                    'birth_date' => $_POST['birth_date'] ?? null,
                    'nationality' => trim($_POST['nationality'] ?? ''),
                    'photo' => $photoPath,
                    'status' => $_POST['status'] ?? 'active',
                    'contract_start' => $_POST['contract_start'] ?? null,
                    'contract_end' => $_POST['contract_end'] ?? null,
                    'is_captain' => isset($_POST['is_captain']) ? 1 : 0
                ];

                $playerId = $this->playerModel->create($playerData);

                if ($playerId) {
                    $this->setFlash('Igrač je uspešno dodat!', 'success');
                    $this->redirect('/players/view/' . $playerId);
                } else {
                    $errors[] = 'Greška pri dodavanju igrača';
                }
            }

            $data['player'] = $_POST;
            $data['errors'] = $errors;
        }

        $data['csrf_token'] = $this->generateCSRF();
        $this->render('players/create', $data);
    }

    /**
     * Editovanje igrača
     */
    public function edit($id)
    {
        $this->requireLogin();

        $player = $this->playerModel->findById($id);

        if (!$player) {
            $this->setFlash('Igrač nije pronađen', 'danger');
            $this->redirect('/players');
        }

        // Proveri prava pristupa
        if (!$this->isAdmin() && (!$this->isManager() || $_SESSION['team_id'] != $player['team_id'])) {
            $this->setFlash('Nemate ovlašćenja za editovanje ovog igrača', 'danger');
            $this->redirect('/players');
        }

        // Timovi
        $teams = [];
        if ($this->isAdmin()) {
            $teams = $this->teamModel->findAll();
        } elseif ($this->isManager() && isset($_SESSION['team_id'])) {
            $teams = [$this->teamModel->findById($_SESSION['team_id'])];
        }

        $data = [
            'title' => 'Edituj igrača - ' . $player['first_name'] . ' ' . $player['last_name'],
            'player' => $player,
            'teams' => $teams,
            'errors' => []
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();

            $errors = $this->validatePlayerData($_POST, $id);

            if (empty($errors)) {
                $playerData = [
                    'team_id' => $_POST['team_id'],
                    'first_name' => trim($_POST['first_name']),
                    'last_name' => trim($_POST['last_name']),
                    'jersey_number' => $_POST['jersey_number'] ?? null,
                    'position' => $_POST['position'] ?? null,
                    'height' => $_POST['height'] ?? null,
                    'weight' => $_POST['weight'] ?? null,
                    'birth_date' => $_POST['birth_date'] ?? null,
                    'nationality' => trim($_POST['nationality'] ?? ''),
                    'status' => $_POST['status'] ?? 'active',
                    'contract_start' => $_POST['contract_start'] ?? null,
                    'contract_end' => $_POST['contract_end'] ?? null,
                    'is_captain' => isset($_POST['is_captain']) ? 1 : 0
                ];

                // Upload nove fotografije ako postoji
                if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
                    $photoPath = $this->uploadPlayerPhoto($_FILES['photo']);
                    if ($photoPath) {
                        $playerData['photo'] = $photoPath;
                    }
                }

                if ($this->playerModel->update($id, $playerData)) {
                    $this->setFlash('Igrač je uspešno ažuriran!', 'success');
                    $this->redirect('/players/view/' . $id);
                } else {
                    $errors[] = 'Greška pri ažuriranju igrača';
                }
            }

            $data['player'] = array_merge($player, $_POST);
            $data['errors'] = $errors;
        }

        $data['csrf_token'] = $this->generateCSRF();
        $this->render('players/edit', $data);
    }

    /**
     * Brisanje igrača
     */
    public function delete($id)
    {
        $this->requireLogin();

        $player = $this->playerModel->findById($id);

        if (!$player) {
            $this->setFlash('Igrač nije pronađen', 'danger');
            $this->redirect('/players');
        }

        // Proveri prava pristupa
        if (!$this->isAdmin() && (!$this->isManager() || $_SESSION['team_id'] != $player['team_id'])) {
            $this->setFlash('Nemate ovlašćenja za brisanje ovog igrača', 'danger');
            $this->redirect('/players');
        }

        if ($this->playerModel->delete($id)) {
            $this->setFlash('Igrač je uspešno obrisan!', 'success');
        } else {
            $this->setFlash('Greška pri brisanju igrača', 'danger');
        }

        $this->redirect('/players');
    }

    /**
     * Top strelci
     */
    public function topScorers()
    {
        $activeSeason = $this->seasonModel->getActiveSeason();
        $seasonId = $activeSeason['id'] ?? null;

        $limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 20;
        $topScorers = $this->playerModel->getTopScorers($seasonId, $limit);

        $data = [
            'title' => 'Top Strelci - Basketball League',
            'players' => $topScorers,
            'activeSeason' => $activeSeason,
            'statType' => 'scorers'
        ];

        $this->render('players/top_stats', $data);
    }

    /**
     * Top asistenti
     */
    public function topAssisters()
    {
        $activeSeason = $this->seasonModel->getActiveSeason();
        $seasonId = $activeSeason['id'] ?? null;

        $limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 20;
        $topAssisters = $this->playerModel->getTopAssisters($seasonId, $limit);

        $data = [
            'title' => 'Top Asistenti - Basketball League',
            'players' => $topAssisters,
            'activeSeason' => $activeSeason,
            'statType' => 'assisters'
        ];

        $this->render('players/top_stats', $data);
    }

    /**
     * Top skakači
     */
    public function topRebounders()
    {
        $activeSeason = $this->seasonModel->getActiveSeason();
        $seasonId = $activeSeason['id'] ?? null;

        $limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 20;
        $topRebounders = $this->playerModel->getTopRebounders($seasonId, $limit);

        $data = [
            'title' => 'Top Skakači - Basketball League',
            'players' => $topRebounders,
            'activeSeason' => $activeSeason,
            'statType' => 'rebounders'
        ];

        $this->render('players/top_stats', $data);
    }

    /**
     * Uporedi igrače
     */
    public function compare()
    {
        $player1Id = $_GET['player1'] ?? null;
        $player2Id = $_GET['player2'] ?? null;

        $activeSeason = $this->seasonModel->getActiveSeason();
        $seasonId = $activeSeason['id'] ?? null;

        $comparison = null;
        if ($player1Id && $player2Id) {
            $comparison = $this->playerModel->comparePlayers($player1Id, $player2Id, $seasonId);
        }

        // Za dropdown
        $players = $this->playerModel->findAll();

        $data = [
            'title' => 'Uporedi igrače - Basketball League',
            'players' => $players,
            'comparison' => $comparison,
            'selectedPlayer1' => $player1Id,
            'selectedPlayer2' => $player2Id,
            'activeSeason' => $activeSeason
        ];

        $this->render('players/compare', $data);
    }

    /**
     * AJAX search igrača
     */
    public function search()
    {
        header('Content-Type: application/json');

        $query = $_GET['q'] ?? '';

        if (strlen($query) < 2) {
            echo json_encode([]);
            exit;
        }

        $players = $this->playerModel->search(['search' => $query, 'limit' => 10]);

        $results = array_map(function ($player) {
            return [
                'id' => $player['id'],
                'name' => $player['full_name'],
                'team' => $player['team_name'],
                'position' => $player['position'],
                'number' => $player['jersey_number']
            ];
        }, $players);

        echo json_encode($results);
        exit;
    }

    /**
     * Export igrača
     */
    public function export()
    {
        $this->requireLogin();

        $format = $_GET['format'] ?? 'json';
        $seasonId = $_GET['season_id'] ?? null;

        $data = $this->playerModel->exportData($format, $seasonId);
        $filename = 'players_export_' . date('Y-m-d') . '.' . $format;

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
     * Validacija podataka o igraču
     */
    private function validatePlayerData($data, $excludeId = null)
    {
        $errors = [];

        // Ime
        if (empty($data['first_name'])) {
            $errors[] = 'Ime je obavezno';
        }

        // Prezime
        if (empty($data['last_name'])) {
            $errors[] = 'Prezime je obavezno';
        }

        // Tim
        if (empty($data['team_id'])) {
            $errors[] = 'Tim je obavezan';
        }

        // Broj dresa
        if (!empty($data['jersey_number']) && !empty($data['team_id'])) {
            if ($this->playerModel->isJerseyNumberTaken($data['team_id'], $data['jersey_number'], $excludeId)) {
                $errors[] = 'Broj dresa je već zauzet u ovom timu';
            }
        }

        // Visina
        if (!empty($data['height'])) {
            if (!is_numeric($data['height']) || $data['height'] < 150 || $data['height'] > 250) {
                $errors[] = 'Visina mora biti između 150 i 250 cm';
            }
        }

        // Težina
        if (!empty($data['weight'])) {
            if (!is_numeric($data['weight']) || $data['weight'] < 50 || $data['weight'] > 200) {
                $errors[] = 'Težina mora biti između 50 i 200 kg';
            }
        }

        return $errors;
    }

    /**
     * Upload fotografije igrača
     */
    private function uploadPlayerPhoto($file)
    {
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        $maxSize = 5 * 1024 * 1024; // 5MB

        if (!in_array($file['type'], $allowedTypes)) {
            return null;
        }

        if ($file['size'] > $maxSize) {
            return null;
        }

        if (!is_dir(PLAYER_PHOTO_PATH)) {
            mkdir(PLAYER_PHOTO_PATH, 0755, true);
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'player_' . uniqid() . '.' . $extension;
        $destination = PLAYER_PHOTO_PATH . '/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return 'uploads/players/' . $filename;
        }

        return null;
    }
}
?>