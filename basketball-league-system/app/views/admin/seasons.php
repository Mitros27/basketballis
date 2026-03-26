<div class="container-fluid mt-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1><i class="fas fa-calendar-alt"></i> Upravljanje sezonama</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="<?= BASE_URL ?>/admin/create-season" class="btn btn-success">
                <i class="fas fa-plus"></i> Dodaj novu sezonu
            </a>
        </div>
    </div>

    <!-- Tabela sezona -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Naziv</th>
                            <th>Period</th>
                            <th>Datum početka</th>
                            <th>Datum kraja</th>
                            <th>Timovi</th>
                            <th>Utakmice</th>
                            <th>Status</th>
                            <th>Akcije</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($seasons)): ?>
                            <?php foreach ($seasons as $season): ?>
                                <tr>
                                    <td><?= $season['id'] ?></td>
                                    <td><strong><?= htmlspecialchars($season['name']) ?></strong></td>
                                    <td><?= $season['year_start'] ?>/<?= $season['year_end'] ?></td>
                                    <td>
                                        <?= $season['start_date'] ? date('d.m.Y', strtotime($season['start_date'])) : '-' ?>
                                    </td>
                                    <td>
                                        <?= $season['end_date'] ? date('d.m.Y', strtotime($season['end_date'])) : '-' ?>
                                    </td>
                                    <td><?= $season['teams_count'] ?? 0 ?></td>
                                    <td>
                                        <?= $season['finished_matches'] ?? 0 ?> / <?= $season['matches_count'] ?? 0 ?>
                                    </td>
                                    <td>
                                        <?php if ($season['is_active']): ?>
                                            <span class="badge bg-success">Aktivna</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Neaktivna</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!$season['is_active']): ?>
                                            <a href="<?= BASE_URL ?>/admin/set-active-season/<?= $season['id'] ?>"
                                                class="btn btn-sm btn-success"
                                                onclick="return confirm('Da li želite aktivirati ovu sezonu?')" title="Aktiviraj">
                                                <i class="fas fa-check"></i> Aktiviraj
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center py-4">Nema sezona</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Info -->
    <div class="alert alert-info mt-4">
        <i class="fas fa-info-circle"></i> <strong>Napomena:</strong>
        Samo jedna sezona može biti aktivna u isto vreme. Aktivna sezona se koristi kao podrazumevana u celom sistemu.
    </div>
</div>