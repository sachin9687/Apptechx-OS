<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Apptechx' ?></title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body class="auth-layout">
    <main class="auth-container">
        <?= $content ?? '' ?>
    </main>
    <script src="/assets/js/app.js"></script>
</body>
</html>
