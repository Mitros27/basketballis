<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg mt-5">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4">
                        <i class="fas fa-user-plus text-success"></i>
                        Registracija
                    </h2>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= $error ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?= BASE_URL ?>/register">
                        <div class="mb-3">
                            <label for="full_name" class="form-label">Ime i prezime</label>
                            <input type="text" class="form-control" id="full_name" name="full_name"
                                value="<?= $full_name ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="username" class="form-label">Korisničko ime</label>
                            <input type="text" class="form-control" id="username" name="username"
                                value="<?= $username ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?= $email ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Lozinka</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>

                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Potvrdi lozinku</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password"
                                required>
                        </div>

                        <button type="submit" class="btn btn-success w-100 mb-3">
                            <i class="fas fa-user-plus"></i> Registruj se
                        </button>

                        <hr>

                        <p class="text-center text-muted mb-0">
                            Već imate nalog?
                            <a href="<?= BASE_URL ?>/login">Prijavite se</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>