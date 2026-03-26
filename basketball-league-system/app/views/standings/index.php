<div class="container mt-4">
    <h1 class="mb-4">
        <i class="fas fa-list-ol"></i> Tabela
    </h1>

    <?php if ($activeSeason): ?>
        <div class="row mb-4">
            <div class="col-md-6">
                <p class="lead">Sezona: <strong><?= $activeSeason['name'] ?></strong></p>
            </div>
            <div class="col-md-6 text-end">
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-calendar"></i> Promeni sezonu
                    </button>
                    <ul class="dropdown-menu">
                        <?php foreach ($seasons as $season): ?>
                            <li>
                                <a class="dropdown-item <?= $season['id'] == $activeSeason['id'] ? 'active' : '' ?>"
                                    href="<?= BASE_URL ?>/standings?season_id=<?= $season['id'] ?>">
                                    <?= htmlspecialchars($season['name']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Tabela -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Tim</th>
                            <th class="text-center">W</th>
                            <th class="text-center">L</th>
                            <th class="text-center">WIN%</th>
                            <th class="text-center">PF</th>
                            <th class="text-center">PA</th>
                            <th class="text-center">DIFF</th>
                            <th class="text-center">PPG</th>
                            <th class="text-center">OPPG</th>
                            <th class="text-center">HOME</th>
                            <th class="text-center">AWAY</th>
                            <th class="text-center">STREAK</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($teams)): ?>
                            <?php foreach ($teams as $team): ?>
                                <tr>
                                    <td><strong><?= $team['position'] ?></strong></td>
                                    <td>
                                        <?php if ($team['logo']): ?>
                                            <img src="<?= BASE_URL ?>/<?= $team['logo'] ?>"
                                                alt="<?= htmlspecialchars($team['name']) ?>"
                                                style="width: 25px; height: 25px; object-fit: contain;" class="me-2">
                                        <?php endif; ?>
                                        <a href="<?= BASE_URL ?>/teams/view/<?= $team['id'] ?>">
                                            <strong><?= htmlspecialchars($team['name']) ?></strong>
                                        </a>
                                    </td>
                                    <td class="text-center"><strong class="text-success"><?= $team['wins'] ?></strong></td>
                                    <td class="text-center"><strong class="text-danger"><?= $team['losses'] ?></strong></td>
                                    <td class="text-center">
                                        <span
                                            class="badge bg-primary"><?= number_format($team['win_percentage'] * 100, 1) ?>%</span>
                                    </td>
                                    <td class="text-center"><?= $team['points_for'] ?></td>
                                    <td class="text-center"><?= $team['points_against'] ?></td>
                                    <td class="text-center">
                                        <?php
                                        $diff = $team['points_for'] - $team['points_against'];
                                        $diffClass = $diff > 0 ? 'text-success' : ($diff < 0 ? 'text-danger' : '');
                                        ?>
                                        <strong class="<?= $diffClass ?>">
                                            <?= $diff > 0 ? '+' : '' ?>         <?= $diff ?>
                                        </strong>
                                    </td>
                                    <td class="text-center"><?= $team['ppg'] ?></td>
                                    <td class="text-center"><?= $team['oppg'] ?></td>
                                    <td class="text-center">
                                        <small><?= $team['home_wins'] ?? 0 ?>-<?= ($team['wins'] - ($team['home_wins'] ?? 0)) ?></small>
                                    </td>
                                    <td class="text-center">
                                        <small><?= $team['away_wins'] ?? 0 ?>-<?= ($team['losses'] - ($team['away_wins'] ?? 0)) ?></small>
                                    </td>
                                    <td class="text-center">
                                        <?php
                                        $streak = $team['current_streak'] ?? 0;
                                        if ($streak > 0): ?>
                                            <span class="badge bg-success">W<?= $streak ?></span>
                                        <?php elseif ($streak < 0): ?>
                                            <span class="badge bg-danger">L<?= abs($streak) ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="13" class="text-center py-4">
                                    <i class="fas fa-info-circle fa-2x text-muted mb-2"></i>
                                    <p>Nema podataka za prikaz</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Legenda -->
    <div class="card mt-4">
        <div class="card-body">
            <h5>Legenda:</h5>
            <div class="row">
                <div class="col-md-4">
                    <strong>W</strong> - Pobede (Wins)<br>
                    <strong>L</strong> - Porazi (Losses)<br>
                    <strong>WIN%</strong> - Procenat pobeda<br>
                    <strong>PF</strong> - Poeni postignuti (Points For)
                </div>
                <div class="col-md-4">
                    <strong>PA</strong> - Poeni primljeni (Points Against)<br>
                    <strong>DIFF</strong> - Razlika poena<br>
                    <strong>PPG</strong> - Prosek postignutih poena po utakmici<br>
                    <strong>OPPG</strong> - Prosek primljenih poena po utakmici
                </div>
                <div class="col-md-4">
                    <strong>HOME</strong> - Učinak kod kuće<br>
                    <strong>AWAY</strong> - Učinak u gostima<br>
                    <strong>STREAK</strong> - Trenutni niz (W=pobede, L=porazi)
                </div>
            </div>
        </div>
    </div>
</div>