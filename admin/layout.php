<?php
/**
 * Shared Admin Layout (included by all admin pages)
 * Usage: $page_title, $active_nav must be set before including
 */
function admin_head(string $title): void { ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= htmlspecialchars($title) ?> — Admin Panel</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:#0c0c0e;--bg2:#14141a;--bg3:#1c1c26;--bg4:#22222e;
  --border:#252535;--border2:#303042;
  --text:#e8e8f0;--muted:#7070a0;--muted2:#5a5a80;
  --accent:#ffb703;--accent2:#f59e0b;--accent-dim:rgba(255,183,3,.12);
  --danger:#ef4444;--success:#22c55e;--info:#6366f1;--warn:#f59e0b;
  --r:10px;--r-sm:7px;--r-lg:16px;
  --shadow:0 4px 24px rgba(0,0,0,.45);
  --sidebar-w:240px;
}
body{background:var(--bg);color:var(--text);font-family:'Inter',sans-serif;font-size:14px;line-height:1.5;min-height:100vh}
a{color:inherit;text-decoration:none}button{cursor:pointer;font-family:inherit}
input,textarea,select{font-family:inherit;font-size:14px}img{max-width:100%}
/* ── Layout ── */
.admin-layout{display:flex;min-height:100vh}
.sidebar{width:var(--sidebar-w);flex-shrink:0;background:var(--bg2);border-right:1px solid var(--border);display:flex;flex-direction:column;position:sticky;top:0;height:100vh;overflow-y:auto}
.sb-brand{padding:22px 20px 18px;border-bottom:1px solid var(--border)}
.sb-brand-logo{display:flex;align-items:center;gap:10px;margin-bottom:2px}
.sb-brand-logo span{width:32px;height:32px;background:var(--accent);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px;color:#000;font-weight:800}
.sb-brand h1{font-size:15px;font-weight:800;color:var(--text)}
.sb-brand p{font-size:11px;color:var(--muted);margin-top:2px}
.sb-nav{flex:1;padding:14px 12px}
.sb-section{font-size:10px;font-weight:700;color:var(--muted2);text-transform:uppercase;letter-spacing:.08em;padding:10px 8px 6px;margin-top:8px}
.sb-section:first-child{margin-top:0}
.nav-link{display:flex;align-items:center;gap:10px;padding:9px 10px;border-radius:var(--r-sm);color:var(--muted);font-size:13px;font-weight:500;transition:all .15s;margin-bottom:2px}
.nav-link:hover{background:var(--bg3);color:var(--text)}
.nav-link.active{background:var(--accent-dim);color:var(--accent);font-weight:600}
.nav-link i{width:16px;text-align:center;font-size:13px;flex-shrink:0}
.nav-link .badge-count{margin-left:auto;background:var(--bg4);color:var(--muted);font-size:10px;padding:1px 7px;border-radius:20px}
.nav-link.active .badge-count{background:rgba(255,183,3,.15);color:var(--accent)}
.sb-footer{padding:14px 20px;border-top:1px solid var(--border);font-size:12px;color:var(--muted)}
.sb-footer a{color:var(--danger);font-weight:600}
/* ── Main ── */
.admin-main{flex:1;display:flex;flex-direction:column;min-width:0}
.topbar{background:var(--bg2);border-bottom:1px solid var(--border);padding:14px 28px;display:flex;align-items:center;justify-content:space-between;gap:16px;position:sticky;top:0;z-index:10}
.topbar-left h2{font-size:17px;font-weight:700}
.topbar-left p{font-size:12px;color:var(--muted);margin-top:2px}
.topbar-right{display:flex;align-items:center;gap:10px}
.content{padding:28px;flex:1}
/* ── Stat Cards ── */
.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:14px;margin-bottom:24px}
.stat-card{background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);padding:18px;position:relative;overflow:hidden;transition:border-color .2s}
.stat-card:hover{border-color:var(--border2)}
.stat-card-icon{position:absolute;right:18px;top:50%;transform:translateY(-50%);font-size:32px;opacity:.07}
.stat-card .num{font-size:28px;font-weight:800;line-height:1;margin-bottom:4px}
.stat-card .lbl{font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:.06em}
.stat-card.accent .num{color:var(--accent)}
.stat-card.info   .num{color:#818cf8}
.stat-card.success.num{color:#4ade80}
/* ── Buttons ── */
.btn{display:inline-flex;align-items:center;gap:8px;padding:8px 16px;border-radius:var(--r-sm);font-size:13px;font-weight:600;border:none;transition:all .15s;white-space:nowrap;cursor:pointer}
.btn-primary{background:var(--accent);color:#000}.btn-primary:hover{background:var(--accent2)}
.btn-danger{background:rgba(239,68,68,.15);color:#f87171;border:1px solid rgba(239,68,68,.25)}.btn-danger:hover{background:var(--danger);color:#fff;border-color:var(--danger)}
.btn-ghost{background:transparent;color:var(--muted);border:1px solid var(--border)}.btn-ghost:hover{border-color:var(--border2);color:var(--text)}
.btn-info{background:rgba(99,102,241,.15);color:#818cf8;border:1px solid rgba(99,102,241,.25)}.btn-info:hover{background:var(--info);color:#fff}
.btn-sm{padding:6px 12px;font-size:12px}
/* ── Alerts ── */
.alert{padding:11px 14px;border-radius:var(--r-sm);margin-bottom:18px;font-size:13px;font-weight:500;display:flex;align-items:center;gap:10px}
.alert-success{background:rgba(34,197,94,.08);border:1px solid rgba(34,197,94,.2);color:#4ade80}
.alert-danger{background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.2);color:#f87171}
.alert-info{background:rgba(99,102,241,.08);border:1px solid rgba(99,102,241,.2);color:#818cf8}
/* ── Table ── */
.table-card{background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);overflow:hidden}
table{width:100%;border-collapse:collapse}
thead th{background:var(--bg3);padding:11px 14px;text-align:left;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--muted);border-bottom:1px solid var(--border)}
tbody tr{border-bottom:1px solid var(--border);transition:background .1s}
tbody tr:last-child{border-bottom:none}
tbody tr:hover{background:var(--bg3)}
td{padding:12px 14px;vertical-align:middle}
.thumb-sm{width:56px;height:38px;object-fit:cover;border-radius:6px;border:1px solid var(--border)}
.thumb-placeholder{width:56px;height:38px;background:var(--bg3);border-radius:6px;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;color:var(--muted2)}
.cat-badge{display:inline-flex;align-items:center;gap:4px;padding:3px 9px;border-radius:20px;font-size:11px;font-weight:600}
.cat-web{background:rgba(99,102,241,.12);color:#818cf8}
.cat-design{background:rgba(168,85,247,.12);color:#c084fc}
.cat-other{background:rgba(107,114,128,.12);color:#9ca3af}
.tags{display:flex;flex-wrap:wrap;gap:3px}
.tag{background:var(--accent-dim);color:var(--accent);padding:2px 7px;border-radius:4px;font-size:11px;font-weight:500}
.row-actions{display:flex;gap:6px;align-items:center}
.action-btn{width:30px;height:30px;display:flex;align-items:center;justify-content:center;border-radius:var(--r-sm);border:1px solid var(--border);background:var(--bg3);color:var(--muted);font-size:12px;transition:all .15s;cursor:pointer}
.action-btn:hover{border-color:var(--border2);color:var(--text)}
.action-btn.edit:hover{border-color:rgba(99,102,241,.4);background:rgba(99,102,241,.1);color:#818cf8}
.action-btn.del:hover{border-color:rgba(239,68,68,.4);background:rgba(239,68,68,.1);color:#f87171}
.action-btn.star.on{color:var(--accent);border-color:rgba(255,183,3,.3);background:var(--accent-dim)}
.action-btn.star:hover{color:var(--accent)}
/* ── Form ── */
.form-card{background:var(--bg2);border:1px solid var(--border);border-radius:var(--r);padding:24px;margin-bottom:16px}
.form-card h3{font-size:13px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;margin-bottom:18px;padding-bottom:12px;border-bottom:1px solid var(--border)}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.form-full{grid-column:1/-1}
.fg{display:flex;flex-direction:column;gap:5px}
.fg label{font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.05em}
.fg input,.fg textarea,.fg select{background:var(--bg3);border:1px solid var(--border);border-radius:var(--r-sm);padding:9px 12px;color:var(--text);width:100%;transition:border-color .15s;outline:none}
.fg input:focus,.fg textarea:focus,.fg select:focus{border-color:var(--accent)}
.fg textarea{resize:vertical;min-height:90px}
.fg select option{background:var(--bg3)}
.fg .hint{font-size:11px;color:var(--muted);margin-top:3px}
.upload-zone{border:2px dashed var(--border2);border-radius:var(--r-sm);padding:20px;text-align:center;cursor:pointer;transition:all .2s;position:relative;background:var(--bg3)}
.upload-zone:hover{border-color:var(--accent);background:var(--accent-dim)}
.upload-zone input[type=file]{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%}
.upload-zone i{font-size:24px;color:var(--muted);margin-bottom:6px;display:block}
.upload-zone p{font-size:12px;color:var(--muted)}
.current-img{margin-top:8px;border-radius:var(--r-sm);overflow:hidden;border:1px solid var(--border);max-height:160px}
.current-img img{width:100%;max-height:160px;object-fit:cover;display:block}
.gallery-row{display:flex;flex-wrap:wrap;gap:8px;margin-top:8px}
.gal-item{position:relative;width:88px;height:64px;border-radius:7px;overflow:hidden;border:1px solid var(--border)}
.gal-item img{width:100%;height:100%;object-fit:cover}
.gal-item .gal-del{position:absolute;top:3px;right:3px;background:rgba(0,0,0,.7);color:#fff;border:none;border-radius:4px;width:18px;height:18px;font-size:10px;cursor:pointer;display:flex;align-items:center;justify-content:center}
.form-actions{display:flex;gap:10px;margin-top:18px}
/* ── Page hero ── */
.page-empty{text-align:center;padding:60px 20px}
.page-empty i{font-size:40px;color:var(--muted2);margin-bottom:12px;display:block}
.page-empty p{color:var(--muted);margin-bottom:16px}
/* ── Toggle switch ── */
.toggle-wrap{display:flex;align-items:center;gap:10px}
input[type=checkbox].toggle{width:36px;height:20px;appearance:none;background:var(--border2);border-radius:20px;position:relative;cursor:pointer;transition:background .2s}
input[type=checkbox].toggle:checked{background:var(--accent)}
input[type=checkbox].toggle::after{content:'';position:absolute;width:14px;height:14px;background:#fff;border-radius:50%;top:3px;left:3px;transition:left .2s}
input[type=checkbox].toggle:checked::after{left:19px}
@media(max-width:900px){.sidebar{display:none}.form-grid{grid-template-columns:1fr}.content{padding:16px}}
</style>
<script>
document.addEventListener('DOMContentLoaded', () => {
    // 1. Real-time Image Previews
    document.querySelectorAll('.upload-zone input[type="file"]').forEach(input => {
        input.addEventListener('change', function() {
            const zone = this.closest('.upload-zone');
            
            // Remove previous previews if not multiple
            if (!this.multiple) {
                const existing = zone.querySelectorAll('.preview-container');
                existing.forEach(el => el.remove());
            }

            if (!this.files || !this.files.length) return;

            Array.from(this.files).forEach(file => {
                if (!file.type.startsWith('image/')) return;

                const wrapper = document.createElement('div');
                wrapper.className = 'preview-container';
                wrapper.style.cssText = 'position: relative; margin-top: 12px; border-radius: 8px; overflow: hidden; border: 1px solid var(--border); background: var(--bg2);';
                
                const loader = document.createElement('div');
                loader.className = 'preview-loader';
                loader.innerHTML = '<i class="fas fa-spinner fa-spin" style="font-size: 24px; color: var(--accent);"></i>';
                loader.style.cssText = 'position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; background: rgba(0,0,0,0.5); z-index: 10;';
                wrapper.appendChild(loader);

                const img = document.createElement('img');
                img.style.cssText = 'width: 100%; max-height: 200px; object-fit: contain; display: block; border-radius: 8px;';
                wrapper.appendChild(img);
                
                zone.appendChild(wrapper);

                const reader = new FileReader();
                reader.onload = e => {
                    img.src = e.target.result;
                    loader.remove();
                };
                reader.readAsDataURL(file);
            });
        });
    });

    // 2. Global Form Submit Loader (for uploads taking time)
    document.addEventListener('submit', (e) => {
        // Prevent adding multiple loaders
        if (document.getElementById('global-loader')) return;
        
        // Show loader for POST requests
        if (e.target.method && e.target.method.toLowerCase() === 'post') {
            const loader = document.createElement('div');
            loader.id = 'global-loader';
            loader.innerHTML = `
                <div style="position: fixed; inset: 0; background: rgba(12, 12, 14, 0.85); z-index: 99999; display: flex; flex-direction: column; align-items: center; justify-content: center; backdrop-filter: blur(5px);">
                    <i class="fas fa-circle-notch fa-spin" style="font-size: 50px; color: var(--accent); margin-bottom: 20px;"></i>
                    <h2 style="color: #fff; font-size: 20px; font-weight: 700;">Processing...</h2>
                    <p style="color: var(--muted); font-size: 14px; margin-top: 8px;">Please wait while your request is being processed.</p>
                </div>
            `;
            document.body.appendChild(loader);
        }
    });
});
</script>
</head>
<?php }

function admin_sidebar(string $active, array $counts = []): void { ?>
<div class="sidebar">
  <div class="sb-brand">
    <div class="sb-brand-logo"><span>⚡</span><h1>Rabeet Admin</h1></div>
    <p>Portfolio CMS</p>
  </div>
  <nav class="sb-nav">
    <div class="sb-section">Overview</div>
    <a href="index.php" class="nav-link <?= $active === 'dashboard' ? 'active' : '' ?>">
      <i class="fas fa-chart-pie"></i> Dashboard
    </a>
    <div class="sb-section">Projects</div>
    <a href="index.php?page=projects" class="nav-link <?= $active === 'projects' ? 'active' : '' ?>">
      <i class="fas fa-th-large"></i> All Projects
      <?php if (!empty($counts['projects'])): ?><span class="badge-count"><?= $counts['projects'] ?></span><?php endif; ?>
    </a>
    <a href="index.php?page=projects&action=add" class="nav-link <?= $active === 'project_add' ? 'active' : '' ?>">
      <i class="fas fa-plus-circle"></i> Add Project
    </a>
    <a href="categories.php" class="nav-link <?= $active === 'categories' ? 'active' : '' ?>">
      <i class="fas fa-tags"></i> Categories
    </a>
    <div class="sb-section">Portfolio Content</div>
    <a href="experience.php" class="nav-link <?= $active === 'experience' ? 'active' : '' ?>">
      <i class="fas fa-briefcase"></i> Experience
    </a>
    <a href="education.php" class="nav-link <?= $active === 'education' ? 'active' : '' ?>">
      <i class="fas fa-graduation-cap"></i> Education
    </a>
    <a href="services.php" class="nav-link <?= $active === 'services' ? 'active' : '' ?>">
      <i class="fas fa-concierge-bell"></i> Services
    </a>
    <a href="reviews.php" class="nav-link <?= $active === 'reviews' ? 'active' : '' ?>">
      <i class="fas fa-star"></i> Reviews
    </a>
    <div class="sb-section">Blog</div>
    <a href="blog.php" class="nav-link <?= $active === 'blog' ? 'active' : '' ?>">
      <i class="fas fa-newspaper"></i> Blog Posts
      <?php if (!empty($counts['blog'])): ?><span class="badge-count"><?= $counts['blog'] ?></span><?php endif; ?>
    </a>
    <a href="blog.php?action=add" class="nav-link <?= $active === 'blog_add' ? 'active' : '' ?>">
      <i class="fas fa-plus-circle"></i> Add Post
    </a>
    <div class="sb-section">Configuration</div>
    <a href="settings.php" class="nav-link <?= $active === 'settings' ? 'active' : '' ?>">
      <i class="fas fa-sliders-h"></i> Site Settings
    </a>
    <a href="../index.php" target="_blank" class="nav-link">
      <i class="fas fa-external-link-alt"></i> View Portfolio
    </a>
  </nav>
  <div class="sb-footer">Admin &nbsp;·&nbsp; <a href="index.php?action=logout">Logout</a></div>
</div>
<?php }

function admin_topbar(string $title, string $subtitle = '', array $actions = []): void { ?>
<div class="topbar">
  <div class="topbar-left">
    <h2><?= htmlspecialchars($title) ?></h2>
    <?php if ($subtitle): ?><p><?= htmlspecialchars($subtitle) ?></p><?php endif; ?>
  </div>
  <div class="topbar-right">
    <?php foreach ($actions as $a): ?>
      <a href="<?= $a['url'] ?>" class="btn <?= $a['class'] ?? 'btn-primary' ?>">
        <?php if (!empty($a['icon'])): ?><i class="fas fa-<?= $a['icon'] ?>"></i><?php endif; ?>
        <?= htmlspecialchars($a['label']) ?>
      </a>
    <?php endforeach; ?>
  </div>
</div>
<?php }

function admin_login_page(string $error = ''): void {
    admin_head('Login');
    ?>
<body>
<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;background:var(--bg);padding:20px">
  <div style="background:var(--bg2);border:1px solid var(--border);border-radius:20px;padding:44px 36px;max-width:400px;width:100%;box-shadow:var(--shadow)">
    <div style="text-align:center;margin-bottom:28px">
      <div style="width:52px;height:52px;background:var(--accent);border-radius:14px;display:inline-flex;align-items:center;justify-content:center;font-size:22px;font-weight:800;color:#000;margin-bottom:14px">⚡</div>
      <h1 style="font-size:20px;font-weight:800;margin-bottom:4px">Admin Panel</h1>
      <p style="color:var(--muted);font-size:13px">Enter your password to continue</p>
    </div>
    <?php if ($error): ?><div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST" action="index.php?action=login">
      <div class="fg" style="margin-bottom:16px">
        <label>Password</label>
        <input type="password" name="password" placeholder="••••••••" autofocus required style="font-size:16px;padding:12px">
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px;font-size:14px">
        <i class="fas fa-unlock"></i> Login
      </button>
    </form>
  </div>
</div>
</body></html>
<?php }
