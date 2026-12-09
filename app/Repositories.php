<?php
declare(strict_types=1);

/**
 * PDO Repositories for Site Settings, Packages, Stories, Inquiries, and Admins.
 */
final class SiteSettingsRepo
{
    public const DEFAULTS = [
        'site_name'     => 'Chacha The Ambassador Safaris',
        'header_logo'   => 'img/safari/logo.png',
        'footer_logo'   => 'img/safari/logo-footer.png',
        'booking_email' => 'info@chachatheambassadorsafaris.com',
        'alt_email'     => '',
        'phone_display' => '+255 754 000 000',
        'whatsapp_num'  => '255754000000',
        'address'       => 'Sokoine Road, Arusha, Northern Tanzania (Zanzibar Operations Desk)',
    ];

    /** @return array<string, string> */
    public static function all(): array
    {
        $settings = self::DEFAULTS;
        try {
            $stmt = Database::connection()->query('SELECT setting_key, setting_value FROM site_settings');
            foreach ($stmt->fetchAll() as $row) {
                $settings[$row['setting_key']] = (string)$row['setting_value'];
            }
        } catch (Throwable) {
            // Fall back cleanly if DB not yet seeded
        }
        return $settings;
    }

    public static function set(string $key, string $value): void
    {
        $sql = 'INSERT INTO site_settings (setting_key, setting_value) VALUES (:k, :v)
                ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([':k' => $key, ':v' => $value]);
    }
}

final class PackagesRepo
{
    public const CATEGORIES = [
        'day-tours'          => 'Zanzibar Day Tours',
        'luxury-experiences' => 'Luxury Experiences',
        'hiking-trekking'    => 'Hiking & Trekking',
        'zanzibar-culture'   => 'Zanzibar Culture',
        'northern-circuit'   => 'Northern Circuit',
    ];

    /**
     * Static tour & destination catalogue loaded directly from PHP data files (never DB-driven).
     *
     * @return array<int, array<string, mixed>>
     */
    private static function catalog(): array
    {
        static $cached = null;
        if ($cached === null) {
            $raw = require dirname(__DIR__) . '/database/packages_catalog.php';
            $list = [];
            foreach ($raw as $idx => $p) {
                $p['id']             = $idx + 1;
                $p['category_label'] = $p['category_label'] ?? (self::CATEGORIES[$p['category']] ?? 'Tour Package');
                $p['rating_label']   = $p['rating_label'] ?? '5.0 (Verified Guests)';
                $p['tagline']        = $p['tagline'] ?? '';
                $p['is_published']   = (int)($p['is_published'] ?? 1);
                $p['is_featured']    = (int)($p['is_featured'] ?? 0);
                $p['sort_order']     = (int)($p['sort_order'] ?? ($idx + 1));
                $list[] = $p;
            }
            usort($list, static function (array $a, array $b): int {
                return ($b['is_featured'] <=> $a['is_featured'])
                    ?: ($a['sort_order'] <=> $b['sort_order'])
                    ?: ($a['id'] <=> $b['id']);
            });
            $cached = $list;
        }
        return $cached;
    }

    /** @return array<int, array<string, mixed>> */
    public static function filter(string $category = '', string $search = '', bool $onlyPublished = true): array
    {
        $items = self::catalog();
        if ($onlyPublished) {
            $items = array_values(array_filter($items, static fn(array $p): bool => (int)$p['is_published'] === 1));
        }
        if ($category !== '' && isset(self::CATEGORIES[$category])) {
            $items = array_values(array_filter($items, static fn(array $p): bool => $p['category'] === $category));
        }
        if ($search !== '') {
            $items = array_values(array_filter($items, static function (array $p) use ($search): bool {
                $haystack = $p['title'] . ' ' . $p['parks_summary'] . ' ' . $p['primary_keyword'] . ' ' . $p['body_copy'] . ' ' . $p['duration'];
                return stripos($haystack, $search) !== false;
            }));
        }
        return $items;
    }

    /** @return array<int, array<string, mixed>> */
    public static function featured(int $limit = 6): array
    {
        return array_slice(self::filter('', '', true), 0, max(1, $limit));
    }

    public static function findBySlug(string $slug, bool $onlyPublished = true): ?array
    {
        foreach (self::catalog() as $p) {
            if ($p['slug'] === $slug && (!$onlyPublished || (int)$p['is_published'] === 1)) {
                return $p;
            }
        }
        return null;
    }

    public static function findById(int $id): ?array
    {
        foreach (self::catalog() as $p) {
            if ((int)$p['id'] === $id) {
                return $p;
            }
        }
        return null;
    }

    /** @param array<int, string> $slugs */
    public static function findBySlugs(array $slugs): array
    {
        $clean = array_values(array_filter(array_map('strval', $slugs)));
        if (!$clean) {
            return [];
        }
        $out = [];
        foreach ($clean as $sl) {
            $found = self::findBySlug($sl, true);
            if ($found !== null) {
                $out[] = $found;
            }
        }
        return $out;
    }

    /** @return array<string, int> */
    public static function categoryCounts(bool $onlyPublished = true): array
    {
        $counts = array_fill_keys(array_keys(self::CATEGORIES), 0);
        foreach (self::filter('', '', $onlyPublished) as $p) {
            if (isset($counts[$p['category']])) {
                $counts[$p['category']]++;
            }
        }
        return $counts;
    }
}

final class StoriesRepo
{
    /** @return array<int, array<string, mixed>> */
    public static function all(bool $onlyPublished = true, ?int $limit = null): array
    {
        try {
            $sql = 'SELECT * FROM stories';
            if ($onlyPublished) {
                $sql .= ' WHERE is_published = 1';
            }
            $sql .= ' ORDER BY created_at DESC, id DESC';
            if ($limit !== null) {
                $sql .= ' LIMIT ' . max(1, $limit);
            }
            return array_map([self::class, 'hydrate'], Database::connection()->query($sql)->fetchAll());
        } catch (Throwable $ex) {
            error_log('StoriesRepo::all DB fallback: ' . $ex->getMessage());
            $items = require dirname(__DIR__) . '/database/stories_catalog.php';
            return $limit !== null ? array_slice($items, 0, max(1, $limit)) : $items;
        }
    }

    public static function findBySlug(string $slug, bool $onlyPublished = true): ?array
    {
        try {
            $sql = 'SELECT * FROM stories WHERE slug = :slug';
            if ($onlyPublished) {
                $sql .= ' AND is_published = 1';
            }
            $stmt = Database::connection()->prepare($sql . ' LIMIT 1');
            $stmt->execute([':slug' => $slug]);
            $row = $stmt->fetch();
            return $row ? self::hydrate($row) : null;
        } catch (Throwable $ex) {
            error_log('StoriesRepo::findBySlug DB fallback: ' . $ex->getMessage());
            $items = require dirname(__DIR__) . '/database/stories_catalog.php';
            foreach ($items as $s) {
                if ($s['slug'] === $slug) {
                    return $s;
                }
            }
            return null;
        }
    }

    public static function findById(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM stories WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ? self::hydrate($row) : null;
    }

    public static function slugExists(string $slug, ?int $excludeId = null): bool
    {
        $sql = 'SELECT id FROM stories WHERE slug = :slug';
        $params = [':slug' => $slug];
        if ($excludeId !== null) {
            $sql .= ' AND id != :id';
            $params[':id'] = $excludeId;
        }
        $stmt = Database::connection()->prepare($sql . ' LIMIT 1');
        $stmt->execute($params);
        return (bool)$stmt->fetchColumn();
    }

    public static function uniqueSlug(string $desiredSlug, ?int $excludeId = null): string
    {
        $base = Security::slugify($desiredSlug) ?: ('story-' . date('ymd'));
        $candidate = $base;
        $n = 2;
        while (self::slugExists($candidate, $excludeId)) {
            $candidate = $base . '-' . $n;
            $n++;
        }
        return $candidate;
    }

    public static function save(array $data, ?int $id = null): int
    {
        $fields = [
            'slug'             => $data['slug'],
            'primary_keyword'  => trim((string)($data['primary_keyword'] ?? '')),
            'category'         => $data['category'],
            'title'            => $data['title'],
            'h1'               => $data['h1'],
            'meta_title'       => Security::seoTitle((string)$data['meta_title'], '', 60),
            'meta_description' => Security::clampText((string)$data['meta_description'], 160),
            'aeo_answer'       => Security::clampText((string)$data['aeo_answer'], 340),
            'author_name'      => $data['author_name'] ?: 'Chacha The Ambassador Guide',
            'author_role'      => $data['author_role'] ?: 'Founder & Master Guide',
            'read_time'        => $data['read_time'] ?: '5 Min Read',
            'excerpt'          => $data['excerpt'],
            'body_blocks_json' => json_encode($data['body_blocks'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'image_path'       => $data['image_path'],
            'image_alt'        => Security::clampText((string)$data['image_alt'], 125),
            'is_published'     => (int)!empty($data['is_published']),
        ];

        $pdo = Database::connection();
        if ($id === null) {
            $cols = implode(', ', array_keys($fields));
            $phs  = implode(', ', array_map(static fn($k) => ':' . $k, array_keys($fields)));
            $stmt = $pdo->prepare("INSERT INTO stories ({$cols}) VALUES ({$phs})");
            $params = [];
            foreach ($fields as $k => $v) {
                $params[':' . $k] = $v;
            }
            $stmt->execute($params);
            return (int)$pdo->lastInsertId();
        }

        $sets = implode(', ', array_map(static fn($k) => "{$k} = :{$k}", array_keys($fields)));
        $stmt = $pdo->prepare("UPDATE stories SET {$sets} WHERE id = :id");
        $params = [':id' => $id];
        foreach ($fields as $k => $v) {
            $params[':' . $k] = $v;
        }
        $stmt->execute($params);
        return $id;
    }

    public static function delete(int $id): bool
    {
        $stmt = Database::connection()->prepare('DELETE FROM stories WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    private static function hydrate(array $row): array
    {
        $row['body_blocks'] = json_decode((string)$row['body_blocks_json'], true) ?: [];
        return $row;
    }
}

final class InquiriesRepo
{
    public static function create(array $data): array
    {
        $ref = 'CHS-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
        $sql = 'INSERT INTO inquiries
            (reference_code, package_id, package_title, adults, kids, travel_date, full_name, country, whatsapp, email, message, status, email_sent, email_error, ip_address)
            VALUES
            (:ref, :pid, :ptitle, :adults, :kids, :tdate, :fname, :country, :wa, :email, :msg, :status, 0, NULL, :ip)';

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([
            ':ref'     => $ref,
            ':pid'     => $data['package_id'] ? (int)$data['package_id'] : null,
            ':ptitle'  => $data['package_title'],
            ':adults'  => (int)$data['adults'],
            ':kids'    => (int)$data['kids'],
            ':tdate'   => $data['travel_date'] ?: null,
            ':fname'   => $data['full_name'],
            ':country' => $data['country'],
            ':wa'      => $data['whatsapp'],
            ':email'   => $data['email'],
            ':msg'     => $data['message'],
            ':status'  => 'unread',
            ':ip'      => (string)($_SERVER['REMOTE_ADDR'] ?? ''),
        ]);

        $id = (int)Database::connection()->lastInsertId();
        return ['id' => $id, 'reference_code' => $ref];
    }

    public static function markEmailDispatch(int $id, bool $sent, ?string $error): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE inquiries SET email_sent = :sent, email_error = :err WHERE id = :id'
        );
        $stmt->execute([
            ':sent' => $sent ? 1 : 0,
            ':err'  => $error ? substr($error, 0, 250) : null,
            ':id'   => $id,
        ]);
    }

    /** @return array<int, array<string, mixed>> */
    public static function all(string $statusFilter = ''): array
    {
        $sql = 'SELECT * FROM inquiries';
        $params = [];
        if (in_array($statusFilter, ['unread', 'read'], true)) {
            $sql .= ' WHERE status = :st';
            $params[':st'] = $statusFilter;
        }
        $sql .= ' ORDER BY CASE WHEN status = "unread" THEN 0 ELSE 1 END, created_at DESC, id DESC';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** @return array{total:int, unread:int, read:int} */
    public static function counts(): array
    {
        $rows = Database::connection()->query('SELECT status, COUNT(*) AS cnt FROM inquiries GROUP BY status')->fetchAll();
        $res = ['total' => 0, 'unread' => 0, 'read' => 0];
        foreach ($rows as $r) {
            $c = (int)$r['cnt'];
            $res[$r['status']] = $c;
            $res['total'] += $c;
        }
        return $res;
    }

    public static function setStatus(int $id, string $status): bool
    {
        if (!in_array($status, ['unread', 'read'], true)) {
            return false;
        }
        $stmt = Database::connection()->prepare('UPDATE inquiries SET status = :st WHERE id = :id');
        return $stmt->execute([':st' => $status, ':id' => $id]);
    }
}

final class AdminRepo
{
    public static function findByUsernameOrEmail(string $login): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT * FROM admins WHERE username = :u OR email = :e LIMIT 1'
        );
        $stmt->execute([':u' => $login, ':e' => $login]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findById(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM admins WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function touchLogin(int $id): void
    {
        $stmt = Database::connection()->prepare('UPDATE admins SET last_login_at = NOW() WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }

    public static function updatePassword(int $id, string $newPlainPassword): bool
    {
        $hash = password_hash($newPlainPassword, PASSWORD_DEFAULT);
        $stmt = Database::connection()->prepare('UPDATE admins SET password_hash = :h WHERE id = :id');
        return $stmt->execute([':h' => $hash, ':id' => $id]);
    }
}
