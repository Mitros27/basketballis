<div class="container mt-4">
    <h1 class="mb-4">
        <i class="fas fa-users"></i> Statistika timova
    </h1>

    <?php if ($activeSeason): ?>
        <p class="text-muted">Sezona: <?= $activeSeason['name'] ?></p>
    <?php endif; ?>

    <!-- Ofanzivna i Defanzivna statistika -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-basketball-ball"></i> Najbolji napad (PPG)</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <?php if (!empty($bestOffense)): ?>
                            <?php foreach ($bestOffense as $index => $team): ?>
                                <a href="<?= BASE_URL ?>/teams/view/<?= $team['id'] ?>"
                                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    <div>
                                        <?php if ($team['logo']): ?>
                                            <img src="<?= BASE_URL ?>/<?= $team['logo'] ?>" style="width: 25px; height: 25px;"
                                                class="me-2">
                                        <?php endif; ?>
                                        <strong><?= $index + 1 ?>.</strong> <?= htmlspecialchars($team['name']) ?>
                                    </div>
                                    <span class="badge bg-success rounded-pill"><?= number_format($team['ppg'], 1) ?> PPG</span>
                                </a>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-shield-alt"></i> Najbolja odbrana (OPPG)</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <?php if (!empty($bestDefense)): ?>
                            <?php foreach ($bestDefense as $index => $team): ?>
                                <a href="<?= BASE_URL ?>/teams/view/<?= $team['id'] ?>"
                                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    <div>
                                        <?php if ($team['logo']): ?>
                                            <img src="<?= BASE_URL ?>/<?= $team['logo'] ?>" style="width: 25px; height: 25px;"
                                                class="me-2">
                                        <?php endif; ?>
                                        <strong><?= $index + 1 ?>.</strong> <?= htmlspecialchars($team['name']) ?>
                                    </div>
                                    <span class="badge bg-primary rounded-pill"><?= number_format($team['oppg'], 1) ?>
                                        OPPG</span>
                                </a>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kompletna tabela -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Kompletna statistika timova</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Tim</th>
                            <th class="text-center">W-L</th>
                            <th class="text-center">WIN%</th>
                            <th class="text-center">PPG</th>
                            <th class="text-center">OPPG</th>
                            <th class="text-center">DIFF</th>
                            <th class="text-center">FG%</th>
                            <th class="text-center">3P%</th>
                            <th class="text-center">FT%</th>
                            <th class="text-center">RPG</th>
                            <th class="text-center">APG</th>
                            <th class="text-center">Home</th>
                            <th class="text-center">Away</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($teams)): ?>
                            <?php foreach ($teams as $team): ?>
                                <tr>
                                    <td>
                                        <?php if ($team['logo']): ?>
                                            <img src="<?= BASE_URL ?>/<?= $team['logo'] ?>" style="width: 25px; height: 25px;"
                                                class="me-2">
                                        <?php endif; ?>
                                        <a href="<?= BASE_URL ?>/teams/view/<?= $team['id'] ?>">
                                            <strong><?= htmlspecialchars($team['name']) ?></strong>
                                        </a>
                                    </td>
                                    <td class="text-center"><?= $team['wins'] ?>-<?= $team['losses'] ?></td>
                                    <td class="text-center"><?= number_format($team['win_percentage'] * 100, 1) ?>%</td>
                                    <td class="text-center"><strong><?= number_format($team['ppg'], 1) ?></strong></td>
                                    <td class="text-center"><?= number_format($team['oppg'], 1) ?></td>
                                    <td class="text-center">
                                        <?php
                                        $diff = $team['ppg'] - $team['oppg'];
                                        $class = $diff > 0 ? 'text-success' : 'text-danger';
                                        ?>
                                        <span
                                            class="<?= $class ?>"><?= $diff > 0 ? '+' : '' ?><?= number_format($diff, 1) ?></span>
                                    </td>
                                    <td class="text-center"><?= number_format($team['fg_percentage'] * 100, 1) ?>%</td>
                                    <td class="text-center"><?= number_format($team['three_percentage'] * 100, 1) ?>%</td>
                                    <td class="text-center"><?= number_format($team['ft_percentage'] * 100, 1) ?>%</td>
                                    <td class="text-center"><?= number_format($team['rpg'], 1) ?></td>
                                    <td class="text-center"><?= number_format($team['apg'], 1) ?></td>
                                    <td class="text-center"><small><?= $team['home_record'] ?? '-' ?></small></td>
                                    <td class="text-center"><small><?= $team['away_record'] ?? '-' ?></small></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="13" class="text-center py-4">Nema podataka</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>