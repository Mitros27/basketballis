<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="fas fa-basketball-ball fa-3x text-primary mb-3"></i>
                        <h3>Zaboravljena lozinka</h3>
                        <p class="text-muted">Unesite email adresu za resetovanje lozinke</p>
                    </div>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $error): ?>
                                <div><?= htmlspecialchars($error) ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success">
                            <?= htmlspecialchars($success) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?= BASE_URL ?>/forgot-password">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

                        <div class="mb-3">
                            <label for="email" class="form-label">Email adresa</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input type="email" class="form-control" id="email" name="email"
                                    placeholder="vas-email@example.com" required autofocus>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-3">
                            <i class="fas fa-paper-plane"></i> Pošalji link za resetovanje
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