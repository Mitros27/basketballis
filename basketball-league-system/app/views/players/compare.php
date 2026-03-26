<div class="container mt-4">
    <h1 class="mb-4"><i class="fas fa-balance-scale"></i> Uporedi igrače</h1>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="<?= BASE_URL ?>/players/compare" class="row g-3">
                <div class="col-md-5">
                    <label class="form-label">Igrač 1</label>
                    <select name="player1" class="form-select" required>
                        <option value="">Izaberi igrača...</option>
                        <?php foreach ($players as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= $selectedPlayer1 == $p['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['first_name'] . ' ' . $p['last_name']) ?>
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
                    <label class="form-label">Igrač 2</label>
                    <select name="player2" class="form-select" required>
                        <option value="">Izaberi igrača...</option>
                        <?php foreach ($players as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= $selectedPlayer2 == $p['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['first_name'] . ' ' . $p['last_name']) ?>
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

    <?php if ($comparison): ?>
        <div class="row mb-4">
            <div class="col-md-5">
                <div class="card">
                    <div class="card-body text-center">
                        <?php if ($comparison['player1']['photo']): ?>
                            <img src="<?= BASE_URL ?>/<?= $comparison['player1']['photo'] ?>" class="rounded-circle mb-3"
                                style="width: 120px; height: 120px; object-fit: cover;">
                        <?php endif; ?>
                        <h3><?= htmlspecialchars($comparison['player1']['full_name']) ?></h3>
                        <p class="text-muted"><?= htmlspecialchars($comparison['player1']['team_name']) ?></p>
                        <p>#<?= $comparison['player1']['jersey_number'] ?> | <?= $comparison['player1']['position'] ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-2"></div>
            <div class="col-md-5">
                <div class="card">
                    <div class="card-body text-center">
                        <?php if ($comparison['player2']['photo']): ?>
                            <img src="<?= BASE_URL ?>/<?= $comparison['player2']['photo'] ?>" class="rounded-circle mb-3"
                                style="width: 120px; height: 120px; object-fit: cover;">
                        <?php endif; ?>
                        <h3><?= htmlspecialchars($comparison['player2']['full_name']) ?></h3>
                        <p class="text-muted"><?= htmlspecialchars($comparison['player2']['team_name']) ?></p>
                        <p>#<?= $comparison['player2']['jersey_number'] ?> | <?= $comparison['player2']['position'] ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Statistika - Sezona <?= $activeSeason['name'] ?></h5>
            </div>
            <div class="card-body">
                <?php
                $stats = [
                    'points' => 'Poeni',
                    'rebounds' => 'Skokovi',
                    'assists' => 'Asistencije',
                    'efficiency' => 'Efficiency'
                ];
                foreach ($stats as $key => $label):
                    $p1 = $comparison['comparison'][$key]['player1'];
                    $p2 = $comparison['comparison'][$key]['player2'];
                    $winner = $comparison['comparison'][$key]['winner'];
                    ?>
                    <div class="row mb-3 align-items-center">
                        <div class="col-4 text-end">
                            <h4 class="mb-0 <?= $winner == 1 ? 'text-success' : '' ?>">
                                <?= number_format($p1, 1) ?>
                            </h4>
                        </div>
                        <div class="col-4 text-center">
                            <strong><?= $label ?></strong>
                        </div>
                        <div class="col-4 text-start">
                            <h4 class="mb-0 <?= $winner == 2 ? 'text-success' : '' ?>">
                                <?= number_format($p2, 1) ?>
                            </h4>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>