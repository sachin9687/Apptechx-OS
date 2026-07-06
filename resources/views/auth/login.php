<?php
ob_start();
?>

<div class="auth-card">
    <div class="auth-header">
        <div class="auth-logo">Apptechx OS</div>
        <h2 class="auth-title">Welcome back</h2>
        <p class="auth-subtitle">Please enter your credentials to login</p>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if (request('reset') === 'success'): ?>
        <div class="alert alert-success">
            Password has been updated. Please login with your new password.
        </div>
    <?php endif; ?>

    <form action="/login" method="POST">
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" id="email" name="email" class="form-input" placeholder="you@domain.com" required value="<?= htmlspecialchars($email ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input type="password" id="password" name="password" class="form-input" placeholder="••••••••" required>
        </div>

        <div class="form-footer">
            <a href="/password/forgot" class="form-link">Forgot password?</a>
        </div>

        <button type="submit" class="btn btn-primary">Sign In</button>
    </form>

    <div class="auth-divider">
        Don't have an account? <a href="/register" class="form-link">Sign up</a>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/auth.php';
