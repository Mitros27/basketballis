<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg mt-5">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4">
                        <i class="fas fa-basketball-ball text-warning"></i>
                        Prijava
                    </h2>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger">
                            <?= $error ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?= BASE_URL ?>/login">
                        <div class="mb-3">
                            <label for="username" class="form-label">Korisničko ime</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-user"></i>
                                </span>
                                <input type="text" class="form-control" id="username" name="username"
                                    value="<?= $username ?>" required autofocus>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Lozinka</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember">
                                Zapamti me
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-3">
                            <i class="fas fa-sign-in-alt"></i> Prijavi se
                        </button>

                        <hr>

                        <p class="text-center text-muted mb-0">
                            Nemate nalog?
                            <a href="<?= BASE_URL ?>/register">Registrujte se</a>
                        </p>
                    </form>
                </div>
            </div>

            <!-- Test kredencijali -->
            <div class="card mt-3">
                <div class="card-body">
                    <h6>Test nalozi:</h6>
                    <small>
                        <strong>Admin:</strong> admin / 123<br>
                        <strong>Manager:</strong> manager1 / 123<br>
                        <strong>User:</strong> user1 / 123
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>