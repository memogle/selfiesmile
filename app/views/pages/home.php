<?php
foreach (['hero', 'treatments', 'videos', 'packages', 'process', 'team', 'clinic', 'reviews', 'quote'] as $p) {
    include APP . '/views/partials/' . $p . '.php';
}
