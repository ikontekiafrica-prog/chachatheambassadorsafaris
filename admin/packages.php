<?php
declare(strict_types=1);

require_once __DIR__ . '/_layout.php';

$e = [Security::class, 'e'];
$catFilter = (string)($_GET['category'] ?? '');
$q = trim((string)($_GET['q'] ?? ''));
$packages = PackagesRepo::filter($catFilter, $q, true);

admin_render_header('Static Tour & Destination Directory', 'packages');
?>

<div class="alert alert-info small">
    <strong>Static Catalogue:</strong> All 60 tour packages and destination listings are maintained statically in PHP (`database/data/*.php`) rather than dynamically in MySQL. Blog articles &amp; booking inquiries remain dynamically managed in this admin portal.
</div>

<div class="admin-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap:10px;">
        <form method="get" class="d-flex flex-wrap align-items-center" style="gap:8px;">
            <select name="category" class="form-control form-control-sm" style="width:200px;">
                <option value="">All Categories</option>
                <?php foreach (PackagesRepo::CATEGORIES as $k => $label): ?>
                <option value="<?= $e($k) ?>" <?= $catFilter === $k ? 'selected' : '' ?>><?= $e($label) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="search" name="q" value="<?= $e($q) ?>" class="form-control form-control-sm" style="width:230px;" placeholder="Search title, destination, slug...">
            <button type="submit" class="btn btn-sm btn-dark font-weight-bold">Filter</button>
            <?php if ($catFilter !== '' || $q !== ''): ?><a href="<?= $e(app_url('admin/packages.php')) ?>" class="btn btn-sm btn-outline-secondary">Reset</a><?php endif; ?>
        </form>
        <span class="small font-weight-bold text-muted"><?= count($packages) ?> Static Routes Shown</span>
    </div>

    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Title &amp; URL</th>
                    <th>Category</th>
                    <th>Rate</th>
                    <th>Preview</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($packages as $p): ?>
                <tr>
                    <td class="small text-muted"><?= (int)$p['id'] ?></td>
                    <td><img src="<?= $e(app_asset($p['image_path'])) ?>" alt="" style="width:58px;height:40px;object-fit:cover;border-radius:3px;"></td>
                    <td>
                        <div class="font-weight-bold"><?= $e($p['title']) ?></div>
                        <div class="small text-muted">/safari/<?= $e($p['slug']) ?>/</div>
                    </td>
                    <td class="small"><?= $e($p['category_label']) ?></td>
                    <td class="font-weight-bold">$<?= number_format((int)$p['price_usd']) ?></td>
                    <td>
                        <a href="<?= $e(app_url('safari/' . $p['slug'] . '/')) ?>" target="_blank" class="btn btn-sm btn-outline-dark">
                            <i class="fa fa-external-link mr-1"></i> View Page
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php admin_render_footer(); ?>
