<?php
/**
 * One-time migration: insert missing site_settings rows for live servers.
 * Run once at: https://yoursite.com/admin/migrate_settings.php?key=rabeet2024
 * DELETE this file after running!
 */
if (($_GET['key'] ?? '') !== 'rabeet2024') {
    http_response_code(403);
    die('<h2 style="font-family:sans-serif;color:#ef4444;padding:40px">403 — Invalid key. Add ?key=rabeet2024 to the URL.</h2>');
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

init_db();
$db = get_db();

$defaults = [
    ['site_name',           'Rabeet Ahmed',                              'Site Name',                            'general', 'text'],
    ['site_tagline',        'Full Stack Developer & Head of Production', 'Tagline / Sub-title',                  'general', 'text'],
    ['site_description',    'Building responsive, high-converting digital experiences — from custom PHP & CMS platforms to pixel-perfect UI/UX design.', 'Meta Description', 'general', 'textarea'],
    ['site_url',            'https://rabeetahmed.com',                   'Site URL (Live)',                      'general', 'url'],
    ['availability',        'Available for Freelance Projects',          'Availability Label',                   'general', 'text'],
    ['availability_status', 'available',                                 'Status (available/busy/away/offline)', 'general', 'text'],
    ['response_time',       'Usually responds within 24 hours',         'Response Time Text',                   'general', 'text'],
    ['contact_email',       'rabeetahmed0312@gmail.com',                 'Email Address',                        'contact', 'email'],
    ['contact_phone',       '+92 312 0000000',                           'Phone Number',                         'contact', 'tel'],
    ['contact_location',    'Karachi, Pakistan',                         'Location',                             'contact', 'text'],
    ['social_linkedin',     'https://linkedin.com/in/rabeetahmed',       'LinkedIn URL',                         'social',  'url'],
    ['social_github',       'https://github.com/RabeetOffice',           'GitHub URL',                           'social',  'url'],
    ['social_twitter',      'https://twitter.com/rabeetahmed',           'Twitter/X URL',                        'social',  'url'],
    ['social_dribbble',     'https://dribbble.com/rabeetahmed',          'Dribbble URL',                         'social',  'url'],
    ['social_behance',      'https://behance.net/rabeetahmed',           'Behance URL',                          'social',  'url'],
    ['social_instagram',    '',                                           'Instagram URL',                        'social',  'url'],
    ['hero_greeting',       "Hi, I'm",                                   'Hero Greeting',                        'hero',    'text'],
    ['hero_name',           'Rabeet Ahmed',                              'Hero Name',                            'hero',    'text'],
    ['hero_role1',          'Full Stack Developer',                      'Role Line 1',                          'hero',    'text'],
    ['hero_role2',          'Head of Production',                        'Role Line 2',                          'hero',    'text'],
    ['hero_bio',            'Building scalable digital products across web, design, and production for 4+ years.', 'Hero Bio', 'hero', 'textarea'],
    ['about_text',          'I am a Full Stack Developer and Head of Production based in Karachi, Pakistan with 4+ years of experience.', 'About Text', 'about', 'textarea'],
];

$existing = $db->query('SELECT `key` FROM site_settings')->fetchAll(PDO::FETCH_COLUMN);
$st = $db->prepare("INSERT IGNORE INTO site_settings (`key`,`value`,`label`,`group_name`,`type`) VALUES (?,?,?,?,?)");

$inserted = 0;
$skipped  = 0;
foreach ($defaults as $r) {
    if (in_array($r[0], $existing)) {
        $skipped++;
    } else {
        $st->execute($r);
        $inserted++;
    }
}

echo '<!DOCTYPE html><html><head><meta charset="UTF-8">
<style>body{font-family:sans-serif;background:#0c0c0e;color:#e8e8f0;padding:40px;max-width:600px}
h2{color:#ffb703}table{width:100%;border-collapse:collapse;margin:20px 0}
td,th{padding:8px 12px;border:1px solid #252535;font-size:13px}th{background:#14141a;color:#7070a0}
.ok{color:#22c55e}.skip{color:#7070a0}.warn{color:#ef4444;font-weight:bold}
</style></head><body>';

echo "<h2>✅ Settings Migration Complete</h2>";
echo "<table><tr><th>Metric</th><th>Count</th></tr>";
echo "<tr><td>Rows inserted</td><td class='ok'>$inserted</td></tr>";
echo "<tr><td>Already existed (skipped)</td><td class='skip'>$skipped</td></tr>";
echo "</table>";
echo "<p class='warn'>⚠️ DELETE this file now: <code>admin/migrate_settings.php</code></p>";
echo "<p><a href='settings.php' style='color:#ffb703'>→ Go to Site Settings</a></p>";
echo "</body></html>";
