<?php
/**
 * Team Model
 * Model za rad sa timovima
 */

class Team extends Model
{
    protected $table = 'teams';

    /**
     * Pronađi sve timove sa statistikama
     */
    public function getAllWithStats($seasonId = null)
    {
        $sql = "SELECT 
                    t.*,
                    COUNT(DISTINCT p.id) as players_count,
                    COALESCE(ts.wins, 0) as wins,
                    COALESCE(ts.losses, 0) as losses,
                    COALESCE(ts.points_for, 0) as points_for,
                    COALESCE(ts.points_against, 0) as points_against,
                    COALESCE(ts.win_percentage, 0) as win_percentage
                FROM {$this->table} t
                LEFT JOIN players p ON t.id = p.team_id AND p.status = 'active'
                LEFT JOIN team_season_stats ts ON t.id = ts.team_id";

        if ($seasonId) {
            $sql .= " AND ts.season_id = :season_id";
        }

        $sql .= " GROUP BY t.id ORDER BY ts.win_percentage DESC, t.name ASC";

        $stmt = $this->db->prepare($sql);

        if ($seasonId) {
            $stmt->bindValue(':season_id', $seasonId, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Pronađi tim sa detaljnim informacijama
     */
    public function findByIdWithDetails($id, $seasonId = null)
    {
        $sql = "SELECT 
                    t.*,
                    COUNT(DISTINCT p.id) as players_count,
                    AVG(p.height) as avg_height,
                    AVG(p.weight) as avg_weight,
                    COALESCE(ts.wins, 0) as wins,
                    COALESCE(ts.losses, 0) as losses,
                    COALESCE(ts.win_percentage, 0) as win_percentage,
                    COALESCE(ts.points_for, 0) as points_for,
                    COALESCE(ts.points_against, 0) as points_against,
                    COALESCE(ts.home_wins, 0) as home_wins,
                    COALESCE(ts.away_wins, 0) as away_wins,
                    COALESCE(ts.current_streak, 0) as current_streak,
                    COALESCE(ts.longest_winning_streak, 0) as longest_winning_streak
                FROM {$this->table} t
                LEFT JOIN players p ON t.id = p.team_id AND p.status = 'active'
                LEFT JOIN team_season_stats ts ON t.id = ts.team_id";

        if ($seasonId) {
            $sql .= " AND ts.season_id = :season_id";
        }

        $sql .= " WHERE t.id = :id GROUP BY t.id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        if ($seasonId) {
            $stmt->bindValue(':season_id', $seasonId, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Uzmi igrače tima
     */
    public function getPlayers($teamId, $status = 'active')
    {
        $sql = "SELECT p.*,
                    CONCAT(p.first_name, ' ', p.last_name) as full_name,
                    TIMESTAMPDIFF(YEAR, p.birth_date, CURDATE()) as age
                FROM players p
                WHERE p.team_id = :team_id";

        if ($status) {
            $sql .= " AND p.status = :status";
        }

        $sql .= " ORDER BY p.jersey_number ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':team_id', $teamId, PDO::PARAM_INT);

        if ($status) {
            $stmt->bindValue(':status', $status);
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Uzmi formu tima (poslednjih N utakmica)
     */
    public function getTeamForm($teamId, $lastN = 5, $seasonId = null)
    {
        $sql = "SELECT 
                    m.id,
                    m.match_date,
                    m.home_team_id,
                    m.away_team_id,
                    m.home_team_score,
                    m.away_team_score,
                    ht.name as home_team_name,
                    ht.short_name as home_team_short,
                    at.name as away_team_name,
                    at.short_name as away_team_short,
                    CASE 
                        WHEN m.home_team_id = :team_id AND m.home_team_score > m.away_team_score THEN 'W'
                        WHEN m.away_team_id = :team_id AND m.away_team_score > m.home_team_score THEN 'W'
                        ELSE 'L'
                    END as result
                FROM matches m
                JOIN teams ht ON m.home_team_id = ht.id
                JOIN teams at ON m.away_team_id = at.id
                WHERE (m.home_team_id = :team_id OR m.away_team_id = :team_id)
                AND m.status = 'finished'";

        if ($seasonId) {
            $sql .= " AND m.season_id = :season_id";
        }

        $sql .= " ORDER BY m.match_date DESC LIMIT :limit";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':team_id', $teamId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $lastN, PDO::PARAM_INT);

        if ($seasonId) {
            $stmt->bindValue(':season_id', $seasonId, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Uzmi predstojeće utakmice
     */
    public function getUpcomingMatches($teamId, $limit = 5)
    {
        $sql = "SELECT 
                    m.*,
                    ht.name as home_team_name,
                    ht.logo as home_team_logo,
                    at.name as away_team_name,
                    at.logo as away_team_logo,
                    s.name as season_name
                FROM matches m
                JOIN teams ht ON m.home_team_id = ht.id
                JOIN teams at ON m.away_team_id = at.id
                JOIN seasons s ON m.season_id = s.id
                WHERE (m.home_team_id = :team_id OR m.away_team_id = :team_id)
                AND m.status = 'scheduled'
                ORDER BY m.match_date ASC
                LIMIT :limit";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':team_id', $teamId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Head-to-head statistika između dva tima
     */
    public function getHeadToHead($team1Id, $team2Id, $seasonId = null)
    {
        $sql = "SELECT 
                    COUNT(*) as total_matches,
                    SUM(CASE 
                        WHEN (m.home_team_id = :team1_id AND m.home_team_score > m.away_team_score)
                        OR (m.away_team_id = :team1_id AND m.away_team_score > m.home_team_score)
                        THEN 1 ELSE 0 
                    END) as team1_wins,
                    SUM(CASE 
                        WHEN (m.home_team_id = :team2_id AND m.home_team_score > m.away_team_score)
                        OR (m.away_team_id = :team2_id AND m.away_team_score > m.home_team_score)
                        THEN 1 ELSE 0 
                    END) as team2_wins,
                    AVG(CASE 
                        WHEN m.home_team_id = :team1_id THEN m.home_team_score
                        ELSE m.away_team_score 
                    END) as team1_avg_score,
                    AVG(CASE 
                        WHEN m.home_team_id = :team2_id THEN m.home_team_score
                        ELSE m.away_team_score 
                    END) as team2_avg_score
                FROM matches m
                WHERE ((m.home_team_id = :team1_id AND m.away_team_id = :team2_id)
                   OR (m.home_team_id = :team2_id AND m.away_team_id = :team1_id))
                AND m.status = 'finished'";

        if ($seasonId) {
            $sql .= " AND m.season_id = :season_id";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':team1_id', $team1Id, PDO::PARAM_INT);
        $stmt->bindValue(':team2_id', $team2Id, PDO::PARAM_INT);

        if ($seasonId) {
            $stmt->bindValue(':season_id', $seasonId, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Proveri da li postoji tim sa datim imenom
     */
    public function isNameTaken($name, $excludeId = null)
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE name = :name";

        if ($excludeId) {
            $sql .= " AND id != :id";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':name', $name);

        if ($excludeId) {
            $stmt->bindValue(':id', $excludeId, PDO::PARAM_INT);
        }

        $stmt->execute();
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }

    /**
     * Search timova sa filterima
     */
    public function search($params = [])
    {
        $sql = "SELECT t.*, 
                    COUNT(DISTINCT p.id) as players_count
                FROM {$this->table} t
                LEFT JOIN players p ON t.id = p.team_id
                WHERE 1=1";

        $bindings = [];

        if (!empty($params['search'])) {
            $sql .= " AND (t.name LIKE :search OR t.short_name LIKE :search OR t.city LIKE :search)";
            $bindings[':search'] = '%' . $params['search'] . '%';
        }

        if (!empty($params['city'])) {
            $sql .= " AND t.city = :city";
            $bindings[':city'] = $params['city'];
        }

        $sql .= " GROUP BY t.id";

        // Sorting
        $orderBy = $params['order_by'] ?? 'name';
        $orderDir = $params['order_dir'] ?? 'ASC';
        $sql .= " ORDER BY t.$orderBy $orderDir";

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
     * Export timova u različite formate
     */
    public function exportData($format = 'json', $seasonId = null)
    {
        $teams = $this->getAllWithStats($seasonId);

        switch ($format) {
            case 'json':
                return json_encode($teams, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

            case 'xml':
                $xml = new SimpleXMLElement('<teams/>');
                foreach ($teams as $team) {
                    $teamNode = $xml->addChild('team');
                    foreach ($team as $key => $value) {
                        $teamNode->addChild($key, htmlspecialchars($value));
                    }
                }
                return $xml->asXML();

            case 'csv':
                $output = fopen('php://temp', 'r+');
                if (!empty($teams)) {
                    fputcsv($output, array_keys($teams[0]));
                    foreach ($teams as $team) {
                        fputcsv($output, $team);
                    }
                }
                rewind($output);
                $csv = stream_get_contents($output);
                fclose($output);
                return $csv;

            default:
                return $teams;
        }
    }
}
?>