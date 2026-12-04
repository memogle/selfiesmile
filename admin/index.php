<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';
require APP . '/admin.php';

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_name('ssadmin');
session_start();
header('X-Frame-Options: SAMEORIGIN');
header('X-Robots-Tag: noindex');
Content::$lang = 'en';

$p = $_GET['p'] ?? 'home';
$user = admin_user();

// ---------- login / logout ----------
if ($p === 'logout') {
    $_SESSION = [];
    session_destroy();
    redirect(admin_url());
}
if (!$user) {
    $err = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrf_check();
        $row = DB::one('SELECT id, pass_hash FROM users WHERE username = ?', [trim((string)($_POST['username'] ?? ''))]);
        if ($row && password_verify((string)($_POST['password'] ?? ''), $row['pass_hash'])) {
            session_regenerate_id(true);
            $_SESSION['uid'] = (int)$row['id'];
            // straight to the site, where texts and photos are changed by clicking them
            redirect(url('', 'en'));
        }
        sleep(2);
        $err = 'Kullanıcı adı veya şifre hatalı.';
    }
    admin_head('Giriş', true);
    ?>
    <div class="login-box">
      <img src="<?= e(media('assets/img/logo.png')) ?>" alt="Selfie Smile" class="login-logo">
      <h1>Admin girişi</h1>
      <?php if ($err): ?><p class="alert err"><?= e($err) ?></p><?php endif; ?>
      <form method="post">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <label>Kullanıcı adı <input name="username" autocomplete="username" required autofocus></label>
        <label>Şifre <input name="password" type="password" autocomplete="current-password" required></label>
        <button class="btn" type="submit">Giriş yap</button>
      </form>
    </div>
    <?php
    admin_foot(true);
    exit;
}

// ---------- actions (POST) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $act = $_POST['act'] ?? '';
    set_time_limit(300);

    if ($act === 'inline_save') {
        // Changes made on the site itself (edit mode): f[owner][key] = text, file[owner][key] = new photo.
        header('Content-Type: application/json; charset=utf-8');
        $texts = is_array($_POST['f'] ?? null) ? $_POST['f'] : [];
        $files = $_FILES['file'] ?? ['name' => []];
        $owners = array_unique(array_merge(array_keys($texts), array_keys($files['name'] ?? [])));
        $msgs = [];
        foreach ($owners as $owner) {
            $owner = (string)$owner;
            if ($owner === 'settings') {
                continue;
            }
            $byKey = array_column(schema_fields_for($owner), null, 'key');
            $post = [];
            $use = [];
            foreach ((array)($texts[$owner] ?? []) as $k => $v) {
                $fd = $byKey[$k] ?? null;
                if ($fd && in_array($fd['type'], ['text', 'textarea', 'lines'], true) && is_string($v)) {
                    $post[$k] = ['en' => $v];
                    $use[$k] = $fd;
                }
            }
            $_FILES['file_f'] = ['error' => [], 'tmp_name' => [], 'name' => [], 'size' => []];
            foreach ((array)($files['name'][$owner] ?? []) as $k => $nm) {
                $fd = $byKey[$k] ?? null;
                if ($fd && $fd['type'] === 'image') {
                    foreach (['error', 'tmp_name', 'name', 'size'] as $a) {
                        $_FILES['file_f'][$a][$k]['en'] = $files[$a][$owner][$k];
                    }
                    $post[$k] = ['en' => Content::get($owner, $k, 'en')];
                    $use[$k] = $fd;
                }
            }
            if (!$use) {
                continue;
            }
            $_POST['f'] = $post;
            $_POST['retr'] = [];
            foreach (save_owner($owner, array_values($use)) as $m) {
                $msgs[] = $m;
            }
        }
        foreach (flash() as $m) {
            $msgs[] = [$m[0] === 'err' ? 'warn' : $m[0], $m[1]];
        }
        $warn = array_values(array_unique(array_map(fn($m) => $m[1], array_filter($msgs, fn($m) => $m[0] !== 'ok'))));
        echo json_encode(['ok' => true, 'warn' => $warn], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($act === 'save_group') {
        $owner = (string)$_POST['owner'];
        if (!isset(schema_groups()[$owner])) {
            redirect(admin_url());
        }
        foreach (save_owner($owner, schema_fields_for($owner)) as [$t, $m]) {
            flash($m, $t);
        }
        redirect(admin_url('group', ['o' => $owner]) . (isset($_POST['sec']) ? '#' . rawurlencode((string)$_POST['sec']) : ''));
    }

    if ($act === 'save_item') {
        $id = (int)$_POST['id'];
        $row = DB::one('SELECT collection FROM items WHERE id = ?', [$id]);
        if (!$row) {
            redirect(admin_url());
        }
        DB::run('UPDATE items SET active = ? WHERE id = ?', [!empty($_POST['active']) ? 1 : 0, $id]);
        foreach (save_owner('item:' . $id, schema_collections()[$row['collection']]['fields']) as [$t, $m]) {
            flash($m, $t);
        }
        redirect(admin_url('item', ['id' => $id]));
    }

    if ($act === 'new_item') {
        $c = (string)$_POST['c'];
        $col = schema_collections()[$c] ?? null;
        if (!$col) {
            redirect(admin_url());
        }
        $defaults = [];
        foreach ($col['fields'] as $fd) {
            if ($fd['type'] === 'select') {
                $defaults[$fd['key']] = (string)array_key_first($fd['options']);
            }
        }
        $id = Content::addItem($c, $defaults);
        DB::run('UPDATE items SET active = 0 WHERE id = ?', [$id]);
        flash('Yeni kayıt oluşturuldu. Bilgileri doldurup kaydet; "Sitede göster" işaretlenince sitede görünür.');
        redirect(admin_url('item', ['id' => $id]));
    }

    if ($act === 'delete_item') {
        $id = (int)$_POST['id'];
        $row = DB::one('SELECT collection FROM items WHERE id = ?', [$id]);
        if ($row) {
            DB::run('DELETE FROM items WHERE id = ?', [$id]);
            Content::deleteOwner('item:' . $id);
            flash('Silindi.');
            redirect(admin_url('list', ['c' => $row['collection']]));
        }
        redirect(admin_url());
    }

    if ($act === 'move' || $act === 'toggle') {
        $id = (int)$_POST['id'];
        $row = DB::one('SELECT collection FROM items WHERE id = ?', [$id]);
        if ($row) {
            if ($act === 'toggle') {
                DB::run('UPDATE items SET active = 1 - active WHERE id = ?', [$id]);
            } else {
                $ids = array_column(DB::all('SELECT id FROM items WHERE collection = ? ORDER BY sort, id', [$row['collection']]), 'id');
                $ids = array_map('intval', $ids);
                $i = array_search($id, $ids, true);
                $j = $_POST['dir'] === 'up' ? $i - 1 : $i + 1;
                if ($j >= 0 && $j < count($ids)) {
                    [$ids[$i], $ids[$j]] = [$ids[$j], $ids[$i]];
                }
                foreach ($ids as $k => $iid) {
                    DB::run('UPDATE items SET sort = ? WHERE id = ?', [($k + 1) * 10, $iid]);
                }
            }
            redirect(admin_url('list', ['c' => $row['collection']]));
        }
        redirect(admin_url());
    }

    if ($act === 'translate_all') {
        // Works in batches so a slow request never times out; the page continues by itself.
        $start = time();
        $owners = Translator::allOwners();
        $from = (int)($_POST['from'] ?? 0);
        $done = 0;
        for ($i = $from; $i < count($owners); $i++) {
            $n = Translator::sync([$owners[$i]]);
            if ($n === -1) {
                flash('Önce Ayarlar sayfasına Claude API anahtarını gir.', 'err');
                redirect(admin_url());
            }
            if (Translator::$errors) {
                flash('Çeviri durdu: ' . implode(' ', Translator::$errors), 'err');
                redirect(admin_url());
            }
            $done += $n;
            if (time() - $start > 40) {
                $_SESSION['tr_progress'] = ['from' => $i + 1, 'total' => count($owners), 'done' => ($_SESSION['tr_progress']['done'] ?? 0) + $done];
                redirect(admin_url('translating'));
            }
        }
        $total = ($_SESSION['tr_progress']['done'] ?? 0) + $done;
        unset($_SESSION['tr_progress']);
        flash("Çeviriler tamamlandı ($total alan).");
        redirect(admin_url());
    }

    if ($act === 'password') {
        $row = DB::one('SELECT pass_hash FROM users WHERE id = ?', [$user['id']]);
        if (!password_verify((string)$_POST['old'], $row['pass_hash'])) {
            flash('Mevcut şifre yanlış.', 'err');
        } elseif (strlen((string)$_POST['new']) < 8) {
            flash('Yeni şifre en az 8 karakter olmalı.', 'err');
        } else {
            DB::run('UPDATE users SET pass_hash = ? WHERE id = ?', [password_hash((string)$_POST['new'], PASSWORD_DEFAULT), $user['id']]);
            flash('Şifre değiştirildi.');
        }
        redirect(admin_url('password'));
    }
    redirect(admin_url());
}

// ---------- pages (GET) ----------
$groups = schema_groups();
$cols = schema_collections();

if ($p === 'translating') {
    $pr = $_SESSION['tr_progress'] ?? null;
    if (!$pr) {
        redirect(admin_url());
    }
    admin_head('Çevriliyor');
    ?>
    <h1>Çeviriler yapılıyor…</h1>
    <p><?= (int)$pr['from'] ?> / <?= (int)$pr['total'] ?> bölüm tamamlandı. Bu sayfayı kapatma, kendiliğinden devam ediyor.</p>
    <form method="post" id="cont"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="act" value="translate_all"><input type="hidden" name="from" value="<?= (int)$pr['from'] ?>"><button class="btn">Devam et</button></form>
    <script>document.getElementById('cont').submit()</script>
    <?php
    admin_foot();
    exit;
}

if ($p === 'group' && isset($groups[$_GET['o'] ?? ''])) {
    $owner = (string)$_GET['o'];
    $g = $groups[$owner];
    admin_head($g['label']);
    ?>
    <div class="page-top"><h1><?= e($g['label']) ?></h1><?= view_link($owner) ?></div>
    <?php if ($owner !== 'settings' && $owner !== 'global'): ?><p class="help">İngilizce alanı değiştirip kaydettiğinde Rusça ve Türkçe otomatik çevrilir. Bir çeviriyi elle düzeltirsen o alan kilitlenir ve otomatik çeviri üzerine yazmaz.</p><?php endif; ?>
    <?php foreach ($g['sections'] as $secName => $fields): $sid = slugify($secName); ?>
      <form method="post" enctype="multipart/form-data" class="card" id="<?= e($sid) ?>">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="act" value="save_group">
        <input type="hidden" name="owner" value="<?= e($owner) ?>"><input type="hidden" name="sec" value="<?= e($sid) ?>">
        <h2><?= e($secName) ?></h2>
        <?php foreach ($fields as $fd) echo field_row($owner, $fd); ?>
        <div class="actions"><button class="btn" type="submit">Kaydet</button></div>
      </form>
    <?php endforeach; ?>
    <?php if ($owner === 'settings'): ?>
      <p><a class="btn ghost" href="<?= e(admin_url('password')) ?>">Admin şifresini değiştir</a></p>
    <?php endif;
    admin_foot();
    exit;
}

if ($p === 'list' && isset($cols[$_GET['c'] ?? ''])) {
    $c = (string)$_GET['c'];
    $col = $cols[$c];
    $items = Content::items($c, false);
    admin_head($col['label']);
    ?>
    <div class="page-top"><h1><?= e($col['label']) ?></h1>
      <form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="act" value="new_item"><input type="hidden" name="c" value="<?= e($c) ?>"><button class="btn">+ Yeni ekle</button></form>
    </div>
    <p class="help">Sıralamayı oklarla değiştir. Gizlediğin kayıtlar sitede görünmez ama silinmez.</p>
    <div class="list">
    <?php foreach ($items as $i => $it):
        $title = $it->raw($col['title']) ?: '(isimsiz)';
        $img = $it->raw('image') ?: $it->raw('photo') ?: $it->raw('poster'); ?>
      <div class="list-row<?= $it->active ? '' : ' off' ?>">
        <div class="moves">
          <?= mini_form('move', $it->id, '▲', ['dir' => 'up'], $i === 0) ?>
          <?= mini_form('move', $it->id, '▼', ['dir' => 'down'], $i === count($items) - 1) ?>
        </div>
        <?php if ($img): ?><img src="<?= e(media($img)) ?>" alt="" class="li-img"><?php endif; ?>
        <a class="li-title" href="<?= e(admin_url('item', ['id' => $it->id])) ?>"><?= e($title) ?><?= $it->active ? '' : ' <em>(gizli)</em>' ?></a>
        <?= mini_form('toggle', $it->id, $it->active ? 'Gizle' : 'Göster') ?>
        <a class="btn small" href="<?= e(admin_url('item', ['id' => $it->id])) ?>">Düzenle</a>
      </div>
    <?php endforeach; ?>
    </div>
    <?php
    admin_foot();
    exit;
}

if ($p === 'item') {
    $id = (int)($_GET['id'] ?? 0);
    $row = DB::one('SELECT collection, active FROM items WHERE id = ?', [$id]);
    if (!$row) {
        redirect(admin_url());
    }
    $col = $cols[$row['collection']];
    $owner = 'item:' . $id;
    admin_head(owner_label($owner));
    ?>
    <p class="crumb"><a href="<?= e(admin_url('list', ['c' => $row['collection']])) ?>">← <?= e($col['label']) ?></a></p>
    <div class="page-top"><h1><?= e(Content::get($owner, $col['title'], 'en') ?: 'Yeni kayıt') ?></h1><?= view_link($owner) ?></div>
    <form method="post" enctype="multipart/form-data" class="card">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="act" value="save_item"><input type="hidden" name="id" value="<?= $id ?>">
      <div class="field"><label class="switch big"><input type="checkbox" name="active" value="1"<?= $row['active'] ? ' checked' : '' ?>><span>Sitede göster</span></label></div>
      <?php foreach ($col['fields'] as $fd) echo field_row($owner, $fd); ?>
      <div class="actions sticky"><button class="btn" type="submit">Kaydet</button></div>
    </form>
    <form method="post" onsubmit="return confirm('Bu kayıt tamamen silinsin mi?')" class="danger">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="act" value="delete_item"><input type="hidden" name="id" value="<?= $id ?>">
      <button class="btn danger" type="submit">Sil</button>
    </form>
    <?php
    admin_foot();
    exit;
}

if ($p === 'password') {
    admin_head('Şifre');
    ?>
    <h1>Admin şifresini değiştir</h1>
    <form method="post" class="card narrow">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="act" value="password">
      <div class="field"><label class="lbl">Mevcut şifre</label><input type="password" name="old" required></div>
      <div class="field"><label class="lbl">Yeni şifre (en az 8 karakter)</label><input type="password" name="new" minlength="8" required></div>
      <div class="actions"><button class="btn">Değiştir</button></div>
    </form>
    <?php
    admin_foot();
    exit;
}

// ---------- dashboard ----------
$pending = Translator::pendingCount();
admin_head('Panel');
?>
<h1>Merhaba <?= e($user['username']) ?></h1>
<div class="card tr-status">
  <h2>Çeviriler</h2>
  <?php if (!AI::available()): ?>
    <p class="alert warn">Otomatik çeviri için <a href="<?= e(admin_url('group', ['o' => 'settings'])) ?>#yapay-zeka-claude">Ayarlar</a> sayfasına Claude API anahtarını gir. O zamana kadar Rusça ve Türkçe sayfalar İngilizce görünür.</p>
  <?php endif; ?>
  <p><b><?= $pending['missing'] ?></b> alanın Rusça/Türkçe çevirisi eksik veya güncel değil.
    <?php if ($pending['stale']): ?><br><b><?= $pending['stale'] ?></b> alanda elle düzeltilmiş çeviri var ama İngilizcesi sonradan değişmiş; o alanlarda "⚠ İngilizce değişti" yazar.<?php endif; ?></p>
  <?php if ($pending['missing'] && AI::available()): ?>
  <form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="act" value="translate_all"><button class="btn">Eksik çevirileri şimdi tamamla</button></form>
  <?php endif; ?>
</div>

<h2>Sayfalar</h2>
<div class="grid">
  <?php foreach ($groups as $owner => $g): if ($owner === 'settings') continue; ?>
    <a class="tile" href="<?= e(admin_url('group', ['o' => $owner])) ?>"><b><?= e($g['label']) ?></b><span><?= count($g['sections']) ?> bölüm</span></a>
  <?php endforeach; ?>
</div>
<h2>Listeler</h2>
<div class="grid">
  <?php foreach ($cols as $c => $col): ?>
    <a class="tile" href="<?= e(admin_url('list', ['c' => $c])) ?>"><b><?= e($col['label']) ?></b><span><?= count(Content::items($c, false)) ?> kayıt</span></a>
  <?php endforeach; ?>
</div>
<?php
admin_foot();

// ---------- layout helpers ----------
function admin_head(string $title, bool $bare = false): void
{
    $groups = schema_groups();
    $cols = schema_collections();
    ?><!doctype html>
<html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title><?= e($title) ?> · Selfie Smile Admin</title>
<link rel="icon" href="<?= e(media('assets/img/favicon.png')) ?>">
<link rel="stylesheet" href="<?= e(asset('assets/css/admin.css')) ?>"></head>
<body class="<?= $bare ? 'login-page' : 'admin' ?>">
<?php if (!$bare): ?>
<header class="top">
  <button class="menu-btn" type="button" onclick="document.body.classList.toggle('nav-open')" aria-label="Menü">☰</button>
  <a href="<?= e(admin_url()) ?>" class="brand"><img src="<?= e(media('assets/img/logo-white.png')) ?>" alt="Selfie Smile"> <span>Admin</span></a>
  <a href="<?= e(base_path() . '/en/') ?>" target="_blank" class="view">Siteyi aç ↗</a>
</header>
<nav class="side">
  <a href="<?= e(admin_url()) ?>">Panel</a>
  <p>Sayfalar</p>
  <?php foreach ($groups as $o => $g): if (in_array($o, ['settings', 'global'], true)) continue; ?><a href="<?= e(admin_url('group', ['o' => $o])) ?>"><?= e($g['label']) ?></a><?php endforeach; ?>
  <p>Listeler</p>
  <?php foreach ($cols as $c => $col): ?><a href="<?= e(admin_url('list', ['c' => $c])) ?>"><?= e($col['label']) ?></a><?php endforeach; ?>
  <p>Genel</p>
  <a href="<?= e(admin_url('group', ['o' => 'global'])) ?>">Menü, alt bilgi, butonlar</a>
  <a href="<?= e(admin_url('group', ['o' => 'settings'])) ?>">Ayarlar</a>
  <a href="<?= e(admin_url('logout')) ?>">Çıkış</a>
</nav>
<main class="main">
<?php foreach (flash() ?? [] as [$t, $m]): ?><p class="alert <?= e($t) ?>"><?= e($m) ?></p><?php endforeach; ?>
<?php endif;
}

function admin_foot(bool $bare = false): void
{
    echo $bare ? '' : '</main>';
    echo '<script src="' . e(asset('assets/js/admin.js')) . '"></script></body></html>';
}

function mini_form(string $act, int $id, string $label, array $extra = [], bool $disabled = false): string
{
    $h = '<form method="post" class="mini"><input type="hidden" name="csrf" value="' . e(csrf_token()) . '"><input type="hidden" name="act" value="' . e($act) . '"><input type="hidden" name="id" value="' . $id . '">';
    foreach ($extra as $k => $v) {
        $h .= '<input type="hidden" name="' . e($k) . '" value="' . e($v) . '">';
    }
    return $h . '<button type="submit" class="btn small ghost"' . ($disabled ? ' disabled' : '') . '>' . e($label) . '</button></form>';
}

/** "View on site" link for an owner. */
function view_link(string $owner): string
{
    $map = ['page:home' => '', 'page:about' => 'about', 'page:team' => 'about/team', 'page:clinic' => 'about/clinic',
        'page:treatments' => 'treatments', 'page:packages' => 'packages', 'page:contact' => 'contact'];
    $path = $map[$owner] ?? null;
    if (str_starts_with($owner, 'item:')) {
        $id = (int)substr($owner, 5);
        $row = DB::one('SELECT collection FROM items WHERE id = ?', [$id]);
        if ($row && in_array($row['collection'], ['treatments', 'packages'], true)) {
            $path = $row['collection'] . '/' . Content::get($owner, 'slug', 'en');
        }
    }
    if ($path === null) {
        return '';
    }
    $links = '';
    foreach (LANGS as $l) {
        $links .= '<a href="' . e(url($path, $l)) . '" target="_blank">' . strtoupper($l) . ' ↗</a>';
    }
    return '<div class="viewlinks">Sitede gör: ' . $links . '</div>';
}
