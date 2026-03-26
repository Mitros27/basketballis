<?php
/**
 * Match Model
 * Model za rad sa utakmicama
 */

class MatchModel extends Model
{
    protected $table = 'matches';

    /**
     * Pronađi sve utakmice sa detaljima
     */
    public function getAllWithDetails($seasonId = null, $status = null)
    {
        $sql = "SELECT 
                    m.*,
                    ht.name as home_team_name,
                    ht.short_name as home_team_short,
                    ht.logo as home_team_logo,
                    at.name as away_team_name,
                    at.short_name as away_team_short,
                    at.logo as away_team_logo,
                    s.name as season_name,
                    s.year_start,
                    s.year_end
                FROM {$this->table} m
                JOIN teams ht ON m.home_team_id = ht.id
                JOIN teams at ON m.away_team_id = at.id
                JOIN seasons s ON m.season_id = s.id
                WHERE 1=1";

        if ($seasonId) {
            $sql .= " AND m.season_id = :season_id";
        }

        if ($status) {
            $sql .= " AND m.status = :status";
        }

        $sql .= " ORDER BY m.match_date DESC";

        $stmt = $this->db->prepare($sql);

        if ($seasonId) {
            $stmt->bindValue(':season_id', $seasonId, PDO::PARAM_INT);
        }

        if ($status) {
            $stmt->bindValue(':status', $status);
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Pronađi utakmicu sa detaljima
     */
    public function findByIdWithDetails($id)
    {
        $sql = "SELECT 
                    m.*,
                    ht.name as home_team_name,
                    ht.short_name as home_team_short,
                    ht.logo as home_team_logo,
                    ht.city as home_team_city,
                    at.name as away_team_name,
                    at.short_name as away_team_short,
                    at.logo as away_team_logo,
                    at.city as away_team_city,
                    s.name as season_name,
                    s.year_start,
                    s.year_end
                FROM {$this->table} m
                JOIN teams ht ON m.home_team_id = ht.id
                JOIN teams at ON m.away_team_id = at.id
                JOIN seasons s ON m.season_id = s.id
                WHERE m.id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Uzmi statistiku igrača za određenu utakmicu
     */
    public function getPlayersStatistics($matchId)
    {
        $sql = "SELECT 
                    ps.*,
                    p.first_name,
                    p.last_name,
                    CONCAT(p.first_name, ' ', p.last_name) as full_name,
                    p.jersey_number,
                    p.position,
                    p.photo,
                    p.team_id,
                    t.name as team_name,
                    t.short_name as team_short_name
                FROM player_statistics ps
                JOIN players p ON ps.player_id = p.id
                JOIN teams t ON p.team_id = t.id
                WHERE ps.match_id = :match_id
                ORDER BY t.id, ps.is_starter DESC, ps.points DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':match_id', $matchId, PDO::PARAM_INT);
        $stmt->execute();

        $stats = $stmt->fetchAll();

        // Grupiši po timovima
        $homeStats = [];
        $awayStats = [];

        $match = $this->findById($matchId);

        foreach ($stats as $stat) {
            if ($stat['team_id'] == $match['home_team_id']) {
                $homeStats[] = $stat;
            } else {
                $awayStats[] = $stat;
            }
        }

        return [
            'home' => $homeStats,
            'away' => $awayStats,
            'all' => $stats
        ];
    }

    /**
     * Uzmi nadolazeće utakmice
     */
    public function getUpcoming($seasonId = null, $limit = 10)
    {
        $sql = "SELECT 
                    m.*,
                    ht.name as home_team_name,
                    ht.short_name as home_team_short,
                    ht.logo as home_team_logo,
                    at.name as away_team_name,
                    at.short_name as away_team_short,
                    at.logo as away_team_logo,
                    s.name as season_name
                FROM {$this->table} m
                JOIN teams ht ON m.home_team_id = ht.id
                JOIN teams at ON m.away_team_id = at.id
                JOIN seasons s ON m.season_id = s.id
                WHERE m.status = 'scheduled'
                AND m.match_date >= NOW()";

        if ($seasonId) {
            $sql .= " AND m.season_id = :season_id";
        }

        $sql .= " ORDER BY m.match_date ASC LIMIT :limit";

        $stmt = $this->db->prepare($sql);

        if ($seasonId) {
            $stmt->bindValue(':season_id', $seasonId, PDO::PARAM_INT);
        }

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Uzmi rezultate (završene utakmice)
     */
    public function getResults($seasonId = null, $limit = 10)
    {
        $sql = "SELECT 
                    m.*,
                    ht.name as home_team_name,
                    ht.short_name as home_team_short,
                    ht.logo as home_team_logo,
                    at.name as away_team_name,
                    at.short_name as away_team_short,
                    at.logo as away_team_logo,
                    s.name as season_name
                FROM {$this->table} m
                JOIN teams ht ON m.home_team_id = ht.id
                JOIN teams at ON m.away_team_id = at.id
                JOIN seasons s ON m.season_id = s.id
                WHERE m.status = 'finished'";

        if ($seasonId) {
            $sql .= " AND m.season_id = :season_id";
        }

        $sql .= " ORDER BY m.match_date DESC LIMIT :limit";

        $stmt = $this->db->prepare($sql);

        if ($seasonId) {
            $stmt->bindValue(':season_id', $seasonId, PDO::PARAM_INT);
        }

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Uzmi live utakmice
     */
    public function getLiveMatches()
    {
        $sql = "SELECT 
                    m.*,
                    ht.name as home_team_name,
                    ht.short_name as home_team_short,
                    ht.logo as home_team_logo,
                    at.name as away_team_name,
                    at.short_name as away_team_short,
                    at.logo as away_team_logo,
                    s.name as season_name
                FROM {$this->table} m
                JOIN teams ht ON m.home_team_id = ht.id
                JOIN teams at ON m.away_team_id = at.id
                JOIN seasons s ON m.season_id = s.id
                WHERE m.status = 'live'
                ORDER BY m.match_date ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Uzmi utakmice po kolu
     */
    public function getByRound($seasonId, $round)
    {
        $sql = "SELECT 
                    m.*,
                    ht.name as home_team_name,
                    ht.short_name as home_team_short,
                    ht.logo as home_team_logo,
                    at.name as away_team_name,
                    at.short_name as away_team_short,
                    at.logo as away_team_logo
                FROM {$this->table} m
                JOIN teams ht ON m.home_team_id = ht.id
                JOIN teams at ON m.away_team_id = at.id
                WHERE m.season_id = :season_id
                AND m.round = :round
                ORDER BY m.match_date ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':season_id', $seasonId, PDO::PARAM_INT);
        $stmt->bindValue(':round', $round, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Filtriraj utakmice
     */
    public function filter($params = [])
    {
        $sql = "SELECT 
                    m.*,
                    ht.name as home_team_name,
                    ht.short_name as home_team_short,
                    ht.logo as home_team_logo,
                    at.name as away_team_name,
                    at.short_name as away_team_short,
                    at.logo as away_team_logo,
                    s.name as season_name
                FROM {$this->table} m
                JOIN teams ht ON m.home_team_id = ht.id
                JOIN teams at ON m.away_team_id = at.id
                JOIN seasons s ON m.season_id = s.id
                WHERE 1=1";

        $bindings = [];

        if (!empty($params['season_id'])) {
            $sql .= " AND m.season_id = :season_id";
            $bindings[':season_id'] = $params['season_id'];
        }

        if (!empty($params['team_id'])) {
            $sql .= " AND (m.home_team_id = :team_id OR m.away_team_id = :team_id)";
            $bindings[':team_id'] = $params['team_id'];
        }

        if (!empty($params['status'])) {
            $sql .= " AND m.status = :status";
            $bindings[':status'] = $params['status'];
        }

        if (!empty($params['round'])) {
            $sql .= " AND m.round = :round";
            $bindings[':round'] = $params['round'];
        }

        if (!empty($params['date_from'])) {
            $sql .= " AND m.match_date >= :date_from";
            $bindings[':date_from'] = $params['date_from'];
        }

        if (!empty($params['date_to'])) {
            $sql .= " AND m.match_date <= :date_to";
            $bindings[':date_to'] = $params['date_to'];
        }

        // Sorting
        $orderBy = $params['order_by'] ?? 'match_date';
        $orderDir = $params['order_dir'] ?? 'DESC';
        $sql .= " ORDER BY m.$orderBy $orderDir";

        // Pagination
        if (isset($params['limit'])) {
            $sql .= " LIMIT :limit";
            if (isset($params['offset'])) {
                $sql .= " OFFSET :offset";
            }
        }

        $stmt = $this->db->prepare($sql);

        foreach ($bindings as $key => $value) {
            if (is_int($value)) {
                $stmt->bindValue($key, $value, PDO::PARAM_INT);
            } else {
                $stmt->bindValue($key, $value);
            }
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
     * Ažuriraj rezultat utakmice
     */
    public function updateScore($matchId, $homeScore, $awayScore, $status = 'finished')
    {
        $sql = "UPDATE {$this->table} 
                SET home_team_score = :home_score,
                    away_team_score = :away_score,
                    status = :status,
                    updated_at = NOW()
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':home_score', $homeScore, PDO::PARAM_INT);
        $stmt->bindValue(':away_score', $awayScore, PDO::PARAM_INT);
        $stmt->bindValue(':status', $status);
        $stmt->bindValue(':id', $matchId, PDO::PARAM_INT);

        return $stmt->execute();
    }

    /**
     * Statistika utakmica po mesecima
     */
    public function getMonthlyStatistics($seasonId)
    {
        $sql = "SELECT 
                    DATE_FORMAT(match_date, '%Y-%m') as month,
                    DATE_FORMAT(match_date, '%M %Y') as month_name,
                    COUNT(*) as total_matches,
                    SUM(CASE WHEN status = 'finished' THEN 1 ELSE 0 END) as finished_matches,
                    AVG(home_team_score + away_team_score) as avg_total_points,
                    AVG(attendance) as avg_attendance
                FROM {$this->table}
                WHERE season_id = :season_id
                GROUP BY DATE_FORMAT(match_date, '%Y-%m')
                ORDER BY month ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':season_id', $seasonId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Top utakmice po skorovima
     */
    public function getHighestScoringMatches($seasonId = null, $limit = 10)
    {
        $sql = "SELECT 
                    m.*,
                    (m.home_team_score + m.away_team_score) as total_score,
                    ht.name as home_team_name,
                    ht.short_name as home_team_short,
                    at.name as away_team_name,
                    at.short_name as away_team_short
                FROM {$this->table} m
                JOIN teams ht ON m.home_team_id = ht.id
                JOIN teams at ON m.away_team_id = at.id
                WHERE m.status = 'finished'";

        if ($seasonId) {
            $sql .= " AND m.season_id = :season_id";
        }

        $sql .= " ORDER BY total_score DESC LIMIT :limit";

        $stmt = $this->db->prepare($sql);

        if ($seasonId) {
            $stmt->bindValue(':season_id', $seasonId, PDO::PARAM_INT);
        }

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Export utakmica
     */
    public function exportData($format = 'json', $seasonId = null)
    {
        $matches = $this->getAllWithDetails($seasonId);

        switch ($format) {
            case 'json':
                return json_encode($matches, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

            case 'xml':
                $xml = new SimpleXMLElement('<matches/>');
                foreach ($matches as $match) {
                    $matchNode = $xml->addChild('match');
                    foreach ($match as $key => $value) {
                        $matchNode->addChild($key, htmlspecialchars($value));
                    }
                }
                return $xml->asXML();

            case 'csv':
                $output = fopen('php://temp', 'r+');
                if (!empty($matches)) {
                    fputcsv($output, array_keys($matches[0]));
                    foreach ($matches as $match) {
                        fputcsv($output, $match);
                    }
                }
                rewind($output);
                $csv = stream_get_contents($output);
                fclose($output);
                return $csv;

            default:
                return $matches;
        }
    }
}
?>