<div class="container mt-4">
    <!-- Player Header -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-2 text-center">
                    <?php if ($player['photo']): ?>
                        <img src="<?= BASE_URL ?>/<?= $player['photo'] ?>"
                            alt="<?= htmlspecialchars($player['full_name']) ?>" class="img-fluid rounded"
                            style="max-height: 200px;">
                    <?php else: ?>
                        <i class="fas fa-user-circle fa-8x text-muted"></i>
                    <?php endif; ?>

                    <?php if ($player['jersey_number']): ?>
                        <div class="mt-3">
                            <h2 class="display-4 mb-0">#<?= $player['jersey_number'] ?></h2>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="col-md-7">
                    <h1 class="mb-2">
                        <?= htmlspecialchars($player['full_name']) ?>
                        <?php if ($player['is_captain']): ?>
                            <span class="badge bg-warning text-dark">C</span>
                        <?php endif; ?>
                    </h1>

                    <?php if ($player['team_name']): ?>
                        <h4 class="text-muted mb-3">
                            <a href="<?= BASE_URL ?>/teams/view/<?= $player['team_id'] ?>">
                                <?= htmlspecialchars($player['team_name']) ?>
                            </a>
                        </h4>
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-md-6">
                            <?php if ($player['position']): ?>
                                <p class="mb-2">
                                    <i class="fas fa-map-marker-alt text-primary"></i>
                                    <strong>Pozicija:</strong>
                                    <?php
                                    $positions = [
                                        'PG' => 'Point Guard',
                                        'SG' => 'Shooting Guard',
                                        'SF' => 'Small Forward',
                                        'PF' => 'Power Forward',
                                        'C' => 'Center'
                                    ];
                                    echo $positions[$player['position']] ?? $player['position'];
                                    ?>
                                </p>
                            <?php endif; ?>

                            <?php if ($player['height']): ?>
                                <p class="mb-2">
                                    <i class="fas fa-arrows-alt-v text-primary"></i>
                                    <strong>Visina:</strong> <?= $player['height'] ?> cm
                                </p>
                            <?php endif; ?>

                            <?php if ($player['weight']): ?>
                                <p class="mb-2">
                                    <i class="fas fa-weight text-primary"></i>
                                    <strong>Težina:</strong> <?= $player['weight'] ?> kg
                                </p>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <?php if ($player['age']): ?>
                                <p class="mb-2">
                                    <i class="fas fa-birthday-cake text-primary"></i>
                                    <strong>Godine:</strong> <?= $player['age'] ?>
                                    <?php if ($player['birth_date']): ?>
                                        (<?= date('d.m.Y', strtotime($player['birth_date'])) ?>)
                                    <?php endif; ?>
                                </p>
                            <?php endif; ?>

                            <?php if ($player['nationality']): ?>
                                <p class="mb-2">
                                    <i class="fas fa-flag text-primary"></i>
                                    <strong>Nacionalnost:</strong> <?= htmlspecialchars($player['nationality']) ?>
                                </p>
                            <?php endif; ?>

                            <p class="mb-2">
                                <i class="fas fa-heart text-primary"></i>
                                <strong>Status:</strong>
                                <?php
                                $statusClass = [
                                    'active' => 'success',
                                    'injured' => 'danger',
                                    'suspended' => 'warning',
                                    'inactive' => 'secondary'
                                ];
                                $statusText = [
                                    'active' => 'Aktivan',
                                    'injured' => 'Povređen',
                                    'suspended' => 'Suspendovan',
                                    'inactive' => 'Neaktivan'
                                ];
                                ?>
                                <span class="badge bg-<?= $statusClass[$player['status']] ?? 'secondary' ?>">
                                    <?= $statusText[$player['status']] ?? $player['status'] ?>
                                </span>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <?php if (isset($player['matches_played']) && $player['matches_played'] > 0): ?>
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h6 class="text-muted">Sezonska statistika</h6>
                                <div class="mb-2">
                                    <h2 class="mb-0 text-primary"><?= number_format($player['avg_points'], 1) ?></h2>
                                    <small>Poena/utakmica</small>
                                </div>
                                <div class="row text-center mt-3">
                                    <div class="col-6">
                                        <h5 class="mb-0"><?= number_format($player['avg_rebounds'], 1) ?></h5>
                                        <small class="text-muted">REB</small>
                                    </div>
                                    <div class="col-6">
                                        <h5 class="mb-0"><?= number_format($player['avg_assists'], 1) ?></h5>
                                        <small class="text-muted">AST</small>
                                    </div>
                                </div>
                                <hr>
                                <p class="mb-0"><strong><?= $player['matches_played'] ?></strong> utakmica</p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (
                        isset($_SESSION['role']) && ($_SESSION['role'] === 'admin' ||
                            ($_SESSION['role'] === 'manager' && isset($_SESSION['team_id']) && $_SESSION['team_id'] == $player['team_id']))
                    ): ?>
                        <div class="mt-3">
                            <a href="<?= BASE_URL ?>/players/edit/<?= $player['id'] ?>" class="btn btn-warning w-100 mb-2">
                                <i class="fas fa-edit"></i> Edituj
                            </a>
                            <button onclick="deletePlayer(<?= $player['id'] ?>)" class="btn btn-danger w-100">
                                <i class="fas fa-trash"></i> Obriši
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Stats -->
    <?php if (isset($player['matches_played']) && $player['matches_played'] > 0): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Detaljna statistika - Sezona <?= $activeSeason['name'] ?>
                </h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <div class="stat-box">
                            <h3 class="text-primary"><?= number_format($player['avg_points'], 1) ?></h3>
                            <p class="text-muted mb-0">Poeni/utakmica</p>
                            <small><?= $player['total_points'] ?> ukupno</small>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-box">
                            <h3 class="text-success"><?= number_format($player['avg_rebounds'], 1) ?></h3>
                            <p class="text-muted mb-0">Skokovi/utakmica</p>
                            <small><?= $player['total_rebounds'] ?> ukupno</small>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-box">
                            <h3 class="text-warning"><?= number_format($player['avg_assists'], 1) ?></h3>
                            <p class="text-muted mb-0">Asistencije/utakmica</p>
                            <small><?= $player['total_assists'] ?> ukupno</small>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-box">
                            <h3 class="text-info"><?= number_format($player['avg_minutes'], 1) ?></h3>
                            <p class="text-muted mb-0">Minuti/utakmica</p>
                            <small><?= $player['total_minutes'] ?> ukupno</small>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="row text-center">
                    <div class="col-md-2">
                        <p class="mb-1"><strong><?= number_format($player['avg_steals'], 1) ?></strong></p>
                        <small class="text-muted">Ukradene lopte</small>
                    </div>
                    <div class="col-md-2">
                        <p class="mb-1"><strong><?= number_format($player['avg_blocks'], 1) ?></strong></p>
                        <small class="text-muted">Blokade</small>
                    </div>
                    <div class="col-md-2">
                        <p class="mb-1"><strong><?= number_format($player['avg_turnovers'], 1) ?></strong></p>
                        <small class="text-muted">Izgubljene lopte</small>
                    </div>
                    <div class="col-md-2">
                        <p class="mb-1"><strong><?= $player['matches_started'] ?></strong></p>
                        <small class="text-muted">Starter</small>
                    </div>
                    <div class="col-md-2">
                        <p class="mb-1"><strong><?= number_format($player['efficiency_rating'], 1) ?></strong></p>
                        <small class="text-muted">Efficiency</small>
                    </div>
                    <div class="col-md-2">
                        <p class="mb-1"><strong><?= $player['matches_played'] ?></strong></p>
                        <small class="text-muted">Utakmice</small>
                    </div>
                </div>

                <?php if ($player['field_goals_attempted'] > 0): ?>
                    <hr>
                    <h6>Šuterska statistika</h6>
                    <div class="row">
                        <div class="col-md-4">
                            <p class="mb-1">
                                <strong>FG:</strong>
                                <?= $player['field_goals_made'] ?>/<?= $player['field_goals_attempted'] ?>
                                (<?= number_format(($player['field_goals_made'] / $player['field_goals_attempted']) * 100, 1) ?>%)
                            </p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-1">
                                <strong>3PT:</strong>
                                <?= $player['three_pointers_made'] ?>/<?= $player['three_pointers_attempted'] ?>
                                <?php if ($player['three_pointers_attempted'] > 0): ?>
                                    (<?= number_format(($player['three_pointers_made'] / $player['three_pointers_attempted']) * 100, 1) ?>%)
                                <?php endif; ?>
                            </p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-1">
                                <strong>FT:</strong>
                                <?= $player['free_throws_made'] ?>/<?= $player['free_throws_attempted'] ?>
                                <?php if ($player['free_throws_attempted'] > 0): ?>
                                    (<?= number_format(($player['free_throws_made'] / $player['free_throws_attempted']) * 100, 1) ?>%)
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Performance Trend -->
    <?php if (!empty($performanceTrend)): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-line"></i> Trend performansi (zadnja 3 meseca)</h5>
            </div>
            <div class="card-body">
                <canvas id="performanceChart" height="80"></canvas>
            </div>
        </div>
    <?php endif; ?>

    <!-- Recent Games -->
    <?php if (!empty($matchStats)): ?>
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-history"></i> Poslednjih 10 utakmica</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Datum</th>
                                <th>Protivnik</th>
                                <th>Rezultat</th>
                                <th>MIN</th>
                                <th>PTS</th>
                                <th>REB</th>
                                <th>AST</th>
                                <th>STL</th>
                                <th>BLK</th>
                                <th>FG</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($matchStats as $stat): ?>
                                <tr>
                                    <td><?= date('d.m.Y', strtotime($stat['match_date'])) ?></td>
                                    <td>
                                        <?php
                                        $isHome = $stat['home_team_id'] == $player['team_id'];
                                        $opponent = $isHome ? $stat['away_team_short'] : $stat['home_team_short'];
                                        $prefix = $isHome ? 'vs' : '@';
                                        ?>
                                        <a href="<?= BASE_URL ?>/matches/view/<?= $stat['match_id'] ?>">
                                            <?= $prefix ?>         <?= htmlspecialchars($opponent) ?>
                                        </a>
                                    </td>
                                    <td>
                                        <?php
                                        $playerTeamScore = $isHome ? $stat['home_team_score'] : $stat['away_team_score'];
                                        $opponentScore = $isHome ? $stat['away_team_score'] : $stat['home_team_score'];
                                        $won = $playerTeamScore > $opponentScore;
                                        ?>
                                        <span class="badge bg-<?= $won ? 'success' : 'danger' ?>">
                                            <?= $won ? 'W' : 'L' ?>
                                        </span>
                                        <?= $playerTeamScore ?>-<?= $opponentScore ?>
                                    </td>
                                    <td><?= $stat['minutes_played'] ?></td>
                                    <td><strong><?= $stat['points'] ?></strong></td>
                                    <td><?= $stat['rebounds'] ?></td>
                                    <td><?= $stat['assists'] ?></td>
                                    <td><?= $stat['steals'] ?></td>
                                    <td><?= $stat['blocks'] ?></td>
                                    <td><?= $stat['field_goals_made'] ?>/<?= $stat['field_goals_attempted'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php if (!empty($performanceTrend)): ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('performanceChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= json_encode(array_column($performanceTrend, 'month')) ?>,
                datasets: [
                    {
                        label: 'Poeni',
                        data: <?= json_encode(array_column($performanceTrend, 'avg_points')) ?>,
                        borderColor: 'rgb(75, 192, 192)',
                        tension: 0.1
                    },
                    {
                        label: 'Skokovi',
                        data: <?= json_encode(array_column($performanceTrend, 'avg_rebounds')) ?>,
                        borderColor: 'rgb(255, 99, 132)',
                        tension: 0.1
                    },
                    {
                        label: 'Asistencije',
                        data: <?= json_encode(array_column($performanceTrend, 'avg_assists')) ?>,
                        borderColor: 'rgb(255, 205, 86)',
                        tension: 0.1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true
            }
        });
    </script>
<?php endif; ?>

<script>
    function deletePlayer(playerId) {
        if (confirm('Da li ste sigurni da želite da obrišete ovog igrača?')) {
            window.location.href = '<?= BASE_URL ?>/players/delete/' + playerId;
        }
    }
</script>

<style>
    .stat-box {
        padding: 15px;
        border-radius: 8px;
        background: #f8f9fa;
    }

    .stat-box h3 {
        margin-bottom: 5px;
        font-weight: bold;
    }
</style>