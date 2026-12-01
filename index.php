<?php
declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

// Path after the site's base folder, e.g. "en/treatments/hollywood-smile"
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$uri = rawurldecode($uri);
if (base_path() !== '' && str_starts_with($uri, base_path())) {
    $uri = substr($uri, strlen(base_path()));
}
$uri = trim($uri, '/');
if ($uri === 'index.php') {
    $uri = '';
}
$parts = $uri === '' ? [] : explode('/', $uri);

// Language: first segment. "/" sends visitors to English.
if (!$parts || !in_array($parts[0], LANGS, true)) {
    if (!$parts) {
        header('Location: ' . base_path() . '/en/', true, 302);
        exit;
    }
    Content::$lang = 'en';
    http_response_code(404);
    echo render('layout', ['view' => 'pages/404', 'owner' => 'page:home', 'path' => '', 'nav' => '']);
    exit;
}
Content::$lang = array_shift($parts);
$path = implode('/', $parts);

$route = match (true) {
    $path === '' => ['pages/home', 'page:home', 'home', []],
    $path === 'about' => ['pages/about', 'page:about', 'about', []],
    $path === 'about/team' => ['pages/team', 'page:team', 'about', []],
    $path === 'about/clinic' => ['pages/clinic', 'page:clinic', 'about', []],
    $path === 'treatments' => ['pages/treatments', 'page:treatments', 'treatments', []],
    $path === 'packages' => ['pages/packages', 'page:packages', 'packages', []],
    $path === 'contact' => ['pages/contact', 'page:contact', 'contact', []],
    default => null,
};

if (!$route && count($parts) === 2 && in_array($parts[0], ['treatments', 'packages'], true)) {
    $item = Content::itemBySlug($parts[0], $parts[1]);
    if ($item) {
        $view = $parts[0] === 'treatments' ? 'pages/treatment' : 'pages/package';
        $route = [$view, $item->owner(), $parts[0], ['item' => $item]];
    }
}

if (!$route) {
    http_response_code(404);
    $route = ['pages/404', 'page:home', '', []];
}

[$view, $owner, $nav, $extra] = $route;
echo render('layout', ['view' => $view, 'owner' => $owner, 'path' => $path, 'nav' => $nav] + $extra);
