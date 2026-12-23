<?php

if (is_file(__DIR__ . '/../bootstrap/cache/config.php')) {
    throw new RuntimeException('Remove the cached configuration before running tests.');
}

putenv('DB_CONNECTION=sqlite');
putenv('DB_DATABASE=:memory:');
putenv('DATABASE_URL');
$_ENV['DB_CONNECTION'] = $_SERVER['DB_CONNECTION'] = 'sqlite';
$_ENV['DB_DATABASE'] = $_SERVER['DB_DATABASE'] = ':memory:';
unset($_ENV['DATABASE_URL'], $_SERVER['DATABASE_URL']);

require __DIR__ . '/../vendor/autoload.php';
