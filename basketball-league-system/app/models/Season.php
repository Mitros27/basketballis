<?php
/**
 * Season Model
 * Model za rad sa sezonama
 */

class Season extends Model
{
    protected $table = 'seasons';

    /**
     * Pronađi aktivnu sezonu
     */
    public function getActiveSeason()
    {
        $sql = "SELECT * FROM {$this->table} WHERE is_active = 1 LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Pronađi sve sezone sa statistikama
     */
    public function getAllWithStats()
    {
        $sql = "SELECT 
                    s.*,
                    COUNT(DISTINCT m.id) as matches_count,
                    COUNT(DISTINCT t.id) as teams_count,
                    SUM(CASE WHEN m.status = 'finished' THEN 1 ELSE 0 END) as finished_matches,
                    SUM(CASE WHEN m.status = 'scheduled' THEN 1 ELSE 0 END) as scheduled_matches
                FROM {$this->table} s
                LEFT JOIN matches m ON s.id = m.season_id
                LEFT JOIN teams t ON t.id IN (m.home_team_id, m.away_team_id)
                GROUP BY s.id
                ORDER BY s.year_start DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Postavi aktivnu sezonu
     */
    public function setActiveSeason($seasonId)
    {
        // Prvo deaktiviraj sve sezone
        $sql = "UPDATE {$this->table} SET is_active = 0";
        $this->db->prepare($sql)->execute();

        // Aktiviraj selektovanu sezonu
        $sql = "UPDATE {$this->table} SET is_active = 1 WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $seasonId, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>