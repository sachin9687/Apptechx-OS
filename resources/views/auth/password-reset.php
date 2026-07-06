<?php
ob_start();
?>

<div class="auth-card">
    <div class="auth-header">
        <div class="auth-logo">Apptechx OS</div>
        
        <?php if ($flow === 'request'): ?>
            <h2 class="auth-title">Reset password</h2>
            <p class="auth-subtitle">Enter your email and we'll generate a reset link</p>
        <?php elseif ($flow === 'requested'): ?>
            <h2 class="auth-title">Reset Link Generated</h2>
            <p class="auth-subtitle">We have successfully generated a password reset request</p>
        <?php else: ?>
            <h2 class="auth-title">Update password</h2>
            <p class="auth-subtitle">Please enter your new secure password details</p>
        <?php endif; ?>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($flow === 'request'): ?>
        <form action="/password/forgot" method="POST">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" id="email" name="email" class="form-input" placeholder="you@domain.com" required>
            </div>

            <button type="submit" class="btn btn-primary">Send Reset Link</button>
        </form>

        <div class="auth-divider">
            Back to <a href="/login" class="form-link">Sign in</a>
        </div>

    <?php elseif ($flow === 'requested'): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($message) ?>
        </div>

        <?php if (isset($link)): ?>
            <div class="alert alert-info" style="display: flex; flex-direction: column; align-items: stretch; gap: 8px;">
                <span style="font-size: 12px; font-weight: 600;">Developer Direct Reset Link:</span>
                <a href="<?= $link ?>" class="form-link" style="word-break: break-all; font-family: monospace; font-size: 13px;"><?= htmlspecialchars($link) ?></a>
            </div>
        <?php endif; ?>

        <div class="auth-divider">
            Back to <a href="/login" class="form-link">Sign in</a>
        </div>

    <?php else: ?>
        <form action="/password/reset" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
            <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">

            <div class="form-group">
                <label class="form-label">Email Account</label>
                <input type="text" class="form-input" disabled value="<?= htmlspecialchars($email) ?>" style="opacity: 0.7;">
            </div>

            <div class="form-group">
                <label for="password" class="form-label">New Password</label>
                <input type="password" id="password" name="password" class="form-input" placeholder="••••••••" required>
            </div>

            <div class="form-group">
                <label for="password_confirmation" class="form-label">Confirm New Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn btn-primary">Update Password</button>
        </form>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/auth.php';
