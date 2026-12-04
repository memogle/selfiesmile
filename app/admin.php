<?php
declare(strict_types=1);

/** Admin panel helpers: auth, form rendering, saving, uploads. */

function admin_user(): ?array
{
    if (empty($_SESSION['uid'])) {
        return null;
    }
    return DB::one('SELECT id, username FROM users WHERE id = ?', [$_SESSION['uid']]);
}

function admin_url(string $p = '', array $q = []): string
{
    $q = $p !== '' ? ['p' => $p] + $q : $q;
    return base_path() . '/admin/' . ($q ? '?' . http_build_query($q) : '');
}

function flash(?string $msg = null, string $type = 'ok'): ?array
{
    if ($msg !== null) {
        $_SESSION['flash'][] = [$type, $msg];
        return null;
    }
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

function redirect(string $to): never
{
    header('Location: ' . $to);
    exit;
}

/** Human label of a group owner or item. */
function owner_label(string $owner): string
{
    if (str_starts_with($owner, 'item:')) {
        $id = (int)substr($owner, 5);
        $row = DB::one('SELECT collection FROM items WHERE id = ?', [$id]);
        if (!$row) {
            return $owner;
        }
        $col = schema_collections()[$row['collection']];
        return $col['label'] . ': ' . (Content::get($owner, $col['title'], 'en') ?: '#' . $id);
    }
    return schema_groups()[$owner]['label'] ?? $owner;
}

const STATUS_LABELS = [
    'auto' => ['Otomatik çevrildi', 'st-auto'],
    'edited' => ['Elle düzeltildi (kilitli)', 'st-edited'],
    'stale' => ['İngilizce değişti, kontrol et', 'st-stale'],
    'outdated' => ['Çeviri bekliyor', 'st-missing'],
    'missing' => ['Çeviri yok', 'st-missing'],
    'ok' => ['', ''],
];

function field_input(string $name, array $fd, string $value, bool $small = false): string
{
    $type = $fd['type'];
    $n = e($name);
    $v = e($value);
    switch ($type) {
        case 'textarea':
        case 'lines':
            $rows = $fd['rows'] ?? max($small ? 2 : 3, min(12, max(substr_count($value, "\n") + 2, (int)ceil(mb_strlen($value) / 70) + 1)));
            return "<textarea name=\"$n\" rows=\"$rows\">$v</textarea>";
        case 'toggle':
            return "<input type=\"hidden\" name=\"$n\" value=\"0\"><label class=\"switch\"><input type=\"checkbox\" name=\"$n\" value=\"1\"" . ($value === '1' ? ' checked' : '') . "><span>Evet</span></label>";
        case 'select':
            $out = "<select name=\"$n\">";
            foreach ($fd['options'] as $k => $label) {
                $out .= '<option value="' . e((string)$k) . '"' . ((string)$k === $value ? ' selected' : '') . '>' . e($label) . '</option>';
            }
            return $out . '</select>';
        case 'secret':
            return "<input type=\"password\" name=\"$n\" value=\"\" autocomplete=\"new-password\" placeholder=\"" . ($value !== '' ? 'Kayıtlı (değiştirmek için yeni anahtarı yaz)' : 'Henüz girilmedi') . "\">";
        case 'image':
            $prev = $value !== '' ? '<img src="' . e(media($value)) . '" alt="">' : '<span class="noimg">Görsel yok</span>';
            return "<div class=\"upload\"><div class=\"thumb\">$prev</div><div><input type=\"file\" name=\"file_$n\" accept=\"image/jpeg,image/png,image/webp,image/gif\"><input type=\"hidden\" name=\"$n\" value=\"$v\">"
                . ($value !== '' ? "<label class=\"rm\"><input type=\"checkbox\" name=\"rm_$n\" value=\"1\"> Görseli kaldır</label>" : '') . '</div></div>';
        case 'video':
            $prev = $value !== '' ? '<video src="' . e(media($value)) . '" muted preload="metadata"></video>' : '<span class="noimg">Video yok</span>';
            return "<div class=\"upload\"><div class=\"thumb vid\">$prev</div><div><input type=\"file\" name=\"file_$n\" accept=\"video/mp4,video/webm\"><input type=\"text\" name=\"$n\" value=\"$v\" class=\"path\"><small class=\"help\">Dikey (9:16) mp4. Büyük dosyalar yüklenemezse Hostinger Dosya Yöneticisi ile uploads/videos klasörüne yükleyebilirsin.</small></div></div>";
        default:
            return "<input type=\"text\" name=\"$n\" value=\"$v\">";
    }
}

/** One field row in an edit form (EN + RU/TR when translatable). */
function field_row(string $owner, array $fd): string
{
    $key = $fd['key'];
    $en = Content::get($owner, $key, 'en');
    $html = '<div class="field"><label class="lbl">' . e($fd['label']) . '</label>';
    if (!empty($fd['help'])) {
        $html .= '<small class="help">' . e($fd['help']) . '</small>';
    }
    if (!field_translatable($fd)) {
        return $html . field_input("f[$key][en]", $fd, $en) . '</div>';
    }
    $html .= '<div class="lang-row"><span class="flag">EN</span>' . field_input("f[$key][en]", $fd, $en) . '</div>';
    $sts = [];
    $inner = '';
    foreach (['ru', 'tr'] as $lang) {
        $row = Content::row($owner, $key, $lang);
        $st = Content::status($owner, $key, $lang);
        $sts[] = $st;
        [$label, $cls] = STATUS_LABELS[$st];
        $inner .= '<div class="lang-row"><span class="flag">' . strtoupper($lang) . '</span>'
            . field_input("f[$key][$lang]", $fd, (string)($row['value'] ?? ''), true)
            . ($label ? '<span class="st ' . $cls . '">' . e($label) . '</span>' : '') . '</div>';
    }
    $worst = in_array('stale', $sts, true) ? 'stale' : (array_intersect(['missing', 'outdated'], $sts) ? 'missing' : (in_array('edited', $sts, true) ? 'edited' : 'auto'));
    $sum = ['stale' => '⚠ İngilizce değişti', 'missing' => 'Çeviri bekliyor', 'edited' => '🔒 Elle düzeltildi', 'auto' => 'Rusça / Türkçe'][$worst];
    if ($en === '') {
        $sum = 'Rusça / Türkçe';
    }
    $html .= '<details class="tr-box tr-' . $worst . '"' . ($worst === 'stale' ? ' open' : '') . '><summary>' . e($sum) . '</summary>' . $inner
        . '<label class="retr"><input type="checkbox" name="retr[' . e($key) . ']" value="1"> Kaydederken İngilizceden yeniden çevir (elle düzeltmeyi siler)</label></details>';
    return $html . '</div>';
}

/** Save a submitted form for an owner. Returns list of messages. */
function save_owner(string $owner, array $fields): array
{
    $post = $_POST['f'] ?? [];
    $retr = $_POST['retr'] ?? [];
    $force = [];
    foreach ($fields as $fd) {
        $key = $fd['key'];
        if (!isset($post[$key]) && !in_array($fd['type'], ['image', 'video'], true)) {
            continue;
        }
        $oldEn = Content::get($owner, $key, 'en');
        $newEn = (string)($post[$key]['en'] ?? $oldEn);
        if ($fd['type'] === 'secret' && trim($newEn) === '') {
            $newEn = $oldEn;
        }
        if (in_array($fd['type'], ['image', 'video'], true)) {
            $newEn = handle_upload($key, $fd['type'], trim((string)($post[$key]['en'] ?? $oldEn)));
        }
        if (!empty($fd['slug'])) {
            $newEn = slugify($newEn !== '' ? $newEn : (string)($post['title']['en'] ?? 'item'));
        }
        $newEn = str_replace("\r\n", "\n", $newEn);
        if ($newEn !== $oldEn) {
            Content::set($owner, $key, 'en', trim($newEn) === $newEn ? $newEn : rtrim($newEn));
        }
        if (!field_translatable($fd)) {
            continue;
        }
        foreach (['ru', 'tr'] as $lang) {
            if (!isset($post[$key][$lang])) {
                continue;
            }
            $row = Content::row($owner, $key, $lang);
            $old = (string)($row['value'] ?? '');
            $new = str_replace("\r\n", "\n", (string)$post[$key][$lang]);
            if ($new !== $old) {
                // edited by hand: lock it so automatic translation keeps it
                Content::set($owner, $key, $lang, $new, $new === '' ? 0 : 1, md5($newEn));
            }
        }
        if (!empty($retr[$key])) {
            $force[$owner][$key] = true;
        }
    }
    Content::forget($owner);

    $msgs = [];
    $n = Translator::sync([$owner], $force);
    if ($n === -1) {
        $msgs[] = ['warn', 'Kaydedildi. Claude API anahtarı girilmediği için Rusça ve Türkçe çevrilmedi (Ayarlar sayfasından ekleyebilirsin). O diller şimdilik İngilizce görünür.'];
    } elseif (Translator::$errors) {
        $msgs[] = ['warn', 'Kaydedildi ama çeviri yapılamadı: ' . implode(' ', Translator::$errors)];
    } else {
        $msgs[] = ['ok', 'Kaydedildi.' . ($n > 0 ? " $n alan Rusça ve Türkçeye çevrildi." : '')];
    }
    return $msgs;
}

function handle_upload(string $key, string $type, string $current): string
{
    if (!empty($_POST['rm_f'][$key]['en'])) {
        return '';
    }
    $file = null;
    // file inputs are named file_f[key][en]
    if (isset($_FILES['file_f']['error'][$key]['en'])) {
        $file = [
            'error' => $_FILES['file_f']['error'][$key]['en'],
            'tmp' => $_FILES['file_f']['tmp_name'][$key]['en'],
            'name' => $_FILES['file_f']['name'][$key]['en'],
            'size' => $_FILES['file_f']['size'][$key]['en'],
        ];
    }
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return $current;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        flash('Dosya yüklenemedi (çok büyük olabilir). Sunucu limiti: ' . ini_get('upload_max_filesize'), 'err');
        return $current;
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp']) ?: '';
    $allowed = $type === 'image'
        ? ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif']
        : ['video/mp4' => 'mp4', 'video/webm' => 'webm', 'video/quicktime' => 'mov'];
    if (!isset($allowed[$mime]) || ($type === 'image' && !@getimagesize($file['tmp']))) {
        flash('Bu dosya türü desteklenmiyor: ' . $file['name'], 'err');
        return $current;
    }
    $dir = $type === 'image' ? 'uploads/img' : 'uploads/videos';
    if (!is_dir(ROOT . '/' . $dir)) {
        mkdir(ROOT . '/' . $dir, 0755, true);
    }
    $base = slugify(pathinfo($file['name'], PATHINFO_FILENAME));
    $name = $dir . '/' . substr($base, 0, 40) . '-' . bin2hex(random_bytes(3)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp'], ROOT . '/' . $name)) {
        flash('Dosya kaydedilemedi: ' . $file['name'], 'err');
        return $current;
    }
    if ($type === 'image') {
        shrink_image(ROOT . '/' . $name);
    }
    return $name;
}

/** Large photos from phones are resized so pages stay fast on mobile. */
function shrink_image(string $path, int $max = 1600): void
{
    if (!function_exists('imagecreatefromstring')) {
        return;
    }
    $info = @getimagesize($path);
    if (!$info || max($info[0], $info[1]) <= $max || $info['mime'] === 'image/gif') {
        return;
    }
    $src = @imagecreatefromstring((string)file_get_contents($path));
    if (!$src) {
        return;
    }
    $r = $max / max($info[0], $info[1]);
    $w = (int)round($info[0] * $r);
    $h = (int)round($info[1] * $r);
    $dst = imagecreatetruecolor($w, $h);
    imagealphablending($dst, false);
    imagesavealpha($dst, true);
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $w, $h, $info[0], $info[1]);
    match ($info['mime']) {
        'image/png' => imagepng($dst, $path, 8),
        'image/webp' => imagewebp($dst, $path, 82),
        default => imagejpeg($dst, $path, 84),
    };
}
