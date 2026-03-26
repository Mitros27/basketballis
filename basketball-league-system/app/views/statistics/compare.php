<div class="container mt-4">
    <h1 class="mb-4">
        <i class="fas fa-balance-scale"></i> Uporedi timove
    </h1>

    <!-- Selekcija timova -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="<?= BASE_URL ?>/statistics/compare" class="row g-3">
                <div class="col-md-5">
                    <label class="form-label">Tim 1</label>
                    <select name="team1" class="form-select" required>
                        <option value="">Izaberi tim...</option>
                        <?php foreach ($teams as $team): ?>
                            <option value="<?= $team['id'] ?>" <?= ($selectedTeam1 ?? '') == $team['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($team['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 text-center">
                    <label class="form-label">&nbsp;</label>
                    <div>
                        <h3>VS</h3>
                    </div>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Tim 2</label>
                    <select name="team2" class="form-select" required>
                        <option value="">Izaberi tim...</option>
                        <?php foreach ($teams as $team): ?>
                            <option value="<?= $team['id'] ?>" <?= ($selectedTeam2 ?? '') == $team['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($team['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Uporedi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php if (!empty($comparison)): ?>
        <!-- Timovi -->
        <div class="row mb-4">
            <div class="col-md-5">
                <div class="card">
                    <div class="card-body text-center">
                        <?php if ($comparison['team1']['logo']): ?>
                            <img src="<?= BASE_URL ?>/<?= $comparison['team1']['logo'] ?>"
                                style="width: 100px; height: 100px; object-fit: contain;" class="mb-3">
                        <?php endif; ?>
                        <h3><?= htmlspecialchars($comparison['team1']['name']) ?></h3>
                        <p class="text-muted"><?= htmlspecialchars($comparison['team1']['city']) ?></p>
                        <h4><?= $comparison['team1']['wins'] ?>-<?= $comparison['team1']['losses'] ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-md-2"></div>
            <div class="col-md-5">
                <div class="card">
                    <div class="card-body text-center">
                        <?php if ($comparison['team2']['logo']): ?>
                            <img src="<?= BASE_URL ?>/<?= $comparison['team2']['logo'] ?>"
                                style="width: 100px; height: 100px; object-fit: contain;" class="mb-3">
                        <?php endif; ?>
                        <h3><?= htmlspecialchars($comparison['team2']['name']) ?></h3>
                        <p class="text-muted"><?= htmlspecialchars($comparison['team2']['city']) ?></p>
                        <h4><?= $comparison['team2']['wins'] ?>-<?= $comparison['team2']['losses'] ?></h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Head-to-Head -->
        <?php if (!empty($comparison['h2h'])): ?>
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-history"></i> Međusobni susreti</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <h2><?= $comparison['h2h']['team1_wins'] ?></h2>
                            <p>Pobeda</p>
                        </div>
                        <div class="col-md-4">
                            <h2><?= $comparison['h2h']['total_matches'] ?></h2>
                            <p>Ukupno utakmica</p>
                        </div>
                        <div class="col-md-4">
                            <h2><?= $comparison['h2h']['team2_wins'] ?></h2>
                            <p>Pobeda</p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Statistika -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Uporedna statistika - Sezona <?= $activeSeason['name'] ?></h5>
            </div>
            <div class="card-body">
                <?php
                $stats = [
                    'ppg' => 'Poeni po utakmici',
                    'oppg' => 'Primljeni poeni',
                    'rpg' => 'Skokovi po utakmici',
                    'apg' => 'Asistencije po utakmici',
                    'fg_percentage' => 'FG%',
                    'three_percentage' => '3P%',
                    'ft_percentage' => 'FT%'
                ];

                foreach ($stats as $key => $label):
                    $val1 = $comparison['team1'][$key] ?? 0;
                    $val2 = $comparison['team2'][$key] ?? 0;

                    if (strpos($key, 'percentage') !== false) {
                        $val1 *= 100;
                        $val2 *= 100;
                        $suffix = '%';
                    } else {
                        $suffix = '';
                    }

                    $winner = $val1 > $val2 ? 1 : ($val2 > $val1 ? 2 : 0);
                    ?>
                    <div class="row mb-3 align-items-center">
                        <div class="col-4 text-end">
                            <h4 class="mb-0 <?= $winner == 1 ? 'text-success' : '' ?>">
                                <?= number_format($val1, 1) ?>         <?= $suffix ?>
                            </h4>
                        </div>
                        <div class="col-4 text-center">
                            <strong><?= $label ?></strong>
                        </div>
                        <div class="col-4 text-start">
                            <h4 class="mb-0 <?= $winner == 2 ? 'text-success' : '' ?>">
                                <?= number_format($val2, 1) ?>         <?= $suffix ?>
                            </h4>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>