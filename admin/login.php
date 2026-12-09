<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';

if (Security::isAdminLoggedIn()) {
    header('Location: ' . app_url('admin/'));
    exit;
}

$settings = SiteSettingsRepo::all();
$e = [Security::class, 'e'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Security::verifyCsrf($_POST['csrf_token'] ?? null)) {
        $error = 'Session expired. Please reload and sign in again.';
    } else {
        $login = trim((string)($_POST['username'] ?? ''));
        $pass  = (string)($_POST['password'] ?? '');
        if ($login === '' || $pass === '') {
            $error = 'Enter your username/email and password.';
        } else {
            try {
                $admin = AdminRepo::findByUsernameOrEmail($login);
                if ($admin && password_verify($pass, (string)$admin['password_hash'])) {
                    AdminRepo::touchLogin((int)$admin['id']);
                    Security::loginAdmin($admin);
                    header('Location: ' . app_url('admin/'));
                    exit;
                }
                $error = 'Invalid credentials. Please try again.';
            } catch (Throwable $ex) {
                error_log('Admin login DB error: ' . $ex->getMessage());
                $error = 'Database connection unavailable. Please start MySQL in Laragon and run php database/seed.php.';
            }
        }
    }
}

$csrf = Security::csrfToken();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Sign In | <?= $e($settings['site_name']) ?></title>
    <link rel="stylesheet" href="<?= $e(app_asset('css/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= $e(app_asset('css/font-awesome.min.css')) ?>">
    <link rel="stylesheet" href="<?= $e(app_asset('admin/assets/admin.css')) ?>">
</head>
<body>
<div class="admin-login-wrap">
    <div class="admin-login-card">
        <div class="text-center mb-4">
            <img src="<?= $e(app_asset($settings['header_logo'])) ?>" alt="<?= $e($settings['site_name']) ?>" style="height:64px;max-width:200px;object-fit:contain;">
            <h1 class="h5 font-weight-bold mt-3 mb-1">Operator Admin Portal</h1>
            <p class="small text-muted mb-0">Protected session sign-in</p>
        </div>

        <?php if ($error !== ''): ?>
        <div class="alert alert-danger small"><?= $e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= $e(app_url('admin/login.php')) ?>" autocomplete="off">
            <input type="hidden" name="csrf_token" value="<?= $e($csrf) ?>">
            <div class="form-group">
                <label class="small font-weight-bold text-uppercase" for="ad_user">Username or Operator Email</label>
                <input id="ad_user" type="text" name="username" class="form-control" placeholder="admin or info@chachatheambassadorsafaris.com" required autofocus>
            </div>
            <div class="form-group">
                <label class="small font-weight-bold text-uppercase" for="ad_pass">Password</label>
                <input id="ad_pass" type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn-ochre w-100 justify-content-center py-2">
                <i class="fa fa-lock"></i> <span>Sign In Securely</span>
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="<?= $e(app_url('')) ?>" class="small text-muted">&larr; Return to Public Website</a>
        </div>
    </div>
</div>
</body>
</html>
