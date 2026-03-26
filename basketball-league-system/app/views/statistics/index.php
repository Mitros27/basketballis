<div class="container mt-4">
    <h1 class="mb-4">
        <i class="fas fa-chart-bar"></i> Statistika
    </h1>

    <?php if ($activeSeason): ?>
        <p class="text-muted">Sezona: <?= $activeSeason['name'] ?></p>
    <?php endif; ?>

    <!-- Brzi linkovi -->
    <div class="row mb-4">
        <div class="col-md-3">
            <a href="<?= BASE_URL ?>/statistics/players" class="card text-decoration-none hover-card">
                <div class="card-body text-center">
                    <i class="fas fa-running fa-3x text-primary mb-3"></i>
                    <h5>Statistika igrača</h5>
                    <p class="text-muted">Proseci, totali, lideri</p>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="<?= BASE_URL ?>/statistics/teams" class="card text-decoration-none hover-card">
                <div class="card-body text-center">
                    <i class="fas fa-users fa-3x text-success mb-3"></i>
                    <h5>Statistika timova</h5>
                    <p class="text-muted">Učinak, forma, head-to-head</p>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="<?= BASE_URL ?>/statistics/charts" class="card text-decoration-none hover-card">
                <div class="card-body text-center">
                    <i class="fas fa-chart-line fa-3x text-warning mb-3"></i>
                    <h5>Dijagrami</h5>
                    <p class="text-muted">Vizuelna analiza podataka</p>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="<?= BASE_URL ?>/statistics/season-report" class="card text-decoration-none hover-card">
                <div class="card-body text-center">
                    <i class="fas fa-file-alt fa-3x text-danger mb-3"></i>
                    <h5>Izveštaj sezone</h5>
                    <p class="text-muted">Kompletan pregled</p>
                </div>
            </a>
        </div>
    </div>

    <!-- Top performansi -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-fire"></i> Top 5 Strelaca</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <?php if (!empty($topScorers)): ?>
                            <?php foreach (array_slice($topScorers, 0, 5) as $index => $player): ?>
                                <a href="<?= BASE_URL ?>/players/view/<?= $player['id'] ?>"
                                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?= $index + 1 ?>.</strong>
                                        <?= htmlspecialchars($player['full_name']) ?>
                                        <small class="text-muted">(<?= $player['team_short_name'] ?>)</small>
                                    </div>
                                    <span class="badge bg-primary rounded-pill"><?= number_format($player['avg_points'], 1) ?>
                                        PPG</span>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted text-center py-3">Nema podataka</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-hands-helping"></i> Top 5 Asistenata</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <?php if (!empty($topAssisters)): ?>
                            <?php foreach (array_slice($topAssisters, 0, 5) as $index => $player): ?>
                                <a href="<?= BASE_URL ?>/players/view/<?= $player['id'] ?>"
                                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?= $index + 1 ?>.</strong>
                                        <?= htmlspecialchars($player['full_name']) ?>
                                        <small class="text-muted">(<?= $player['team_short_name'] ?>)</small>
                                    </div>
                                    <span class="badge bg-success rounded-pill"><?= number_format($player['avg_assists'], 1) ?>
                                        APG</span>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted text-center py-3">Nema podataka</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="fas fa-hand-paper"></i> Top 5 Skakača</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <?php if (!empty($topRebounders)): ?>
                            <?php foreach (array_slice($topRebounders, 0, 5) as $index => $player): ?>
                                <a href="<?= BASE_URL ?>/players/view/<?= $player['id'] ?>"
                                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?= $index + 1 ?>.</strong>
                                        <?= htmlspecialchars($player['full_name']) ?>
                                        <small class="text-muted">(<?= $player['team_short_name'] ?>)</small>
                                    </div>
                                    <span
                                        class="badge bg-warning text-dark rounded-pill"><?= number_format($player['avg_rebounds'], 1) ?>
                                        RPG</span>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted text-center py-3">Nema podataka</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-trophy"></i> Najuspešniji timovi</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <?php if (!empty($topTeams)): ?>
                            <?php foreach (array_slice($topTeams, 0, 5) as $index => $team): ?>
                                <a href="<?= BASE_URL ?>/teams/view/<?= $team['id'] ?>"
                                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    <div>
                                        <?php if ($team['logo']): ?>
                                            <img src="<?= BASE_URL ?>/<?= $team['logo'] ?>"
                                                style="width: 25px; height: 25px; object-fit: contain;" class="me-2">
                                        <?php endif; ?>
                                        <strong><?= $index + 1 ?>.</strong>
                                        <?= htmlspecialchars($team['name']) ?>
                                    </div>
                                    <span class="badge bg-info rounded-pill"><?= $team['wins'] ?>-<?= $team['losses'] ?>
                                        (<?= number_format($team['win_percentage'] * 100, 1) ?>%)</span>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted text-center py-3">Nema podataka</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Export opcije -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-download"></i> Export podataka</h5>
                </div>
                <div class="card-body">
                    <p>Preuzmite statistiku u različitim formatima:</p>
                    <div class="btn-group" role="group">
                        <a href="<?= BASE_URL ?>/statistics/export?format=json" class="btn btn-outline-primary">
                            <i class="fas fa-file-code"></i> JSON
                        </a>
                        <a href="<?= BASE_URL ?>/statistics/export?format=xml" class="btn btn-outline-success">
                            <i class="fas fa-file-code"></i> XML
                        </a>
                        <a href="<?= BASE_URL ?>/statistics/export?format=csv" class="btn btn-outline-info">
                            <i class="fas fa-file-csv"></i> CSV
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-card {
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
    }
</style>