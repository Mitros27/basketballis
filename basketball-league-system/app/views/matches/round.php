<div class="container mt-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1><i class="fas fa-calendar-week"></i> Kolo <?= $round ?></h1>
            <?php if ($activeSeason): ?>
                <p class="text-muted">Sezona: <?= $activeSeason['name'] ?></p>
            <?php endif; ?>
        </div>
        <div class="col-md-4">
            <div class="input-group">
                <span class="input-group-text">Izaberi kolo:</span>
                <select class="form-select"
                    onchange="window.location.href='<?= BASE_URL ?>/matches/round/' + this.value">
                    <?php for ($i = 1; $i <= 30; $i++): ?>
                        <option value="<?= $i ?>" <?= $i == $round ? 'selected' : '' ?>>
                            Kolo <?= $i ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>
    </div>

    <?php if (!empty($matches)): ?>
        <div class="row">
            <?php foreach ($matches as $match): ?>
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="text-center mb-3">
                                <small class="text-muted">
                                    <?= date('d.m.Y H:i', strtotime($match['match_date'])) ?>
                                </small>
                            </div>

                            <div class="row align-items-center">
                                <div class="col-5 text-center">
                                    <?php if ($match['home_team_logo']): ?>
                                        <img src="<?= BASE_URL ?>/<?= $match['home_team_logo'] ?>" style="max-height: 60px;"
                                            class="mb-2">
                                    <?php endif; ?>
                                    <h5><?= htmlspecialchars($match['home_team_name']) ?></h5>
                                </div>

                                <div class="col-2 text-center">
                                    <?php if ($match['status'] === 'finished'): ?>
                                        <h2 class="mb-0"><?= $match['home_team_score'] ?></h2>
                                        <small>-</small>
                                        <h2 class="mb-0"><?= $match['away_team_score'] ?></h2>
                                    <?php elseif ($match['status'] === 'live'): ?>
                                        <span class="badge bg-danger blink">UŽIVO</span>
                                        <h3><?= $match['home_team_score'] ?>:<?= $match['away_team_score'] ?></h3>
                                    <?php else: ?>
                                        <h3 class="text-muted">VS</h3>
                                        <small><?= date('H:i', strtotime($match['match_date'])) ?></small>
                                    <?php endif; ?>
                                </div>

                                <div class="col-5 text-center">
                                    <?php if ($match['away_team_logo']): ?>
                                        <img src="<?= BASE_URL ?>/<?= $match['away_team_logo'] ?>" style="max-height: 60px;"
                                            class="mb-2">
                                    <?php endif; ?>
                                    <h5><?= htmlspecialchars($match['away_team_name']) ?></h5>
                                </div>
                            </div>

                            <?php if ($match['venue']): ?>
                                <div class="text-center mt-3">
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <?= htmlspecialchars($match['venue']) ?>
                                    </small>
                                </div>
                            <?php endif; ?>

                            <div class="text-center mt-3">
                                <a href="<?= BASE_URL ?>/matches/view/<?= $match['id'] ?>" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i> Detaljnije
                                </a>

                                <?php if ($match['status'] === 'live' && isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                    <a href="<?= BASE_URL ?>/matches/live/<?= $match['id'] ?>" class="btn btn-sm btn-success">
                                        <i class="fas fa-play"></i> Live
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle fa-2x mb-3"></i>
            <h4>Nema zakazanih utakmica za ovo kolo</h4>
        </div>
    <?php endif; ?>

    <div class="text-center mt-4">
        <div class="btn-group" role="group">
            <?php if ($round > 1): ?>
                <a href="<?= BASE_URL ?>/matches/round/<?= $round - 1 ?>" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left"></i> Prethodno kolo
                </a>
            <?php endif; ?>

            <a href="<?= BASE_URL ?>/matches" class="btn btn-outline-secondary">
                <i class="fas fa-list"></i> Sve utakmice
            </a>

            <a href="<?= BASE_URL ?>/matches/round/<?= $round + 1 ?>" class="btn btn-outline-primary">
                Sledeće kolo <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</div>

<style>
    @keyframes blink {
        50% {
            opacity: 0.3;
        }
    }

    .blink {
        animation: blink 1.5s linear infinite;
    }
</style>