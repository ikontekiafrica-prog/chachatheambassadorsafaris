<?php
declare(strict_types=1);

require_once __DIR__ . '/_layout.php';

$inqCounts = InquiriesRepo::counts();
$allPkgs = PackagesRepo::filter('', '', true);
$stories = StoriesRepo::all(false);
$publishedStories = count(array_filter($stories, static fn($s) => (int)$s['is_published'] === 1));
$recentInquiries = array_slice(InquiriesRepo::all(''), 0, 6);

$e = [Security::class, 'e'];

admin_render_header('Dashboard Overview', 'dashboard');
?>

<div class="row mb-3">
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="admin-stat">
            <div class="small text-uppercase font-weight-bold text-muted">Unread Inquiries</div>
            <div class="num" style="color:var(--ad-ochre);"><?= (int)$inqCounts['unread'] ?></div>
            <div class="small text-muted mt-1"><?= (int)$inqCounts['total'] ?> total received</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="admin-stat">
            <div class="small text-uppercase font-weight-bold text-muted">Static Tour Catalogue</div>
            <div class="num"><?= count($allPkgs) ?></div>
            <div class="small text-muted mt-1">Static across 5 collections</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="admin-stat">
            <div class="small text-uppercase font-weight-bold text-muted">Stories &amp; Guides</div>
            <div class="num"><?= $publishedStories ?> <span class="small text-muted" style="font-size:14px;">/ <?= count($stories) ?></span></div>
            <div class="small text-muted mt-1">Public articles live</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="admin-stat">
            <div class="small text-uppercase font-weight-bold text-muted">Upload Cap</div>
            <div class="num">&le; 250 KB</div>
            <div class="small text-muted mt-1">GD auto-compression enabled</div>
        </div>
    </div>
</div>

<div class="admin-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap:10px;">
        <h2 class="h6 font-weight-bold mb-0">Quick Actions</h2>
    </div>
    <div class="d-flex flex-wrap" style="gap:10px;">
        <a href="<?= $e(app_url('admin/inquiries.php?status=unread')) ?>" class="btn-ochre"><i class="fa fa-inbox"></i> Review Unread Inquiries</a>
        <a href="<?= $e(app_url('admin/story_edit.php')) ?>" class="btn btn-dark btn-sm font-weight-bold"><i class="fa fa-plus mr-1"></i> Create New Article</a>
        <a href="<?= $e(app_url('admin/stories.php')) ?>" class="btn btn-outline-dark btn-sm font-weight-bold"><i class="fa fa-newspaper-o mr-1"></i> Edit / Delete Articles</a>
        <a href="<?= $e(app_url('admin/settings.php')) ?>" class="btn btn-outline-dark btn-sm font-weight-bold"><i class="fa fa-image mr-1"></i> Site Logo &amp; Password</a>
    </div>
</div>

<div class="admin-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h6 font-weight-bold mb-0">Latest Booking Inquiries</h2>
        <a href="<?= $e(app_url('admin/inquiries.php')) ?>" class="small font-weight-bold" style="color:var(--ad-ochre);">View All &rarr;</a>
    </div>

    <?php if (!$recentInquiries): ?>
        <p class="text-muted small mb-0">No booking inquiries recorded yet. Submissions from tour detail pages or Contact appear here immediately.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Ref</th>
                        <th>Guest</th>
                        <th>Package</th>
                        <th>Party</th>
                        <th>Travel Date</th>
                        <th>Submitted</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentInquiries as $inq): ?>
                    <tr>
                        <td>
                            <span class="badge badge-<?= $inq['status'] === 'unread' ? 'warning' : 'secondary' ?>">
                                <?= $e(strtoupper($inq['status'])) ?>
                            </span>
                        </td>
                        <td><strong><?= $e($inq['reference_code']) ?></strong></td>
                        <td><?= $e($inq['full_name']) ?> <small class="text-muted">(<?= $e($inq['country']) ?>)</small></td>
                        <td><?= $e($inq['package_title']) ?></td>
                        <td><?= (int)$inq['adults'] ?>A / <?= (int)$inq['kids'] ?>K</td>
                        <td><?= $e($inq['travel_date']) ?></td>
                        <td class="small text-muted"><?= $e(substr((string)$inq['created_at'], 0, 16)) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php admin_render_footer(); ?>
