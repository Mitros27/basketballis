<!DOCTYPE html>
<html lang="sr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Pristup odbijen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .error-container {
            text-align: center;
            color: white;
        }

        .error-code {
            font-size: 150px;
            font-weight: bold;
            text-shadow: 4px 4px 8px rgba(0, 0, 0, 0.3);
        }

        .lock-icon {
            font-size: 100px;
            animation: shake 0.5s infinite;
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-10px);
            }

            75% {
                transform: translateX(10px);
            }
        }
    </style>
</head>

<body>
    <div class="error-container">
        <div class="lock-icon mb-4">
            <i class="fas fa-lock"></i>
        </div>
        <h1 class="error-code">403</h1>
        <h2 class="mb-4">Pristup odbijen</h2>
        <p class="lead mb-4">Nemate ovlašćenja za pristup ovoj stranici.</p>
        <div class="btn-group">
            <a href="<?= BASE_URL ?>" class="btn btn-light btn-lg">
                <i class="fas fa-home"></i> Početna
            </a>
            <a href="<?= BASE_URL ?>/login" class="btn btn-outline-light btn-lg">
                <i class="fas fa-sign-in-alt"></i> Prijava
            </a>
        </div>
    </div>
</body>

</html>