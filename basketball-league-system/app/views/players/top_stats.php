<div class="container mt-4">
    <h1 class="mb-4">
        <i
            class="fas fa-<?= $statType == 'scorers' ? 'fire' : ($statType == 'assisters' ? 'hands-helping' : 'hand-paper') ?>"></i>
        <?php
        $titles = [
            'scorers' => 'Top Strelci',
            'assisters' => 'Top Asistenti',
            'rebounders' => 'Top Skakači'
        ];
        echo $titles[$statType] ?? 'Top Igrači';
        ?>
    </h1>

    <?php if ($activeSeason): ?>
        <p class="text-muted">Sezona: <?= $activeSeason['name'] ?></p>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Igrač</th>
                            <th>Tim</th>
                            <th>GP</th>
                            <?php if ($statType == 'scorers'): ?>
                                <th>PPG</th>
                                <th>Total PTS</th>
                                <th>RPG</th>
                                <th>APG</th>
                            <?php elseif ($statType == 'assisters'): ?>
                                <th>APG</th>
                                <th>Total AST</th>
                                <th>PPG</th>
                                <th>RPG</th>
                            <?php else: ?>
                                <th>RPG</th>
                                <th>Total REB</th>
                                <th>PPG</th>
                                <th>APG</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $rank = 1;
                        foreach ($players as $player): ?>
                            <tr>
                                <td><strong><?= $rank++ ?></strong></td>
                                <td>
                                    <?php if ($player['photo']): ?>
                                        <img src="<?= BASE_URL ?>/<?= $player['photo'] ?>" class="rounded-circle me-2"
                                            style="width: 30px; height: 30px; object-fit: cover;">
                                    <?php endif; ?>
                                    <a href="<?= BASE_URL ?>/players/view/<?= $player['id'] ?>">
                                        <?= htmlspecialchars($player['full_name']) ?>
                                    </a>
                                </td>
                                <td>
                                    <a href="<?= BASE_URL ?>/teams/view/<?= $player['team_id'] ?>">
                                        <?= htmlspecialchars($player['team_short_name']) ?>
                                    </a>
                                </td>
                                <td><?= $player['matches_played'] ?></td>
                                <?php if ($statType == 'scorers'): ?>
                                    <td><strong class="text-primary"><?= number_format($player['avg_points'], 1) ?></strong>
                                    </td>
                                    <td><?= $player['total_points'] ?? '-' ?></td>
                                    <td><?= number_format($player['avg_rebounds'], 1) ?></td>
                                    <td><?= number_format($player['avg_assists'], 1) ?></td>
                                <?php elseif ($statType == 'assisters'): ?>
                                    <td><strong class="text-success"><?= number_format($player['avg_assists'], 1) ?></strong>
                                    </td>
                                    <td><?= $player['total_assists'] ?? '-' ?></td>
                                    <td><?= number_format($player['avg_points'], 1) ?></td>
                                    <td><?= number_format($player['avg_rebounds'], 1) ?></td>
                                <?php else: ?>
                                    <td><strong class="text-warning"><?= number_format($player['avg_rebounds'], 1) ?></strong>
                                    </td>
                                    <td><?= $player['total_rebounds'] ?? '-' ?></td>
                                    <td><?= number_format($player['avg_points'], 1) ?></td>
                                    <td><?= number_format($player['avg_assists'], 1) ?></td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>