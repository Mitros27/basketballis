<div class="container mt-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1><i class="fas fa-running"></i> Igrači</h1>
            <?php if ($activeSeason): ?>
                <p class="text-muted">Sezona: <?= $activeSeason['name'] ?></p>
            <?php endif; ?>
        </div>
        <div class="col-md-4 text-end">
            <?php if (isset($_SESSION['role']) && ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'manager')): ?>
                <a href="<?= BASE_URL ?>/players/create" class="btn btn-success">
                    <i class="fas fa-plus"></i> Dodaj igrača
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Quick Stats Links -->
    <div class="row mb-4">
        <div class="col-md-4">
            <a href="<?= BASE_URL ?>/players/top-scorers" class="card text-decoration-none hover-lift">
                <div class="card-body text-center">
                    <i class="fas fa-basketball-ball fa-2x text-primary mb-2"></i>
                    <h5>Top Strelci</h5>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="<?= BASE_URL ?>/players/top-assisters" class="card text-decoration-none hover-lift">
                <div class="card-body text-center">
                    <i class="fas fa-hands-helping fa-2x text-success mb-2"></i>
                    <h5>Top Asistenti</h5>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="<?= BASE_URL ?>/players/top-rebounders" class="card text-decoration-none hover-lift">
                <div class="card-body text-center">
                    <i class="fas fa-hand-paper fa-2x text-warning mb-2"></i>
                    <h5>Top Skakači</h5>
                </div>
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="<?= BASE_URL ?>/players" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Pretraga</label>
                    <input type="text" name="search" class="form-control" placeholder="Ime igrača..."
                        value="<?= htmlspecialchars($filters['search']) ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tim</label>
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
                    <label class="form-label">Pozicija</label>
                    <select name="position" class="form-select">
                        <option value="">Sve pozicije</option>
                        <option value="PG" <?= $filters['position'] == 'PG' ? 'selected' : '' ?>>PG - Point Guard</option>
                        <option value="SG" <?= $filters['position'] == 'SG' ? 'selected' : '' ?>>SG - Shooting Guard
                        </option>
                        <option value="SF" <?= $filters['position'] == 'SF' ? 'selected' : '' ?>>SF - Small Forward
                        </option>
                        <option value="PF" <?= $filters['position'] == 'PF' ? 'selected' : '' ?>>PF - Power Forward
                        </option>
                        <option value="C" <?= $filters['position'] == 'C' ? 'selected' : '' ?>>C - Center</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Svi statusi</option>
                        <option value="active" <?= $filters['status'] == 'active' ? 'selected' : '' ?>>Aktivan</option>
                        <option value="injured" <?= $filters['status'] == 'injured' ? 'selected' : '' ?>>Povređen</option>
                        <option value="suspended" <?= $filters['status'] == 'suspended' ? 'selected' : '' ?>>Suspendovan
                        </option>
                        <option value="inactive" <?= $filters['status'] == 'inactive' ? 'selected' : '' ?>>Neaktivan
                        </option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="fas fa-search"></i> Pretraži
                        </button>
                        <a href="<?= BASE_URL ?>/players" class="btn btn-secondary">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Players Table -->
    <?php if (!empty($players)): ?>
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Ime</th>
                                <th>Tim</th>
                                <th>Pozicija</th>
                                <th>Visina</th>
                                <th>Godine</th>
                                <th>Status</th>
                                <th class="text-center">Statistika (AVG)</th>
                                <th>Akcije</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($players as $player): ?>
                                <tr>
                                    <td><strong><?= $player['jersey_number'] ?? '-' ?></strong></td>
                                    <td>
                                        <?php if ($player['photo']): ?>
                                            <img src="<?= BASE_URL ?>/<?= $player['photo'] ?>"
                                                alt="<?= htmlspecialchars($player['full_name']) ?>" class="rounded-circle me-2"
                                                style="width: 30px; height: 30px; object-fit: cover;">
                                        <?php endif; ?>
                                        <a href="<?= BASE_URL ?>/players/view/<?= $player['id'] ?>">
                                            <?= htmlspecialchars($player['full_name']) ?>
                                        </a>
                                    </td>
                                    <td>
                                        <?php if ($player['team_name']): ?>
                                            <a href="<?= BASE_URL ?>/teams/view/<?= $player['team_id'] ?>">
                                                <?= htmlspecialchars($player['team_short_name']) ?>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">Free Agent</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $player['position'] ?? '-' ?></td>
                                    <td><?= $player['height'] ? $player['height'] . ' cm' : '-' ?></td>
                                    <td><?= $player['age'] ?? '-' ?></td>
                                    <td>
                                        <?php
                                        $statusClass = [
                                            'active' => 'success',
                                            'injured' => 'danger',
                                            'suspended' => 'warning',
                                            'inactive' => 'secondary'
                                        ];
                                        ?>
                                        <span class="badge bg-<?= $statusClass[$player['status']] ?? 'secondary' ?>">
                                            <?= ucfirst($player['status']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <small>
                                            <strong><?= number_format($player['avg_points'], 1) ?></strong> PTS |
                                            <strong><?= number_format($player['avg_rebounds'], 1) ?></strong> REB |
                                            <strong><?= number_format($player['avg_assists'], 1) ?></strong> AST
                                        </small>
                                    </td>
                                    <td>
                                        <a href="<?= BASE_URL ?>/players/view/<?= $player['id'] ?>"
                                            class="btn btn-sm btn-primary" title="Detalji">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <nav aria-label="Page navigation" class="mt-4">
                <ul class="pagination justify-content-center">
                    <?php if ($currentPage > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="<?= BASE_URL ?>/players?page=<?= $currentPage - 1 ?>">
                                Prethodna
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                            <a class="page-link" href="<?= BASE_URL ?>/players?page=<?= $i ?>">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>

                    <?php if ($currentPage < $totalPages): ?>
                        <li class="page-item">
                            <a class="page-link" href="<?= BASE_URL ?>/players?page=<?= $currentPage + 1 ?>">
                                Sledeća
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        <?php endif; ?>

    <?php else: ?>
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle fa-2x mb-3"></i>
            <h4>Nema igrača za prikaz</h4>
            <p>Pokušajte sa drugačijim kriterijumima pretrage.</p>
        </div>
    <?php endif; ?>
</div>

<style>
    .hover-lift {
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
    }
</style>