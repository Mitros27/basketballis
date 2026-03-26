<div class="container mt-4">
    <h1 class="mb-4">
        <i class="fas fa-chart-line"></i> Dijagrami i Grafikoni
    </h1>

    <?php if ($activeSeason): ?>
        <p class="text-muted">Sezona: <?= $activeSeason['name'] ?></p>
    <?php endif; ?>

    <!-- Tip dijagrama -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="btn-group w-100" role="group">
                <button type="button" class="btn btn-outline-primary active" onclick="showChart('scoring')">
                    <i class="fas fa-basketball-ball"></i> Poeni po timu
                </button>
                <button type="button" class="btn btn-outline-success" onclick="showChart('assists')">
                    <i class="fas fa-hands-helping"></i> Asistencije
                </button>
                <button type="button" class="btn btn-outline-warning" onclick="showChart('rebounds')">
                    <i class="fas fa-hand-paper"></i> Skokovi
                </button>
                <button type="button" class="btn btn-outline-info" onclick="showChart('winloss')">
                    <i class="fas fa-trophy"></i> Učinak timova
                </button>
            </div>
        </div>
    </div>

    <!-- Canvas za Chart.js -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <canvas id="mainChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Top performansi u jednoj utakmici -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-star"></i> Top performansi u jednoj utakmici</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Igrač</th>
                                    <th>Tim</th>
                                    <th>Protivnik</th>
                                    <th>Datum</th>
                                    <th class="text-center">PTS</th>
                                    <th class="text-center">REB</th>
                                    <th class="text-center">AST</th>
                                    <th class="text-center">Rezultat</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($topPerformances)): ?>
                                    <?php foreach ($topPerformances as $perf): ?>
                                        <tr>
                                            <td>
                                                <a href="<?= BASE_URL ?>/players/view/<?= $perf['player_id'] ?>">
                                                    <?= htmlspecialchars($perf['full_name']) ?>
                                                </a>
                                            </td>
                                            <td><?= htmlspecialchars($perf['team_short_name']) ?></td>
                                            <td><?= htmlspecialchars($perf['opponent']) ?></td>
                                            <td><?= date('d.m.Y', strtotime($perf['match_date'])) ?></td>
                                            <td class="text-center"><strong><?= $perf['points'] ?></strong></td>
                                            <td class="text-center"><?= $perf['rebounds'] ?></td>
                                            <td class="text-center"><?= $perf['assists'] ?></td>
                                            <td class="text-center">
                                                <a href="<?= BASE_URL ?>/matches/view/<?= $perf['match_id'] ?>">
                                                    <?= $perf['home_team_score'] ?>-<?= $perf['away_team_score'] ?>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center">Nema podataka</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Chart data
    const chartData = <?= json_encode($chartData ?? []) ?>;

    let currentChart = null;

    function showChart(type) {
        // Destroy existing chart
        if (currentChart) {
            currentChart.destroy();
        }

        const ctx = document.getElementById('mainChart').getContext('2d');

        let data, options;

        switch (type) {
            case 'scoring':
                data = {
                    labels: chartData.teams,
                    datasets: [{
                        label: 'Prosečni poeni po utakmici',
                        data: chartData.ppg,
                        backgroundColor: 'rgba(54, 162, 235, 0.5)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    }]
                };
                options = {
                    scales: {
                        y: { beginAtZero: true }
                    }
                };
                break;

            case 'assists':
                data = {
                    labels: chartData.teams,
                    datasets: [{
                        label: 'Prosečne asistencije po utakmici',
                        data: chartData.apg,
                        backgroundColor: 'rgba(75, 192, 192, 0.5)',
                        borderColor: 'rgba(75, 192, 192, 1)',
                        borderWidth: 1
                    }]
                };
                options = {
                    scales: {
                        y: { beginAtZero: true }
                    }
                };
                break;

            case 'rebounds':
                data = {
                    labels: chartData.teams,
                    datasets: [{
                        label: 'Prosečni skokovi po utakmici',
                        data: chartData.rpg,
                        backgroundColor: 'rgba(255, 206, 86, 0.5)',
                        borderColor: 'rgba(255, 206, 86, 1)',
                        borderWidth: 1
                    }]
                };
                options = {
                    scales: {
                        y: { beginAtZero: true }
                    }
                };
                break;

            case 'winloss':
                data = {
                    labels: chartData.teams,
                    datasets: [
                        {
                            label: 'Pobede',
                            data: chartData.wins,
                            backgroundColor: 'rgba(75, 192, 192, 0.5)'
                        },
                        {
                            label: 'Porazi',
                            data: chartData.losses,
                            backgroundColor: 'rgba(255, 99, 132, 0.5)'
                        }
                    ]
                };
                options = {
                    scales: {
                        y: { beginAtZero: true }
                    }
                };
                break;
        }

        currentChart = new Chart(ctx, {
            type: 'bar',
            data: data,
            options: options
        });

        // Update button states
        document.querySelectorAll('.btn-group button').forEach(btn => {
            btn.classList.remove('active');
        });
        event.target.classList.add('active');
    }

    // Initialize first chart
    document.addEventListener('DOMContentLoaded', function () {
        showChart('scoring');
    });
</script>