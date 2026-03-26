<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-edit"></i> Edituj igrača -
                        <?= htmlspecialchars($player['first_name'] . ' ' . $player['last_name']) ?>
                    </h4>
                </div>
                <div class="card-body">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?= BASE_URL ?>/players/edit/<?= $player['id'] ?>"
                        enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="first_name" class="form-label">Ime *</label>
                                <input type="text" class="form-control" id="first_name" name="first_name"
                                    value="<?= htmlspecialchars($player['first_name']) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="last_name" class="form-label">Prezime *</label>
                                <input type="text" class="form-control" id="last_name" name="last_name"
                                    value="<?= htmlspecialchars($player['last_name']) ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="team_id" class="form-label">Tim *</label>
                                <select class="form-select" id="team_id" name="team_id" required>
                                    <option value="">Izaberi tim...</option>
                                    <?php foreach ($teams as $team): ?>
                                        <option value="<?= $team['id'] ?>" <?= $player['team_id'] == $team['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($team['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="jersey_number" class="form-label">Broj dresa</label>
                                <input type="number" class="form-control" id="jersey_number" name="jersey_number"
                                    value="<?= htmlspecialchars($player['jersey_number'] ?? '') ?>" min="0" max="99">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="position" class="form-label">Pozicija</label>
                                <select class="form-select" id="position" name="position">
                                    <option value="">Izaberi...</option>
                                    <option value="PG" <?= $player['position'] == 'PG' ? 'selected' : '' ?>>PG</option>
                                    <option value="SG" <?= $player['position'] == 'SG' ? 'selected' : '' ?>>SG</option>
                                    <option value="SF" <?= $player['position'] == 'SF' ? 'selected' : '' ?>>SF</option>
                                    <option value="PF" <?= $player['position'] == 'PF' ? 'selected' : '' ?>>PF</option>
                                    <option value="C" <?= $player['position'] == 'C' ? 'selected' : '' ?>>C</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="height" class="form-label">Visina (cm)</label>
                                <input type="number" class="form-control" id="height" name="height"
                                    value="<?= htmlspecialchars($player['height'] ?? '') ?>" min="150" max="250">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="weight" class="form-label">Težina (kg)</label>
                                <input type="number" class="form-control" id="weight" name="weight"
                                    value="<?= htmlspecialchars($player['weight'] ?? '') ?>" min="50" max="200">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="birth_date" class="form-label">Datum rođenja</label>
                                <input type="date" class="form-control" id="birth_date" name="birth_date"
                                    value="<?= htmlspecialchars($player['birth_date'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nationality" class="form-label">Nacionalnost</label>
                                <input type="text" class="form-control" id="nationality" name="nationality"
                                    value="<?= htmlspecialchars($player['nationality'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="active" <?= $player['status'] == 'active' ? 'selected' : '' ?>>Aktivan
                                    </option>
                                    <option value="injured" <?= $player['status'] == 'injured' ? 'selected' : '' ?>>
                                        Povređen</option>
                                    <option value="suspended" <?= $player['status'] == 'suspended' ? 'selected' : '' ?>>
                                        Suspendovan</option>
                                    <option value="inactive" <?= $player['status'] == 'inactive' ? 'selected' : '' ?>>
                                        Neaktivan</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_captain" name="is_captain"
                                    value="1" <?= $player['is_captain'] ? 'checked' : '' ?>>
                                <label class="form-check-label" for="is_captain">Kapiten tima</label>
                            </div>
                        </div>

                        <?php if ($player['photo']): ?>
                            <div class="mb-3">
                                <label class="form-label">Trenutna fotografija</label>
                                <div><img src="<?= BASE_URL ?>/<?= $player['photo'] ?>" class="img-thumbnail"
                                        style="max-height: 150px;"></div>
                            </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label for="photo" class="form-label">Nova fotografija (opciono)</label>
                            <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="<?= BASE_URL ?>/players/view/<?= $player['id'] ?>" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Nazad
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> Ažuriraj
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>