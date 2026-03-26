<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-edit"></i> Edituj utakmicu</h4>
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

                    <form method="POST" action="<?= BASE_URL ?>/matches/edit/<?= $match['id'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

                        <div class="mb-3">
                            <label for="season_id" class="form-label">Sezona *</label>
                            <select class="form-select" id="season_id" name="season_id" required>
                                <?php foreach ($seasons as $season): ?>
                                    <option value="<?= $season['id'] ?>" <?= $match['season_id'] == $season['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($season['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="home_team_id" class="form-label">Domaćin *</label>
                                <select class="form-select" id="home_team_id" name="home_team_id" required>
                                    <?php foreach ($teams as $team): ?>
                                        <option value="<?= $team['id'] ?>" <?= $match['home_team_id'] == $team['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($team['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="away_team_id" class="form-label">Gost *</label>
                                <select class="form-select" id="away_team_id" name="away_team_id" required>
                                    <?php foreach ($teams as $team): ?>
                                        <option value="<?= $team['id'] ?>" <?= $match['away_team_id'] == $team['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($team['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="match_date" class="form-label">Datum i vreme *</label>
                                <input type="datetime-local" class="form-control" id="match_date" name="match_date"
                                    value="<?= date('Y-m-d\TH:i', strtotime($match['match_date'])) ?>" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="round" class="form-label">Kolo</label>
                                <input type="number" class="form-control" id="round" name="round"
                                    value="<?= htmlspecialchars($match['round'] ?? '') ?>" min="1">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="venue" class="form-label">Lokacija</label>
                            <input type="text" class="form-control" id="venue" name="venue"
                                value="<?= htmlspecialchars($match['venue'] ?? '') ?>">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="referee" class="form-label">Sudija</label>
                                <input type="text" class="form-control" id="referee" name="referee"
                                    value="<?= htmlspecialchars($match['referee'] ?? '') ?>">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="attendance" class="form-label">Broj gledalaca</label>
                                <input type="number" class="form-control" id="attendance" name="attendance"
                                    value="<?= htmlspecialchars($match['attendance'] ?? '') ?>" min="0">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="scheduled" <?= $match['status'] == 'scheduled' ? 'selected' : '' ?>>Zakazano
                                </option>
                                <option value="live" <?= $match['status'] == 'live' ? 'selected' : '' ?>>Uživo</option>
                                <option value="finished" <?= $match['status'] == 'finished' ? 'selected' : '' ?>>Završeno
                                </option>
                                <option value="postponed" <?= $match['status'] == 'postponed' ? 'selected' : '' ?>>Odloženo
                                </option>
                                <option value="cancelled" <?= $match['status'] == 'cancelled' ? 'selected' : '' ?>>Otkazano
                                </option>
                            </select>
                        </div>

                        <?php if ($match['status'] === 'finished' || $match['status'] === 'live'): ?>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="home_team_score" class="form-label">Rezultat domaćina</label>
                                    <input type="number" class="form-control" id="home_team_score" name="home_team_score"
                                        value="<?= htmlspecialchars($match['home_team_score'] ?? '') ?>" min="0">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="away_team_score" class="form-label">Rezultat gosta</label>
                                    <input type="number" class="form-control" id="away_team_score" name="away_team_score"
                                        value="<?= htmlspecialchars($match['away_team_score'] ?? '') ?>" min="0">
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Napomene</label>
                            <textarea class="form-control" id="notes" name="notes"
                                rows="3"><?= htmlspecialchars($match['notes'] ?? '') ?></textarea>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="<?= BASE_URL ?>/matches/view/<?= $match['id'] ?>" class="btn btn-secondary">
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