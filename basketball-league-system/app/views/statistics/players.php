<div class="container mt-4">
    <h1 class="mb-4">
        <i class="fas fa-running"></i> Statistika igrača
    </h1>

    <?php if ($activeSeason): ?>
        <p class="text-muted">Sezona: <?= $activeSeason['name'] ?></p>
    <?php endif; ?>

    <!-- Filteri -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="<?= BASE_URL ?>/statistics/players" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Minimalno utakmica</label>
                    <input type="number" name="min_games" class="form-control" value="<?= $_GET['min_games'] ?? 5 ?>" min="0">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tim</label>
                    <select name="team_id" class="form-select">
                        <option value="">Svi timovi</option>
                        <?php foreach ($teams as $team): ?>
                            <option value="<?= $team['id'] ?>" <?= ($_GET['team_id'] ?? '') == $team['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($team['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sortiranje</label>
                    <select name="sort" class="form-select">
                        <option value="points" <?= ($_GET['sort'] ?? '') == 'points' ? 'selected' : '' ?>>Poeni</option>
                        <option value="rebounds" <?= ($_GET['sort'] ?? '') == 'rebounds' ? 'selected' : '' ?>>Skokovi</option>
                        <option value="assists" <?= ($_GET['sort'] ?? '') == 'assists' ? 'selected' : '' ?>>Asistencije</option>
                        <option value="efficiency" <?= ($_GET['sort'] ?? '') == 'efficiency' ? 'selected' : '' ?>>Efficiency</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter"></i> Filtriraj
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabela statistike -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Igrač</th>
                            <th>Tim</th>
                            <th class="text-center">GP</th>
                            <th class="text-center">MIN</th>
                            <th class="text-center">PTS</th>
                            <th class="text-center">REB</th>
                            <th class="text-center">AST</th>
                            <th class="text-center">STL</th>
                            <th class="text-center">BLK</th>
                            <th class="text-center">FG%</th>
                            <th class="text-center">3P%</th>
                            <th class="text-center">FT%</th>
                            <th class="text-center">EFF</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($players)): ?>
                            <?php $rank = 1; foreach ($players as $player): ?>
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
                                    <td class="text-center"><?= $player['games_played'] ?></td>
                                    <td class="text-center"><?= number_format($player['avg_minutes'], 1) ?></td>
                                    <td class="text-center"><strong><?= number_format($player['avg_points'], 1) ?></strong></td>
                                    <td class="text-center"><?= number_format($player['avg_rebounds'], 1) ?></td>
                                    <td class="text-center"><?= number_format($player['avg_assists'], 1) ?></td>
                                    <td class="text-center"><?= number_format($player['avg_steals'], 1) ?></td>
                                    <td class="text-center"><?= number_format($player['avg_blocks'], 1) ?></td>
                                    <td class="text-center"><?= number_format($player['fg_percentage'] * 100, 1) ?>%</td>
                                    <td class="text-center"><?= number_format($player['three_percentage'] * 100, 1) ?>%</td>
                                    <td class="text-center"><?= number_format($player['ft_percentage'] * 100, 1) ?>%</td>
                                    <td class="text-center"><strong><?= number_format($player['avg_efficiency'], 1) ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="14" class="text-center py-4">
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
                <div class="col-md-3">
                    <strong>GP</strong> - Odigrane utakmice<br>
                    <strong>MIN</strong> - Minuti po utakmici<br>
                    <strong>PTS</strong> - Poeni po utakmici<br>
                    <strong>REB</strong> - Skokovi po utakmici
                </div>
                <div class="col-md-3">
                    <strong>AST</strong> - Asistencije po utakmici<br>
                    <strong>STL</strong> - Ukradene lopte<br>
                    <strong>BLK</strong> - Blokade<br>
                    <strong>FG%</strong> - Procenat šuta iz igre
                </div>
                <div class="col-md-3">
                    <strong>3P%</strong> - Procenat trojki<br>
                    <strong>FT%</strong> - Procenat slobodnih bacanja<br>
                    <strong>EFF</strong> - Efficiency rating
                </div>
            </div>
        </div>
    </div>
</div>