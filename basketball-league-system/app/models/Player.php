<?php
/**
 * Player Model
 * Model za rad sa igračima
 */

class Player extends Model
{
    protected $table = 'players';

    /**
     * Pronađi sve igrače sa statistikama
     */
    public function getAllWithStats($seasonId = null)
    {
        $sql = "SELECT 
                    p.*,
                    CONCAT(p.first_name, ' ', p.last_name) as full_name,
                    TIMESTAMPDIFF(YEAR, p.birth_date, CURDATE()) as age,
                    t.name as team_name,
                    t.short_name as team_short_name,
                    t.logo as team_logo,
                    COALESCE(pss.avg_points, 0) as avg_points,
                    COALESCE(pss.avg_rebounds, 0) as avg_rebounds,
                    COALESCE(pss.avg_assists, 0) as avg_assists,
                    COALESCE(pss.avg_steals, 0) as avg_steals,
                    COALESCE(pss.avg_blocks, 0) as avg_blocks,
                    COALESCE(pss.matches_played, 0) as matches_played
                FROM {$this->table} p
                LEFT JOIN teams t ON p.team_id = t.id
                LEFT JOIN player_season_stats pss ON p.id = pss.player_id";

        if ($seasonId) {
            $sql .= " AND pss.season_id = :season_id";
        }

        $sql .= " ORDER BY pss.avg_points DESC, p.last_name ASC";

        $stmt = $this->db->prepare($sql);

        if ($seasonId) {
            $stmt->bindValue(':season_id', $seasonId, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Pronađi igrača sa detaljnim informacijama
     */
    public function findByIdWithDetails($id, $seasonId = null)
    {
        $sql = "SELECT 
                    p.*,
                    CONCAT(p.first_name, ' ', p.last_name) as full_name,
                    TIMESTAMPDIFF(YEAR, p.birth_date, CURDATE()) as age,
                    t.name as team_name,
                    t.short_name as team_short_name,
                    t.logo as team_logo,
                    t.city as team_city,
                    COALESCE(pss.matches_played, 0) as matches_played,
                    COALESCE(pss.matches_started, 0) as matches_started,
                    COALESCE(pss.total_minutes, 0) as total_minutes,
                    COALESCE(pss.avg_minutes, 0) as avg_minutes,
                    COALESCE(pss.total_points, 0) as total_points,
                    COALESCE(pss.avg_points, 0) as avg_points,
                    COALESCE(pss.total_rebounds, 0) as total_rebounds,
                    COALESCE(pss.avg_rebounds, 0) as avg_rebounds,
                    COALESCE(pss.total_assists, 0) as total_assists,
                    COALESCE(pss.avg_assists, 0) as avg_assists,
                    COALESCE(pss.total_steals, 0) as total_steals,
                    COALESCE(pss.avg_steals, 0) as avg_steals,
                    COALESCE(pss.total_blocks, 0) as total_blocks,
                    COALESCE(pss.avg_blocks, 0) as avg_blocks,
                    COALESCE(pss.total_turnovers, 0) as total_turnovers,
                    COALESCE(pss.avg_turnovers, 0) as avg_turnovers,
                    COALESCE(pss.field_goals_made, 0) as field_goals_made,
                    COALESCE(pss.field_goals_attempted, 0) as field_goals_attempted,
                    COALESCE(pss.three_pointers_made, 0) as three_pointers_made,
                    COALESCE(pss.three_pointers_attempted, 0) as three_pointers_attempted,
                    COALESCE(pss.free_throws_made, 0) as free_throws_made,
                    COALESCE(pss.free_throws_attempted, 0) as free_throws_attempted,
                    COALESCE(pss.efficiency_rating, 0) as efficiency_rating
                FROM {$this->table} p
                LEFT JOIN teams t ON p.team_id = t.id
                LEFT JOIN player_season_stats pss ON p.id = pss.player_id";

        if ($seasonId) {
            $sql .= " AND pss.season_id = :season_id";
        }

        $sql .= " WHERE p.id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        if ($seasonId) {
            $stmt->bindValue(':season_id', $seasonId, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Uzmi statistiku igrača po utakmicama
     */
    public function getMatchStatistics($playerId, $seasonId = null, $limit = null)
    {
        $sql = "SELECT 
                    ps.*,
                    m.match_date,
                    m.home_team_id,
                    m.away_team_id,
                    m.home_team_score,
                    m.away_team_score,
                    ht.name as home_team_name,
                    ht.short_name as home_team_short,
                    at.name as away_team_name,
                    at.short_name as away_team_short,
                    s.name as season_name
                FROM player_statistics ps
                JOIN matches m ON ps.match_id = m.id
                JOIN teams ht ON m.home_team_id = ht.id
                JOIN teams at ON m.away_team_id = at.id
                JOIN seasons s ON m.season_id = s.id
                WHERE ps.player_id = :player_id
                AND m.status = 'finished'";

        if ($seasonId) {
            $sql .= " AND m.season_id = :season_id";
        }

        $sql .= " ORDER BY m.match_date DESC";

        if ($limit) {
            $sql .= " LIMIT :limit";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':player_id', $playerId, PDO::PARAM_INT);

        if ($seasonId) {
            $stmt->bindValue(':season_id', $seasonId, PDO::PARAM_INT);
        }

        if ($limit) {
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Top strelci lige
     */
    public function getTopScorers($seasonId = null, $limit = 10)
    {
        $sql = "SELECT 
                    p.id,
                    p.first_name,
                    p.last_name,
                    CONCAT(p.first_name, ' ', p.last_name) as full_name,
                    p.jersey_number,
                    p.position,
                    p.photo,
                    t.name as team_name,
                    t.short_name as team_short_name,
                    t.logo as team_logo,
                    pss.matches_played,
                    pss.avg_points,
                    pss.total_points,
                    pss.avg_rebounds,
                    pss.avg_assists
                FROM {$this->table} p
                JOIN teams t ON p.team_id = t.id
                JOIN player_season_stats pss ON p.id = pss.player_id";

        if ($seasonId) {
            $sql .= " WHERE pss.season_id = :season_id";
        }

        $sql .= " ORDER BY pss.avg_points DESC LIMIT :limit";

        $stmt = $this->db->prepare($sql);

        if ($seasonId) {
            $stmt->bindValue(':season_id', $seasonId, PDO::PARAM_INT);
        }

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Top asistenti lige
     */
    public function getTopAssisters($seasonId = null, $limit = 10)
    {
        $sql = "SELECT 
                    p.id,
                    p.first_name,
                    p.last_name,
                    CONCAT(p.first_name, ' ', p.last_name) as full_name,
                    p.jersey_number,
                    p.position,
                    p.photo,
                    t.name as team_name,
                    t.short_name as team_short_name,
                    t.logo as team_logo,
                    pss.matches_played,
                    pss.avg_assists,
                    pss.total_assists,
                    pss.avg_points,
                    pss.avg_rebounds
                FROM {$this->table} p
                JOIN teams t ON p.team_id = t.id
                JOIN player_season_stats pss ON p.id = pss.player_id";

        if ($seasonId) {
            $sql .= " WHERE pss.season_id = :season_id";
        }

        $sql .= " ORDER BY pss.avg_assists DESC LIMIT :limit";

        $stmt = $this->db->prepare($sql);

        if ($seasonId) {
            $stmt->bindValue(':season_id', $seasonId, PDO::PARAM_INT);
        }

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Top skakači lige
     */
    public function getTopRebounders($seasonId = null, $limit = 10)
    {
        $sql = "SELECT 
                    p.id,
                    p.first_name,
                    p.last_name,
                    CONCAT(p.first_name, ' ', p.last_name) as full_name,
                    p.jersey_number,
                    p.position,
                    p.photo,
                    t.name as team_name,
                    t.short_name as team_short_name,
                    t.logo as team_logo,
                    pss.matches_played,
                    pss.avg_rebounds,
                    pss.total_rebounds,
                    pss.avg_points,
                    pss.avg_assists
                FROM {$this->table} p
                JOIN teams t ON p.team_id = t.id
                JOIN player_season_stats pss ON p.id = pss.player_id";

        if ($seasonId) {
            $sql .= " WHERE pss.season_id = :season_id";
        }

        $sql .= " ORDER BY pss.avg_rebounds DESC LIMIT :limit";

        $stmt = $this->db->prepare($sql);

        if ($seasonId) {
            $stmt->bindValue(':season_id', $seasonId, PDO::PARAM_INT);
        }

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Uporedi dva igrača
     */
    public function comparePlayers($player1Id, $player2Id, $seasonId = null)
    {
        $player1 = $this->findByIdWithDetails($player1Id, $seasonId);
        $player2 = $this->findByIdWithDetails($player2Id, $seasonId);

        return [
            'player1' => $player1,
            'player2' => $player2,
            'comparison' => [
                'points' => [
                    'player1' => $player1['avg_points'],
                    'player2' => $player2['avg_points'],
                    'winner' => $player1['avg_points'] > $player2['avg_points'] ? 1 : 2
                ],
                'rebounds' => [
                    'player1' => $player1['avg_rebounds'],
                    'player2' => $player2['avg_rebounds'],
                    'winner' => $player1['avg_rebounds'] > $player2['avg_rebounds'] ? 1 : 2
                ],
                'assists' => [
                    'player1' => $player1['avg_assists'],
                    'player2' => $player2['avg_assists'],
                    'winner' => $player1['avg_assists'] > $player2['avg_assists'] ? 1 : 2
                ],
                'efficiency' => [
                    'player1' => $player1['efficiency_rating'],
                    'player2' => $player2['efficiency_rating'],
                    'winner' => $player1['efficiency_rating'] > $player2['efficiency_rating'] ? 1 : 2
                ]
            ]
        ];
    }

    /**
     * Trend performansi igrača (poslednja 3 meseca)
     */
    public function getPerformanceTrend($playerId, $months = 3)
    {
        $sql = "SELECT 
                    DATE_FORMAT(m.match_date, '%Y-%m') as month,
                    AVG(ps.points) as avg_points,
                    AVG(ps.rebounds) as avg_rebounds,
                    AVG(ps.assists) as avg_assists,
                    AVG(ps.minutes_played) as avg_minutes,
                    COUNT(*) as games_played
                FROM player_statistics ps
                JOIN matches m ON ps.match_id = m.id
                WHERE ps.player_id = :player_id
                AND m.match_date >= DATE_SUB(NOW(), INTERVAL :months MONTH)
                AND m.status = 'finished'
                GROUP BY DATE_FORMAT(m.match_date, '%Y-%m')
                ORDER BY month ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':player_id', $playerId, PDO::PARAM_INT);
        $stmt->bindValue(':months', $months, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Search igrača sa filterima
     */
    public function search($params = [])
    {
        $sql = "SELECT 
                    p.*,
                    CONCAT(p.first_name, ' ', p.last_name) as full_name,
                    TIMESTAMPDIFF(YEAR, p.birth_date, CURDATE()) as age,
                    t.name as team_name,
                    t.short_name as team_short_name
                FROM {$this->table} p
                LEFT JOIN teams t ON p.team_id = t.id
                WHERE 1=1";

        $bindings = [];

        if (!empty($params['search'])) {
            $sql .= " AND (p.first_name LIKE :search 
                      OR p.last_name LIKE :search 
                      OR CONCAT(p.first_name, ' ', p.last_name) LIKE :search)";
            $bindings[':search'] = '%' . $params['search'] . '%';
        }

        if (!empty($params['team_id'])) {
            $sql .= " AND p.team_id = :team_id";
            $bindings[':team_id'] = $params['team_id'];
        }

        if (!empty($params['position'])) {
            $sql .= " AND p.position = :position";
            $bindings[':position'] = $params['position'];
        }

        if (!empty($params['status'])) {
            $sql .= " AND p.status = :status";
            $bindings[':status'] = $params['status'];
        }

        if (!empty($params['nationality'])) {
            $sql .= " AND p.nationality = :nationality";
            $bindings[':nationality'] = $params['nationality'];
        }

        // Sorting
        $orderBy = $params['order_by'] ?? 'last_name';
        $orderDir = $params['order_dir'] ?? 'ASC';
        $sql .= " ORDER BY p.$orderBy $orderDir";

        // Pagination
        if (isset($params['limit'])) {
            $sql .= " LIMIT :limit";
            if (isset($params['offset'])) {
                $sql .= " OFFSET :offset";
            }
        }

        $stmt = $this->db->prepare($sql);

        foreach ($bindings as $key => $value) {
            $stmt->bindValue($key, $value);
        }

        if (isset($params['limit'])) {
            $stmt->bindValue(':limit', (int) $params['limit'], PDO::PARAM_INT);
            if (isset($params['offset'])) {
                $stmt->bindValue(':offset', (int) $params['offset'], PDO::PARAM_INT);
            }
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Proveri da li postoji igrač sa datim brojem u timu
     */
    public function isJerseyNumberTaken($teamId, $jerseyNumber, $excludeId = null)
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} 
                WHERE team_id = :team_id AND jersey_number = :jersey_number";

        if ($excludeId) {
            $sql .= " AND id != :id";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':team_id', $teamId, PDO::PARAM_INT);
        $stmt->bindValue(':jersey_number', $jerseyNumber, PDO::PARAM_INT);

        if ($excludeId) {
            $stmt->bindValue(':id', $excludeId, PDO::PARAM_INT);
        }

        $stmt->execute();
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }

    /**
     * Export igrača u različite formate
     */
    public function exportData($format = 'json', $seasonId = null)
    {
        $players = $this->getAllWithStats($seasonId);

        switch ($format) {
            case 'json':
                return json_encode($players, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

            case 'xml':
                $xml = new SimpleXMLElement('<players/>');
                foreach ($players as $player) {
                    $playerNode = $xml->addChild('player');
                    foreach ($player as $key => $value) {
                        $playerNode->addChild($key, htmlspecialchars($value));
                    }
                }
                return $xml->asXML();

            case 'csv':
                $output = fopen('php://temp', 'r+');
                if (!empty($players)) {
                    fputcsv($output, array_keys($players[0]));
                    foreach ($players as $player) {
                        fputcsv($output, $player);
                    }
                }
                rewind($output);
                $csv = stream_get_contents($output);
                fclose($output);
                return $csv;

            default:
                return $players;
        }
    }
}
?>