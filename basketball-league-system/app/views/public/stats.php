<div class="container mt-4">
    <h1 class="mb-4">
        <i class="fas fa-chart-bar"></i> Statistika
    </h1>

    <?php if ($activeSeason): ?>
        <p class="lead">Sezona: <strong><?= $activeSeason['name'] ?></strong></p>
    <?php endif; ?>

    <!-- Top performeri -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-primary">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-fire"></i> Top strelci</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <?php if (!empty($topScorers)): ?>
                            <?php foreach ($topScorers as $index => $player): ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div>
                                        <strong><?= $index + 1 ?>.</strong>
                                        <?= htmlspecialchars($player['full_name']) ?>
                                        <br>
                                        <small class="text-muted"><?= $player['team_short_name'] ?></small>
                                    </div>
                                    <span class="badge bg-primary rounded-pill">
                                        <?= number_format($player['avg_points'], 1) ?> PPG
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-success">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-hands-helping"></i> Top asistenti</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <?php if (!empty($topAssisters)): ?>
                            <?php foreach ($topAssisters as $index => $player): ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div>
                                        <strong><?= $index + 1 ?>.</strong>
                                        <?= htmlspecialchars($player['full_name']) ?>
                                        <br>
                                        <small class="text-muted"><?= $player['team_short_name'] ?></small>
                                    </div>
                                    <span class="badge bg-success rounded-pill">
                                        <?= number_format($player['avg_assists'], 1) ?> APG
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-warning">
                <div class="card-header bg-warning">
                    <h5 class="mb-0"><i class="fas fa-hand-paper"></i> Top skakači</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <?php if (!empty($topRebounders)): ?>
                            <?php foreach ($topRebounders as $index => $player): ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div>
                                        <strong><?= $index + 1 ?>.</strong>
                                        <?= htmlspecialchars($player['full_name']) ?>
                                        <br>
                                        <small class="text-muted"><?= $player['team_short_name'] ?></small>
                                    </div>
                                    <span class="badge bg-warning text-dark rounded-pill">
                                        <?= number_format($player['avg_rebounds'], 1) ?> RPG
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center">
        <a href="<?= BASE_URL ?>/login" class="btn btn-primary btn-lg">
            <i class="fas fa-sign-in-alt"></i> Prijavite se za detaljnu statistiku
        </a>
    </div>
</div>