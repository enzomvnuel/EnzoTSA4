<?php
// InfinityFree front controller: this runs the real Laravel application.
if (!is_file(__DIR__.'/vendor/autoload.php') || !is_file(__DIR__.'/.env') || !is_file(__DIR__.'/storage/app/installed.lock')) {
    header('Location: /setup.php', true, 302);
    exit;
}
require __DIR__.'/public/index.php';
