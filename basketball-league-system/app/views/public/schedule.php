<div class="container mt-4">
    <h1 class="mb-4">
        <i class="fas fa-calendar"></i> Raspored utakmica
    </h1>

    <?php if ($activeSeason): ?>
        <p class="lead">Sezona: <strong><?= $activeSeason['name'] ?></strong></p>
    <?php endif; ?>

    <!-- Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="<?= BASE_URL ?>/public/schedule" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Sve utakmice</option>
                        <option value="scheduled" <?= ($_GET['status'] ?? '') == 'scheduled' ? 'selected' : '' ?>>Zakazane
                        </option>
                        <option value="live" <?= ($_GET['status'] ?? '') == 'live' ? 'selected' : '' ?>>Live</option>
                        <option value="finished" <?= ($_GET['status'] ?? '') == 'finished' ? 'selected' : '' ?>>Završene
                        </option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Od datuma</label>
                    <input type="date" name="date_from" class="form-control" value="<?= $_GET['date_from'] ?? '' ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter"></i> Filtriraj
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Utakmice -->
    <?php if (!empty($matches)): ?>
        <div class="row">
            <?php foreach ($matches as $match): ?>
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="row align-items-center text-center">
                                <div class="col-5">
                                    <?php if ($match['home_team_logo']): ?>
                                        <img src="<?= BASE_URL ?>/<?= $match['home_team_logo'] ?>"
                                            style="width: 60px; height: 60px; object-fit: contain;" class="mb-2">
                                    <?php endif; ?>
                                    <br>
                                    <strong><?= htmlspecialchars($match['home_team_name']) ?></strong>
                                </div>
                                <div class="col-2">
                                    <?php if ($match['status'] == 'finished' || $match['status'] == 'live'): ?>
                                        <h3 class="mb-0">
                                            <?= $match['home_team_score'] ?><br>
                                            <small class="text-muted">-</small><br>
                                            <?= $match['away_team_score'] ?>
                                        </h3>
                                    <?php else: ?>
                                        <h5 class="mb-0 text-muted">vs</h5>
                                    <?php endif; ?>
                                    <span class="badge bg-<?= $match['status'] == 'live' ? 'danger' : 'secondary' ?>">
                                        <?= ucfirst($match['status']) ?>
                                    </span>
                                </div>
                                <div class="col-5">
                                    <?php if ($match['away_team_logo']): ?>
                                        <img src="<?= BASE_URL ?>/<?= $match['away_team_logo'] ?>"
                                            style="width: 60px; height: 60px; object-fit: contain;" class="mb-2">
                                    <?php endif; ?>
                                    <br>
                                    <strong><?= htmlspecialchars($match['away_team_name']) ?></strong>
                                </div>
                            </div>
                            <hr>
                            <div class="text-center">
                                <small class="text-muted">
                                    <i class="fas fa-calendar"></i>
                                    <?= date('d.m.Y H:i', strtotime($match['match_date'])) ?>
                                    <?php if ($match['venue']): ?>
                                        <br>
                                        <i class="fas fa-map-marker-alt"></i>
                                        <?= htmlspecialchars($match['venue']) ?>
                                    <?php endif; ?>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle fa-2x mb-3"></i>
            <h4>Nema utakmica za prikaz</h4>
        </div>
    <?php endif; ?>
</div>