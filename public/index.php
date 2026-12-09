<?php

declare(strict_types=1);

define('TEXYLA_ENTRY', true);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../src/content.php';   // ← přidat
require __DIR__ . '/../src/layout.php';
require __DIR__ . '/../src/landing.php';

echo render_landing('cs');