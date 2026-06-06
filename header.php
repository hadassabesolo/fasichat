<?php
require_once __DIR__ . '/init.php';
require_once __DIR__ . '/functions.php';
$user = Auth::user();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FasiChat Classroom</title>
    <style>
        body { font-family: Arial, sans-serif; background: #eef2f6; margin: 0; padding: 0; }
        header { background: #273c75; color: #fff; padding: 15px 20px; }
        nav a { color: #fff; margin-right: 15px; text-decoration: none; }
        main { padding: 20px; max-width: 1100px; margin: auto; }
        .card { background: #fff; border-radius: 8px; padding: 18px; margin-bottom: 20px; box-shadow: 0 1px 6px rgba(0,0,0,.08); }
        form input, form textarea, form select { width: 100%; padding: 8px; margin: 6px 0 12px; border: 1px solid #d1d8e0; border-radius: 4px; }
        form button { padding: 10px 16px; background: #0984e3; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        .flash { padding: 12px; margin-bottom: 20px; border-radius: 4px; }
        .flash-info { background: #dfe6e9; color: #2d3436; }
        .flash-error { background: #fab1a0; color: #d63031; }
        table { width: 100%; border-collapse: collapse; }
        table th, table td { padding: 10px; border: 1px solid #dfe6e9; }
        .tag { display: inline-block; padding: 4px 8px; background: #74b9ff; color: #fff; border-radius: 4px; font-size: 0.85em; }
    </style>
</head>
<body>
<header>
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap;">
        <div>
            <strong>FasiChat Classroom</strong>
            <?php if ($user): ?>
                - connecté en tant que <?= h($user->getFullName()) ?> (<?= h($user->getTypeLabel()) ?>)
            <?php endif; ?>
        </div>
        <nav>
            <?php if ($user): ?>
                <a href="dashboard.php">Accueil</a>
                <a href="messages.php">Messagerie</a>
                <a href="wall.php">Mur pédagogique</a>
                <a href="convocations.php">Convocations</a>
                <a href="valve.php">Valve</a>
                <a href="logout.php">Déconnexion</a>
            <?php else: ?>
                <a href="login.php">Connexion</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main>
<?php displayFlash(); ?>
