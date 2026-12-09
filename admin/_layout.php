<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';
Security::requireAdmin();

function admin_render_header(string $pageTitle, string $activeSection): void
{
    $e = [Security::class, 'e'];
    $settings = SiteSettingsRepo::all();
    $inqCounts = InquiriesRepo::counts();
    $logo = $settings['footer_logo'] ?: $settings['header_logo'];
    ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= $e($pageTitle) ?> | Admin — <?= $e($settings['site_name']) ?></title>
    <link rel="stylesheet" href="<?= $e(app_asset('css/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= $e(app_asset('css/font-awesome.min.css')) ?>">
    <link rel="stylesheet" href="<?= $e(app_asset('admin/assets/admin.css')) ?>">
</head>
<body class="admin-body">
<div class="admin-shell">
    <aside class="admin-sidebar">
        <div class="admin-brand">
            <img src="<?= $e(app_asset($logo)) ?>" alt="<?= $e($settings['site_name']) ?>">
            <div class="small mt-2" style="color:var(--ad-gold);font-weight:700;letter-spacing:1px;text-transform:uppercase;">Operator Portal</div>
        </div>
        <ul class="admin-nav">
            <li><a href="<?= $e(app_url('admin/')) ?>" class="<?= $activeSection === 'dashboard' ? 'active' : '' ?>"><span><i class="fa fa-tachometer mr-2"></i>Dashboard</span></a></li>
            <li>
                <a href="<?= $e(app_url('admin/inquiries.php')) ?>" class="<?= $activeSection === 'inquiries' ? 'active' : '' ?>">
                    <span><i class="fa fa-inbox mr-2"></i>Inquiries</span>
                    <?php if ($inqCounts['unread'] > 0): ?><span class="badge-unread"><?= (int)$inqCounts['unread'] ?></span><?php endif; ?>
                </a>
            </li>
            <li><a href="<?= $e(app_url('admin/stories.php')) ?>" class="<?= $activeSection === 'stories' ? 'active' : '' ?>"><span><i class="fa fa-newspaper-o mr-2"></i>Blog &amp; Stories</span></a></li>
            <li><a href="<?= $e(app_url('admin/packages.php')) ?>" class="<?= $activeSection === 'packages' ? 'active' : '' ?>"><span><i class="fa fa-compass mr-2"></i>Static Tour Directory</span></a></li>
            <li><a href="<?= $e(app_url('admin/settings.php')) ?>" class="<?= $activeSection === 'settings' ? 'active' : '' ?>"><span><i class="fa fa-cog mr-2"></i>Logo &amp; Password</span></a></li>
        </ul>
        <div class="admin-sidebar-footer">
            <div class="mb-2 text-muted">Signed in as <strong class="text-white"><?= $e($_SESSION['admin_username'] ?? 'admin') ?></strong></div>
            <div class="d-flex justify-content-between">
                <a href="<?= $e(app_url('')) ?>" target="_blank" rel="noopener" style="color:var(--ad-gold);">View Site &rarr;</a>
                <a href="<?= $e(app_url('admin/logout.php')) ?>" style="color:#ff9b9b;"><i class="fa fa-sign-out mr-1"></i>Logout</a>
            </div>
        </div>
    </aside>

    <div class="admin-main">
        <div class="admin-topbar">
            <h1 class="h5 font-weight-bold mb-0"><?= $e($pageTitle) ?></h1>
            <span class="small text-muted"><i class="fa fa-shield text-success mr-1"></i>Auto Image Optimizer Active (&le; 250 KB)</span>
        </div>
        <main class="admin-content">
    <?php
}

function admin_render_footer(): void
{
    ?>
        </main>
    </div>
</div>
</body>
</html>
    <?php
}
