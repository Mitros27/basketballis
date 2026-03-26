<?php
/**
 * Home Controller
 * Početna stranica
 */

class HomeController extends Controller
{

    public function index()
    {
        // Test da li database radi
        try {
            $db = Database::getInstance()->getConnection();

            // Uzmi broj timova
            $stmt = $db->query("SELECT COUNT(*) as total FROM teams");
            $teams = $stmt->fetch();

            // Uzmi broj igrača
            $stmt = $db->query("SELECT COUNT(*) as total FROM players");
            $players = $stmt->fetch();

            // Uzmi broj utakmica
            $stmt = $db->query("SELECT COUNT(*) as total FROM matches");
            $matches = $stmt->fetch();

            $data = [
                'title' => 'Početna - Basketball League System',
                'teams_count' => $teams['total'],
                'players_count' => $players['total'],
                'matches_count' => $matches['total']
            ];

            // Prikaži view
            $this->render('home/index', $data);

        } catch (Exception $e) {
            echo '<h1>Database Connection Test</h1>';
            echo '<p style="color: red;">Error: ' . $e->getMessage() . '</p>';
        }
    }

    public function about()
    {
        $data = [
            'title' => 'O nama - Basketball League System'
        ];

        $this->render('home/about', $data);
    }
}
?>