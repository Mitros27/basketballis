<div class="container mt-4">
    <h1 class="mb-4">
        <i class="fas fa-info-circle"></i> Sistemske informacije
    </h1>

    <!-- Aplikacija -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Informacije o aplikaciji</h5>
        </div>
        <div class="card-body">
            <table class="table table-borderless">
                <tr>
                    <td width="30%"><strong>Naziv:</strong></td>
                    <td><?= $app_version ?? APP_NAME ?></td>
                </tr>
                <tr>
                    <td><strong>Verzija:</strong></td>
                    <td><?= $app_version ?? APP_VERSION ?></td>
                </tr>
                <tr>
                    <td><strong>Okruženje:</strong></td>
                    <td>
                        <span class="badge bg-<?= $environment == 'production' ? 'success' : 'warning' ?>">
                            <?= strtoupper($environment ?? ENVIRONMENT) ?>
                        </span>
                    </td>
                </tr>
                <tr>
                    <td><strong>Base URL:</strong></td>
                    <td><?= BASE_URL ?></td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Server -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Server informacije</h5>
        </div>
        <div class="card-body">
            <table class="table table-borderless">
                <tr>
                    <td width="30%"><strong>PHP verzija:</strong></td>
                    <td><?= $php_version ?? phpversion() ?></td>
                </tr>
                <tr>
                    <td><strong>Server software:</strong></td>
                    <td><?= $server_software ?? 'N/A' ?></td>
                </tr>
                <tr>
                    <td><strong>Database:</strong></td>
                    <td><?= $database ?? 'MySQL/MariaDB' ?></td>
                </tr>
                <tr>
                    <td><strong>Operativni sistem:</strong></td>
                    <td><?= PHP_OS ?></td>
                </tr>
                <tr>
                    <td><strong>Max execution time:</strong></td>
                    <td><?= ini_get('max_execution_time') ?> sekundi</td>
                </tr>
                <tr>
                    <td><strong>Memory limit:</strong></td>
                    <td><?= ini_get('memory_limit') ?></td>
                </tr>
                <tr>
                    <td><strong>Upload max filesize:</strong></td>
                    <td><?= ini_get('upload_max_filesize') ?></td>
                </tr>
                <tr>
                    <td><strong>Post max size:</strong></td>
                    <td><?= ini_get('post_max_size') ?></td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Extensions -->
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">PHP ekstenzije</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <?php
                $required_extensions = ['pdo', 'pdo_mysql', 'mbstring', 'gd', 'curl', 'json', 'zip'];
                foreach ($required_extensions as $ext):
                    $loaded = extension_loaded($ext);
                    ?>
                    <div class="col-md-4 mb-2">
                        <?php if ($loaded): ?>
                            <i class="fas fa-check-circle text-success"></i>
                        <?php else: ?>
                            <i class="fas fa-times-circle text-danger"></i>
                        <?php endif; ?>
                        <strong><?= $ext ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Putanje -->
    <div class="card mb-4">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">Sistemske putanje</h5>
        </div>
        <div class="card-body">
            <table class="table table-sm table-borderless">
                <tr>
                    <td width="30%"><strong>ROOT_PATH:</strong></td>
                    <td><code><?= ROOT_PATH ?></code></td>
                </tr>
                <tr>
                    <td><strong>APP_PATH:</strong></td>
                    <td><code><?= APP_PATH ?></code></td>
                </tr>
                <tr>
                    <td><strong>CONFIG_PATH:</strong></td>
                    <td><code><?= CONFIG_PATH ?></code></td>
                </tr>
                <tr>
                    <td><strong>STORAGE_PATH:</strong></td>
                    <td><code><?= STORAGE_PATH ?></code></td>
                </tr>
                <tr>
                    <td><strong>UPLOAD_PATH:</strong></td>
                    <td><code><?= UPLOAD_PATH ?></code></td>
                </tr>
            </table>
        </div>
    </div>

    <div class="text-center">
        <a href="<?= BASE_URL ?>/admin" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Nazad na Admin Panel
        </a>
    </div>
</div>