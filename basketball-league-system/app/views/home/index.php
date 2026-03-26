<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1 class="text-center mb-4">Dobrodošli u Basketball League System</h1>
        </div>
    </div>

    <!-- Statistike -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary">
                <div class="card-body text-center">
                    <h3><i class="fas fa-users"></i> Timovi</h3>
                    <h2><?= $teams_count ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-success">
                <div class="card-body text-center">
                    <h3><i class="fas fa-running"></i> Igrači</h3>
                    <h2><?= $players_count ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-info">
                <div class="card-body text-center">
                    <h3><i class="fas fa-trophy"></i> Utakmice</h3>
                    <h2><?= $matches_count ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Test da li sve radi -->
    <div class="row">
        <div class="col-md-12">
            <div class="alert alert-success">
                <h4>✅ Sistem je uspešno instaliran!</h4>
                <p>Baza podataka je povezana i sadrži:</p>
                <ul>
                    <li><?= $teams_count ?> timova</li>
                    <li><?= $players_count ?> igrača</li>
                    <li><?= $matches_count ?> utakmica</li>
                </ul>
            </div>
        </div>
    </div>
</div>