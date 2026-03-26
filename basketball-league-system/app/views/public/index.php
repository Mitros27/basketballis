<div class="hero-section bg-dark text-white py-5 mb-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="display-4 mb-3">
                    <i class="fas fa-basketball-ball"></i> Basketball League
                </h1>
                <p class="lead">Najbolja košarkaška liga u regionu</p>
                <?php if ($activeSeason): ?>
                    <p class="mb-4">Trenutno: <strong><?= $activeSeason['name'] ?></strong></p>
                <?php endif; ?>
                <div class="btn-group">
                    <a href="<?= BASE_URL ?>/public/standings" class="btn btn-primary btn-lg">
                        <i class="fas fa-list-ol"></i> Tabela
                    </a>
                    <a href="<?= BASE_URL ?>/public/schedule" class="btn btn-success btn-lg">
                        <i class="fas fa-calendar"></i> Raspored
                    </a>
                    <a href="<?= BASE_URL ?>/public/stats" class="btn btn-info btn-lg">
                        <i class="fas fa-chart-bar"></i> Statistika
                    </a>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <i class="fas fa-trophy fa-10x opacity-25"></i>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <!-- Live utakmice -->
    <?php if (!empty($liveMatches)): ?>
        <div class="mb-5">
            <h2 class="mb-4">
                <i class="fas fa-circle text-danger blink"></i> LIVE SADA
            </h2>
            <div class="row">
                <?php foreach ($liveMatches as $match): ?>
                    <div class="col-md-6 mb-3">
                        <div class="card border-danger">
                            <div class="card-body">
                                <div class="row align-items-center text-center">
                                    <div class="col-5">
                                        <?php if ($match['home_team_logo']): ?>
                                            <img src="<?= BASE_URL ?>/<?= $match['home_team_logo'] ?>"
                                                style="width: 50px; height: 50px; object-fit: contain;" class="mb-2">
                                        <?php endif; ?>
                                        <br>
                                        <strong><?= htmlspecialchars($match['home_team_short']) ?></strong>
                                    </div>
                                    <div class="col-2">
                                        <h2 class="mb-0">
                                            <?= $match['home_team_score'] ?><br>
                                            <small class="text-muted">-</small><br>
                                            <?= $match['away_team_score'] ?>
                                        </h2>
                                        <span class="badge bg-danger">LIVE</span>
                                    </div>
                                    <div class="col-5">
                                        <?php if ($match['away_team_logo']): ?>
                                            <img src="<?= BASE_URL ?>/<?= $match['away_team_logo'] ?>"
                                                style="width: 50px; height: 50px; object-fit: contain;" class="mb-2">
                                        <?php endif; ?>
                                        <br>
                                        <strong><?= htmlspecialchars($match['away_team_short']) ?></strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Nadolazeće utakmice -->
    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-calendar-alt"></i> Nadolazeće utakmice</h2>
            <a href="<?= BASE_URL ?>/public/schedule" class="btn btn-outline-primary">
                Vidi sve <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        <div class="row">
            <?php if (!empty($upcomingMatches)): ?>
                <?php foreach (array_slice($upcomingMatches, 0, 4) as $match): ?>
                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <small class="text-muted">
                                    <?= date('d.m.Y', strtotime($match['match_date'])) ?>
                                </small>
                                <br>
                                <small class="text-muted">
                                    <?= date('H:i', strtotime($match['match_date'])) ?>
                                </small>
                                <hr>
                                <div class="mb-2">
                                    <?php if ($match['home_team_logo']): ?>
                                        <img src="<?= BASE_URL ?>/<?= $match['home_team_logo'] ?>"
                                            style="width: 40px; height: 40px; object-fit: contain;">
                                    <?php endif; ?>
                                    <br>
                                    <strong><?= htmlspecialchars($match['home_team_short']) ?></strong>
                                </div>
                                <div class="text-muted mb-2">vs</div>
                                <div>
                                    <?php if ($match['away_team_logo']): ?>
                                        <img src="<?= BASE_URL ?>/<?= $match['away_team_logo'] ?>"
                                            style="width: 40px; height: 40px; object-fit: contain;">
                                    <?php endif; ?>
                                    <br>
                                    <strong><?= htmlspecialchars($match['away_team_short']) ?></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <p class="text-muted text-center">Nema nadolazećih utakmica</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Poslednji rezultati -->
    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-check-circle"></i> Poslednji rezultati</h2>
            <a href="<?= BASE_URL ?>/public/results" class="btn btn-outline-success">
                Vidi sve <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        <div class="list-group">
            <?php if (!empty($recentResults)): ?>
                <?php foreach (array_slice($recentResults, 0, 5) as $match): ?>
                    <div class="list-group-item list-group-item-action">
                        <div class="row align-items-center">
                            <div class="col-md-2 text-muted">
                                <?= date('d.m.Y', strtotime($match['match_date'])) ?>
                            </div>
                            <div class="col-md-8">
                                <div class="row align-items-center text-center">
                                    <div class="col-5 text-end">
                                        <strong><?= htmlspecialchars($match['home_team_name']) ?></strong>
                                    </div>
                                    <div class="col-2">
                                        <h5 class="mb-0">
                                            <strong><?= $match['home_team_score'] ?> - <?= $match['away_team_score'] ?></strong>
                                        </h5>
                                    </div>
                                    <div class="col-5 text-start">
                                        <strong><?= htmlspecialchars($match['away_team_name']) ?></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2 text-end">
                                <span class="badge bg-secondary">FT</span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="list-group-item text-center">Nema rezultata</div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Top igrači -->
    <div class="row mb-5">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="fas fa-fire"></i> Top strelci</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <?php if (!empty($topScorers)): ?>
                            <?php foreach (array_slice($topScorers, 0, 5) as $index => $player): ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div>
                                        <strong><?= $index + 1 ?>.</strong>
                                        <?= htmlspecialchars($player['full_name']) ?>
                                        <br>
                                        <small class="text-muted"><?= $player['team_short_name'] ?></small>
                                    </div>
                                    <h5 class="mb-0 text-danger"><?= number_format($player['avg_points'], 1) ?></h5>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-hands-helping"></i> Top asistenti</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <?php if (!empty($topAssisters)): ?>
                            <?php foreach (array_slice($topAssisters, 0, 5) as $index => $player): ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div>
                                        <strong><?= $index + 1 ?>.</strong>
                                        <?= htmlspecialchars($player['full_name']) ?>
                                        <br>
                                        <small class="text-muted"><?= $player['team_short_name'] ?></small>
                                    </div>
                                    <h5 class="mb-0 text-success"><?= number_format($player['avg_assists'], 1) ?></h5>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-warning">
                    <h5 class="mb-0"><i class="fas fa-hand-paper"></i> Top skakači</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <?php if (!empty($topRebounders)): ?>
                            <?php foreach (array_slice($topRebounders, 0, 5) as $index => $player): ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div>
                                        <strong><?= $index + 1 ?>.</strong>
                                        <?= htmlspecialchars($player['full_name']) ?>
                                        <br>
                                        <small class="text-muted"><?= $player['team_short_name'] ?></small>
                                    </div>
                                    <h5 class="mb-0 text-warning"><?= number_format($player['avg_rebounds'], 1) ?></h5>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hero-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    @keyframes blink {

        0%,
        50%,
        100% {
            opacity: 1;
        }

        25%,
        75% {
            opacity: 0;
        }
    }

    .blink {
        animation: blink 1.5s linear infinite;
    }

    .opacity-25 {
        opacity: 0.25;
    }
</style>