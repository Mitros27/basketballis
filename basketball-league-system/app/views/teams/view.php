<div class="container mt-4">
    <!-- Team Header -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-2 text-center">
                    <?php if ($team['logo']): ?>
                        <img src="<?= BASE_URL ?>/<?= $team['logo'] ?>" alt="<?= htmlspecialchars($team['name']) ?>"
                            class="img-fluid" style="max-height: 150px;">
                    <?php else: ?>
                        <i class="fas fa-basketball-ball fa-5x text-muted"></i>
                    <?php endif; ?>
                </div>
                <div class="col-md-7">
                    <h1 class="mb-2"><?= htmlspecialchars($team['name']) ?></h1>
                    <h4 class="text-muted mb-3"><?= htmlspecialchars($team['short_name']) ?></h4>

                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-2">
                                <i class="fas fa-map-marker-alt text-primary"></i>
                                <strong>Grad:</strong> <?= htmlspecialchars($team['city']) ?>
                            </p>
                            <?php if ($team['founded_year']): ?>
                                <p class="mb-2">
                                    <i class="fas fa-calendar text-primary"></i>
                                    <strong>Osnovan:</strong> <?= $team['founded_year'] ?>
                                </p>
                            <?php endif; ?>
                            <?php if ($team['coach']): ?>
                                <p class="mb-2">
                                    <i class="fas fa-user-tie text-primary"></i>
                                    <strong>Trener:</strong> <?= htmlspecialchars($team['coach']) ?>
                                </p>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <?php if ($team['arena']): ?>
                                <p class="mb-2">
                                    <i class="fas fa-building text-primary"></i>
                                    <strong>Arena:</strong> <?= htmlspecialchars($team['arena']) ?>
                                </p>
                            <?php endif; ?>
                            <?php if ($team['capacity']): ?>
                                <p class="mb-2">
                                    <i class="fas fa-users text-primary"></i>
                                    <strong>Kapacitet:</strong> <?= number_format($team['capacity']) ?>
                                </p>
                            <?php endif; ?>
                            <?php if ($team['website']): ?>
                                <p class="mb-2">
                                    <i class="fas fa-globe text-primary"></i>
                                    <strong>Web:</strong>
                                    <a href="<?= htmlspecialchars($team['website']) ?>" target="_blank">
                                        <?= htmlspecialchars($team['website']) ?>
                                    </a>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <?php if (isset($team['wins'])): ?>
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h6 class="text-muted">Učinak sezone</h6>
                                <h2 class="mb-0"><?= $team['wins'] ?> - <?= $team['losses'] ?></h2>
                                <p class="mb-2">Pobede - Porazi</p>
                                <h3 class="text-primary"><?= number_format($team['win_percentage'], 1) ?>%</h3>
                                <small class="text-muted">Win %</small>

                                <?php if (isset($team['current_streak']) && $team['current_streak'] != 0): ?>
                                    <div class="mt-3">
                                        <?php if ($team['current_streak'] > 0): ?>
                                            <span class="badge bg-success">
                                                W<?= $team['current_streak'] ?> pobeda zaredom
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">
                                                L<?= abs($team['current_streak']) ?> poraza zaredom
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (
                        isset($_SESSION['role']) && ($_SESSION['role'] === 'admin' ||
                            ($_SESSION['role'] === 'manager' && isset($_SESSION['team_id']) && $_SESSION['team_id'] == $team['id']))
                    ): ?>
                        <div class="mt-3">
                            <a href="<?= BASE_URL ?>/teams/edit/<?= $team['id'] ?>" class="btn btn-warning w-100 mb-2">
                                <i class="fas fa-edit"></i> Edituj
                            </a>
                            <?php if ($_SESSION['role'] === 'admin'): ?>
                                <button onclick="deleteTeam(<?= $team['id'] ?>)" class="btn btn-danger w-100">
                                    <i class="fas fa-trash"></i> Obriši
                                </button>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Forma tima (poslednje utakmice) -->
    <?php if (!empty($form)): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-line"></i> Forma tima (poslednjih 5 utakmica)</h5>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <?php foreach ($form as $match): ?>
                        <?php if ($match['result'] === 'W'): ?>
                            <span class="badge bg-success me-2 fs-6">W</span>
                        <?php else: ?>
                            <span class="badge bg-danger me-2 fs-6">L</span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>

                <div class="list-group">
                    <?php foreach ($form as $match): ?>
                        <a href="<?= BASE_URL ?>/matches/view/<?= $match['id'] ?>"
                            class="list-group-item list-group-item-action">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><?= htmlspecialchars($match['home_team_name']) ?></strong>
                                    vs
                                    <strong><?= htmlspecialchars($match['away_team_name']) ?></strong>
                                </div>
                                <div>
                                    <?php if ($match['result'] === 'W'): ?>
                                        <span class="badge bg-success">POBEDA</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">PORAZ</span>
                                    <?php endif; ?>
                                    <span class="ms-2"><?= $match['home_team_score'] ?> -
                                        <?= $match['away_team_score'] ?></span>
                                    <small class="text-muted ms-2"><?= date('d.m.Y', strtotime($match['match_date'])) ?></small>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Igrači tima -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-users"></i> Roster - Igrači tima</h5>
            <?php if (
                isset($_SESSION['role']) && ($_SESSION['role'] === 'admin' ||
                    ($_SESSION['role'] === 'manager' && isset($_SESSION['team_id']) && $_SESSION['team_id'] == $team['id']))
            ): ?>
                <a href="<?= BASE_URL ?>/players/create?team_id=<?= $team['id'] ?>" class="btn btn-sm btn-success">
                    <i class="fas fa-plus"></i> Dodaj igrača
                </a>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <?php if (!empty($players)): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Ime</th>
                                <th>Pozicija</th>
                                <th>Visina</th>
                                <th>Težina</th>
                                <th>Godine</th>
                                <th>Nacionalnost</th>
                                <th>Status</th>
                                <th>Akcije</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($players as $player): ?>
                                <tr>
                                    <td><strong><?= $player['jersey_number'] ?? '-' ?></strong></td>
                                    <td>
                                        <a href="<?= BASE_URL ?>/players/view/<?= $player['id'] ?>">
                                            <?= htmlspecialchars($player['first_name'] . ' ' . $player['last_name']) ?>
                                        </a>
                                        <?php if ($player['is_captain']): ?>
                                            <span class="badge bg-warning text-dark">C</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $player['position'] ?? '-' ?></td>
                                    <td><?= $player['height'] ? $player['height'] . ' cm' : '-' ?></td>
                                    <td><?= $player['weight'] ? $player['weight'] . ' kg' : '-' ?></td>
                                    <td><?= $player['age'] ?? '-' ?></td>
                                    <td><?= htmlspecialchars($player['nationality'] ?? '-') ?></td>
                                    <td>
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
                                    </td>
                                    <td>
                                        <a href="<?= BASE_URL ?>/players/view/<?= $player['id'] ?>"
                                            class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Tim trenutno nema igrača u rosteru.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Predstojeće utakmice -->
    <?php if (!empty($upcomingMatches)): ?>
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-calendar"></i> Predstojeće utakmice</h5>
            </div>
            <div class="card-body">
                <div class="list-group">
                    <?php foreach ($upcomingMatches as $match): ?>
                        <a href="<?= BASE_URL ?>/matches/view/<?= $match['id'] ?>"
                            class="list-group-item list-group-item-action">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><?= htmlspecialchars($match['home_team_name']) ?></strong>
                                    vs
                                    <strong><?= htmlspecialchars($match['away_team_name']) ?></strong>
                                </div>
                                <div>
                                    <i class="far fa-calendar-alt"></i>
                                    <?= date('d.m.Y H:i', strtotime($match['match_date'])) ?>
                                    <?php if ($match['venue']): ?>
                                        <small class="text-muted">| <?= htmlspecialchars($match['venue']) ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
    function deleteTeam(teamId) {
        if (confirm('Da li ste sigurni da želite da obrišete ovaj tim? Ova akcija je nepovratna!')) {
            window.location.href = '<?= BASE_URL ?>/teams/delete/' + teamId;
        }
    }
</script>