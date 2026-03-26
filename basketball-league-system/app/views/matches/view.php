<div class="container mt-4">
    <!-- Match Header -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-5 text-center">
                    <?php if ($match['home_team_logo']): ?>
                        <img src="<?= BASE_URL ?>/<?= $match['home_team_logo'] ?>" style="max-height: 80px;" class="mb-2">
                    <?php endif; ?>
                    <h3><?= htmlspecialchars($match['home_team_name']) ?></h3>
                    <a href="<?= BASE_URL ?>/teams/view/<?= $match['home_team_id'] ?>"
                        class="btn btn-sm btn-outline-primary">
                        Tim
                    </a>
                </div>

                <div class="col-md-2 text-center">
                    <?php if ($match['status'] === 'finished' || $match['status'] === 'live'): ?>
                        <h1 class="display-3 mb-0">
                            <?= $match['home_team_score'] ?> - <?= $match['away_team_score'] ?>
                        </h1>
                        <?php if ($match['status'] === 'live'): ?>
                            <span class="badge bg-danger blink">UŽIVO</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">ZAVRŠENO</span>
                        <?php endif; ?>
                    <?php else: ?>
                        <h2 class="text-muted">VS</h2>
                        <p><?= date('d.m.Y H:i', strtotime($match['match_date'])) ?></p>
                        <?php if ($match['status'] === 'scheduled'): ?>
                            <span class="badge bg-info">Zakazano</span>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <div class="col-md-5 text-center">
                    <?php if ($match['away_team_logo']): ?>
                        <img src="<?= BASE_URL ?>/<?= $match['away_team_logo'] ?>" style="max-height: 80px;" class="mb-2">
                    <?php endif; ?>
                    <h3><?= htmlspecialchars($match['away_team_name']) ?></h3>
                    <a href="<?= BASE_URL ?>/teams/view/<?= $match['away_team_id'] ?>"
                        class="btn btn-sm btn-outline-primary">
                        Tim
                    </a>
                </div>
            </div>

            <hr>

            <div class="row text-center">
                <div class="col-md-3">
                    <p class="mb-0"><i class="fas fa-calendar"></i> <strong>Datum:</strong></p>
                    <p><?= date('d.m.Y', strtotime($match['match_date'])) ?></p>
                </div>
                <div class="col-md-3">
                    <p class="mb-0"><i class="fas fa-clock"></i> <strong>Vreme:</strong></p>
                    <p><?= date('H:i', strtotime($match['match_date'])) ?></p>
                </div>
                <div class="col-md-3">
                    <p class="mb-0"><i class="fas fa-building"></i> <strong>Lokacija:</strong></p>
                    <p><?= htmlspecialchars($match['venue'] ?? 'N/A') ?></p>
                </div>
                <div class="col-md-3">
                    <p class="mb-0"><i class="fas fa-users"></i> <strong>Publika:</strong></p>
                    <p><?= $match['attendance'] ? number_format($match['attendance']) : 'N/A' ?></p>
                </div>
            </div>

            <?php if ($match['referee']): ?>
                <div class="text-center">
                    <small class="text-muted"><i class="fas fa-whistle"></i> Sudija:
                        <?= htmlspecialchars($match['referee']) ?></small>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Head to Head -->
    <?php if (!empty($h2h)): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-history"></i> Head to Head</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-4">
                        <h2 class="text-primary"><?= $h2h['team1_wins'] ?></h2>
                        <p>Pobede <?= htmlspecialchars($match['home_team_name']) ?></p>
                    </div>
                    <div class="col-4">
                        <h2><?= $h2h['total_matches'] ?></h2>
                        <p>Ukupno mečeva</p>
                    </div>
                    <div class="col-4">
                        <h2 class="text-danger"><?= $h2h['team2_wins'] ?></h2>
                        <p>Pobede <?= htmlspecialchars($match['away_team_name']) ?></p>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Player Statistics -->
    <?php if (!empty($playerStats['home']) || !empty($playerStats['away'])): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Statistika igrača</h5>
            </div>
            <div class="card-body">
                <!-- Home Team -->
                <h6 class="text-primary"><?= htmlspecialchars($match['home_team_name']) ?></h6>
                <div class="table-responsive mb-4">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Igrač</th>
                                <th>MIN</th>
                                <th>PTS</th>
                                <th>REB</th>
                                <th>AST</th>
                                <th>STL</th>
                                <th>BLK</th>
                                <th>FG</th>
                                <th>3P</th>
                                <th>FT</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($playerStats['home'] as $stat): ?>
                                <tr>
                                    <td>
                                        <a href="<?= BASE_URL ?>/players/view/<?= $stat['player_id'] ?>">
                                            #<?= $stat['jersey_number'] ?>         <?= htmlspecialchars($stat['full_name']) ?>
                                        </a>
                                        <?php if ($stat['is_starter']): ?>
                                            <span class="badge bg-warning text-dark">S</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $stat['minutes_played'] ?></td>
                                    <td><strong><?= $stat['points'] ?></strong></td>
                                    <td><?= $stat['rebounds'] ?></td>
                                    <td><?= $stat['assists'] ?></td>
                                    <td><?= $stat['steals'] ?></td>
                                    <td><?= $stat['blocks'] ?></td>
                                    <td><?= $stat['field_goals_made'] ?>/<?= $stat['field_goals_attempted'] ?></td>
                                    <td><?= $stat['three_pointers_made'] ?>/<?= $stat['three_pointers_attempted'] ?></td>
                                    <td><?= $stat['free_throws_made'] ?>/<?= $stat['free_throws_attempted'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Away Team -->
                <h6 class="text-danger"><?= htmlspecialchars($match['away_team_name']) ?></h6>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Igrač</th>
                                <th>MIN</th>
                                <th>PTS</th>
                                <th>REB</th>
                                <th>AST</th>
                                <th>STL</th>
                                <th>BLK</th>
                                <th>FG</th>
                                <th>3P</th>
                                <th>FT</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($playerStats['away'] as $stat): ?>
                                <tr>
                                    <td>
                                        <a href="<?= BASE_URL ?>/players/view/<?= $stat['player_id'] ?>">
                                            #<?= $stat['jersey_number'] ?>         <?= htmlspecialchars($stat['full_name']) ?>
                                        </a>
                                        <?php if ($stat['is_starter']): ?>
                                            <span class="badge bg-warning text-dark">S</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $stat['minutes_played'] ?></td>
                                    <td><strong><?= $stat['points'] ?></strong></td>
                                    <td><?= $stat['rebounds'] ?></td>
                                    <td><?= $stat['assists'] ?></td>
                                    <td><?= $stat['steals'] ?></td>
                                    <td><?= $stat['blocks'] ?></td>
                                    <td><?= $stat['field_goals_made'] ?>/<?= $stat['field_goals_attempted'] ?></td>
                                    <td><?= $stat['three_pointers_made'] ?>/<?= $stat['three_pointers_attempted'] ?></td>
                                    <td><?= $stat['free_throws_made'] ?>/<?= $stat['free_throws_attempted'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Admin Actions -->
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <div class="card">
            <div class="card-body">
                <h6>Admin akcije:</h6>
                <a href="<?= BASE_URL ?>/matches/edit/<?= $match['id'] ?>" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edituj
                </a>
                <?php if ($match['status'] === 'scheduled' || $match['status'] === 'live'): ?>
                    <a href="<?= BASE_URL ?>/matches/live/<?= $match['id'] ?>" class="btn btn-success">
                        <i class="fas fa-play"></i> Live praćenje
                    </a>
                <?php endif; ?>
                <button onclick="deleteMatch(<?= $match['id'] ?>)" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Obriši
                </button>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
    @keyframes blink {
        50% {
            opacity: 0;
        }
    }

    .blink {
        animation: blink 1s linear infinite;
    }
</style>

<script>
    function deleteMatch(matchId) {
        if (confirm('Da li ste sigurni da želite da obrišete ovu utakmicu?')) {
            window.location.href = '<?= BASE_URL ?>/matches/delete/' + matchId;
        }
    }
</script>