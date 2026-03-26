<div class="container mt-4">
    <h1 class="mb-4">
        <i class="fas fa-clipboard-list"></i> Menadžer Panel
    </h1>

    <?php if (!empty($team)): ?>
        <!-- Tim Info -->
        <div class="card mb-4 border-primary">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-2 text-center">
                        <?php if ($team['logo']): ?>
                            <img src="<?= BASE_URL ?>/<?= $team['logo'] ?>"
                                style="width: 100px; height: 100px; object-fit: contain;">
                        <?php endif; ?>
                    </div>
                    <div class="col-md-10">
                        <h2><?= htmlspecialchars($team['name']) ?></h2>
                        <p class="mb-1"><strong>Grad:</strong> <?= htmlspecialchars($team['city']) ?></p>
                        <p class="mb-1"><strong>Arena:</strong> <?= htmlspecialchars($team['arena'] ?? 'N/A') ?></p>
                        <p class="mb-1"><strong>Trener:</strong> <?= htmlspecialchars($team['coach'] ?? 'N/A') ?></p>
                        <?php if ($activeSeason): ?>
                            <p class="mb-0">
                                <strong>Učinak u sezoni <?= $activeSeason['name'] ?>:</strong>
                                <span class="badge bg-success"><?= $team['wins'] ?? 0 ?> W</span>
                                <span class="badge bg-danger"><?= $team['losses'] ?? 0 ?> L</span>
                                <span
                                    class="badge bg-primary"><?= number_format(($team['win_percentage'] ?? 0) * 100, 1) ?>%</span>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistike -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-white bg-primary">
                    <div class="card-body text-center">
                        <h6 class="text-uppercase">Broj igrača</h6>
                        <h2><?= $stats['total_players'] ?? 0 ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-success">
                    <div class="card-body text-center">
                        <h6 class="text-uppercase">Odigrane utakmice</h6>
                        <h2><?= $stats['matches_played'] ?? 0 ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-warning">
                    <div class="card-body text-center">
                        <h6 class="text-uppercase">Prosek poena</h6>
                        <h2><?= number_format($stats['avg_points'] ?? 0, 1) ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-info">
                    <div class="card-body text-center">
                        <h6 class="text-uppercase">Pozicija</h6>
                        <h2><?= $stats['position'] ?? '-' ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Brze akcije -->
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-bolt"></i> Brze akcije</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <a href="<?= BASE_URL ?>/teams/view/<?= $team['id'] ?>"
                                    class="btn btn-outline-primary btn-lg w-100">
                                    <i class="fas fa-eye d-block fa-2x mb-2"></i>
                                    Pregled tima
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="<?= BASE_URL ?>/teams/edit/<?= $team['id'] ?>"
                                    class="btn btn-outline-warning btn-lg w-100">
                                    <i class="fas fa-edit d-block fa-2x mb-2"></i>
                                    Izmeni tim
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="<?= BASE_URL ?>/players/create" class="btn btn-outline-success btn-lg w-100">
                                    <i class="fas fa-user-plus d-block fa-2x mb-2"></i>
                                    Dodaj igrača
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="<?= BASE_URL ?>/matches?team_id=<?= $team['id'] ?>"
                                    class="btn btn-outline-info btn-lg w-100">
                                    <i class="fas fa-calendar d-block fa-2x mb-2"></i>
                                    Raspored utakmica
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Igrači -->
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-users"></i> Roster</h5>
                        <a href="<?= BASE_URL ?>/players/create" class="btn btn-sm btn-success">
                            <i class="fas fa-plus"></i> Dodaj igrača
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Ime</th>
                                        <th>Pozicija</th>
                                        <th>Status</th>
                                        <th>PPG</th>
                                        <th>RPG</th>
                                        <th>APG</th>
                                        <th>Akcije</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($players)): ?>
                                        <?php foreach ($players as $player): ?>
                                            <tr>
                                                <td><strong><?= $player['jersey_number'] ?? '-' ?></strong></td>
                                                <td>
                                                    <?php if ($player['photo']): ?>
                                                        <img src="<?= BASE_URL ?>/<?= $player['photo'] ?>" class="rounded-circle me-1"
                                                            style="width: 25px; height: 25px; object-fit: cover;">
                                                    <?php endif; ?>
                                                    <a href="<?= BASE_URL ?>/players/view/<?= $player['id'] ?>">
                                                        <?= htmlspecialchars($player['full_name']) ?>
                                                    </a>
                                                    <?php if ($player['is_captain']): ?>
                                                        <i class="fas fa-crown text-warning" title="Kapiten"></i>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= $player['position'] ?? '-' ?></td>
                                                <td>
                                                    <?php
                                                    $statusClass = [
                                                        'active' => 'success',
                                                        'injured' => 'danger',
                                                        'suspended' => 'warning',
                                                        'inactive' => 'secondary'
                                                    ];
                                                    ?>
                                                    <span class="badge bg-<?= $statusClass[$player['status']] ?? 'secondary' ?>">
                                                        <?= ucfirst($player['status']) ?>
                                                    </span>
                                                </td>
                                                <td><?= number_format($player['avg_points'] ?? 0, 1) ?></td>
                                                <td><?= number_format($player['avg_rebounds'] ?? 0, 1) ?></td>
                                                <td><?= number_format($player['avg_assists'] ?? 0, 1) ?></td>
                                                <td>
                                                    <a href="<?= BASE_URL ?>/players/edit/<?= $player['id'] ?>"
                                                        class="btn btn-sm btn-warning" title="Izmeni">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="8" class="text-center py-3">Nema igrača</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Nadolazeće utakmice -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-calendar-check"></i> Nadolazeće utakmice</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($upcomingMatches)): ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($upcomingMatches as $match): ?>
                                    <a href="<?= BASE_URL ?>/matches/view/<?= $match['id'] ?>"
                                        class="list-group-item list-group-item-action">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <strong>
                                                    <?= $match['home_team_id'] == $team['id'] ? 'vs' : '@' ?>
                                                    <?= $match['home_team_id'] == $team['id'] ?
                                                        htmlspecialchars($match['away_team_short']) :
                                                        htmlspecialchars($match['home_team_short']) ?>
                                                </strong>
                                                <br>
                                                <small class="text-muted">
                                                    <?= date('d.m.Y H:i', strtotime($match['match_date'])) ?>
                                                    <br>
                                                    <?= htmlspecialchars($match['venue'] ?? 'TBA') ?>
                                                </small>
                                            </div>
                                            <span
                                                class="badge bg-<?= $match['home_team_id'] == $team['id'] ? 'success' : 'primary' ?>">
                                                <?= $match['home_team_id'] == $team['id'] ? 'HOME' : 'AWAY' ?>
                                            </span>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted text-center py-3">Nema nadolazećih utakmica</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Poslednji rezultati -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-history"></i> Poslednji rezultati</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($recentResults)): ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($recentResults as $match): ?>
                                    <?php
                                    $isHome = $match['home_team_id'] == $team['id'];
                                    $teamScore = $isHome ? $match['home_team_score'] : $match['away_team_score'];
                                    $oppScore = $isHome ? $match['away_team_score'] : $match['home_team_score'];
                                    $won = $teamScore > $oppScore;
                                    $opponent = $isHome ? $match['away_team_short'] : $match['home_team_short'];
                                    ?>
                                    <a href="<?= BASE_URL ?>/matches/view/<?= $match['id'] ?>"
                                        class="list-group-item list-group-item-action">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <span class="badge bg-<?= $won ? 'success' : 'danger' ?>">
                                                    <?= $won ? 'W' : 'L' ?>
                                                </span>
                                                <strong><?= $isHome ? 'vs' : '@' ?>             <?= htmlspecialchars($opponent) ?></strong>
                                                <br>
                                                <small class="text-muted">
                                                    <?= date('d.m.Y', strtotime($match['match_date'])) ?>
                                                </small>
                                            </div>
                                            <h5 class="mb-0">
                                                <strong class="<?= $won ? 'text-success' : 'text-danger' ?>">
                                                    <?= $teamScore ?>-<?= $oppScore ?>
                                                </strong>
                                            </h5>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted text-center py-3">Nema rezultata</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

    <?php else: ?>
        <!-- Nema tima dodeljenog -->
        <div class="alert alert-warning">
            <h4><i class="fas fa-exclamation-triangle"></i> Nemate dodeljen tim</h4>
            <p>Kontaktirajte administratora da vam dodeli tim koji ćete upravljati.</p>
        </div>
    <?php endif; ?>
</div>