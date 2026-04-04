<?php
/**
 * Admin Helpers — full CRUD for projects, categories, site settings
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE)
    session_start();

// ─────────────────────────────────────────────────────────────────────
// Auth
// ─────────────────────────────────────────────────────────────────────
function is_admin_logged_in(): bool
{
    return !empty($_SESSION[ADMIN_SESSION_KEY]) && $_SESSION[ADMIN_SESSION_KEY] === true;
}
function require_login(): void
{
    if (!is_admin_logged_in()) {
        header('Location: index.php?action=login');
        exit;
    }
}
function admin_login(string $pw): bool
{
    if ($pw === ADMIN_PASSWORD) {
        $_SESSION[ADMIN_SESSION_KEY] = true;
        return true;
    }
    return false;
}
function admin_logout(): void
{
    $_SESSION[ADMIN_SESSION_KEY] = false;
    session_destroy();
}

// ─────────────────────────────────────────────────────────────────────
// Categories
// ─────────────────────────────────────────────────────────────────────
function get_all_categories(): array
{
    return get_db()->query('SELECT * FROM categories ORDER BY parent_id ASC, display_order ASC')->fetchAll();
}
/** Returns only top-level (parent) categories — excludes 'all' */
function get_parent_categories(): array
{
    return get_db()->query("SELECT * FROM categories WHERE parent_id IS NULL AND slug != 'all' ORDER BY display_order")->fetchAll();
}
/** Returns subcategories for a given parent ID */
function get_subcategories(int $parent_id): array
{
    $st = get_db()->prepare('SELECT * FROM categories WHERE parent_id = ? ORDER BY display_order');
    $st->execute([$parent_id]);
    return $st->fetchAll();
}
function get_category_by_id(int $id): ?array
{
    $st = get_db()->prepare('SELECT * FROM categories WHERE id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}
function save_category(array $data, ?int $id = null): void
{
    $db    = get_db();
    $name  = trim($data['name'] ?? '');
    $slug  = slugify($name);
    $order = (int)($data['display_order'] ?? 99);
    $pid   = !empty($data['parent_id']) ? (int)$data['parent_id'] : null;

    if ($id) {
        $db->prepare('UPDATE categories SET name=?, slug=?, display_order=?, parent_id=? WHERE id=?')
            ->execute([$name, $slug, $order, $pid, $id]);
    } else {
        // Ensure slug is unique
        $base = $slug;
        $i    = 1;
        while (true) {
            $st = $db->prepare('SELECT id FROM categories WHERE slug=?');
            $st->execute([$slug]);
            if (!$st->fetch()) break;
            $slug = $base . '-' . $i++;
        }
        $db->prepare('INSERT INTO categories (name, slug, display_order, parent_id) VALUES (?,?,?,?)')
            ->execute([$name, $slug, $order, $pid]);
    }
}
function delete_category(int $id): void
{
    $db = get_db();
    // Reassign children to null
    $db->prepare('UPDATE categories SET parent_id=NULL WHERE parent_id=?')->execute([$id]);
    $db->prepare('DELETE FROM categories WHERE id=?')->execute([$id]);
}

// ─────────────────────────────────────────────────────────────────────
// Site Settings
// ─────────────────────────────────────────────────────────────────────
function get_settings_by_group(string $group): array
{
    $st = get_db()->prepare('SELECT * FROM site_settings WHERE group_name=? ORDER BY id');
    $st->execute([$group]);
    return $st->fetchAll();
}
function get_all_settings(): array
{
    $rows = get_db()->query('SELECT * FROM site_settings ORDER BY group_name, id')->fetchAll();
    $grouped = [];
    foreach ($rows as $r)
        $grouped[$r['group_name']][] = $r;
    return $grouped;
}
if (!function_exists('get_setting')) {
    function get_setting(string $key, string $default = ''): string
    {
        $st = get_db()->prepare('SELECT value FROM site_settings WHERE `key`=?');
        $st->execute([$key]);
        $row = $st->fetch();
        return $row ? $row['value'] : $default;
    }
}
function save_settings(array $data): void
{
    $st = get_db()->prepare('UPDATE site_settings SET value=? WHERE `key`=?');
    foreach ($data as $key => $val) {
        $st->execute([trim($val), $key]);
    }
}

// ─────────────────────────────────────────────────────────────────────
// Projects
// ─────────────────────────────────────────────────────────────────────
function get_all_projects(): array
{
    $rows = get_db()->query('
        SELECT p.*, 
               c.name AS category_name, c.slug AS category_slug,
               s.name AS subcategory_name, s.slug AS subcategory_slug
        FROM projects p
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN categories s ON p.subcategory_id = s.id
        ORDER BY p.display_order ASC, p.id DESC
    ')->fetchAll();
    return array_map('decode_project_json', $rows);
}
function get_project_by_id(int $id): ?array
{
    $st = get_db()->prepare('
        SELECT p.*, 
               c.name AS category_name, c.slug AS category_slug,
               s.name AS subcategory_name, s.slug AS subcategory_slug
        FROM projects p
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN categories s ON p.subcategory_id = s.id
        WHERE p.id = ?
    ');
    $st->execute([$id]);
    $row = $st->fetch();
    return $row ? decode_project_json($row) : null;
}
function get_project_by_slug(string $slug): ?array
{
    $st = get_db()->prepare('
        SELECT p.*, 
               c.name AS category_name, c.slug AS category_slug,
               s.name AS subcategory_name, s.slug AS subcategory_slug
        FROM projects p
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN categories s ON p.subcategory_id = s.id
        WHERE p.slug = ?
    ');
    $st->execute([$slug]);
    $row = $st->fetch();
    return $row ? decode_project_json($row) : null;
}
function decode_project_json(array $row): array
{
    $row['tech_stack'] = json_decode($row['tech_stack'] ?? '[]', true) ?: [];
    $row['features'] = json_decode($row['features'] ?? '[]', true) ?: [];
    $row['gallery'] = json_decode($row['gallery'] ?? '[]', true) ?: [];
    return $row;
}
function save_project(array $data, ?int $id = null): int
{
    $db = get_db();

    // ── Slug ──────────────────────────────────────────────────────────────
    // Always derive slug from the current title so renames are reflected.
    // On edit: keep unique while excluding this project's own current slug.
    $new_slug_base = slugify($data['title']);
    if ($id) {
        // Existing project — make slug unique excluding itself
        $old_slug = get_project_by_id($id)['slug'] ?? $new_slug_base;
        if (slugify($data['title']) === slugify(get_project_by_id($id)['title'] ?? '')) {
            // Title unchanged — preserve existing slug (avoids unnecessary URL churn)
            $slug = $old_slug;
        } else {
            // Title changed — generate new unique slug
            $slug = $new_slug_base;
            $i = 1;
            while (true) {
                $st = $db->prepare('SELECT id FROM projects WHERE slug = ? AND id != ?');
                $st->execute([$slug, $id]);
                if (!$st->fetch()) break;
                $slug = $new_slug_base . '-' . $i++;
            }
        }
    } else {
        $slug = unique_slug_projects($new_slug_base);
    }

    // ── Fields ────────────────────────────────────────────────────────────
    $tech      = json_encode(array_values(array_filter(array_map('trim', explode(',', $data['tech_stack'] ?? '')))));
    $features  = json_encode(array_values(array_filter(array_map('trim', explode("\n", $data['features'] ?? '')))));
    $gallery   = json_encode($data['gallery'] ?? []);
    $thumb     = $data['thumbnail'] ?? '';
    $live_url  = trim($data['live_url'] ?? '');
    $order     = (int)($data['display_order'] ?? 99);
    $featured  = !empty($data['featured']) ? 1 : 0;
    // Treat empty string from form as NULL so JOIN queries work correctly
    $cat_id    = ($data['category_id'] ?? '') !== '' ? (int)$data['category_id'] : null;
    $subcat_id = ($data['subcategory_id'] ?? '') !== '' ? (int)$data['subcategory_id'] : null;

    if ($id) {
        $db->prepare('UPDATE projects SET slug=?,title=?,description=?,overview=?,thumbnail=?,gallery=?,
            category_id=?,subcategory_id=?,tech_stack=?,features=?,live_url=?,display_order=?,featured=? WHERE id=?')
            ->execute([$slug, $data['title'], $data['description'] ?? '', $data['overview'] ?? '',
            $thumb, $gallery, $cat_id, $subcat_id, $tech, $features, $live_url, $order, $featured, $id]);
        return $id;
    } else {
        $db->prepare('INSERT INTO projects (slug,title,description,overview,thumbnail,gallery,category_id,
            subcategory_id,tech_stack,features,live_url,display_order,featured,created_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)')
            ->execute([$slug, $data['title'], $data['description'] ?? '', $data['overview'] ?? '',
            $thumb, $gallery, $cat_id, $subcat_id, $tech, $features, $live_url, $order, $featured, date('Y-m-d')]);
        return (int)$db->lastInsertId();
    }
}
function delete_project(int $id): void
{
    $p = get_project_by_id($id);
    if (!$p)
        return;
    foreach ($p['gallery'] as $img)
        delete_image_file($img);
    if ($p['thumbnail'])
        delete_image_file($p['thumbnail']);
    get_db()->prepare('DELETE FROM projects WHERE id=?')->execute([$id]);
}
function toggle_featured(int $id): void
{
    get_db()->prepare('UPDATE projects SET featured = NOT featured WHERE id=?')->execute([$id]);
}
function get_project_stats(): array
{
    $db = get_db();
    return [
        'total' => (int)$db->query('SELECT COUNT(*) FROM projects')->fetchColumn(),
        'featured' => (int)$db->query('SELECT COUNT(*) FROM projects WHERE featured=1')->fetchColumn(),
        'web' => (int)$db->query("SELECT COUNT(*) FROM projects p JOIN categories c ON p.category_id=c.id WHERE c.slug='web'")->fetchColumn(),
        'design' => (int)$db->query("SELECT COUNT(*) FROM projects p JOIN categories c ON p.category_id=c.id WHERE c.slug='design'")->fetchColumn(),
    ];
}

// ─────────────────────────────────────────────────────────────────────
// File Upload
// ─────────────────────────────────────────────────────────────────────
function handle_upload(array $file, string $dest_dir, string $web_subdir): string|false
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE)
        return false;
    if ($file['error'] !== UPLOAD_ERR_OK)
        return false;
    if ($file['size'] > MAX_FILE_SIZE)
        return false;
    $mime = mime_content_type($file['tmp_name']);
    if (!in_array($mime, ALLOWED_TYPES, true))
        return false;
        
    @mkdir($dest_dir, 0755, true);
    
    $converted = false;
    $filename = uniqid('img_', true) . '.webp';
    $dest = rtrim($dest_dir, '/') . '/' . $filename;
    
    if (function_exists('imagewebp')) {
        $image = null;
        switch ($mime) {
            case 'image/jpeg':
                if (function_exists('imagecreatefromjpeg')) $image = @imagecreatefromjpeg($file['tmp_name']);
                break;
            case 'image/png':
                if (function_exists('imagecreatefrompng')) {
                    $image = @imagecreatefrompng($file['tmp_name']);
                    if ($image) {
                        imagepalettetotruecolor($image);
                        imagealphablending($image, true);
                        imagesavealpha($image, true);
                    }
                }
                break;
            case 'image/gif':
                if (function_exists('imagecreatefromgif')) $image = @imagecreatefromgif($file['tmp_name']);
                break;
            case 'image/webp':
                if (function_exists('imagecreatefromwebp')) $image = @imagecreatefromwebp($file['tmp_name']);
                break;
        }
        
        if ($image !== false && $image !== null) {
            // Save as WebP with 80% quality (high compression, great quality)
            if (@imagewebp($image, $dest, 80)) {
                $converted = true;
            }
            imagedestroy($image);
        }
    }
    
    // Fallback if conversion fails (e.g., extremely large image hitting memory limit or GD missing)
    if (!$converted) {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION) ?: 'jpg');
        $filename = uniqid('img_', true) . '.' . $ext;
        $dest = rtrim($dest_dir, '/') . '/' . $filename;
        if (!move_uploaded_file($file['tmp_name'], $dest))
            return false;
    }
    
    return UPLOAD_WEB_BASE . trim($web_subdir, '/') . '/' . $filename;
}
function handle_gallery_uploads(array $files, array $existing = []): array
{
    $gallery = $existing;
    if (empty($files['name'][0]))
        return $gallery;

    define('MAX_GALLERY_IMAGES', 50);
    $slots = MAX_GALLERY_IMAGES - count($gallery);
    if ($slots <= 0)
        return $gallery;

    for ($i = 0; $i < min(count($files['name']), $slots); $i++) {
        $f = ['name' => $files['name'][$i], 'tmp_name' => $files['tmp_name'][$i],
            'size' => $files['size'][$i], 'error' => $files['error'][$i], 'type' => $files['type'][$i]];
        $url = handle_upload($f, UPLOAD_GALLERY, 'full-website');
        if ($url)
            $gallery[] = $url;
    }
    return $gallery;
}
function delete_image_file(string $url): void
{
    if (!$url)
        return;
    $rel = parse_url($url, PHP_URL_PATH);
    $path = $_SERVER['DOCUMENT_ROOT'] . $rel;
    if (file_exists($path))
        @unlink($path);
}

// ─────────────────────────────────────────────────────────────────────
// Utilities
// ─────────────────────────────────────────────────────────────────────
function slugify(string $text): string
{
    return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(trim($text))), '-');
}
function unique_slug_projects(string $base, int $exclude = 0): string
{
    $db = get_db();
    $slug = $base;
    $i = 1;
    while (true) {
        $st = $db->prepare('SELECT id FROM projects WHERE slug=? AND id!=?');
        $st->execute([$slug, $exclude]);
        if (!$st->fetch())
            break;
        $slug = $base . '-' . $i++;
    }
    return $slug;
}
if (!function_exists('e')) {
    function e(string $s): string
    {
        return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }
}
function flash(string $key, string $msg = ''): string
{
    if ($msg) {
        $_SESSION['flash'][$key] = $msg;
        return '';
    }
    $val = $_SESSION['flash'][$key] ?? '';
    unset($_SESSION['flash'][$key]);
    return $val;
}

/**
 * Normalise any stored image path into a browser-ready URL.
 *
 * Handles three cases:
 *  1. Already an absolute path: /rabeet/assets/... → returned as-is
 *  2. Full http URL: https://... → returned as-is
 *  3. Relative path: assets/images/... → prepended with /rabeet/
 */
function img_url(string $path): string
{
    if (!$path) return '';
    // Already an absolute URL (http/https) — return as-is
    if (str_starts_with($path, 'http')) return $path;
    // Strip any stale /rabeet/ prefix from stored paths
    $path = preg_replace('#^/rabeet/#i', '', $path);
    $path = ltrim($path, '/');
    // Prepend SITE_BASE (empty on live, '/rabeet' on localhost)
    return SITE_BASE . '/' . $path;
}

// ─────────────────────────────────────────────────────────────────────
// Blog Posts
// ─────────────────────────────────────────────────────────────────────
function get_all_posts(): array
{
    $rows = get_db()->query('SELECT * FROM blog_posts ORDER BY created_at DESC, id DESC')->fetchAll();
    return array_map('decode_post_json', $rows);
}

function get_post_by_id(int $id): ?array
{
    $st = get_db()->prepare('SELECT * FROM blog_posts WHERE id = ?');
    $st->execute([$id]);
    $row = $st->fetch();
    return $row ? decode_post_json($row) : null;
}

function get_post_by_slug(string $slug): ?array
{
    $st = get_db()->prepare('SELECT * FROM blog_posts WHERE slug = ?');
    $st->execute([$slug]);
    $row = $st->fetch();
    return $row ? decode_post_json($row) : null;
}

function get_latest_posts(int $limit = 3): array
{
    $st = get_db()->prepare('SELECT * FROM blog_posts WHERE published = 1 ORDER BY created_at DESC LIMIT ?');
    $st->execute([$limit]);
    return array_map('decode_post_json', $st->fetchAll());
}

function get_post_categories(): array
{
    $rows = get_db()->query("SELECT DISTINCT category FROM blog_posts WHERE published = 1 ORDER BY category")->fetchAll();
    return array_column($rows, 'category');
}

function decode_post_json(array $row): array
{
    $row['tags'] = json_decode($row['tags'] ?? '[]', true) ?: [];
    return $row;
}

function save_post(array $data, ?int $id = null): int
{
    $db = get_db();
    $slug = $id ? (get_post_by_id($id)['slug'] ?? unique_slug_posts(slugify($data['title']))) : unique_slug_posts(slugify($data['title']));
    $tags = json_encode(array_values(array_filter(array_map('trim', explode(',', $data['tags'] ?? '')))));
    $pub = !empty($data['published']) ? 1 : 0;
    $rt = max(1, (int)($data['read_time'] ?? 5));
    $cat = trim($data['category'] ?? 'General') ?: 'General';

    if ($id) {
        $db->prepare('UPDATE blog_posts SET slug=?,title=?,excerpt=?,content=?,cover_image=?,category=?,tags=?,
                      read_time=?,meta_title=?,meta_description=?,published=? WHERE id=?')
            ->execute([$slug, $data['title'], $data['excerpt'] ?? '', $data['content'] ?? '',
            $data['cover_image'] ?? '', $cat, $tags, $rt,
            $data['meta_title'] ?? '', $data['meta_description'] ?? '', $pub, $id]);
        return $id;
    }
    else {
        $db->prepare('INSERT INTO blog_posts (slug,title,excerpt,content,cover_image,category,tags,
                      read_time,meta_title,meta_description,published,created_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)')
            ->execute([$slug, $data['title'], $data['excerpt'] ?? '', $data['content'] ?? '',
            $data['cover_image'] ?? '', $cat, $tags, $rt,
            $data['meta_title'] ?? '', $data['meta_description'] ?? '', $pub, date('Y-m-d')]);
        return (int)$db->lastInsertId();
    }
}

function delete_post(int $id): void
{
    $p = get_post_by_id($id);
    if (!$p)
        return;
    if ($p['cover_image'])
        delete_image_file($p['cover_image']);
    get_db()->prepare('DELETE FROM blog_posts WHERE id=?')->execute([$id]);
}

function toggle_publish(int $id): void
{
    get_db()->prepare('UPDATE blog_posts SET published = NOT published WHERE id=?')->execute([$id]);
}

function get_post_stats(): array
{
    $db = get_db();
    return [
        'total' => (int)$db->query('SELECT COUNT(*) FROM blog_posts')->fetchColumn(),
        'published' => (int)$db->query('SELECT COUNT(*) FROM blog_posts WHERE published=1')->fetchColumn(),
        'draft' => (int)$db->query('SELECT COUNT(*) FROM blog_posts WHERE published=0')->fetchColumn(),
    ];
}

function unique_slug_posts(string $base): string
{
    $db = get_db();
    $slug = $base;
    $i = 1;
    while (true) {
        $st = $db->prepare('SELECT id FROM blog_posts WHERE slug=?');
        $st->execute([$slug]);
        if (!$st->fetch())
            break;
        $slug = $base . '-' . $i++;
    }
    return $slug;
}

// ─────────────────────────────────────────────────────────────────────
// Reviews / Testimonials
// ─────────────────────────────────────────────────────────────────────
function get_all_reviews(): array
{
    return get_db()->query('SELECT * FROM reviews ORDER BY display_order ASC, id ASC')->fetchAll();
}

function get_published_reviews(): array
{
    return get_db()->query('SELECT * FROM reviews WHERE published=1 ORDER BY display_order ASC, id ASC')->fetchAll();
}

function get_review_by_id(int $id): ?array
{
    $st = get_db()->prepare('SELECT * FROM reviews WHERE id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

function save_review(array $data, ?int $id = null): int
{
    $db = get_db();
    $quote   = trim($data['quote'] ?? '');
    $name    = trim($data['name'] ?? '');
    $role    = trim($data['role'] ?? '');
    $company = trim($data['company'] ?? '');
    $avatar  = trim($data['avatar'] ?? '');
    $rating  = max(1, min(5, (int)($data['rating'] ?? 5)));
    $pub     = !empty($data['published']) ? 1 : 0;
    $order   = (int)($data['display_order'] ?? 99);

    if ($id) {
        $db->prepare('UPDATE reviews SET quote=?,name=?,role=?,company=?,avatar=?,rating=?,published=?,display_order=? WHERE id=?')
           ->execute([$quote, $name, $role, $company, $avatar, $rating, $pub, $order, $id]);
        return $id;
    } else {
        $db->prepare('INSERT INTO reviews (quote,name,role,company,avatar,rating,published,display_order) VALUES (?,?,?,?,?,?,?,?)')
           ->execute([$quote, $name, $role, $company, $avatar, $rating, $pub, $order]);
        return (int)$db->lastInsertId();
    }
}

function delete_review(int $id): void
{
    get_db()->prepare('DELETE FROM reviews WHERE id=?')->execute([$id]);
}
