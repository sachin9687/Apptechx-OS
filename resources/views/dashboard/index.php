<?php
ob_start();
?>

<div class="app-container">
    <div class="dashboard-hero">
        <h1 class="hero-title">Welcome to your AI Website Builder</h1>
        <p class="hero-subtitle">
            Create pages, manage domains, compile forms, and generate content dynamically using state-of-the-art AI.
        </p>
    </div>

    <div class="grid-cards">
        <div class="dashboard-card">
            <h3 class="card-title">AI Content Builder</h3>
            <p class="card-desc">
                Generate landing pages, product catalogs, contact forms, or full websites using simple natural language prompts.
            </p>
        </div>

        <div class="dashboard-card">
            <h3 class="card-title">Custom Domain Mapping</h3>
            <p class="card-desc">
                Link custom domains, automate SSL provisioning, and manage DNS settings directly from your settings panel.
            </p>
        </div>

        <div class="dashboard-card">
            <h3 class="card-title">Analytics & SEO</h3>
            <p class="card-desc">
                Track Core Web Vitals, organic search traffic, form submissions, and automate Schema.org structured metadata tags.
            </p>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
