<?php

declare(strict_types=1);


require __DIR__ . '/../../vendor/autoload.php';
require __DIR__ . '/../../src/layout.php';
require __DIR__ . '/../../src/landing.php';

echo render_landing('en');
