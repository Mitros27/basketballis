<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="fas fa-key fa-3x text-success mb-3"></i>
                        <h3>Resetuj lozinku</h3>
                        <p class="text-muted">Unesite novu lozinku</p>
                    </div>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $error): ?>
                                <div><?= htmlspecialchars($error) ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?= BASE_URL ?>/reset-password">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                        <input type="hidden" name="token" value="<?= htmlspecialchars($token ?? '') ?>">

                        <div class="mb-3">
                            <label for="password" class="form-label">Nova lozinka</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" class="form-control" id="password" name="password"
                                    placeholder="Unesite novu lozinku" required autofocus>
                            </div>
                            <small class="text-muted">Minimalno 6 karaktera</small>
                        </div>

                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Potvrdi lozinku</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" class="form-control" id="confirm_password"
                                    name="confirm_password" placeholder="Potvrdite novu lozinku" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success w-100 mb-3">
                            <i class="fas fa-check"></i> Resetuj lozinku
                        </button>

                        <div class="text-center">
                            <a href="<?= BASE_URL ?>/login" class="text-decoration-none">
                                <i class="fas fa-arrow-left"></i> Nazad na prijavu
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>