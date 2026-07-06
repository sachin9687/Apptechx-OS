<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Apptechx Business OS' ?></title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
    <header class="app-header">
        <a href="/dashboard" class="app-brand">Apptechx Business OS</a>
        <div class="user-nav">
            <?php if (isset($user)): ?>
                <div class="user-info">
                    Logged in as: <strong><?= htmlspecialchars($user['name']) ?></strong>
                </div>
            <?php endif; ?>
            <form action="/logout" method="POST" class="logout-form">
                <?= csrf_field() ?>
                <button type="submit" class="btn-link">Logout</button>
            </form>
        </div>
    </header>

    <main>
        <?= $content ?? '' ?>
    </main>

    <script src="/assets/js/app.js"></script>
</body>
</html>
