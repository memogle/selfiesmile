<?php
declare(strict_types=1);

/**
 * On-page editing ("click on the site to change it").
 *
 * When an admin is signed in and looks at the English site, every text the page
 * shows comes out of Content::get() wrapped in invisible markers (Content::mark).
 * inline_finish() then turns markers in visible text into <ss-ed> elements that
 * edit.js makes clickable, and removes markers everywhere else (attributes, the
 * <title>, scripts, URLs). Images opt in with edimg(). Saving goes to the admin
 * (act=inline_save), which uses the same save_owner() as the panel, so
 * translation, locks and uploads behave exactly as there.
 */

/** Signed-in admin user for a site request, or null. Starts the session only when the admin cookie exists. */
function inline_admin(): ?array
{
    if (empty($_COOKIE['ssadmin'])) {
        return null;
    }
    require_once APP . '/admin.php';
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
        session_name('ssadmin');
        session_start();
    }
    $u = admin_user();
    if ($u) {
        header('Cache-Control: no-store');
        header('X-Robots-Tag: noindex');
    }
    return $u;
}

/** data attribute that makes an image replaceable in edit mode. */
function edimg(string $owner, string $key): string
{
    return Content::$edit ? ' data-ed-img="' . e($owner . '|' . $key) . '"' : '';
}

function inline_strip(string $s): string
{
    $s = preg_replace('/\x{E000}\d+\x{E001}|\x{E002}/u', '', $s);
    // the same markers inside URLs (rawurlencode / urlencode)
    return preg_replace('/%EE%80%80\d+%EE%80%81|%EE%80%82/i', '', $s);
}

/** Turns markers into clickable elements and adds the edit toolbar. */
function inline_finish(string $html, string $path): string
{
    if (!Content::$edit) {
        $html = inline_strip($html);
        $editUrl = url($path, 'en');
        $note = Content::$lang === 'en' ? 'Önizleme' : strtoupper(Content::$lang) . ' sayfası (düzenleme İngilizcede)';
        $pill = '<div class="ss-pill"><span>' . e($note) . '</span><a href="' . e($editUrl) . '">✎ Düzenlemeye dön</a></div>';
        return str_replace('</body>', inline_css_link() . $pill . "\n</body>", $html);
    }

    $parts = preg_split('/(<[^>]*>)/', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
    $raw = null; // inside <title>, <script>, <style>, <textarea>, <option>
    foreach ($parts as $i => $p) {
        if ($p === '') {
            continue;
        }
        if ($p[0] === '<') {
            $parts[$i] = inline_strip($p);
            if ($raw === null && preg_match('/^<(title|script|style|textarea|option)\b/i', $p, $m)) {
                $raw = strtolower($m[1]);
            } elseif ($raw !== null && preg_match('/^<\/' . $raw . '\b/i', $p)) {
                $raw = null;
            }
            continue;
        }
        $parts[$i] = $raw !== null
            ? inline_strip($p)
            : preg_replace(['/\x{E000}(\d+)\x{E001}/u', '/\x{E002}/u'], ['<ss-ed data-k="$1">', '</ss-ed>'], $p);
    }
    $html = implode('', $parts);
    return str_replace('</body>', inline_toolbar($path) . "\n</body>", $html);
}

function inline_css_link(): string
{
    return '<link rel="stylesheet" href="' . e(asset('assets/css/edit.css')) . '">';
}

/** Field info for the edit popups: id => owner, key, label, type, English value. */
function inline_fields(): array
{
    $out = [];
    $labels = [];
    foreach (Content::$marks as $id => [$owner, $key]) {
        if (!isset($labels[$owner])) {
            $labels[$owner] = [array_column(schema_fields_for($owner), null, 'key'), owner_label($owner)];
        }
        [$fields, $ownerLabel] = $labels[$owner];
        $fd = $fields[$key] ?? null;
        if (!$fd || !in_array($fd['type'], ['text', 'textarea', 'lines'], true) || $owner === 'settings') {
            continue;
        }
        $out[$id] = [
            'o' => $owner,
            'k' => $key,
            'label' => $fd['label'],
            'where' => $ownerLabel,
            'type' => $fd['type'],
            'value' => Content::get($owner, $key, 'en'),
            'tr' => field_translatable($fd),
        ];
    }
    return $out;
}

function inline_toolbar(string $path): string
{
    $fields = inline_fields();
    $pages = [
        ['Ana sayfa', url('')], ['Biz kimiz', url('about')], ['Ekibimiz', url('about/team')], ['Klinik', url('about/clinic')],
        ['Tedaviler', url('treatments')], ['Paketler', url('packages')], ['İletişim', url('contact')],
    ];
    foreach (['treatments' => 'Tedavi', 'packages' => 'Paket'] as $c => $lbl) {
        foreach (Content::items($c) as $it) {
            $pages[] = [$lbl . ': ' . plain($it->raw('title')), url($c . '/' . $it->raw('slug'))];
        }
    }
    $lists = [];
    foreach (schema_collections() as $c => $col) {
        $lists[] = [$col['label'], admin_url('list', ['c' => $c])];
    }
    $data = [
        'fields' => $fields,
        'csrf' => csrf_token(),
        'save' => admin_url(),
        'preview' => url($path, 'en') . '?edit=0',
    ];
    $menu = fn(array $rows) => implode('', array_map(fn($r) => '<a href="' . e($r[1]) . '">' . e($r[0]) . '</a>', $rows));
    ob_start(); ?>
<?= inline_css_link() ?>
<div class="ss-bar" id="ssBar">
  <span class="ss-mode">Düzenleme modu</span>
  <span class="ss-hint">Değiştirmek istediğin yazıya veya fotoğrafa tıkla</span>
  <span class="ss-sp"></span>
  <details class="ss-menu"><summary>Sayfalar</summary><div><?= $menu($pages) ?></div></details>
  <details class="ss-menu ss-lists"><summary>Listeler</summary><div><p>Ekle, sil, sırala</p><?= $menu($lists) ?></div></details>
  <details class="ss-menu ss-more"><summary aria-label="Diğer">⋯</summary><div><p class="ss-m">Listeler: ekle, sil, sırala</p><span class="ss-m"><?= $menu($lists) ?></span><p class="ss-m">Diğer</p><a href="<?= e($data['preview']) ?>">Önizle (çerçevesiz gör)</a><a href="<?= e(admin_url('group', ['o' => 'settings'])) ?>">Ayarlar (telefon, WhatsApp, API)</a><a href="<?= e(admin_url('group', ['o' => 'global'])) ?>">Menü, alt bilgi, WhatsApp mesajları</a><a href="<?= e(admin_url()) ?>">Gelişmiş panel</a><a href="<?= e(admin_url('logout')) ?>">Çıkış</a></div></details>
  <button type="button" class="ss-save" id="ssSave" disabled>Kaydet</button>
</div>
<script>window.SS_EDIT = <?= json_encode($data, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;</script>
<script src="<?= e(asset('assets/js/edit.js')) ?>"></script>
<?php
    return (string)ob_get_clean();
}
