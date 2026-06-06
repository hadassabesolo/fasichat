<?php
require_once __DIR__ . '/autoload.php';
require_once __DIR__ . '/config.php';

SessionManager::start();
Auth::init();

function ensureRole(string ...$roles): void
{
    Auth::requireLogin();
    if (!Auth::user() || !Auth::user()->hasRole(...$roles)) {
        header('Location: login.php');
        exit;
    }
}
