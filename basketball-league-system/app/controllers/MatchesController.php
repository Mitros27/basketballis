<?php
/**
 * Matches Controller
 * Upravljanje utakmicama
 */

class MatchesController extends Controller
{
    private $matchModel;
    private $teamModel;
    private $seasonModel;
    private $playerModel;
    private $playerStatModel;

    public function __construct()
    {
        $this->matchModel = $this->model('MatchModel');
        $this->teamModel = $this->model('Team');
        $this->seasonModel = $this->model('Season');
        $this->playerModel = $this->model('Player');
        $this->playerStatModel = $this->model('PlayerStatistic');
    }

    /**
     * Lista utakmica
     */
    public function index()
    {
        $activeSeason = $this->seasonModel->getActiveSeason();
        $seasonId = $activeSeason['id'] ?? null;

        // Filteri
        $status = $_GET['status'] ?? '';
        $teamId = $_GET['team_id'] ?? '';
        $round = $_GET['round'] ?? '';
        $dateFrom = $_GET['date_from'] ?? '';
        $dateTo = $_GET['date_to'] ?? '';

        // Pagination
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $perPage = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $perPage;

        $params = [
            'season_id' => $seasonId,
            'status' => $status,
            'team_id' => $teamId,
            'round' => $round,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'limit' => $perPage,
            'offset' => $offset,
            'order_by' => 'match_date',
            'order_dir' => 'DESC'
        ];

        $matches = $this->matchModel->filter($params);
        $totalMatches = $this->matchModel->count(['season_id' => $seasonId]);
        $totalPages = ceil($totalMatches / $perPage);

        // Live utakmice
        $liveMatches = $this->matchModel->getLiveMatches();

        // Timovi za filter
        $teams = $this->teamModel->findAll();

        $data = [
            'title' => 'Utakmice - Basketball League',
            'matches' => $matches,
            'liveMatches' => $liveMatches,
            'teams' => $teams,
            'activeSeason' => $activeSeason,
            'filters' => $params,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalMatches' => $totalMatches
        ];

        $this->render('matches/index', $data);
    }

    /**
     * Prikaz pojedinačne utakmice
     */
    public function viewMatch($id)
    {
        $match = $this->matchModel->findByIdWithDetails($id);

        if (!$match) {
            $this->setFlash('Utakmica nije pronađena', 'danger');
            $this->redirect('/matches');
        }

        // Uzmi statistiku igrača
        $playerStats = [];
        if ($match['status'] === 'finished' || $match['status'] === 'live') {
            $playerStats = $this->matchModel->getPlayersStatistics($id);
        }

        // Head-to-head statistika
        $h2h = $this->teamModel->getHeadToHead(
            $match['home_team_id'],
            $match['away_team_id'],
            $match['season_id']
        );

        $data = [
            'title' => $match['home_team_name'] . ' vs ' . $match['away_team_name'],
            'match' => $match,
            'playerStats' => $playerStats,
            'h2h' => $h2h
        ];

        $this->render('matches/view', $data);
    }

    /**
     * Kreiranje nove utakmice (admin)
     */
    public function create()
    {
        $this->requireAdmin();

        $seasons = $this->seasonModel->findAll();
        $teams = $this->teamModel->findAll();

        $data = [
            'title' => 'Zakaži utakmicu - Basketball League',
            'match' => [],
            'seasons' => $seasons,
            'teams' => $teams,
            'errors' => []
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();

            $errors = $this->validateMatchData($_POST);

            if (empty($errors)) {
                $matchData = [
                    'season_id' => $_POST['season_id'],
                    'home_team_id' => $_POST['home_team_id'],
                    'away_team_id' => $_POST['away_team_id'],
                    'match_date' => $_POST['match_date'],
                    'round' => $_POST['round'] ?? null,
                    'venue' => trim($_POST['venue'] ?? ''),
                    'referee' => trim($_POST['referee'] ?? ''),
                    'status' => 'scheduled'
                ];

                $matchId = $this->matchModel->create($matchData);

                if ($matchId) {
                    $this->setFlash('Utakmica je uspešno zakazana!', 'success');
                    $this->redirect('/matches/view/' . $matchId);
                } else {
                    $errors[] = 'Greška pri zakazivanju utakmice';
                }
            }

            $data['match'] = $_POST;
            $data['errors'] = $errors;
        }

        $data['csrf_token'] = $this->generateCSRF();
        $this->render('matches/create', $data);
    }

    /**
     * Editovanje utakmice (admin)
     */
    public function edit($id)
    {
        $this->requireAdmin();

        $match = $this->matchModel->findById($id);

        if (!$match) {
            $this->setFlash('Utakmica nije pronađena', 'danger');
            $this->redirect('/matches');
        }

        $seasons = $this->seasonModel->findAll();
        $teams = $this->teamModel->findAll();

        $data = [
            'title' => 'Edituj utakmicu - Basketball League',
            'match' => $match,
            'seasons' => $seasons,
            'teams' => $teams,
            'errors' => []
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();

            $errors = $this->validateMatchData($_POST, $id);

            if (empty($errors)) {
                $matchData = [
                    'season_id' => $_POST['season_id'],
                    'home_team_id' => $_POST['home_team_id'],
                    'away_team_id' => $_POST['away_team_id'],
                    'match_date' => $_POST['match_date'],
                    'round' => $_POST['round'] ?? null,
                    'venue' => trim($_POST['venue'] ?? ''),
                    'referee' => trim($_POST['referee'] ?? ''),
                    'attendance' => $_POST['attendance'] ?? null,
                    'notes' => trim($_POST['notes'] ?? '')
                ];

                // Ako je utakmica završena, dodaj rezultat
                if (isset($_POST['home_team_score']) && isset($_POST['away_team_score'])) {
                    $matchData['home_team_score'] = $_POST['home_team_score'];
                    $matchData['away_team_score'] = $_POST['away_team_score'];
                    $matchData['status'] = $_POST['status'] ?? 'finished';
                }

                if ($this->matchModel->update($id, $matchData)) {
                    $this->setFlash('Utakmica je uspešno ažurirana!', 'success');
                    $this->redirect('/matches/view/' . $id);
                } else {
                    $errors[] = 'Greška pri ažuriranju utakmice';
                }
            }

            $data['match'] = array_merge($match, $_POST);
            $data['errors'] = $errors;
        }

        $data['csrf_token'] = $this->generateCSRF();
        $this->render('matches/edit', $data);
    }

    /**
     * Brisanje utakmice (admin)
     */
    public function delete($id)
    {
        $this->requireAdmin();

        $match = $this->matchModel->findById($id);

        if (!$match) {
            $this->setFlash('Utakmica nije pronađena', 'danger');
            $this->redirect('/matches');
        }

        if ($this->matchModel->delete($id)) {
            $this->setFlash('Utakmica je uspešno obrisana!', 'success');
        } else {
            $this->setFlash('Greška pri brisanju utakmice', 'danger');
        }

        $this->redirect('/matches');
    }

    /**
     * Live praćenje utakmice
     */
    public function live($id)
    {
        $this->requireLogin();

        $match = $this->matchModel->findByIdWithDetails($id);

        if (!$match) {
            $this->setFlash('Utakmica nije pronađena', 'danger');
            $this->redirect('/matches');
        }

        // Proveri da li je admin
        if (!$this->isAdmin()) {
            $this->setFlash('Samo admin može pratiti live rezultate', 'danger');
            $this->redirect('/matches/view/' . $id);
        }

        // Uzmi igrače oba tima
        $homePlayers = $this->teamModel->getPlayers($match['home_team_id'], 'active');
        $awayPlayers = $this->teamModel->getPlayers($match['away_team_id'], 'active');

        // Trenutna statistika
        $playerStats = $this->matchModel->getPlayersStatistics($id);

        $data = [
            'title' => 'Live - ' . $match['home_team_name'] . ' vs ' . $match['away_team_name'],
            'match' => $match,
            'homePlayers' => $homePlayers,
            'awayPlayers' => $awayPlayers,
            'playerStats' => $playerStats
        ];

        $this->render('matches/live', $data);
    }

    /**
     * AJAX - Ažuriraj rezultat
     */
    public function updateScore()
    {
        $this->requireAdmin();
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            exit;
        }

        $matchId = $_POST['match_id'] ?? null;
        $homeScore = $_POST['home_score'] ?? null;
        $awayScore = $_POST['away_score'] ?? null;
        $status = $_POST['status'] ?? 'live';

        if (!$matchId || $homeScore === null || $awayScore === null) {
            echo json_encode(['success' => false, 'message' => 'Missing parameters']);
            exit;
        }

        if ($this->matchModel->updateScore($matchId, $homeScore, $awayScore, $status)) {
            echo json_encode(['success' => true, 'message' => 'Rezultat ažuriran']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Greška pri ažuriranju']);
        }
        exit;
    }

    /**
     * AJAX - Dodaj/ažuriraj statistiku igrača
     */
    public function updatePlayerStats()
    {
        $this->requireAdmin();
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            exit;
        }

        $data = [
            'match_id' => $_POST['match_id'] ?? null,
            'player_id' => $_POST['player_id'] ?? null,
            'minutes_played' => $_POST['minutes'] ?? 0,
            'points' => $_POST['points'] ?? 0,
            'rebounds' => $_POST['rebounds'] ?? 0,
            'assists' => $_POST['assists'] ?? 0,
            'steals' => $_POST['steals'] ?? 0,
            'blocks' => $_POST['blocks'] ?? 0,
            'turnovers' => $_POST['turnovers'] ?? 0,
            'fouls' => $_POST['fouls'] ?? 0,
            'field_goals_made' => $_POST['fgm'] ?? 0,
            'field_goals_attempted' => $_POST['fga'] ?? 0,
            'three_pointers_made' => $_POST['tpm'] ?? 0,
            'three_pointers_attempted' => $_POST['tpa'] ?? 0,
            'free_throws_made' => $_POST['ftm'] ?? 0,
            'free_throws_attempted' => $_POST['fta'] ?? 0,
            'is_starter' => $_POST['is_starter'] ?? 0
        ];

        if ($this->playerStatModel->addMatchStatistic($data)) {
            echo json_encode(['success' => true, 'message' => 'Statistika ažurirana']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Greška pri ažuriranju']);
        }
        exit;
    }

    /**
     * Utakmice po kolu
     */
    public function round($round)
    {
        $activeSeason = $this->seasonModel->getActiveSeason();
        $seasonId = $activeSeason['id'] ?? null;

        $matches = $this->matchModel->getByRound($seasonId, $round);

        $data = [
            'title' => "Kolo $round - Basketball League",
            'matches' => $matches,
            'round' => $round,
            'activeSeason' => $activeSeason
        ];

        $this->render('matches/round', $data);
    }

    /**
     * Export utakmica
     */
    public function export()
    {
        $this->requireLogin();

        $format = $_GET['format'] ?? 'json';
        $seasonId = $_GET['season_id'] ?? null;

        $data = $this->matchModel->exportData($format, $seasonId);
        $filename = 'matches_export_' . date('Y-m-d') . '.' . $format;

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
     * Validacija podataka o utakmici
     */
    private function validateMatchData($data, $excludeId = null)
    {
        $errors = [];

        // Sezona
        if (empty($data['season_id'])) {
            $errors[] = 'Sezona je obavezna';
        }

        // Timovi
        if (empty($data['home_team_id'])) {
            $errors[] = 'Domaćin je obavezan';
        }

        if (empty($data['away_team_id'])) {
            $errors[] = 'Gost je obavezan';
        }

        if (!empty($data['home_team_id']) && !empty($data['away_team_id'])) {
            if ($data['home_team_id'] == $data['away_team_id']) {
                $errors[] = 'Tim ne može igrati sam protiv sebe';
            }
        }

        // Datum
        if (empty($data['match_date'])) {
            $errors[] = 'Datum utakmice je obavezan';
        }

        return $errors;
    }
}
?>