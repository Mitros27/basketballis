<div class="container mt-4">
    <h1 class="mb-4">
        <i class="fas fa-cog"></i> Sistemske postavke
    </h1>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="<?= BASE_URL ?>/admin/settings">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

                <h5 class="mb-3">Opšte postavke</h5>

                <div class="mb-3">
                    <label for="app_name" class="form-label">Naziv aplikacije</label>
                    <input type="text" class="form-control" id="app_name" name="app_name" 
                           value="<?= APP_NAME ?>" readonly>
                </div>

                <div class="mb-3">
                    <label for="items_per_page" class="form-label">Broj stavki po stranici</label>
                    <input type="number" class="form-control" id="items_per_page" name="items_per_page" 
                           value="<?= ITEMS_PER_PAGE ?>" min="5" max="100">
                </div>

                <hr>

                <h5 class="mb-3">Backup i Maintenance</h5>

                <div class="mb-3">
                    <label class="form-label">Database Backup</label>
                    <div>
                        <a href="<?= BASE_URL ?>/admin/backup" class="btn btn-primary">
                            <i class="fas fa-download"></i> Preuzmi Backup
                        </a>
                        <small class="form-text text-muted d-block mt-2">
                            Preuzmi kompletnu kopiju baze podataka u JSON formatu
                        </small>
                    </div>
                </div>

                <hr>

                <h5 class="mb-3">Upravljanje podataka</h5>

                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> <strong>Pažnja:</strong> 
                    Sledeće akcije su nepovratne i treba ih koristiti sa oprezom.
                </div>

                <div class="mb-3">
                    <button type="button" class="btn btn-danger" 
                            onclick="if(confirm('Da li ste sigurni? Ovo će obrisati SVE utakmice!')) alert('Ova funkcionalnost još nije implementirana')">
                        <i class="fas fa-trash"></i> Obriši sve utakmice
                    </button>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="<?= BASE_URL ?>/admin" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Nazad
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Sačuvaj postavke
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>