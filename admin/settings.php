<?php
/**
 * Admin — Site Settings
 * Edit personal info, hero text, contact details, social links, and availability.
 */
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/layout.php';
require_login(); init_db();

// ── Handle POST save ────────────────────────────────────────────────
$msg = '';
$msg_type = 'success';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    save_settings($_POST);
    $msg = 'Settings saved successfully!';
}

// ── Handle migrate (insert missing rows for live server) ────────────
if (isset($_GET['action']) && $_GET['action'] === 'migrate_settings') {
    _seed_missing_settings(get_db());
    $msg = 'Missing settings have been inserted. Reload the page.';
}

/**
 * Insert any missing setting rows (for live servers that already have a partial settings table).
 */
function _seed_missing_settings(PDO $db): void {
    $existing = $db->query('SELECT `key` FROM site_settings')->fetchAll(PDO::FETCH_COLUMN);
    $defaults = [
        // General
        ['site_url',            'https://rabeetahmed.com',                                'Site URL (Live)',                      'general', 'url'],
        ['availability',        'Available for Freelance Projects',                       'Availability Label',                   'general', 'text'],
        ['availability_status', 'available',                                              'Status (available/busy/away/offline)', 'general', 'text'],
        ['response_time',       'Usually responds within 24 hours',                       'Response Time Text',                   'general', 'text'],
        ['verified_status',     '1',                                                      'Show Verified Badge',                  'general', 'toggle'],
        // Social
        ['social_twitter',      'https://twitter.com/rabeetahmed',                        'Twitter/X URL',                        'social',  'url'],
        ['social_dribbble',     'https://dribbble.com/rabeetahmed',                       'Dribbble URL',                         'social',  'url'],
        ['social_behance',      'https://behance.net/rabeetahmed',                        'Behance URL',                          'social',  'url'],
        // Hero section
        ['hero_greeting',       "Hi, I'm",                                                'Hero Greeting',                        'hero',    'text'],
        ['hero_name',           'Rabeet Ahmed',                                           'Your Name (Hero)',                     'hero',    'text'],
        ['hero_role1',          'Full Stack Developer',                                   'Role Line 1',                          'hero',    'text'],
        ['hero_role2',          'Head of Production',                                     'Role Line 2',                          'hero',    'text'],
        ['hero_bio',            'Building scalable digital products across web, design, and production for 4+ years.', 'Hero Bio / Profile Bio', 'hero', 'textarea'],
        // About section
        ['about_text',          "I am a Full Stack Developer and Head of Production based in Karachi, Pakistan with 4+ years of experience.", 'About Me Text', 'about', 'textarea'],
    ];
    $st = $db->prepare("INSERT IGNORE INTO site_settings (`key`,`value`,`label`,`group_name`,`type`) VALUES (?,?,?,?,?)");
    foreach ($defaults as $r) {
        if (!in_array($r[0], $existing)) $st->execute($r);
    }
}

$settings = get_all_settings();

$groups = [
    'general' => ['label' => 'General & Brand',   'icon' => 'fa-globe',    'desc' => 'Site name, tagline, URL, availability status'],
    'contact' => ['label' => 'Contact Details',    'icon' => 'fa-envelope', 'desc' => 'Email, phone number, location'],
    'social'  => ['label' => 'Social Media Links', 'icon' => 'fa-hashtag',  'desc' => 'LinkedIn, GitHub, Twitter, Dribbble, Behance'],
    'hero'    => ['label' => 'Hero Section',        'icon' => 'fa-user',     'desc' => 'Greeting, name, role lines, bio text'],
    'about'   => ['label' => 'About Section',       'icon' => 'fa-id-card',  'desc' => 'About me paragraph text'],
];

// Icons per key for nicer display
$key_icons = [
    'site_name'           => 'fa-signature',
    'site_tagline'        => 'fa-i-cursor',
    'site_description'    => 'fa-align-left',
    'site_url'            => 'fa-link',
    'availability'        => 'fa-circle-check',
    'availability_status' => 'fa-circle-half-stroke',
    'response_time'       => 'fa-clock',
    'verified_status'     => 'fa-certificate',
    'contact_email'       => 'fa-envelope',
    'contact_phone'       => 'fa-phone',
    'contact_location'    => 'fa-location-dot',
    'social_linkedin'     => 'fa-linkedin',
    'social_github'       => 'fa-github',
    'social_twitter'      => 'fa-x-twitter',
    'social_dribbble'     => 'fa-dribbble',
    'social_behance'      => 'fa-behance',
    'social_instagram'    => 'fa-instagram',
    'hero_greeting'       => 'fa-hand',
    'hero_name'           => 'fa-user',
    'hero_role1'          => 'fa-briefcase',
    'hero_role2'          => 'fa-briefcase',
    'hero_bio'            => 'fa-quote-left',
    'about_text'          => 'fa-file-lines',
];

admin_head('Site Settings');
?>
<body><div class="admin-layout">
<?php admin_sidebar('settings'); ?>
<div class="admin-main">
<?php admin_topbar('Site Settings', 'Edit personal details, hero text, contact & social info'); ?>
<div class="content">

<?php if ($msg): ?>
<div class="alert alert-<?= $msg_type === 'success' ? 'success' : 'danger' ?>">
  <i class="fas fa-<?= $msg_type === 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
  <?= e($msg) ?>
</div>
<?php endif; ?>

<!-- Migrate notice for live servers -->
<div class="notice-banner" id="migrateBanner" style="display:none">
  <i class="fas fa-triangle-exclamation"></i>
  <span>Some settings may be missing on this server. <a href="settings.php?action=migrate_settings" style="color:var(--accent);font-weight:600">Click here to migrate</a> missing settings.</span>
  <button onclick="document.getElementById('migrateBanner').remove()" style="background:none;border:none;color:var(--muted);cursor:pointer;margin-left:auto"><i class="fas fa-xmark"></i></button>
</div>

<form method="POST" action="settings.php">
<?php foreach ($groups as $gkey => $gmeta): ?>
  <?php $gSettings = $settings[$gkey] ?? []; ?>
  <div class="settings-section">
    <div class="settings-section-header">
      <div class="ss-icon"><i class="fas <?= $gmeta['icon'] ?>"></i></div>
      <div>
        <h3><?= $gmeta['label'] ?></h3>
        <p class="ss-desc"><?= $gmeta['desc'] ?></p>
      </div>
    </div>
    <div class="settings-grid">
    <?php if (empty($gSettings)): ?>
      <div class="settings-empty">No settings in this group yet. <a href="settings.php?action=migrate_settings">Run migration →</a></div>
    <?php else: ?>
      <?php foreach ($gSettings as $s): ?>
        <div class="setting-field <?= $s['type'] === 'textarea' ? 'setting-full' : '' ?>">
          <label for="sf_<?= e($s['key']) ?>">
            <?php if (isset($key_icons[$s['key']])): ?>
              <i class="fas <?= $key_icons[$s['key']] ?> si"></i>
            <?php endif; ?>
            <?= e($s['label']) ?>
          </label>
          <?php if ($s['type'] === 'textarea'): ?>
            <textarea id="sf_<?= e($s['key']) ?>" name="<?= e($s['key']) ?>" rows="4"><?= e($s['value']) ?></textarea>
          <?php elseif ($s['type'] === 'toggle'): ?>
            <label class="toggle-switch">
              <input type="hidden" name="<?= e($s['key']) ?>" value="0">
              <input type="checkbox" id="sf_<?= e($s['key']) ?>" name="<?= e($s['key']) ?>" value="1"
                <?= $s['value'] ? 'checked' : '' ?>>
              <span class="ts-track"><span class="ts-thumb"></span></span>
            </label>
          <?php else: ?>
            <div class="input-wrap">
              <?php if ($s['type'] === 'url'): ?>
                <span class="input-prefix"><i class="fas fa-link"></i></span>
              <?php elseif ($s['type'] === 'email'): ?>
                <span class="input-prefix"><i class="fas fa-at"></i></span>
              <?php elseif ($s['type'] === 'tel'): ?>
                <span class="input-prefix"><i class="fas fa-phone"></i></span>
              <?php endif; ?>
              <input type="<?= e($s['type']) ?>"
                     id="sf_<?= e($s['key']) ?>"
                     name="<?= e($s['key']) ?>"
                     value="<?= e($s['value']) ?>"
                     placeholder="<?= e($s['label']) ?>"
                     <?= in_array($s['type'], ['url','email','tel']) ? 'class="has-prefix"' : '' ?>>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
    </div>
  </div>
<?php endforeach; ?>

  <div class="form-actions sticky-actions">
    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save All Settings</button>
    <a href="index.php" class="btn btn-ghost">Cancel</a>
  </div>
</form>
</div></div></div>

<style>
.notice-banner{display:flex;align-items:center;gap:10px;background:rgba(245,158,11,.12);border:1px solid rgba(245,158,11,.3);border-radius:var(--r);padding:12px 16px;margin-bottom:20px;font-size:13px;color:var(--text)}
.notice-banner .fa-triangle-exclamation{color:var(--warn);flex-shrink:0}
.settings-section{background:var(--bg2);border:1px solid var(--border);border-radius:var(--r-lg);margin-bottom:24px;overflow:hidden}
.settings-section-header{display:flex;align-items:flex-start;gap:14px;padding:20px 22px;border-bottom:1px solid var(--border);background:var(--bg3)}
.ss-icon{width:40px;height:40px;border-radius:10px;background:var(--accent-dim);display:flex;align-items:center;justify-content:center;color:var(--accent);font-size:16px;flex-shrink:0}
.settings-section-header h3{font-size:15px;font-weight:700;color:var(--text);margin-bottom:3px}
.ss-desc{font-size:12px;color:var(--muted)}
.settings-grid{display:grid;grid-template-columns:1fr 1fr;gap:0;padding:0}
.setting-field{padding:18px 22px;border-bottom:1px solid var(--border);border-right:1px solid var(--border)}
.setting-field:nth-child(even){border-right:none}
.setting-field.setting-full{grid-column:span 2;border-right:none}
.settings-grid .setting-field:last-child,.settings-grid .setting-field:nth-last-child(2):not(.setting-full){border-bottom:none}
.setting-field label{display:block;font-size:11px;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px}
.setting-field label .si{width:14px;color:var(--accent);opacity:.7}
.setting-field input,.setting-field textarea,.setting-field select{width:100%;background:var(--bg);border:1px solid var(--border2);border-radius:var(--r-sm);padding:10px 12px;color:var(--text);transition:border-color .2s}
.setting-field input:focus,.setting-field textarea:focus{outline:none;border-color:var(--accent)}
.setting-field textarea{resize:vertical;min-height:90px}
.input-wrap{position:relative}
.input-prefix{position:absolute;left:11px;top:50%;transform:translateY(-50%);color:var(--muted);font-size:12px;pointer-events:none}
.input-wrap input.has-prefix{padding-left:32px}
.settings-empty{grid-column:span 2;padding:24px;color:var(--muted);font-size:13px;text-align:center}
.settings-empty a{color:var(--accent)}
/* Toggle switch */
.toggle-switch{display:flex;align-items:center;margin-top:4px}
.toggle-switch input[type=checkbox]{display:none}
.ts-track{width:44px;height:24px;background:var(--bg4);border:1px solid var(--border2);border-radius:12px;position:relative;cursor:pointer;transition:background .2s}
input[type=checkbox]:checked+.ts-track{background:var(--accent)}
.ts-thumb{width:18px;height:18px;background:#fff;border-radius:50%;position:absolute;top:2px;left:2px;transition:transform .2s}
input[type=checkbox]:checked+.ts-track .ts-thumb{transform:translateX(20px)}
/* Sticky actions */
.sticky-actions{position:sticky;bottom:0;background:var(--bg);border-top:1px solid var(--border);padding:16px 0;margin-top:8px;display:flex;gap:12px}
</style>

<script>
// Show migrate banner if any group is empty
<?php
$has_empty_group = false;
foreach ($groups as $gk => $gm) {
    if (empty($settings[$gk])) { $has_empty_group = true; break; }
}
?>
<?php if ($has_empty_group): ?>
document.getElementById('migrateBanner').style.display = 'flex';
<?php endif; ?>
</script>
</body></html>
