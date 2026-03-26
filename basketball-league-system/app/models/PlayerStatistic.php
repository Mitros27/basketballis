<?php
/**
 * PlayerStatistic Model
 * Model za rad sa statističkim podacima igrača po utakmicama
 */

class PlayerStatistic extends Model
{
    protected $table = 'player_statistics';

    /**
     * Dodaj statistiku igrača za utakmicu
     */
    public function addMatchStatistic($data)
    {
        // Proveri da li već postoji statistika za ovog igrača u ovoj utakmici
        $existing = $this->findOne([
            'player_id' => $data['player_id'],
            'match_id' => $data['match_id']
        ]);

        if ($existing) {
            // Ažuriraj postojeću statistiku
            return $this->update($existing['id'], $data);
        } else {
            // Dodaj novu statistiku
            return $this->create($data);
        }
    }

    /**
     * Izračunaj efficiency rating za igrača
     */
    public function calculateEfficiency($playerId, $matchId)
    {
        $stat = $this->findOne([
            'player_id' => $playerId,
            'match_id' => $matchId
        ]);

        if (!$stat) {
            return 0;
        }

        // Formula: (PTS + REB + AST + STL + BLK) - (FGA - FGM) - (FTA - FTM) - TO
        $efficiency = ($stat['points'] + $stat['rebounds'] + $stat['assists'] +
            $stat['steals'] + $stat['blocks']) -
            (($stat['field_goals_attempted'] - $stat['field_goals_made']) +
                ($stat['free_throws_attempted'] - $stat['free_throws_made']) +
                $stat['turnovers']);

        return $efficiency;
    }

    /**
     * Bulk insert statistike za utakmicu
     */
    public function bulkInsertMatchStats($matchId, $statsArray)
    {
        try {
            $this->beginTransaction();

            foreach ($statsArray as $stat) {
                $stat['match_id'] = $matchId;
                $this->addMatchStatistic($stat);
            }

            $this->commit();
            return true;
        } catch (Exception $e) {
            $this->rollback();
            return false;
        }
    }

    /**
     * Top performansi u jednoj utakmici
     */
    public function getTopPerformances($seasonId = null, $limit = 10, $stat = 'points')
    {
        $sql = "SELECT 
                    ps.*,
                    p.first_name,
                    p.last_name,
                    CONCAT(p.first_name, ' ', p.last_name) as full_name,
                    p.jersey_number,
                    p.photo,
                    t.name as team_name,
                    t.short_name as team_short_name,
                    t.logo as team_logo,
                    m.match_date,
                    m.home_team_score,
                    m.away_team_score,
                    ht.name as home_team_name,
                    at.name as away_team_name
                FROM {$this->table} ps
                JOIN players p ON ps.player_id = p.id
                JOIN teams t ON p.team_id = t.id
                JOIN matches m ON ps.match_id = m.id
                JOIN teams ht ON m.home_team_id = ht.id
                JOIN teams at ON m.away_team_id = at.id
                WHERE m.status = 'finished'";

        if ($seasonId) {
            $sql .= " AND m.season_id = :season_id";
        }

        $sql .= " ORDER BY ps.$stat DESC LIMIT :limit";

        $stmt = $this->db->prepare($sql);

        if ($seasonId) {
            $stmt->bindValue(':season_id', $seasonId, PDO::PARAM_INT);
        }

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>