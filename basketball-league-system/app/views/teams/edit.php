<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-edit"></i> Edituj tim - <?= htmlspecialchars($team['name']) ?>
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

                    <form method="POST" action="<?= BASE_URL ?>/teams/edit/<?= $team['id'] ?>"
                        enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Ime tima *</label>
                                <input type="text" class="form-control" id="name" name="name"
                                    value="<?= htmlspecialchars($team['name']) ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="short_name" class="form-label">Kratko ime *</label>
                                <input type="text" class="form-control" id="short_name" name="short_name"
                                    value="<?= htmlspecialchars($team['short_name']) ?>" maxlength="10" required>
                                <small class="text-muted">Maksimalno 10 karaktera</small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="city" class="form-label">Grad *</label>
                                <input type="text" class="form-control" id="city" name="city"
                                    value="<?= htmlspecialchars($team['city']) ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="founded_year" class="form-label">Godina osnivanja</label>
                                <input type="number" class="form-control" id="founded_year" name="founded_year"
                                    value="<?= htmlspecialchars($team['founded_year'] ?? '') ?>" min="1900"
                                    max="<?= date('Y') ?>">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="arena" class="form-label">Arena</label>
                                <input type="text" class="form-control" id="arena" name="arena"
                                    value="<?= htmlspecialchars($team['arena'] ?? '') ?>">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="capacity" class="form-label">Kapacitet</label>
                                <input type="number" class="form-control" id="capacity" name="capacity"
                                    value="<?= htmlspecialchars($team['capacity'] ?? '') ?>" min="0">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="coach" class="form-label">Trener</label>
                            <input type="text" class="form-control" id="coach" name="coach"
                                value="<?= htmlspecialchars($team['coach'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label for="website" class="form-label">Website</label>
                            <input type="url" class="form-control" id="website" name="website"
                                value="<?= htmlspecialchars($team['website'] ?? '') ?>"
                                placeholder="https://example.com">
                        </div>

                        <?php if ($team['logo']): ?>
                            <div class="mb-3">
                                <label class="form-label">Trenutni logo</label>
                                <div>
                                    <img src="<?= BASE_URL ?>/<?= $team['logo'] ?>" alt="Logo" class="img-thumbnail"
                                        style="max-height: 100px;">
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label for="logo" class="form-label">Novi logo (opciono)</label>
                            <input type="file" class="form-control" id="logo" name="logo"
                                accept="image/jpeg,image/jpg,image/png,image/gif">
                            <small class="text-muted">Format: JPG, PNG ili GIF. Maksimalno 5MB.</small>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="<?= BASE_URL ?>/teams/view/<?= $team['id'] ?>" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Nazad
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> Ažuriraj tim
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>