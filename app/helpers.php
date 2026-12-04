<?php
declare(strict_types=1);

function e(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Base URL path of the site ('' at domain root, '/sub' in a subfolder). */
function base_path(): string
{
    static $b = null;
    if ($b === null) {
        global $CONFIG;
        if (isset($CONFIG['base_path'])) {
            $b = rtrim((string)$CONFIG['base_path'], '/');
        } else {
            $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
            if (str_ends_with($dir, '/admin')) {
                $dir = substr($dir, 0, -6);
            }
            $b = rtrim($dir, '/');
        }
    }
    return $b;
}

/** Link to a site page in a language: url('treatments/hollywood-smile') */
function url(string $path = '', ?string $lang = null): string
{
    $lang ??= Content::$lang;
    $path = trim($path, '/');
    return base_path() . '/' . $lang . '/' . ($path === '' ? '' : $path);
}

/** URL of a stored file path (assets/... or uploads/...) or an absolute URL. */
function media(string $path): string
{
    if ($path === '' || preg_match('~^(https?:)?//~', $path)) {
        return $path;
    }
    return base_path() . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $file = ROOT . '/' . ltrim($path, '/');
    $v = is_file($file) ? filemtime($file) : 0;
    return media($path) . '?v=' . $v;
}

/** Shortcuts: global text, settings value, page text */
function t(string $key): string
{
    return Content::get('global', $key);
}

function s(string $key): string
{
    return Content::get('settings', $key, 'en');
}

function wa_link(?string $message = null): string
{
    $num = preg_replace('/\D+/', '', s('whatsapp')) ?: '905525002044';
    $message ??= t('wa_default');
    return 'https://wa.me/' . $num . ($message !== '' ? '?text=' . rawurlencode($message) : '');
}

function wa_for(string $name): string
{
    return wa_link(str_replace('{name}', $name, t('wa_treatment')));
}

function tel_link(): string
{
    return 'tel:' . preg_replace('/[^\d+]/', '', s('phone_tel') ?: s('phone_display'));
}

function wa_icon(): string
{
    return '<svg class="wa-ico" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm4.5 12.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.4.1-.7.3-.2.3-.9.9-.9 2.2s.9 2.5 1 2.7c.1.2 1.8 2.8 4.4 3.9 1.6.7 2.3.8 3.1.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.5-.3Z"/></svg>';
}

function icon(string $name): string
{
    return '<svg class="ico"><use href="#i-' . e($name) . '"/></svg>';
}

function text_lines(string $s): array
{
    [$pre, $s, $post] = split_mark($s);
    $out = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $s)), fn($l) => $l !== ''));
    return array_map(fn($l) => $pre . $l . $post, $out);
}

/** Separates an edit marker from a whole value: [start marker, inner text, end marker]. */
function split_mark(string $s): array
{
    if (preg_match('/^(\x{E000}\d+\x{E001})(.*)(\x{E002})$/su', $s, $m)) {
        return [$m[1], $m[2], $m[3]];
    }
    return ['', $s, ''];
}

/** Removes edit markers (for values used in logic, not shown as text). */
function plain(string $s): string
{
    return preg_replace('/\x{E000}\d+\x{E001}|\x{E002}/u', '', $s);
}

/** Paragraphs separated by blank lines -> <p> tags (escaped). */
function paras(string $s, string $class = ''): string
{
    [$pre, $s, $post] = split_mark($s);
    $out = '';
    foreach (preg_split('/\R\s*\R/', trim($s)) as $p) {
        if (trim($p) !== '') {
            $out .= '<p' . ($class ? ' class="' . e($class) . '"' : '') . '>' . $pre . nl2br(e(trim($p))) . $post . '</p>';
        }
    }
    return $out;
}

function fill(string $s, array $vars): string
{
    foreach ($vars as $k => $v) {
        $s = str_replace('{' . $k . '}', (string)$v, $s);
    }
    return $s;
}

function slugify(string $s): string
{
    $map = ['ş' => 's', 'Ş' => 's', 'ı' => 'i', 'İ' => 'i', 'ğ' => 'g', 'Ğ' => 'g', 'ü' => 'u', 'Ü' => 'u', 'ö' => 'o', 'Ö' => 'o', 'ç' => 'c', 'Ç' => 'c'];
    $s = strtolower(strtr($s, $map));
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim($s, '-') ?: 'item';
}

function render(string $__tpl, array $vars = []): string
{
    unset($vars['__tpl']);
    extract($vars);
    ob_start();
    include APP . '/views/' . $__tpl . '.php';
    return (string)ob_get_clean();
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_check(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        exit('Oturum süresi doldu, sayfayı yenileyip tekrar dene.');
    }
}

/** Home page text (sections are shared by several pages). */
function hp(string $key): string
{
    return Content::get('page:home', $key);
}

function google_vars(): array
{
    return ['rating' => s('google_rating'), 'count' => s('google_count'), 'n' => s('google_count')];
}
