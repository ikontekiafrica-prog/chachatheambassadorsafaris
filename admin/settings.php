<?php
declare(strict_types=1);

require_once __DIR__ . '/_layout.php';

$e = [Security::class, 'e'];
$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Security::verifyCsrf($_POST['csrf_token'] ?? null)) {
        $err = 'Security token expired. Reload and try again.';
    } else {
        $action = (string)($_POST['action'] ?? '');

        if ($action === 'update_branding') {
            $siteName = trim((string)($_POST['site_name'] ?? ''));
            $bookEmail = trim((string)($_POST['booking_email'] ?? ''));
            $altEmail  = trim((string)($_POST['alt_email'] ?? ''));
            $phone     = trim((string)($_POST['phone_display'] ?? ''));
            $wa        = trim((string)($_POST['whatsapp_num'] ?? ''));
            $address   = trim((string)($_POST['address'] ?? ''));

            if ($siteName !== '') SiteSettingsRepo::set('site_name', $siteName);
            if (filter_var($bookEmail, FILTER_VALIDATE_EMAIL)) SiteSettingsRepo::set('booking_email', $bookEmail);
            if ($altEmail === '' || filter_var($altEmail, FILTER_VALIDATE_EMAIL)) SiteSettingsRepo::set('alt_email', $altEmail);
            if ($phone !== '') SiteSettingsRepo::set('phone_display', $phone);
            if ($wa !== '') SiteSettingsRepo::set('whatsapp_num', preg_replace('/[^0-9]/', '', $wa));
            if ($address !== '') SiteSettingsRepo::set('address', $address);

            $optNotes = [];
            if (!empty($_FILES['header_logo_file']['name'])) {
                $res = ImageOptimizer::handleUpload($_FILES['header_logo_file'], 'img/uploads/brand', 'header-logo', true, 520);
                if (!$res['ok']) {
                    $err = (string)$res['error'];
                } else {
                    SiteSettingsRepo::set('header_logo', (string)$res['path']);
                    $optNotes[] = 'Header Logo saved (' . $res['kb'] . ' KB <= 250 KB)';
                }
            }
            if ($err === '' && !empty($_FILES['footer_logo_file']['name'])) {
                $res = ImageOptimizer::handleUpload($_FILES['footer_logo_file'], 'img/uploads/brand', 'footer-logo', true, 520);
                if (!$res['ok']) {
                    $err = (string)$res['error'];
                } else {
                    SiteSettingsRepo::set('footer_logo', (string)$res['path']);
                    $optNotes[] = 'Footer Logo saved (' . $res['kb'] . ' KB <= 250 KB)';
                }
            }
            if ($err === '') {
                $msg = 'Site branding & settings updated.' . ($optNotes ? ' ' . implode('; ', $optNotes) : '');
            }
        } elseif ($action === 'change_password') {
            $curPass = (string)($_POST['current_password'] ?? '');
            $newPass = (string)($_POST['new_password'] ?? '');
            $confPass = (string)($_POST['confirm_password'] ?? '');

            $admin = AdminRepo::findById((int)$_SESSION['admin_id']);
            if (!$admin || !password_verify($curPass, (string)$admin['password_hash'])) {
                $err = 'Current password is incorrect.';
            } elseif (strlen($newPass) < 8) {
                $err = 'New password must be at least 8 characters long.';
            } elseif (!hash_equals($newPass, $confPass)) {
                $err = 'New password and confirmation do not match.';
            } else {
                AdminRepo::updatePassword((int)$admin['id'], $newPass);
                session_regenerate_id(true);
                $msg = 'Admin password changed securely.';
            }
        }
    }
}

$settings = SiteSettingsRepo::all();
$csrf = Security::csrfToken();

admin_render_header('Site Logo & Security Settings', 'settings');
?>

<?php if ($err !== ''): ?><div class="alert alert-danger small"><?= $e($err) ?></div><?php endif; ?>
<?php if ($msg !== ''): ?><div class="alert alert-success small"><?= $e($msg) ?></div><?php endif; ?>

<div class="row">
    <div class="col-lg-7 mb-4">
        <form method="post" enctype="multipart/form-data" class="admin-card h-100">
            <input type="hidden" name="csrf_token" value="<?= $e($csrf) ?>">
            <input type="hidden" name="action" value="update_branding">
            <h2 class="h6 font-weight-bold mb-3">Site Logos &amp; Operator Contact Info</h2>

            <div class="form-row border p-3 mb-3 bg-light" style="border-radius:4px;">
                <div class="col-sm-6 mb-3 mb-sm-0">
                    <div class="small font-weight-bold mb-1">Header Logo (Light Background)</div>
                    <img src="<?= $e(app_asset($settings['header_logo'])) ?>" alt="Current Header Logo" style="height:56px;max-width:190px;object-fit:contain;background:#fff;padding:4px;border:1px solid #ddd;">
                    <input type="file" name="header_logo_file" accept="image/png,image/jpeg,image/webp" class="form-control-file mt-2">
                </div>
                <div class="col-sm-6">
                    <div class="small font-weight-bold mb-1">Footer Logo (Transparent / Dark)</div>
                    <img src="<?= $e(app_asset($settings['footer_logo'])) ?>" alt="Current Footer Logo" style="height:56px;max-width:190px;object-fit:contain;background:#090a0a;padding:4px;border-radius:3px;">
                    <input type="file" name="footer_logo_file" accept="image/png,image/jpeg,image/webp" class="form-control-file mt-2">
                </div>
                <div class="col-12 small text-muted mt-2">Uploaded logos are automatically compressed &le; 250 KB while preserving transparent PNG channels.</div>
            </div>

            <div class="form-group">
                <label class="small font-weight-bold">Operator Name</label>
                <input type="text" name="site_name" class="form-control" value="<?= $e($settings['site_name']) ?>">
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="small font-weight-bold">Operator Inbox Email (Primary Replies)</label>
                    <input type="email" name="booking_email" class="form-control" value="<?= $e($settings['booking_email']) ?>">
                </div>
                <div class="form-group col-md-6">
                    <label class="small font-weight-bold">Additional CC Email (Optional)</label>
                    <input type="email" name="alt_email" class="form-control" value="<?= $e($settings['alt_email']) ?>" placeholder="Optional backup recipient">
                </div>
            </div>
            <p class="small text-muted mb-3">Automated alerts &amp; guest confirmations are sent via the backend SMTP engine (<code><?= $e(Env::get('SMTP_USER', 'booking@chachatheambassadorsafaris.com')) ?></code>) to the operator inbox above.</p>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="small font-weight-bold">Phone Display</label>
                    <input type="text" name="phone_display" class="form-control" value="<?= $e($settings['phone_display']) ?>">
                </div>
                <div class="form-group col-md-6">
                    <label class="small font-weight-bold">WhatsApp Digits Only</label>
                    <input type="text" name="whatsapp_num" class="form-control" value="<?= $e($settings['whatsapp_num']) ?>">
                </div>
            </div>

            <div class="form-group">
                <label class="small font-weight-bold">Office Location / Address</label>
                <input type="text" name="address" class="form-control" value="<?= $e($settings['address']) ?>">
            </div>

            <button type="submit" class="btn-ochre"><i class="fa fa-save"></i> Save Logos &amp; Contact Settings</button>
        </form>
    </div>

    <div class="col-lg-5 mb-4">
        <form method="post" class="admin-card h-100">
            <input type="hidden" name="csrf_token" value="<?= $e($csrf) ?>">
            <input type="hidden" name="action" value="change_password">
            <h2 class="h6 font-weight-bold mb-3">Change Admin Password</h2>
            <p class="small text-muted">Passwords are stored exclusively using strong salted <code>password_hash()</code> digests.</p>

            <div class="form-group">
                <label class="small font-weight-bold">Current Password *</label>
                <input type="password" name="current_password" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="small font-weight-bold">New Password * (Min 8 chars)</label>
                <input type="password" name="new_password" minlength="8" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="small font-weight-bold">Confirm New Password *</label>
                <input type="password" name="confirm_password" minlength="8" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-dark font-weight-bold"><i class="fa fa-key mr-1"></i> Update Password</button>
        </form>
    </div>
</div>

<?php admin_render_footer(); ?>
