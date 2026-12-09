<?php
declare(strict_types=1);

require_once __DIR__ . '/_layout.php';

$e = [Security::class, 'e'];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Security::verifyCsrf($_POST['csrf_token'] ?? null)) {
        $msg = 'Security token expired. Reload page.';
    } else {
        $id = (int)($_POST['id'] ?? 0);
        $action = (string)($_POST['action'] ?? '');
        if ($id > 0 && $action === 'mark_read') {
            InquiriesRepo::setStatus($id, 'read');
            $msg = 'Inquiry marked as read.';
        } elseif ($id > 0 && $action === 'mark_unread') {
            InquiriesRepo::setStatus($id, 'unread');
            $msg = 'Inquiry marked as unread.';
        }
    }
}

$filter = in_array(($_GET['status'] ?? ''), ['unread', 'read'], true) ? (string)$_GET['status'] : '';
$counts = InquiriesRepo::counts();
$inquiries = InquiriesRepo::all($filter);
$csrf = Security::csrfToken();

admin_render_header('Booking Inquiries', 'inquiries');
?>

<?php if ($msg !== ''): ?>
<div class="alert alert-success small"><?= $e($msg) ?></div>
<?php endif; ?>

<div class="admin-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap:10px;">
        <div class="d-flex flex-wrap" style="gap:8px;">
            <a href="<?= $e(app_url('admin/inquiries.php')) ?>" class="btn btn-sm <?= $filter === '' ? 'btn-dark' : 'btn-outline-dark' ?>">All (<?= (int)$counts['total'] ?>)</a>
            <a href="<?= $e(app_url('admin/inquiries.php?status=unread')) ?>" class="btn btn-sm <?= $filter === 'unread' ? 'btn-warning font-weight-bold' : 'btn-outline-warning text-dark' ?>">Unread (<?= (int)$counts['unread'] ?>)</a>
            <a href="<?= $e(app_url('admin/inquiries.php?status=read')) ?>" class="btn btn-sm <?= $filter === 'read' ? 'btn-secondary' : 'btn-outline-secondary' ?>">Read (<?= (int)$counts['read'] ?>)</a>
        </div>
    </div>

    <?php if (!$inquiries): ?>
        <p class="text-muted mb-0">No inquiries in this view.</p>
    <?php else: ?>
        <?php foreach ($inquiries as $inq):
            $isUnread = $inq['status'] === 'unread';
            $waClean = preg_replace('/[^0-9]/', '', (string)$inq['whatsapp']);
            ?>
        <div class="border p-3 mb-3 <?= $isUnread ? 'bg-white' : 'bg-light' ?>" style="border-radius:4px;border-left:4px solid <?= $isUnread ? 'var(--ad-ochre)' : '#adb5bd' ?> !important;">
            <div class="d-flex flex-wrap justify-content-between align-items-start mb-2" style="gap:10px;">
                <div>
                    <span class="badge badge-<?= $isUnread ? 'warning' : 'secondary' ?> mr-2"><?= $e(strtoupper($inq['status'])) ?></span>
                    <strong class="mr-2"><?= $e($inq['reference_code']) ?></strong>
                    <span class="text-muted small"><?= $e($inq['created_at']) ?></span>
                </div>
                <form method="post" class="mb-0">
                    <input type="hidden" name="csrf_token" value="<?= $e($csrf) ?>">
                    <input type="hidden" name="id" value="<?= (int)$inq['id'] ?>">
                    <?php if ($isUnread): ?>
                    <button type="submit" name="action" value="mark_read" class="btn btn-sm btn-outline-dark font-weight-bold">
                        <i class="fa fa-check mr-1"></i> Mark Read
                    </button>
                    <?php else: ?>
                    <button type="submit" name="action" value="mark_unread" class="btn btn-sm btn-outline-warning text-dark font-weight-bold">
                        <i class="fa fa-envelope mr-1"></i> Mark Unread
                    </button>
                    <?php endif; ?>
                </form>
            </div>

            <h3 class="h6 font-weight-bold mb-2"><?= $e($inq['package_title']) ?></h3>
            <div class="row small mb-2">
                <div class="col-md-4"><strong>Guest:</strong> <?= $e($inq['full_name']) ?> (<?= $e($inq['country']) ?>)</div>
                <div class="col-md-4"><strong>Party &amp; Date:</strong> <?= (int)$inq['adults'] ?> Adults, <?= (int)$inq['kids'] ?> Kids &bull; <?= $e($inq['travel_date']) ?></div>
                <div class="col-md-4">
                    <strong>Mail Dispatch:</strong>
                    <?php if ((int)$inq['email_sent'] === 1): ?>
                        <span class="text-success font-weight-bold">Sent via <?= $e(Env::get('MAIL_FROM', 'booking@')) ?> to <?= $e($settings['booking_email'] ?? 'info@') ?> &amp; guest</span>
                    <?php else: ?>
                        <span class="text-muted" title="<?= $e((string)$inq['email_error']) ?>">Saved locally (<?= $e($inq['email_error'] ?: 'SMTP queued/offline') ?>)</span>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (trim((string)$inq['message']) !== ''): ?>
            <div class="p-2 mb-2 bg-light border small" style="border-radius:3px;">
                <strong>Notes:</strong> <?= nl2br($e((string)$inq['message'])) ?>
            </div>
            <?php endif; ?>

            <div class="d-flex flex-wrap" style="gap:8px;">
                <?php if ($waClean !== ''): ?>
                <a href="https://wa.me/<?= $e($waClean) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-success">
                    <i class="fa fa-whatsapp mr-1"></i> <?= $e($inq['whatsapp']) ?>
                </a>
                <?php endif; ?>
                <a href="mailto:<?= $e($inq['email']) ?>?subject=Re:%20<?= rawurlencode($inq['package_title']) ?>" class="btn btn-sm btn-outline-primary">
                    <i class="fa fa-envelope mr-1"></i> <?= $e($inq['email']) ?>
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php admin_render_footer(); ?>
