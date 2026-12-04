<?php
declare(strict_types=1);

/**
 * One-time setup: database connection, tables, starting content, admin user.
 * Delete this file from the server after setup (it refuses to run again anyway).
 */
require __DIR__ . '/app/bootstrap.php';
require __DIR__ . '/app/seed.php';
session_start();

$msg = '';
$done = false;
$installed = false;
if (is_file(ROOT . '/config.php')) {
    try {
        $installed = (bool)DB::one('SELECT id FROM users LIMIT 1');
    } catch (Throwable $e) {
        $installed = false;
    }
}

if (!$installed && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $driver = $_POST['driver'] === 'sqlite' ? 'sqlite' : 'mysql';
    $db = $driver === 'sqlite'
        ? ['driver' => 'sqlite', 'path' => ROOT . '/data/site.sqlite']
        : ['driver' => 'mysql', 'host' => trim($_POST['host'] ?: 'localhost'), 'port' => 3306,
           'name' => trim($_POST['name']), 'user' => trim($_POST['user']), 'pass' => (string)$_POST['pass']];
    $user = trim((string)$_POST['admin_user']);
    $pass = (string)$_POST['admin_pass'];
    if ($user === '' || strlen($pass) < 8) {
        $msg = 'Kullanıcı adı gerekli, şifre en az 8 karakter olmalı.';
    } else {
        try {
            $CONFIG = ['db' => $db, 'debug' => false];
            DB::pdo();
            DB::createTables();
            if (!DB::one('SELECT 1 AS x FROM content LIMIT 1')) {
                seed_content();
            }
            DB::run('INSERT INTO users (username, pass_hash) VALUES (?, ?)', [$user, password_hash($pass, PASSWORD_DEFAULT)]);
            $php = "<?php\nreturn " . var_export(['db' => $db, 'debug' => false], true) . ";\n";
            if (file_put_contents(ROOT . '/config.php', $php) === false) {
                throw new RuntimeException('config.php yazılamadı. Klasör yazma iznini kontrol et.');
            }
            $done = true;
        } catch (Throwable $e) {
            $msg = 'Hata: ' . $e->getMessage();
        }
    }
}
?><!doctype html>
<html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Selfie Smile kurulum</title>
<link rel="stylesheet" href="assets/css/admin.css"></head>
<body class="login-page"><div class="login-box wide">
<img src="assets/img/logo.png" alt="Selfie Smile" class="login-logo">
<?php if ($installed): ?>
  <h1>Kurulum zaten yapılmış</h1>
  <p>Güvenlik için bu dosyayı (install.php) sunucudan silebilirsin.</p>
  <p><a class="btn" href="admin/">Admin paneline git</a></p>
<?php elseif ($done): ?>
  <h1>Kurulum tamam</h1>
  <p>Site ve admin paneli hazır. Güvenlik için <b>install.php</b> dosyasını sunucudan sil.</p>
  <p><a class="btn" href="admin/">Admin paneline giriş yap</a> <a class="btn ghost" href="./">Siteyi aç</a></p>
<?php else: ?>
  <h1>Selfie Smile kurulum</h1>
  <?php if ($msg): ?><p class="alert err"><?= e($msg) ?></p><?php endif; ?>
  <form method="post">
    <h2>1. Veritabanı</h2>
    <p class="help">Hostinger hPanel &gt; Veritabanları &gt; MySQL Veritabanları bölümünde oluşturduğun bilgiler.</p>
    <label>Tür <select name="driver"><option value="mysql">MySQL (Hostinger)</option><option value="sqlite">SQLite (sadece deneme)</option></select></label>
    <label>Sunucu <input name="host" value="localhost"></label>
    <label>Veritabanı adı <input name="name" placeholder="u123456789_selfiesmile"></label>
    <label>Kullanıcı <input name="user" placeholder="u123456789_selfie"></label>
    <label>Şifre <input name="pass" type="password"></label>
    <h2>2. Admin hesabı</h2>
    <label>Kullanıcı adı <input name="admin_user" value="admin" required></label>
    <label>Şifre (en az 8 karakter) <input name="admin_pass" type="password" minlength="8" required></label>
    <button class="btn" type="submit">Kur</button>
  </form>
<?php endif; ?>
</div></body></html>
