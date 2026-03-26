<!DOCTYPE html>
<html lang="sr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Greška servera</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .error-container {
            text-align: center;
            color: #fff;
        }

        .error-code {
            font-size: 150px;
            font-weight: bold;
            text-shadow: 4px 4px 8px rgba(0, 0, 0, 0.3);
        }

        .warning-icon {
            font-size: 100px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }
        }
    </style>
</head>

<body>
    <div class="error-container">
        <div class="warning-icon mb-4">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <h1 class="error-code">500</h1>
        <h2 class="mb-4">Greška servera</h2>
        <p class="lead mb-4">Došlo je do neočekivane greške na serveru.</p>
        <p class="mb-4">Molimo vas da pokušate ponovo kasnije.</p>
        <div class="btn-group">
            <a href="<?= BASE_URL ?>" class="btn btn-light btn-lg">
                <i class="fas fa-home"></i> Početna
            </a>
            <button onclick="location.reload()" class="btn btn-outline-light btn-lg">
                <i class="fas fa-redo"></i> Pokušaj ponovo
            </button>
        </div>

        <?php if (ENVIRONMENT === 'development' && isset($error)): ?>
            <div class="card mt-5 text-start bg-dark text-white">
                <div class="card-header">
                    <strong>Debug Info (Development Mode Only)</strong>
                </div>
                <div class="card-body">
                    <pre class="mb-0"><?= htmlspecialchars($error ?? 'No error details available') ?></pre>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>