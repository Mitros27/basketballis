<div class="container mt-4">
    <h1 class="mb-4">
        <i class="fas fa-file-alt"></i> Izveštaj sezone
    </h1>

    <?php if ($activeSeason): ?>
        <div class="row mb-4">
            <div class="col-md-8">
                <h3><?= $activeSeason['name'] ?></h3>
                <p class="text-muted">
                    <?= date('d.m.Y', strtotime($activeSeason['start_date'])) ?> -
                    <?= date('d.m.Y', strtotime($activeSeason['end_date'])) ?>
                </p>
            </div>
            <div class="col-md-4 text-end">
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="fas fa-print"></i> Štampaj
                </button>
                <a href="<?= BASE_URL ?>/statistics/export-report?format=pdf" class="btn btn-danger">
                    <i class="fas fa-file-pdf"></i> PDF
                </a>
            </div>
        </div>
    <?php endif; ?>

    <!-- Opšti pregled -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Opšti pregled</h5>
        </div>
        <div class="card-body">
            <div class="row text-center">
                <div class="col-md-3">
                    <h2><?= $stats['total_teams'] ?></h2>
                    <p>Timova</p>
                </div>
                <div class="col-md-3">
                    <h2><?= $stats['total_players'] ?></h2>
                    <p>Igrača</p>
                </div>
                <div class="col-md-3">
                    <h2><?= $stats['total_matches'] ?></h2>
                    <p>Utakmica</p>
                </div>
                <div class="col-md-3">
                    <h2><?= number_format($stats['avg_points_per_game'], 1) ?></h2>
                    <p>Prosek poena</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Šampion -->
    <?php if (!empty($champion)): ?>
        <div class="card mb-4 border-warning">
            <div class="card-header bg-warning">
                <h5 class="mb-0"><i class="fas fa-trophy"></i> Šampion sezone</h5>
            </div>
            <div class="card-body text-center">
                <?php if ($champion['logo']): ?>
                    <img src="<?= BASE_URL ?>/<?= $champion['logo'] ?>"
                        style="width: 150px; height: 150px; object-fit: contain;" class="mb-3">
                <?php endif; ?>
                <h2><?= htmlspecialchars($champion['name']) ?></h2>
                <h4><?= $champion['wins'] ?>-<?= $champion['losses'] ?>
                    (<?= number_format($champion['win_percentage'] * 100, 1) ?>%)</h4>
                <p class="lead">Trener: <?= htmlspecialchars($champion['coach'] ?? 'N/A') ?></p>
            </div>
        </div>
    <?php endif; ?>

    <!-- Individualni učinci -->
    <div class="row">
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-danger text-white">
                    <h6 class="mb-0">MVP - Most Valuable Player</h6>
                </div>
                <div class="card-body text-center">
                    <?php if (!empty($mvp)): ?>
                        <?php if ($mvp['photo']): ?>
                            <img src="<?= BASE_URL ?>/<?= $mvp['photo'] ?>" class="rounded-circle mb-2"
                                style="width: 80px; height: 80px; object-fit: cover;">
                        <?php endif; ?>
                        <h5><?= htmlspecialchars($mvp['full_name']) ?></h5>
                        <p class="text-muted"><?= $mvp['team_name'] ?></p>
                        <p>
                            <strong><?= number_format($mvp['avg_points'], 1) ?></strong> PTS |
                            <strong><?= number_format($mvp['avg_rebounds'], 1) ?></strong> REB |
                            <strong><?= number_format($mvp['avg_assists'], 1) ?></strong> AST
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0">Top strelac</h6>
                </div>
                <div class="card-body text-center">
                    <?php if (!empty($topScorer)): ?>
                        <?php if ($topScorer['photo']): ?>
                            <img src="<?= BASE_URL ?>/<?= $topScorer['photo'] ?>" class="rounded-circle mb-2"
                                style="width: 80px; height: 80px; object-fit: cover;">
                        <?php endif; ?>
                        <h5><?= htmlspecialchars($topScorer['full_name']) ?></h5>
                        <p class="text-muted"><?= $topScorer['team_name'] ?></p>
                        <h3><?= number_format($topScorer['avg_points'], 1) ?> PPG</h3>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0">Top asistent</h6>
                </div>
                <div class="card-body text-center">
                    <?php if (!empty($topAssister)): ?>
                        <?php if ($topAssister['photo']): ?>
                            <img src="<?= BASE_URL ?>/<?= $topAssister['photo'] ?>" class="rounded-circle mb-2"
                                style="width: 80px; height: 80px; object-fit: cover;">
                        <?php endif; ?>
                        <h5><?= htmlspecialchars($topAssister['full_name']) ?></h5>
                        <p class="text-muted"><?= $topAssister['team_name'] ?></p>
                        <h3><?= number_format($topAssister['avg_assists'], 1) ?> APG</h3>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Finalna tabela -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Finalna tabela</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tim</th>
                            <th class="text-center">W</th>
                            <th class="text-center">L</th>
                            <th class="text-center">WIN%</th>
                            <th class="text-center">PPG</th>
                            <th class="text-center">OPPG</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($finalStandings)): ?>
                            <?php foreach ($finalStandings as $index => $team): ?>
                                <tr>
                                    <td><strong><?= $index + 1 ?></strong></td>
                                    <td><?= htmlspecialchars($team['name']) ?></td>
                                    <td class="text-center"><?= $team['wins'] ?></td>
                                    <td class="text-center"><?= $team['losses'] ?></td>
                                    <td class="text-center"><?= number_format($team['win_percentage'] * 100, 1) ?>%</td>
                                    <td class="text-center"><?= number_format($team['ppg'], 1) ?></td>
                                    <td class="text-center"><?= number_format($team['oppg'], 1) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Rekordne performanse -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Rekordne performanse</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6>Najbolja individualna performansa:</h6>
                    <?php if (!empty($bestPerformance)): ?>
                        <p>
                            <strong><?= htmlspecialchars($bestPerformance['player_name']) ?></strong> -
                            <?= $bestPerformance['points'] ?> poena vs <?= $bestPerformance['opponent'] ?>
                            <br><small class="text-muted"><?= date('d.m.Y', strtotime($bestPerformance['date'])) ?></small>
                        </p>
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <h6>Utakmica sa najviše poena:</h6>
                    <?php if (!empty($highestScoringGame)): ?>
                        <p>
                            <strong><?= $highestScoringGame['home_team'] ?>     <?= $highestScoringGame['home_score'] ?> -
                                <?= $highestScoringGame['away_score'] ?>     <?= $highestScoringGame['away_team'] ?></strong>
                            <br><small class="text-muted">Ukupno: <?= $highestScoringGame['total_points'] ?> poena</small>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {

        .btn,
        .navbar,
        footer {
            display: none !important;
        }
    }
</style>