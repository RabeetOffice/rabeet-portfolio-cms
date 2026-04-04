<?php
/**
 * Shared Database Connection — Frontend
 * Provides a singleton PDO connection for the frontend (portfolio site).
 * Also exposes get_db() and get_setting() so _cfg() in config.php resolves
 * DB values instead of always falling back to hardcoded defaults.
 */

if (!function_exists('get_frontend_db')) {

    function get_frontend_db(): ?PDO
    {
        static $pdo = false; // false = uninitialised, null = failed
        if ($pdo !== false) return $pdo;

        // DB credentials — auto-detect environment
        $is_local = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'])
            || stripos($_SERVER['HTTP_HOST'] ?? '', 'localhost') !== false;

        if ($is_local) {
            $host = 'localhost';
            $name = 'rabeet_portfolio';
            $user = 'root';
            $pass = '';
        } else {
            $host = 'localhost';
            $name = 'u574013069_rabeetpotflio';
            $user = 'u574013069_rabeetpotfliou';
            $pass = 'Yg;ztbn1';
        }

        try {
            $pdo = new PDO(
                "mysql:host={$host};dbname={$name};charset=utf8mb4",
                $user,
                $pass,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            // DB unavailable — callers fall back to static data
            $pdo = null;
        }

        return $pdo;
    }

}

// ── Aliases so _cfg() in includes/config.php works on the frontend ────────────

if (!function_exists('get_db')) {
    /**
     * Alias: returns the frontend PDO (same singleton as get_frontend_db).
     * This is what _cfg() looks for — without it every setting fell through
     * to hardcoded defaults.
     */
    function get_db(): ?PDO {
        return get_frontend_db();
    }
}

if (!function_exists('get_setting')) {
    /**
     * Fetch a single site_settings value with an in-memory static cache so
     * the table is only queried once per page load regardless of how many
     * _cfg() calls are made.
     */
    function get_setting(string $key, string $default = ''): string {
        static $cache = null;

        if ($cache === null) {
            $cache = [];
            $db = get_frontend_db();
            if ($db) {
                try {
                    $rows = $db->query('SELECT `key`, `value` FROM site_settings')->fetchAll();
                    foreach ($rows as $r) {
                        $cache[$r['key']] = $r['value'];
                    }
                } catch (\Throwable $e) {
                    // DB not ready — cache stays empty, fallbacks will be used
                }
            }
        }

        $val = $cache[$key] ?? '';
        return $val !== '' ? $val : $default;
    }
}

