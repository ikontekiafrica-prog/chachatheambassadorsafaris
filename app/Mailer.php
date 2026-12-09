<?php
declare(strict_types=1);

/**
 * Pure PHP SMTP Mailer (Zero external packages required).
 * Supports SSL (465), STARTTLS (587), and plain dev SMTP (1025/Mailpit).
 * Dispatches automated notifications from booking@ (backend engine) to info@,
 * optional CC recipients, and customer auto-acknowledgments (with Reply-To: info@).
 */
final class Mailer
{
    /**
     * Send automated booking notification from booking@ to info@ (plus optional CC)
     * and an automated receipt confirmation to the guest.
     *
     * @return array{sent:bool, error:?string}
     */
    public static function sendBookingNotification(array $inquiry): array
    {
        $settings   = SiteSettingsRepo::all();
        $host       = Env::get('SMTP_HOST', 'mail.chachatheambassadorsafaris.com');
        $port       = (int)Env::get('SMTP_PORT', '465');
        $encryption = strtolower(Env::get('SMTP_ENCRYPTION', 'ssl'));
        $username   = Env::get('SMTP_USER', 'booking@chachatheambassadorsafaris.com');
        $password   = Env::get('SMTP_PASS', '');
        $fromEmail  = Security::headerSafe(Env::get('MAIL_FROM', $username));
        $fromName   = Security::headerSafe(Env::get('MAIL_FROM_NAME', 'Chacha The Ambassador Safaris'));

        $primaryRaw = trim((string)($settings['booking_email'] ?? '')) ?: Env::get('MAIL_TO', 'info@chachatheambassadorsafaris.com');
        $primaryTo  = Security::headerSafe($primaryRaw);

        $rawAlt = trim(trim((string)($settings['alt_email'] ?? '')) . ',' . Env::get('MAIL_ALT', ''), ', ');
        $altList = array_values(array_filter(array_map(
            static fn(string $addr): string => Security::headerSafe(trim($addr)),
            explode(',', $rawAlt)
        ), static fn(string $addr): bool => filter_var($addr, FILTER_VALIDATE_EMAIL) !== false
            && strtolower($addr) !== strtolower($primaryTo)));

        $guestEmail = Security::headerSafe((string)($inquiry['email'] ?? ''));
        $guestName  = Security::headerSafe((string)($inquiry['full_name'] ?? 'Guest'));
        $pkgTitle   = Security::headerSafe((string)($inquiry['package_title'] ?? 'Custom Safari Inquiry'));
        $refCode    = Security::headerSafe((string)($inquiry['reference_code'] ?? 'CHS-NEW'));

        $subject = "[{$refCode}] New Booking Inquiry: {$pkgTitle} — {$guestName}";

        $rows = [
            ['Reference Code', $refCode],
            ['Package Title', (string)($inquiry['package_title'] ?? '')],
            ['Full Name', (string)($inquiry['full_name'] ?? '')],
            ['Country', (string)($inquiry['country'] ?? '')],
            ['Email Address', (string)($inquiry['email'] ?? '')],
            ['WhatsApp Number', (string)($inquiry['whatsapp'] ?? '')],
            ['Preferred Travel Date', (string)($inquiry['travel_date'] ?: 'Flexible')],
            ['Adults', (string)(int)($inquiry['adults'] ?? 1)],
            ['Children', (string)(int)($inquiry['kids'] ?? 0)],
        ];

        $plain  = "NEW SAFARI & TOUR BOOKING INQUIRY\n" . str_repeat('=', 44) . "\n";
        foreach ($rows as [$k, $v]) {
            $plain .= sprintf("%-22s: %s\n", $k, $v);
        }
        $plain .= "\nAdditional Message:\n" . ((string)($inquiry['message'] ?? 'None')) . "\n";

        $e = static fn(?string $v): string => htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $htmlRows = '';
        foreach ($rows as [$k, $v]) {
            $htmlRows .= "<tr>"
                . "<td style='padding:10px 12px;border-bottom:1px solid #e5dfd6;width:36%;font-weight:700;color:#111312;'>{$e($k)}</td>"
                . "<td style='padding:10px 12px;border-bottom:1px solid #e5dfd6;color:#161817;'>{$e($v)}</td>"
                . "</tr>";
        }
        $msgHtml = trim((string)($inquiry['message'] ?? '')) !== ''
            ? nl2br($e((string)$inquiry['message']))
            : '<em>No additional message provided.</em>';

        $opHtml = self::wrapEmailHtml(
            "New Booking Inquiry ({$e($refCode)})",
            "<table style='width:100%;border-collapse:collapse;font-size:14px;'>{$htmlRows}</table>"
            . "<div style='margin-top:20px;padding:14px 16px;background:#faf8f5;border-left:3px solid #c85a17;'>"
            . "<strong style='display:block;margin-bottom:6px;color:#111312;'>Guest Message &amp; Notes:</strong>{$msgHtml}"
            . "</div>"
            . "<p style='margin-top:22px;font-size:12px;color:#585c5a;'>Dispatched by automated engine ({$e($fromEmail)}) &bull; Reply directly to reach {$e($guestName)} ({$e($guestEmail)}).</p>"
        );

        $opPayload = self::buildMimePayload(
            $fromName,
            $fromEmail,
            $primaryTo,
            $altList,
            filter_var($guestEmail, FILTER_VALIDATE_EMAIL) ? $guestEmail : '',
            $guestName,
            $subject,
            $plain,
            $opHtml
        );

        $recipients = array_unique(array_filter(
            array_merge([$primaryTo], $altList),
            static fn($v): bool => filter_var($v, FILTER_VALIDATE_EMAIL) !== false
        ));

        $envelopes = [
            ['recipients' => $recipients, 'data' => $opPayload],
        ];

        // Automated guest confirmation receipt (noreply engine -> guest, Reply-To -> info@)
        if (filter_var($guestEmail, FILTER_VALIDATE_EMAIL)) {
            $guestSubj  = "Booking Inquiry Received ({$refCode}) — {$pkgTitle}";
            $guestPlain = "Jambo {$guestName},\n\n"
                . "Asante! We have received your inquiry ({$refCode}) for \"{$pkgTitle}\".\n"
                . "Party: " . (int)($inquiry['adults'] ?? 1) . " Adult(s), " . (int)($inquiry['kids'] ?? 0) . " Child(ren) • Preferred Date: " . ($inquiry['travel_date'] ?: 'Flexible') . "\n"
                . "Deposit Due Today: \$0 USD.\n\n"
                . "Our Zanzibar & Arusha operations desk will reply personally within 2-12 hours.\n"
                . "If you wish to add flight notes directly, reply to this email or write to {$primaryTo}.\n";
            $guestHtml = self::wrapEmailHtml(
                "Inquiry Confirmed ({$e($refCode)})",
                "<p style='font-size:14.5px;margin-top:0;'>Jambo <strong>{$e($guestName)}</strong>,</p>"
                . "<p style='font-size:14px;line-height:1.65;'>Asante for inquiring about <strong>{$e($pkgTitle)}</strong>. Your request has been logged under reference <strong>{$e($refCode)}</strong> with <strong>\$0 USD due today</strong>.</p>"
                . "<table style='width:100%;border-collapse:collapse;font-size:14px;margin-bottom:18px;'>{$htmlRows}</table>"
                . "<p style='font-size:13.5px;line-height:1.6;'>Chacha's Zanzibar &amp; Arusha operations desk will follow up personally from <strong>{$e($primaryTo)}</strong> within 2&ndash;12 business hours.</p>"
                . "<p style='margin-top:18px;font-size:11.5px;color:#585c5a;'>Automated dispatch from {$e($fromEmail)}. Simply reply to reach our team at {$e($primaryTo)}.</p>"
            );
            $guestPayload = self::buildMimePayload(
                $fromName,
                $fromEmail,
                $guestEmail,
                [],
                $primaryTo,
                $fromName,
                $guestSubj,
                $guestPlain,
                $guestHtml
            );
            $envelopes[] = ['recipients' => [$guestEmail], 'data' => $guestPayload];
        }

        return self::smtpTransmitBatch($host, $port, $encryption, $username, $password, $fromEmail, $envelopes);
    }

    private static function wrapEmailHtml(string $headingHtml, string $bodyInnerHtml): string
    {
        return "<!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'></head>"
            . "<body style='margin:0;padding:24px;background:#faf8f5;font-family:Arial,Helvetica,sans-serif;color:#161817;'>"
            . "<div style='max-width:640px;margin:0 auto;background:#ffffff;border:1px solid #e5dfd6;border-top:4px solid #c85a17;'>"
            . "<div style='background:#111312;color:#ffffff;padding:20px 24px;'>"
            . "<div style='font-size:11px;letter-spacing:1.6px;text-transform:uppercase;color:#d69c36;font-weight:700;'>Chacha The Ambassador Safaris</div>"
            . "<h2 style='margin:6px 0 0;font-size:20px;color:#ffffff;'>{$headingHtml}</h2>"
            . "</div><div style='padding:24px;'>{$bodyInnerHtml}</div></div></body></html>";
    }

    /** @param string[] $ccList */
    private static function buildMimePayload(
        string $fromName,
        string $fromEmail,
        string $toEmail,
        array $ccList,
        string $replyEmail,
        string $replyName,
        string $subject,
        string $plain,
        string $html
    ): string {
        $boundary = 'chacha_bnd_' . bin2hex(random_bytes(8));
        $headers  = "Date: " . date(DATE_RFC2822) . "\r\n";
        $headers .= "From: =?UTF-8?B?" . base64_encode($fromName) . "?= <{$fromEmail}>\r\n";
        $headers .= "To: <{$toEmail}>\r\n";
        if ($ccList) {
            $headers .= "Cc: <" . implode('>, <', $ccList) . ">\r\n";
        }
        if ($replyEmail !== '' && filter_var($replyEmail, FILTER_VALIDATE_EMAIL)) {
            $headers .= "Reply-To: =?UTF-8?B?" . base64_encode($replyName) . "?= <{$replyEmail}>\r\n";
        }
        $headers .= "Subject: =?UTF-8?B?" . base64_encode($subject) . "?=\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: multipart/alternative; boundary=\"{$boundary}\"\r\n\r\n";

        $mimeBody  = "--{$boundary}\r\n";
        $mimeBody .= "Content-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n";
        $mimeBody .= chunk_split(base64_encode($plain)) . "\r\n";
        $mimeBody .= "--{$boundary}\r\n";
        $mimeBody .= "Content-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n";
        $mimeBody .= chunk_split(base64_encode($html)) . "\r\n";
        $mimeBody .= "--{$boundary}--\r\n";

        return str_replace("\r\n.", "\r\n..", $headers . $mimeBody);
    }

    /**
     * Low-level SMTP socket handshake supporting batch envelopes over a single authenticated session.
     *
     * @param array<int, array{recipients: string[], data: string}> $envelopes
     * @return array{sent:bool, error:?string}
     */
    private static function smtpTransmitBatch(
        string $host,
        int $port,
        string $encryption,
        string $username,
        string $password,
        string $fromEmail,
        array $envelopes
    ): array {
        if ($host === '' || empty($envelopes) || empty($envelopes[0]['recipients'])) {
            return ['sent' => false, 'error' => 'SMTP host or recipients not configured.'];
        }

        $transport = ($encryption === 'ssl') ? "ssl://{$host}:{$port}" : "tcp://{$host}:{$port}";
        $ctx = stream_context_create([
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
                'allow_self_signed' => false,
            ],
        ]);

        $errno = 0;
        $errstr = '';
        $fp = @stream_socket_client($transport, $errno, $errstr, 3, STREAM_CLIENT_CONNECT, $ctx);
        if (!$fp) {
            return ['sent' => false, 'error' => "SMTP connect failed ({$errno}): {$errstr}"];
        }
        stream_set_timeout($fp, 4);

        $readCode = static function () use ($fp): array {
            $resp = '';
            while (($line = fgets($fp, 515)) !== false) {
                $resp .= $line;
                if (isset($line[3]) && $line[3] === ' ') {
                    break;
                }
            }
            return [(int)substr($resp, 0, 3), trim($resp)];
        };

        $cmd = static function (string $command, array $expectCodes) use ($fp, $readCode): array {
            fwrite($fp, $command . "\r\n");
            [$code, $msg] = $readCode();
            if (!in_array($code, $expectCodes, true)) {
                return [false, "SMTP error on '{$command}': {$msg}"];
            }
            return [true, $msg];
        };

        try {
            [$code, $banner] = $readCode();
            if ($code !== 220) {
                fclose($fp);
                return ['sent' => false, 'error' => "SMTP greeting failed: {$banner}"];
            }

            $ehloHost = Security::headerSafe($_SERVER['SERVER_NAME'] ?? 'chachatheambassadorsafaris.com');
            [$ok, $msg] = $cmd("EHLO {$ehloHost}", [250]);
            if (!$ok) {
                fclose($fp);
                return ['sent' => false, 'error' => $msg];
            }

            if ($encryption === 'tls') {
                [$ok, $msg] = $cmd('STARTTLS', [220]);
                if (!$ok || !@stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT)) {
                    fclose($fp);
                    return ['sent' => false, 'error' => 'STARTTLS negotiation failed.'];
                }
                [$ok, $msg] = $cmd("EHLO {$ehloHost}", [250]);
                if (!$ok) {
                    fclose($fp);
                    return ['sent' => false, 'error' => $msg];
                }
            }

            if ($username !== '' && $password !== '') {
                [$ok, $msg] = $cmd('AUTH LOGIN', [334]);
                if (!$ok) {
                    fclose($fp);
                    return ['sent' => false, 'error' => $msg];
                }
                [$ok, $msg] = $cmd(base64_encode($username), [334]);
                if (!$ok) {
                    fclose($fp);
                    return ['sent' => false, 'error' => $msg];
                }
                [$ok, $msg] = $cmd(base64_encode($password), [235]);
                if (!$ok) {
                    fclose($fp);
                    return ['sent' => false, 'error' => 'SMTP authentication rejected.'];
                }
            }

            $primarySent = false;
            $primaryErr  = null;

            foreach ($envelopes as $idx => $env) {
                if ($idx > 0) {
                    $cmd('RSET', [250]);
                }
                [$ok, $msg] = $cmd("MAIL FROM:<{$fromEmail}>", [250]);
                if (!$ok) {
                    if ($idx === 0) {
                        $primaryErr = $msg;
                        break;
                    }
                    continue;
                }
                $rcptOk = true;
                foreach ($env['recipients'] as $rcpt) {
                    [$ok, $msg] = $cmd("RCPT TO:<{$rcpt}>", [250, 251]);
                    if (!$ok) {
                        $rcptOk = false;
                        if ($idx === 0) {
                            $primaryErr = $msg;
                        }
                        break;
                    }
                }
                if (!$rcptOk) {
                    if ($idx === 0) {
                        break;
                    }
                    continue;
                }
                [$ok, $msg] = $cmd('DATA', [354]);
                if (!$ok) {
                    if ($idx === 0) {
                        $primaryErr = $msg;
                        break;
                    }
                    continue;
                }
                fwrite($fp, $env['data'] . "\r\n.\r\n");
                [$dCode, $dMsg] = $readCode();
                if ($dCode !== 250) {
                    if ($idx === 0) {
                        $primaryErr = "SMTP DATA rejected: {$dMsg}";
                        break;
                    }
                    continue;
                }
                if ($idx === 0) {
                    $primarySent = true;
                }
            }

            $cmd('QUIT', [221, 250]);
            fclose($fp);

            return ['sent' => $primarySent, 'error' => $primaryErr];
        } catch (Throwable $ex) {
            @fclose($fp);
            return ['sent' => false, 'error' => $ex->getMessage()];
        }
    }
}
