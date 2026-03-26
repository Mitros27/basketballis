<div class="container-fluid mt-4">
    <h2 class="text-center mb-4">
        <span class="badge bg-danger blink">UŽIVO</span>
        <?= htmlspecialchars($match['home_team_name']) ?> vs <?= htmlspecialchars($match['away_team_name']) ?>
    </h2>

    <!-- Score Board -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-5">
                            <h3><?= htmlspecialchars($match['home_team_name']) ?></h3>
                        </div>
                        <div class="col-2">
                            <h1 class="display-3">
                                <span id="homeScore"><?= $match['home_team_score'] ?? 0 ?></span>
                                -
                                <span id="awayScore"><?= $match['away_team_score'] ?? 0 ?></span>
                            </h1>
                            <button class="btn btn-success" onclick="updateScore()">
                                <i class="fas fa-sync"></i> Ažuriraj rezultat
                            </button>
                        </div>
                        <div class="col-5">
                            <h3><?= htmlspecialchars($match['away_team_name']) ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Score Update -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><?= htmlspecialchars($match['home_team_name']) ?></h5>
                </div>
                <div class="card-body">
                    <div class="input-group mb-3">
                        <input type="number" class="form-control" id="homeScoreInput"
                            value="<?= $match['home_team_score'] ?? 0 ?>" min="0">
                        <button class="btn btn-primary" onclick="updateScore()">
                            <i class="fas fa-check"></i>
                        </button>
                    </div>

                    <h6>Brzo dodavanje:</h6>
                    <div class="btn-group" role="group">
                        <button class="btn btn-outline-primary" onclick="addPoints('home', 1)">+1</button>
                        <button class="btn btn-outline-primary" onclick="addPoints('home', 2)">+2</button>
                        <button class="btn btn-outline-primary" onclick="addPoints('home', 3)">+3</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><?= htmlspecialchars($match['away_team_name']) ?></h5>
                </div>
                <div class="card-body">
                    <div class="input-group mb-3">
                        <input type="number" class="form-control" id="awayScoreInput"
                            value="<?= $match['away_team_score'] ?? 0 ?>" min="0">
                        <button class="btn btn-danger" onclick="updateScore()">
                            <i class="fas fa-check"></i>
                        </button>
                    </div>

                    <h6>Brzo dodavanje:</h6>
                    <div class="btn-group" role="group">
                        <button class="btn btn-outline-danger" onclick="addPoints('away', 1)">+1</button>
                        <button class="btn btn-outline-danger" onclick="addPoints('away', 2)">+2</button>
                        <button class="btn btn-outline-danger" onclick="addPoints('away', 3)">+3</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Player Statistics -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><?= htmlspecialchars($match['home_team_name']) ?> - Statistika</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                        <table class="table table-sm">
                            <thead class="sticky-top bg-white">
                                <tr>
                                    <th>Igrač</th>
                                    <th>MIN</th>
                                    <th>PTS</th>
                                    <th>REB</th>
                                    <th>AST</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($homePlayers as $player): ?>
                                    <tr>
                                        <td>
                                            #<?= $player['jersey_number'] ?>
                                            <?= htmlspecialchars($player['first_name'] . ' ' . $player['last_name']) ?>
                                        </td>
                                        <td>
                                            <?php
                                            $stats = $playerStats['home'][$player['id']] ?? null;
                                            echo $stats['minutes_played'] ?? 0;
                                            ?>
                                        </td>
                                        <td><strong><?= $stats['points'] ?? 0 ?></strong></td>
                                        <td><?= $stats['rebounds'] ?? 0 ?></td>
                                        <td><?= $stats['assists'] ?? 0 ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-primary"
                                                onclick="editPlayerStats(<?= $player['id'] ?>, 'home')">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><?= htmlspecialchars($match['away_team_name']) ?> - Statistika</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                        <table class="table table-sm">
                            <thead class="sticky-top bg-white">
                                <tr>
                                    <th>Igrač</th>
                                    <th>MIN</th>
                                    <th>PTS</th>
                                    <th>REB</th>
                                    <th>AST</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($awayPlayers as $player): ?>
                                    <tr>
                                        <td>
                                            #<?= $player['jersey_number'] ?>
                                            <?= htmlspecialchars($player['first_name'] . ' ' . $player['last_name']) ?>
                                        </td>
                                        <td>
                                            <?php
                                            $stats = $playerStats['away'][$player['id']] ?? null;
                                            echo $stats['minutes_played'] ?? 0;
                                            ?>
                                        </td>
                                        <td><strong><?= $stats['points'] ?? 0 ?></strong></td>
                                        <td><?= $stats['rebounds'] ?? 0 ?></td>
                                        <td><?= $stats['assists'] ?? 0 ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-danger"
                                                onclick="editPlayerStats(<?= $player['id'] ?>, 'away')">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="<?= BASE_URL ?>/matches/view/<?= $match['id'] ?>" class="btn btn-secondary">
            <i class="fas fa-eye"></i> Pregledaj utakmicu
        </a>
        <button class="btn btn-success" onclick="finishMatch()">
            <i class="fas fa-flag-checkered"></i> Završi utakmicu
        </button>
    </div>
</div>

<style>
    @keyframes blink {
        50% {
            opacity: 0.3;
        }
    }

    .blink {
        animation: blink 1.5s linear infinite;
    }

    .sticky-top {
        position: sticky;
        top: 0;
        z-index: 10;
    }
</style>

<script>
    function addPoints(team, points) {
        const input = document.getElementById(team + 'ScoreInput');
        input.value = parseInt(input.value) + points;
        updateScore();
    }

    function updateScore() {
        const homeScore = document.getElementById('homeScoreInput').value;
        const awayScore = document.getElementById('awayScoreInput').value;

        fetch('<?= BASE_URL ?>/matches/update-score', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `match_id=<?= $match['id'] ?>&home_score=${homeScore}&away_score=${awayScore}&status=live`
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('homeScore').textContent = homeScore;
                    document.getElementById('awayScore').textContent = awayScore;
                } else {
                    alert('Greška: ' + data.message);
                }
            });
    }

    function editPlayerStats(playerId, team) {
        // Ovde možeš dodati modal ili redirect na detaljnu formu
        alert('Edit statistiku za igrača ' + playerId);
    }

    function finishMatch() {
        if (confirm('Da li ste sigurni da želite da završite utakmicu?')) {
            const homeScore = document.getElementById('homeScoreInput').value;
            const awayScore = document.getElementById('awayScoreInput').value;

            fetch('<?= BASE_URL ?>/matches/update-score', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `match_id=<?= $match['id'] ?>&home_score=${homeScore}&away_score=${awayScore}&status=finished`
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.href = '<?= BASE_URL ?>/matches/view/<?= $match['id'] ?>';
                    }
                });
        }
    }

    // Auto refresh every 30 seconds
    setInterval(() => {
        location.reload();
    }, 30000);
</script>