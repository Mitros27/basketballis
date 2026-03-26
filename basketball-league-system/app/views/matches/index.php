<div class="container mt-4">
    <h1 class="mb-4"><i class="fas fa-basketball-ball"></i> Utakmice</h1>

    <!-- Live Matches -->
    <?php if (!empty($liveMatches)): ?>
        <div class="alert alert-danger">
            <h5><i class="fas fa-circle text-danger blink"></i> UŽIVO</h5>
            <?php foreach ($liveMatches as $match): ?>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <strong><?= htmlspecialchars($match['home_team_name']) ?></strong> vs
                        <strong><?= htmlspecialchars($match['away_team_name']) ?></strong>
                    </div>
                    <div>
                        <span class="badge bg-dark fs-6"><?= $match['home_team_score'] ?> -
                            <?= $match['away_team_score'] ?></span>
                        <a href="<?= BASE_URL ?>/matches/view/<?= $match['id'] ?>" class="btn btn-sm btn-primary ms-2">Prati</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Svi statusi</option>
                        <option value="scheduled" <?= $filters['status'] == 'scheduled' ? 'selected' : '' ?>>Zakazane
                        </option>
                        <option value="live" <?= $filters['status'] == 'live' ? 'selected' : '' ?>>Uživo</option>
                        <option value="finished" <?= $filters['status'] == 'finished' ? 'selected' : '' ?>>Završene
                        </option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="team_id" class="form-select">
                        <option value="">Svi timovi</option>
                        <?php foreach ($teams as $team): ?>
                            <option value="<?= $team['id'] ?>" <?= $filters['team_id'] == $team['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($team['short_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="date_from" class="form-control" value="<?= $filters['date_from'] ?>">
                </div>
                <div class="col-md-2">
                    <input type="date" name="date_to" class="form-control" value="<?= $filters['date_to'] ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> Pretraži</button>
                </div>
                <div class="col-md-2">
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <a href="<?= BASE_URL ?>/matches/create" class="btn btn-success w-100"><i class="fas fa-plus"></i>
                            Nova</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Matches List -->
    <?php if (!empty($matches)): ?>
        <div class="list-group">
            <?php foreach ($matches as $match): ?>
                <a href="<?= BASE_URL ?>/matches/view/<?= $match['id'] ?>" class="list-group-item list-group-item-action">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-muted">
                            <?= date('d.m.Y H:i', strtotime($match['match_date'])) ?>
                            <?php if ($match['round']): ?>
                                <br><small>Kolo <?= $match['round'] ?></small>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-8">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="flex-grow-1 text-end pe-3">
                                    <strong><?= htmlspecialchars($match['home_team_name']) ?></strong>
                                </div>
                                <div class="text-center" style="min-width: 100px;">
                                    <?php if ($match['status'] === 'finished'): ?>
                                        <span class="badge bg-dark fs-5"><?= $match['home_team_score'] ?> -
                                            <?= $match['away_team_score'] ?></span>
                                    <?php elseif ($match['status'] === 'live'): ?>
                                        <span class="badge bg-danger fs-5">UŽIVO</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">VS</span>
                                    <?php endif; ?>
                                </div>
                                <div class="flex-grow-1 ps-3">
                                    <strong><?= htmlspecialchars($match['away_team_name']) ?></strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 text-end">
                            <?php if ($match['venue']): ?>
                                <small class="text-muted"><i class="fas fa-map-marker-alt"></i>
                                    <?= htmlspecialchars($match['venue']) ?></small>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <nav class="mt-4">
                <ul class="pagination justify-content-center">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    <?php else: ?>
        <div class="alert alert-info">Nema utakmica za prikaz.</div>
    <?php endif; ?>
</div>

<style>
    @keyframes blink {
        50% {
            opacity: 0;
        }
    }

    .blink {
        animation: blink 1s linear infinite;
    }
</style>