<div class="container mt-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1><i class="fas fa-users"></i> Timovi</h1>
            <?php if ($activeSeason): ?>
                <p class="text-muted">Sezona: <?= $activeSeason['name'] ?></p>
            <?php endif; ?>
        </div>
        <div class="col-md-4 text-end">
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="<?= BASE_URL ?>/teams/create" class="btn btn-success">
                    <i class="fas fa-plus"></i> Dodaj novi tim
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="<?= BASE_URL ?>/teams" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Pretraga</label>
                    <input type="text" name="search" class="form-control" placeholder="Ime, kratko ime, grad..."
                        value="<?= htmlspecialchars($search) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Grad</label>
                    <input type="text" name="city" class="form-control" placeholder="Grad..."
                        value="<?= htmlspecialchars($city) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sortiraj po</label>
                    <select name="order_by" class="form-select">
                        <option value="name">Ime</option>
                        <option value="city">Grad</option>
                        <option value="founded_year">Godina osnivanja</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Pretraži
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Teams Grid -->
    <?php if (!empty($teams)): ?>
        <div class="row">
            <?php foreach ($teams as $team): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 team-card">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <?php if ($team['logo']): ?>
                                    <img src="<?= BASE_URL ?>/<?= $team['logo'] ?>" alt="<?= htmlspecialchars($team['name']) ?>"
                                        class="team-logo me-3" style="width: 60px; height: 60px; object-fit: contain;">
                                <?php else: ?>
                                    <div class="team-logo-placeholder me-3">
                                        <i class="fas fa-basketball-ball fa-2x"></i>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <h5 class="card-title mb-0">
                                        <a href="<?= BASE_URL ?>/teams/view/<?= $team['id'] ?>" class="text-decoration-none">
                                            <?= htmlspecialchars($team['name']) ?>
                                        </a>
                                    </h5>
                                    <p class="text-muted mb-0"><?= htmlspecialchars($team['short_name']) ?></p>
                                </div>
                            </div>

                            <p class="mb-2">
                                <i class="fas fa-map-marker-alt text-primary"></i>
                                <strong>Grad:</strong> <?= htmlspecialchars($team['city']) ?>
                            </p>

                            <?php if ($team['arena']): ?>
                                <p class="mb-2">
                                    <i class="fas fa-building text-primary"></i>
                                    <strong>Arena:</strong> <?= htmlspecialchars($team['arena']) ?>
                                </p>
                            <?php endif; ?>

                            <p class="mb-2">
                                <i class="fas fa-user-friends text-primary"></i>
                                <strong>Igrači:</strong> <?= $team['players_count'] ?? 0 ?>
                            </p>

                            <?php if (isset($team['wins']) && isset($team['losses'])): ?>
                                <div class="mt-3 pt-3 border-top">
                                    <div class="row text-center">
                                        <div class="col-4">
                                            <div class="stats-box">
                                                <h3 class="text-success mb-0"><?= $team['wins'] ?></h3>
                                                <small>Pobede</small>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="stats-box">
                                                <h3 class="text-danger mb-0"><?= $team['losses'] ?></h3>
                                                <small>Porazi</small>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="stats-box">
                                                <h3 class="text-primary mb-0"><?= number_format($team['win_percentage'], 1) ?>%</h3>
                                                <small>Win %</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="mt-3">
                                <a href="<?= BASE_URL ?>/teams/view/<?= $team['id'] ?>" class="btn btn-sm btn-primary w-100">
                                    <i class="fas fa-eye"></i> Detaljnije
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center">
                    <?php if ($currentPage > 1): ?>
                        <li class="page-item">
                            <a class="page-link"
                                href="<?= BASE_URL ?>/teams?page=<?= $currentPage - 1 ?>&search=<?= urlencode($search) ?>">
                                Prethodna
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                            <a class="page-link" href="<?= BASE_URL ?>/teams?page=<?= $i ?>&search=<?= urlencode($search) ?>">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>

                    <?php if ($currentPage < $totalPages): ?>
                        <li class="page-item">
                            <a class="page-link"
                                href="<?= BASE_URL ?>/teams?page=<?= $currentPage + 1 ?>&search=<?= urlencode($search) ?>">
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
            <h4>Nema timova za prikaz</h4>
            <p>Pokušajte sa drugačijim kriterijumima pretrage.</p>
        </div>
    <?php endif; ?>
</div>

<style>
    .team-card {
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .team-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
    }

    .team-logo-placeholder {
        width: 60px;
        height: 60px;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
    }

    .stats-box h3 {
        font-size: 1.5rem;
        font-weight: bold;
    }

    .stats-box small {
        color: #6c757d;
    }
</style>