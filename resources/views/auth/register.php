<?php
ob_start();
?>

<div class="auth-card">
    <div class="auth-header">
        <div class="auth-logo">Apptechx OS</div>
        <h2 class="auth-title">Create your workspace</h2>
        <p class="auth-subtitle">Get started with our AI-powered website builder SaaS</p>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form action="/register" method="POST">
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="tenant_name" class="form-label">Company / Workspace Name</label>
            <input type="text" id="tenant_name" name="tenant_name" class="form-input" placeholder="Acme Corp" required value="<?= htmlspecialchars($inputs['tenant_name'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="tenant_slug" class="form-label">Workspace URL Slug</label>
            <input type="text" id="tenant_slug" name="tenant_slug" class="form-input" placeholder="acme" required value="<?= htmlspecialchars($inputs['tenant_slug'] ?? '') ?>">
            <span style="font-size: 11px; color: var(--text-secondary); margin-top: 4px; display: block;">This will be your subdomain (e.g. acme.apptechx.com)</span>
        </div>

        <div class="form-group">
            <label for="name" class="form-label">Your Name</label>
            <input type="text" id="name" name="name" class="form-input" placeholder="John Doe" required value="<?= htmlspecialchars($inputs['name'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" id="email" name="email" class="form-input" placeholder="john@acme.com" required value="<?= htmlspecialchars($inputs['email'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input type="password" id="password" name="password" class="form-input" placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn btn-primary" style="margin-top: 10px;">Create Workspace</button>
    </form>

    <div class="auth-divider">
        Already have an account? <a href="/login" class="form-link">Sign in</a>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/auth.php';
