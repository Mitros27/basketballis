<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-plus"></i> Zakaži novu utakmicu</h4>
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

                    <form method="POST" action="<?= BASE_URL ?>/matches/create">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

                        <div class="mb-3">
                            <label for="season_id" class="form-label">Sezona *</label>
                            <select class="form-select" id="season_id" name="season_id" required>
                                <option value="">Izaberi sezonu...</option>
                                <?php foreach ($seasons as $season): ?>
                                    <option value="<?= $season['id'] ?>" 
                                        <?= (isset($match['season_id']) && $match['season_id'] == $season['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($season['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="home_team_id" class="form-label">Domaćin *</label>
                                <select class="form-select" id="home_team_id" name="home_team_id" required>
                                    <option value="">Izaberi tim...</option>
                                    <?php foreach ($teams as $team): ?>
                                        <option value="<?= $team['id'] ?>"
                                            <?= (isset($match['home_team_id']) && $match['home_team_id'] == $team['id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($team['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="away_team_id" class="form-label">Gost *</label>
                                <select class="form-select" id="away_team_id" name="away_team_id" required>
                                    <option value="">Izaberi tim...</option>
                                    <?php foreach ($teams as $team): ?>
                                        <option value="<?= $team['id'] ?>"
                                            <?= (isset($match['away_team_id']) && $match['away_team_id'] == $team['id']) ? 'selected' : '' ?>>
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
                                       value="<?= htmlspecialchars($match['match_date'] ?? '') ?>" required>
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
                                   value="<?= htmlspecialchars($match['venue'] ?? '') ?>"
                                   placeholder="Npr. Štark Arena">
                        </div>

                        <div class="mb-3">
                            <label for="referee" class="form-label">Sudija</label>
                            <input type="text" class="form-control" id="referee" name="referee" 
                                   value="<?= htmlspecialchars($match['referee'] ?? '') ?>">
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="<?= BASE_URL ?>/matches" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Nazad
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Zakaži utakmicu
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>