<div class="container-fluid mt-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1><i class="fas fa-users"></i> Upravljanje korisnicima</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="<?= BASE_URL ?>/admin/create-user" class="btn btn-success">
                <i class="fas fa-plus"></i> Dodaj novog korisnika
            </a>
        </div>
    </div>

    <!-- Statistike -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">Ukupno korisnika</h6>
                    <h2><?= count($users) ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">Aktivnih</h6>
                    <h2><?= count(array_filter($users, fn($u) => $u['is_active'] == 1)) ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">Administratora</h6>
                    <h2><?= count(array_filter($users, fn($u) => $u['role'] == 'admin')) ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabela korisnika -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Korisničko ime</th>
                            <th>Puno ime</th>
                            <th>Email</th>
                            <th>Rola</th>
                            <th>Tim</th>
                            <th>Status</th>
                            <th>Poslednja prijava</th>
                            <th>Akcije</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($users)): ?>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?= $user['id'] ?></td>
                                    <td><strong><?= htmlspecialchars($user['username']) ?></strong></td>
                                    <td><?= htmlspecialchars($user['full_name']) ?></td>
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
                                    <td>
                                        <?php if ($user['team_id']): ?>
                                            <span class="badge bg-info"><?= $user['team_name'] ?? 'N/A' ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($user['is_active']): ?>
                                            <span class="badge bg-success">Aktivan</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Neaktivan</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($user['last_login']): ?>
                                            <small><?= date('d.m.Y H:i', strtotime($user['last_login'])) ?></small>
                                        <?php else: ?>
                                            <small class="text-muted">Nikad</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="<?= BASE_URL ?>/admin/edit-user/<?= $user['id'] ?>"
                                            class="btn btn-sm btn-warning" title="Izmeni">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                            <a href="<?= BASE_URL ?>/admin/delete-user/<?= $user['id'] ?>"
                                                class="btn btn-sm btn-danger"
                                                onclick="return confirm('Da li ste sigurni da želite obrisati ovog korisnika?')"
                                                title="Obriši">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center py-4">Nema korisnika</td>
                            </tr>
                        <?php endif; ?>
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
                        <a class="page-link" href="<?= BASE_URL ?>/admin/users?page=<?= $currentPage - 1 ?>">Prethodna</a>
                    </li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                        <a class="page-link" href="<?= BASE_URL ?>/admin/users?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>

                <?php if ($currentPage < $totalPages): ?>
                    <li class="page-item">
                        <a class="page-link" href="<?= BASE_URL ?>/admin/users?page=<?= $currentPage + 1 ?>">Sledeća</a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>