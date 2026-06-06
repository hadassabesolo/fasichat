<?php
spl_autoload_register(function (string $className) {
    $path = __DIR__ . '/classes/' . str_replace('\\', '/', $className) . '.php';
    if (file_exists($path)) {
        require $path;
    }
});
