<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';
Security::logoutAdmin();
header('Location: ' . app_url('admin/login.php'));
exit;
