<div class="container mt-4">
    <h1 class="mb-4">
        <i class="fas fa-list-ol"></i> Tabela
    </h1>

    <?php if ($activeSeason): ?>
        <p class="lead">Sezona: <strong><?= $activeSeason['name'] ?></strong></p>
    <?php endif; ?>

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
                                                style="width: 25px; height: 25px; object-fit: contain;" class="me-2">
                                        <?php endif; ?>
                                        <strong><?= htmlspecialchars($team['name']) ?></strong>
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
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center py-4">Nema podataka</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="<?= BASE_URL ?>/login" class="btn btn-primary">
            <i class="fas fa-sign-in-alt"></i> Prijavite se za više detalja
        </a>
    </div>
</div>