<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-plus"></i> Kreiraj novu sezonu</h4>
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

                    <form method="POST" action="<?= BASE_URL ?>/admin/create-season">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

                        <div class="mb-3">
                            <label for="name" class="form-label">Naziv sezone *</label>
                            <input type="text" class="form-control" id="name" name="name"
                                placeholder="npr. Sezona 2024/2025"
                                value="<?= htmlspecialchars($season['name'] ?? '') ?>" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="year_start" class="form-label">Godina početka *</label>
                                <input type="number" class="form-control" id="year_start" name="year_start" min="2000"
                                    max="2100" value="<?= htmlspecialchars($season['year_start'] ?? date('Y')) ?>"
                                    required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="year_end" class="form-label">Godina kraja *</label>
                                <input type="number" class="form-control" id="year_end" name="year_end" min="2000"
                                    max="2100" value="<?= htmlspecialchars($season['year_end'] ?? (date('Y') + 1)) ?>"
                                    required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="start_date" class="form-label">Datum početka</label>
                                <input type="date" class="form-control" id="start_date" name="start_date"
                                    value="<?= htmlspecialchars($season['start_date'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="end_date" class="form-label">Datum kraja</label>
                                <input type="date" class="form-control" id="end_date" name="end_date"
                                    value="<?= htmlspecialchars($season['end_date'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                    value="1" <?= (($season['is_active'] ?? 0) == 1) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="is_active">
                                    Postavi kao aktivnu sezonu
                                </label>
                                <small class="form-text text-muted d-block">
                                    Ako označite ovu opciju, sve ostale sezone će biti deaktivirane.
                                </small>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="<?= BASE_URL ?>/admin/seasons" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Nazad
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Kreiraj sezonu
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>