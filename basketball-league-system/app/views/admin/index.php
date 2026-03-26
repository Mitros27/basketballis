<div class="container-fluid mt-4">
    <h1 class="mb-4">
        <i class="fas fa-tachometer-alt"></i> Admin Panel
    </h1>

    <!-- Statistike -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1">Ukupno korisnika</h6>
                            <h2 class="mb-0"><?= $stats['total_users'] ?></h2>
                            <small>Aktivnih: <?= $stats['active_users'] ?></small>
                        </div>
                        <i class="fas fa-users fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1">Ukupno timova</h6>
                            <h2 class="mb-0"><?= $stats['total_teams'] ?></h2>
                            <small>&nbsp;</small>
                        </div>
                        <i class="fas fa-users-cog fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1">Ukupno igrača</h6>
                            <h2 class="mb-0"><?= $stats['total_players'] ?></h2>
                            <small>&nbsp;</small>
                        </div>
                        <i class="fas fa-running fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1">Ukupno utakmica</h6>
                            <h2 class="mb-0"><?= $stats['total_matches'] ?></h2>
                            <small>Zakazanih: <?= $stats['scheduled_matches'] ?></small>
                        </div>
                        <i class="fas fa-basketball-ball fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Live utakmice -->
    <?php if (!empty($stats['live_matches']) && $stats['live_matches'] > 0): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong><i class="fas fa-circle blink"></i> LIVE:</strong>
            Trenutno je <?= $stats['live_matches'] ?> utakmica u toku!
            <a href="<?= BASE_URL ?>/matches?status=live" class="alert-link">Pogledaj</a>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Brzi linkovi -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-bolt"></i> Brze akcije</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="<?= BASE_URL ?>/admin/users" class="btn btn-outline-primary btn-lg w-100">
                                <i class="fas fa-users d-block fa-2x mb-2"></i>
                                Upravljaj korisnicima
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= BASE_URL ?>/admin/seasons" class="btn btn-outline-success btn-lg w-100">
                                <i class="fas fa-calendar d-block fa-2x mb-2"></i>
                                Upravljaj sezonama
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= BASE_URL ?>/teams/create" class="btn btn-outline-warning btn-lg w-100">
                                <i class="fas fa-plus d-block fa-2x mb-2"></i>
                                Dodaj novi tim
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= BASE_URL ?>/matches/create" class="btn btn-outline-info btn-lg w-100">
                                <i class="fas fa-calendar-plus d-block fa-2x mb-2"></i>
                                Zakaži utakmicu
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Poslednji korisnici -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-user-plus"></i> Poslednji registrovani korisnici</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Korisničko ime</th>
                                    <th>Email</th>
                                    <th>Rola</th>
                                    <th>Registrovan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($recentUsers)): ?>
                                    <?php foreach ($recentUsers as $user): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($user['username']) ?></td>
                                            <td><?= htmlspecialchars($user['email']) ?></td>
                                            <td>
                                                <?php
                                                $badgeClass = [
                                                    'admin' => 'danger',
                                                    'manager' => 'warning',
                                                    'user' => 'secondary'
                                                ];
                                                ?>
                                                <span class="badge bg-<?= $badgeClass[$user['role']] ?? 'secondary' ?>">
                                                    <?= ucfirst($user['role']) ?>
                                                </span>
                                            </td>
                                            <td><small><?= date('d.m.Y H:i', strtotime($user['created_at'])) ?></small></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center">Nema podataka</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-3">
                        <a href="<?= BASE_URL ?>/admin/users" class="btn btn-sm btn-primary">
                            Vidi sve korisnike <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Nadolazeće utakmice -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-calendar"></i> Nadolazeće utakmice</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <?php if (!empty($recentMatches)): ?>
                            <?php foreach (array_slice($recentMatches, 0, 5) as $match): ?>
                                <a href="<?= BASE_URL ?>/matches/view/<?= $match['id'] ?>"
                                    class="list-group-item list-group-item-action">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong><?= htmlspecialchars($match['home_team_short']) ?></strong> vs
                                            <strong><?= htmlspecialchars($match['away_team_short']) ?></strong>
                                            <br>
                                            <small class="text-muted">
                                                <?= date('d.m.Y H:i', strtotime($match['match_date'])) ?>
                                            </small>
                                        </div>
                                        <span class="badge bg-<?= $match['status'] == 'live' ? 'danger' : 'secondary' ?>">
                                            <?= ucfirst($match['status']) ?>
                                        </span>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-3">Nema zakazanih utakmica</div>
                        <?php endif; ?>
                    </div>
                    <div class="text-center mt-3">
                        <a href="<?= BASE_URL ?>/matches" class="btn btn-sm btn-primary">
                            Vidi sve utakmice <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- System Info -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Sistemske informacije</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <strong>Verzija sistema:</strong><br>
                            <?= APP_VERSION ?>
                        </div>
                        <div class="col-md-3">
                            <strong>Okruženje:</strong><br>
                            <?= ENVIRONMENT ?>
                        </div>
                        <div class="col-md-3">
                            <strong>PHP verzija:</strong><br>
                            <?= phpversion() ?>
                        </div>
                        <div class="col-md-3">
                            <a href="<?= BASE_URL ?>/admin/system-info" class="btn btn-sm btn-outline-secondary">
                                Detaljne informacije <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .opacity-50 {
        opacity: 0.5;
    }

    @keyframes blink {

        0%,
        50%,
        100% {
            opacity: 1;
        }

        25%,
        75% {
            opacity: 0;
        }
    }

    .blink {
        animation: blink 1.5s linear infinite;
    }
</style>