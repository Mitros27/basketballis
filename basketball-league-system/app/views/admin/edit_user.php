<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-edit"></i> Izmeni korisnika - <?= htmlspecialchars($user['username']) ?>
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

                    <form method="POST" action="<?= BASE_URL ?>/admin/edit-user/<?= $user['id'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="username" class="form-label">Korisničko ime *</label>
                                <input type="text" class="form-control" id="username" name="username"
                                    value="<?= htmlspecialchars($user['username']) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    value="<?= htmlspecialchars($user['email']) ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="full_name" class="form-label">Puno ime *</label>
                            <input type="text" class="form-control" id="full_name" name="full_name"
                                value="<?= htmlspecialchars($user['full_name']) ?>" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">Nova lozinka (opciono)</label>
                                <input type="password" class="form-control" id="password" name="password">
                                <small class="text-muted">Ostavite prazno ako ne želite promeniti lozinku</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="confirm_password" class="form-label">Potvrdi novu lozinku</label>
                                <input type="password" class="form-control" id="confirm_password"
                                    name="confirm_password">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="role" class="form-label">Rola *</label>
                                <select class="form-select" id="role" name="role" required>
                                    <option value="user" <?= $user['role'] == 'user' ? 'selected' : '' ?>>
                                        Korisnik
                                    </option>
                                    <option value="manager" <?= $user['role'] == 'manager' ? 'selected' : '' ?>>
                                        Menadžer
                                    </option>
                                    <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>
                                        Administrator
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="team_id" class="form-label">Tim (za menadžere)</label>
                                <select class="form-select" id="team_id" name="team_id">
                                    <option value="">Bez tima</option>
                                    <?php foreach ($teams as $team): ?>
                                        <option value="<?= $team['id'] ?>" <?= ($user['team_id'] == $team['id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($team['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                    value="1" <?= $user['is_active'] ? 'checked' : '' ?>>
                                <label class="form-check-label" for="is_active">
                                    Aktivan nalog
                                </label>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="<?= BASE_URL ?>/admin/users" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Nazad
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> Ažuriraj korisnika
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>