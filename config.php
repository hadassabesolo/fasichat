<?php
return [
    'db' => [
        'dsn' => 'mysql:host=127.0.0.1;dbname=fasichat;charset=utf8mb4',
        'user' => 'root',
        'pass' => '',
    ],
    'upload_dir' => __DIR__ . '/uploads',
    'max_upload_size' => 20 * 1024 * 1024,
    'allowed_mime_types' => [
        'text/plain',
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'image/jpeg',
        'image/png',
        'image/gif',
        'audio/mpeg',
        'audio/ogg',
        'video/mp4',
        'video/webm',
        'video/ogg',
    ],
];
