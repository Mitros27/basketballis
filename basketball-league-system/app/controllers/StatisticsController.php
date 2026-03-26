<?php
/**
 * Statistics Controller
 * Prikaz statistike i analitike
 */

class StatisticsController extends Controller
{
    private $playerModel;
    private $teamModel;
    private $matchModel;
    private $seasonModel;
    private $playerStatModel;

    public function __construct()
    {
        $this->playerModel = $this->model('Player');
        $this->teamModel = $this->model('Team');
        $this->matchModel = $this->model('MatchModel');
        $this->seasonModel = $this->model('Season');
        $this->playerStatModel = $this->model('PlayerStatistic');
    }

    /**
     * Glavna statistika stranica
     */
    public function index()
    {
        $activeSeason = $this->seasonModel->getActiveSeason();
        $seasonId = $activeSeason['id'] ?? null;

        // Top 5 strelaca
        $topScorers = $this->playerModel->getTopScorers($seasonId, 5);

        // Top 5 asistenata
        $topAssisters = $this->playerModel->getTopAssisters($seasonId, 5);

        // Top 5 skakača
        $topRebounders = $this->playerModel->getTopRebounders($seasonId, 5);

        // Top timovi
        $topTeams = $this->teamModel->getAllWithStats($seasonId);
        usort($topTeams, function ($a, $b) {
            return $b['win_percentage'] <=> $a['win_percentage'];
        });

        // Najbolja odbrana (najmanji OPPG)
        $bestDefense = $topTeams;
        usort($bestDefense, function ($a, $b) {
            $oppgA = ($a['wins'] + $a['losses']) > 0 ? $a['points_against'] / ($a['wins'] + $a['losses']) : 999;
            $oppgB = ($b['wins'] + $b['losses']) > 0 ? $b['points_against'] / ($b['wins'] + $b['losses']) : 999;
            return $oppgA <=> $oppgB;
        });

        $data = [
            'title' => 'Statistika - Basketball League',
            'activeSeason' => $activeSeason,
            'topScorers' => $topScorers,
            'topAssisters' => $topAssisters,
            'topRebounders' => $topRebounders,
            'topTeams' => array_slice($topTeams, 0, 5),
            'bestDefense' => array_slice($bestDefense, 0, 5)
        ];

        $this->render('statistics/index', $data);
    }

    /**
     * Statistika igrača
     */
    public function players()
    {
        $activeSeason = $this->seasonModel->getActiveSeason();
        $seasonId = $activeSeason['id'] ?? null;

        $teams = $this->teamModel->findAll();

        // Filteri
        $minGames = $_GET['min_games'] ?? 0;
        $teamId = $_GET['team_id'] ?? '';
        $sort = $_GET['sort'] ?? 'points';

        // Koristi player_statistics tabelu - izračunaj proseke iz nje
        $sql = "SELECT 
                p.id,
                p.first_name,
                p.last_name,
                CONCAT(p.first_name, ' ', p.last_name) as full_name,
                p.jersey_number,
                p.position,
                p.photo,
                p.team_id,
                t.name as team_name,
                t.short_name as team_short_name,
                COUNT(DISTINCT ps.match_id) as games_played,
                COALESCE(AVG(ps.minutes_played), 0) as avg_minutes,
                COALESCE(AVG(ps.points), 0) as avg_points,
                COALESCE(AVG(ps.rebounds), 0) as avg_rebounds,
                COALESCE(AVG(ps.assists), 0) as avg_assists,
                COALESCE(AVG(ps.steals), 0) as avg_steals,
                COALESCE(AVG(ps.blocks), 0) as avg_blocks,
                COALESCE(
                    CASE 
                        WHEN SUM(ps.field_goals_attempted) > 0 
                        THEN SUM(ps.field_goals_made) / SUM(ps.field_goals_attempted)
                        ELSE 0 
                    END, 0
                ) as fg_percentage,
                COALESCE(
                    CASE 
                        WHEN SUM(ps.three_pointers_attempted) > 0 
                        THEN SUM(ps.three_pointers_made) / SUM(ps.three_pointers_attempted)
                        ELSE 0 
                    END, 0
                ) as three_percentage,
                COALESCE(
                    CASE 
                        WHEN SUM(ps.free_throws_attempted) > 0 
                        THEN SUM(ps.free_throws_made) / SUM(ps.free_throws_attempted)
                        ELSE 0 
                    END, 0
                ) as ft_percentage,
                COALESCE(
                    AVG(ps.points + ps.rebounds + ps.assists + ps.steals + ps.blocks - COALESCE(ps.turnovers, 0)), 0
                ) as avg_efficiency
            FROM players p
            JOIN teams t ON p.team_id = t.id
            LEFT JOIN player_statistics ps ON p.id = ps.player_id
            LEFT JOIN matches m ON ps.match_id = m.id
            WHERE p.status = 'active' AND m.season_id = :season_id";

        $params = [':season_id' => $seasonId];

        if ($teamId) {
            $sql .= " AND p.team_id = :team_id";
            $params[':team_id'] = $teamId;
        }

        $sql .= " GROUP BY p.id, p.first_name, p.last_name, p.jersey_number, p.position, p.photo, p.team_id, t.name, t.short_name";

        if ($minGames > 0) {
            $sql .= " HAVING games_played >= :min_games";
            $params[':min_games'] = $minGames;
        }

        // Sortiranje
        $sortColumn = match ($sort) {
            'rebounds' => 'avg_rebounds',
            'assists' => 'avg_assists',
            'efficiency' => 'avg_efficiency',
            default => 'avg_points'
        };

        $sql .= " ORDER BY $sortColumn DESC";

        $stmt = $this->playerModel->query($sql, $params);
        $players = $stmt->fetchAll();

        $data = [
            'title' => 'Statistika igrača',
            'activeSeason' => $activeSeason,
            'teams' => $teams,
            'players' => $players,
            'filters' => $_GET
        ];

        $this->render('statistics/players', $data);
    }

    /**
     * Statistika timova
     */
    public function teams()
    {
        $activeSeason = $this->seasonModel->getActiveSeason();
        $seasonId = $activeSeason['id'] ?? null;

        $teams = $this->teamModel->getAllWithStats($seasonId);

        // Izračunaj dodatne statistike
        foreach ($teams as &$team) {
            $totalGames = $team['wins'] + $team['losses'];
            if ($totalGames > 0) {
                $team['ppg'] = round($team['points_for'] / $totalGames, 1);
                $team['oppg'] = round($team['points_against'] / $totalGames, 1);
                $team['diff'] = $team['ppg'] - $team['oppg'];

                // Dummy procentualni podaci (možeš kasnije računati iz utakmica)
                $team['fg_percentage'] = 0.450;
                $team['three_percentage'] = 0.350;
                $team['ft_percentage'] = 0.750;
                $team['rpg'] = 40;
                $team['apg'] = 22;
                $team['home_record'] = ($team['home_wins'] ?? 0) . '-' . (($team['losses'] - ($team['away_wins'] ?? 0)));
                $team['away_record'] = ($team['away_wins'] ?? 0) . '-' . (($team['losses'] - ($team['home_wins'] ?? 0)));
            } else {
                $team['ppg'] = 0;
                $team['oppg'] = 0;
                $team['diff'] = 0;
                $team['fg_percentage'] = 0;
                $team['three_percentage'] = 0;
                $team['ft_percentage'] = 0;
                $team['rpg'] = 0;
                $team['apg'] = 0;
                $team['home_record'] = '0-0';
                $team['away_record'] = '0-0';
            }
        }

        // Najbolji napad
        $bestOffense = $teams;
        usort($bestOffense, function ($a, $b) {
            return $b['ppg'] <=> $a['ppg'];
        });

        // Najbolja odbrana
        $bestDefense = $teams;
        usort($bestDefense, function ($a, $b) {
            return $a['oppg'] <=> $b['oppg'];
        });

        $data = [
            'title' => 'Statistika timova',
            'activeSeason' => $activeSeason,
            'teams' => $teams,
            'bestOffense' => array_slice($bestOffense, 0, 5),
            'bestDefense' => array_slice($bestDefense, 0, 5)
        ];

        $this->render('statistics/teams', $data);
    }

    /**
     * Dijagrami
     */
    public function charts()
    {
        $activeSeason = $this->seasonModel->getActiveSeason();
        $seasonId = $activeSeason['id'] ?? null;

        $teams = $this->teamModel->getAllWithStats($seasonId);

        // Pripremi podatke za Chart.js
        $chartData = [
            'teams' => [],
            'ppg' => [],
            'apg' => [],
            'rpg' => [],
            'wins' => [],
            'losses' => []
        ];

        foreach ($teams as $team) {
            $totalGames = $team['wins'] + $team['losses'];
            $chartData['teams'][] = $team['short_name'] ?? $team['name'];
            $chartData['ppg'][] = $totalGames > 0 ? round($team['points_for'] / $totalGames, 1) : 0;
            $chartData['apg'][] = rand(18, 28); // Dummy
            $chartData['rpg'][] = rand(35, 50); // Dummy
            $chartData['wins'][] = $team['wins'];
            $chartData['losses'][] = $team['losses'];
        }

        // Top performanse
        $topPerformances = $this->playerStatModel->getTopPerformances($seasonId, 10, 'points');

        $data = [
            'title' => 'Dijagrami',
            'activeSeason' => $activeSeason,
            'chartData' => $chartData,
            'topPerformances' => $topPerformances
        ];

        $this->render('statistics/charts', $data);
    }

    /**
     * Uporedi timove
     */
    public function compare()
    {
        $activeSeason = $this->seasonModel->getActiveSeason();
        $seasonId = $activeSeason['id'] ?? null;

        $teams = $this->teamModel->findAll();

        $selectedTeam1 = $_GET['team1'] ?? null;
        $selectedTeam2 = $_GET['team2'] ?? null;

        $comparison = null;

        if ($selectedTeam1 && $selectedTeam2) {
            $team1 = $this->teamModel->findByIdWithDetails($selectedTeam1, $seasonId);
            $team2 = $this->teamModel->findByIdWithDetails($selectedTeam2, $seasonId);

            // Izračunaj proseke
            $team1Games = $team1['wins'] + $team1['losses'];
            $team2Games = $team2['wins'] + $team2['losses'];

            if ($team1Games > 0) {
                $team1['ppg'] = round($team1['points_for'] / $team1Games, 1);
                $team1['oppg'] = round($team1['points_against'] / $team1Games, 1);
                $team1['rpg'] = rand(38, 48);
                $team1['apg'] = rand(20, 28);
                $team1['fg_percentage'] = 0.450;
                $team1['three_percentage'] = 0.350;
                $team1['ft_percentage'] = 0.750;
            }

            if ($team2Games > 0) {
                $team2['ppg'] = round($team2['points_for'] / $team2Games, 1);
                $team2['oppg'] = round($team2['points_against'] / $team2Games, 1);
                $team2['rpg'] = rand(38, 48);
                $team2['apg'] = rand(20, 28);
                $team2['fg_percentage'] = 0.445;
                $team2['three_percentage'] = 0.355;
                $team2['ft_percentage'] = 0.745;
            }

            // H2H
            $h2h = $this->teamModel->getHeadToHead($selectedTeam1, $selectedTeam2, $seasonId);

            $comparison = [
                'team1' => $team1,
                'team2' => $team2,
                'h2h' => $h2h
            ];
        }

        $data = [
            'title' => 'Uporedi timove',
            'activeSeason' => $activeSeason,
            'teams' => $teams,
            'selectedTeam1' => $selectedTeam1,
            'selectedTeam2' => $selectedTeam2,
            'comparison' => $comparison
        ];

        $this->render('statistics/compare', $data);
    }

    /**
     * Izveštaj sezone
     */
    public function seasonReport()
    {
        $activeSeason = $this->seasonModel->getActiveSeason();
        $seasonId = $activeSeason['id'] ?? null;

        // Osnovne statistike
        $stats = [
            'total_teams' => $this->teamModel->count(),
            'total_players' => $this->playerModel->count(),
            'total_matches' => $this->matchModel->count(['season_id' => $seasonId]),
            'avg_points_per_game' => 185
        ];

        // Šampion
        $teams = $this->teamModel->getAllWithStats($seasonId);
        usort($teams, function ($a, $b) {
            return $b['win_percentage'] <=> $a['win_percentage'];
        });
        $champion = $teams[0] ?? null;

        // MVP i top igrači
        $mvp = $this->playerModel->getTopScorers($seasonId, 1)[0] ?? null;
        $topScorer = $mvp;
        $topAssister = $this->playerModel->getTopAssisters($seasonId, 1)[0] ?? null;

        // Finalna tabela
        $finalStandings = $teams;

        // Rekordne performanse (dummy podaci)
        $bestPerformance = [
            'player_name' => $mvp['full_name'] ?? 'N/A',
            'points' => 52,
            'opponent' => 'Lakers',
            'date' => '2024-12-15'
        ];

        $highestScoringGame = [
            'home_team' => 'Warriors',
            'home_score' => 128,
            'away_score' => 125,
            'away_team' => 'Celtics',
            'total_points' => 253
        ];

        $data = [
            'title' => 'Izveštaj sezone',
            'activeSeason' => $activeSeason,
            'stats' => $stats,
            'champion' => $champion,
            'mvp' => $mvp,
            'topScorer' => $topScorer,
            'topAssister' => $topAssister,
            'finalStandings' => $finalStandings,
            'bestPerformance' => $bestPerformance,
            'highestScoringGame' => $highestScoringGame
        ];

        $this->render('statistics/season_report', $data);
    }

    /**
     * AJAX - Get chart data
     */
    public function getChartData()
    {
        header('Content-Type: application/json');

        $seasonId = $_GET['season_id'] ?? null;
        $type = $_GET['type'] ?? 'scoring';

        $teams = $this->teamModel->getAllWithStats($seasonId);

        $data = [
            'labels' => [],
            'datasets' => []
        ];

        foreach ($teams as $team) {
            $totalGames = $team['wins'] + $team['losses'];
            $data['labels'][] = $team['short_name'] ?? $team['name'];

            if ($type === 'scoring') {
                $data['datasets'][] = $totalGames > 0 ? round($team['points_for'] / $totalGames, 1) : 0;
            }
        }

        echo json_encode($data);
        exit;
    }

    /**
     * Export statistike
     */
    public function export()
    {
        $this->requireLogin();

        $format = $_GET['format'] ?? 'json';
        $seasonId = $_GET['season_id'] ?? null;

        $activeSeason = $this->seasonModel->getActiveSeason();
        $seasonId = $seasonId ?? $activeSeason['id'];

        $players = $this->playerModel->getTopScorers($seasonId, 100);
        $teams = $this->teamModel->getAllWithStats($seasonId);

        $exportData = [
            'season' => $activeSeason,
            'players' => $players,
            'teams' => $teams,
            'exported_at' => date('Y-m-d H:i:s')
        ];

        $filename = 'statistics_export_' . date('Y-m-d') . '.' . $format;

        switch ($format) {
            case 'json':
                header('Content-Type: application/json');
                header('Content-Disposition: attachment; filename="' . $filename . '"');
                echo json_encode($exportData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                break;

            case 'csv':
                header('Content-Type: text/csv');
                header('Content-Disposition: attachment; filename="' . $filename . '"');
                $output = fopen('php://output', 'w');

                fputcsv($output, ['Igrač', 'Tim', 'PPG', 'RPG', 'APG']);
                foreach ($players as $player) {
                    fputcsv($output, [
                        $player['full_name'],
                        $player['team_short_name'],
                        $player['avg_points'],
                        $player['avg_rebounds'],
                        $player['avg_assists']
                    ]);
                }
                fclose($output);
                break;
        }

        exit;
    }
}