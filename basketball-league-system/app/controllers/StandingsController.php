<?php
/**
 * Standings Controller
 * Prikaz tabele - rangiranje timova
 */

class StandingsController extends Controller
{
    private $teamModel;
    private $seasonModel;

    public function __construct()
    {
        $this->teamModel = $this->model('Team');
        $this->seasonModel = $this->model('Season');
    }

    /**
     * Prikaz tabele
     */
    public function index()
    {
        $seasonId = $_GET['season_id'] ?? null;

        if (!$seasonId) {
            $activeSeason = $this->seasonModel->getActiveSeason();
            $seasonId = $activeSeason['id'] ?? null;
        } else {
            $activeSeason = $this->seasonModel->findById($seasonId);
        }

        // Uzmi timove sa statistikama
        $teams = $this->teamModel->getAllWithStats($seasonId);

        // Sortiraj po win percentage, pa po win-loss razlici
        usort($teams, function ($a, $b) {
            if ($a['win_percentage'] != $b['win_percentage']) {
                return $b['win_percentage'] <=> $a['win_percentage'];
            }
            // Ako je win percentage isti, sortiraj po point differential
            $diffA = $a['points_for'] - $a['points_against'];
            $diffB = $b['points_for'] - $b['points_against'];
            return $diffB <=> $diffA;
        });

        // Dodaj poziciju
        $position = 1;
        foreach ($teams as &$team) {
            $team['position'] = $position++;

            // Izračunaj proseke
            $totalGames = $team['wins'] + $team['losses'];
            if ($totalGames > 0) {
                $team['ppg'] = round($team['points_for'] / $totalGames, 1);
                $team['oppg'] = round($team['points_against'] / $totalGames, 1);
                $team['diff'] = round(($team['points_for'] - $team['points_against']) / $totalGames, 1);
            } else {
                $team['ppg'] = 0;
                $team['oppg'] = 0;
                $team['diff'] = 0;
            }
        }

        // Sve sezone za dropdown
        $seasons = $this->seasonModel->findAll();

        $data = [
            'title' => 'Tabela - Basketball League',
            'teams' => $teams,
            'activeSeason' => $activeSeason,
            'seasons' => $seasons
        ];

        $this->render('standings/index', $data);
    }
}
?>