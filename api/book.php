<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';

header('X-Content-Type-Options: nosniff');

$isAjax = str_contains((string)($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json')
    || strtolower((string)($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest';

$respond = static function (int $status, array $payload, ?string $redirectFallback = null) use ($isAjax): never {
    if ($isAjax) {
        header('Content-Type: application/json; charset=UTF-8');
        http_response_code($status);
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
    $_SESSION['booking_flash'] = $payload;
    $target = $redirectFallback ?: app_url('contact/');
    header('Location: ' . $target);
    exit;
};

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $respond(405, ['ok' => false, 'message' => 'Method not allowed.']);
}

if (!empty($_POST['website_hp'])) {
    $respond(200, ['ok' => true, 'message' => 'Asante! Your booking inquiry has been recorded.']);
}

if (!Security::verifyCsrf($_POST['csrf_token'] ?? null)) {
    $respond(403, ['ok' => false, 'message' => 'Security session expired. Please reload the page and submit again.']);
}

$packageId    = filter_var($_POST['package_id'] ?? null, FILTER_VALIDATE_INT) ?: null;
$packageTitle = trim(strip_tags((string)($_POST['package_title'] ?? '')));
$adultsRaw    = $_POST['adults'] ?? '';
$kidsRaw      = $_POST['kids'] ?? '0';
$travelDate   = trim((string)($_POST['travel_date'] ?? ''));
$fullName     = trim(strip_tags((string)($_POST['full_name'] ?? '')));
$country      = trim(strip_tags((string)($_POST['country'] ?? '')));
$whatsapp     = trim(strip_tags((string)($_POST['whatsapp'] ?? '')));
$email        = trim((string)($_POST['email'] ?? ''));
$message      = trim(strip_tags((string)($_POST['message'] ?? '')));
$returnUrl    = trim((string)($_POST['return_url'] ?? ''));
$safeRedirect = ($returnUrl !== '' && str_starts_with($returnUrl, '/') && !str_starts_with($returnUrl, '//'))
    ? $returnUrl
    : app_url('contact/');

$errors = [];

if ($packageTitle === '') {
    $errors['package_title'] = 'Please select or enter a tour package title.';
}

$adults = filter_var($adultsRaw, FILTER_VALIDATE_INT);
if ($adults === false || $adults < 1 || $adults > 60) {
    $errors['adults'] = 'Number of adults must be between 1 and 60.';
}

$kids = ($kidsRaw === '' ? 0 : filter_var($kidsRaw, FILTER_VALIDATE_INT));
if ($kids === false || $kids < 0 || $kids > 60) {
    $errors['kids'] = 'Number of children must be 0 or greater.';
}

$dateObj = DateTimeImmutable::createFromFormat('Y-m-d', $travelDate);
$today = new DateTimeImmutable('today');
if (!$dateObj || $dateObj->format('Y-m-d') !== $travelDate || $dateObj < $today) {
    $errors['travel_date'] = 'Please choose a valid travel date (today or upcoming).';
}

if (mb_strlen($fullName) < 2 || mb_strlen($fullName) > 120) {
    $errors['full_name'] = 'Please enter your full name (2–120 characters).';
}

if (mb_strlen($country) < 2 || mb_strlen($country) > 90) {
    $errors['country'] = 'Please enter your country of residence.';
}

$digitsOnly = preg_replace('/[^0-9]/', '', $whatsapp) ?? '';
if (strlen($digitsOnly) < 7 || strlen($digitsOnly) > 20) {
    $errors['whatsapp'] = 'Please enter a valid WhatsApp / phone number including country code.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 160) {
    $errors['email'] = 'Please enter a valid email address.';
}

if (mb_strlen($message) > 3000) {
    $errors['message'] = 'Additional message must stay under 3,000 characters.';
}

if (!empty($errors)) {
    $respond(422, [
        'ok' => false,
        'message' => 'Please review the highlighted booking fields below.',
        'errors' => $errors,
    ], $safeRedirect);
}

// Verify package FK if provided
if ($packageId !== null) {
    $pkg = PackagesRepo::findById((int)$packageId);
    if (!$pkg) {
        $packageId = null;
    } else {
        $packageTitle = $pkg['title'];
    }
}

try {
    $saved = InquiriesRepo::create([
        'package_id'    => $packageId,
        'package_title' => $packageTitle,
        'adults'        => (int)$adults,
        'kids'          => (int)$kids,
        'travel_date'   => $travelDate,
        'full_name'     => $fullName,
        'country'       => $country,
        'whatsapp'      => $whatsapp,
        'email'         => $email,
        'message'       => $message,
    ]);

    $mailResult = Mailer::sendBookingNotification([
        'reference_code' => $saved['reference_code'],
        'package_title'  => $packageTitle,
        'adults'         => (int)$adults,
        'kids'           => (int)$kids,
        'travel_date'    => $travelDate,
        'full_name'      => $fullName,
        'country'        => $country,
        'whatsapp'       => $whatsapp,
        'email'          => $email,
        'message'        => $message,
    ]);

    InquiriesRepo::markEmailDispatch($saved['id'], $mailResult['sent'], $mailResult['error']);

    $respond(200, [
        'ok' => true,
        'reference_code' => $saved['reference_code'],
        'email_sent' => $mailResult['sent'],
        'message' => "Asante {$fullName}! Your booking inquiry ({$saved['reference_code']}) for \"{$packageTitle}\" has been received. Chacha's Zanzibar & Arusha desk will contact you on WhatsApp & email within 2 business hours.",
    ], $safeRedirect);
} catch (Throwable $ex) {
    error_log('Booking submission failure: ' . $ex->getMessage());
    $respond(500, [
        'ok' => false,
        'message' => 'Temporary server error while recording your inquiry. Please contact us directly on WhatsApp or info@chachatheambassadorsafaris.com.',
    ], $safeRedirect);
}
