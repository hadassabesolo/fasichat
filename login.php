<?php
require_once __DIR__ . '/header.php';

if (Auth::check()) {
    header('Location: dashboard.php');
    exit;
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Veuillez saisir votre identifiant et mot de passe.';
    } elseif (!Auth::login($username, $password)) {
        $error = 'Identifiant ou mot de passe incorrect.';
    } else {
        header('Location: dashboard.php');
        exit;
    }
}
?>
<div class="card">
    <h2>Connexion</h2>
    <?php if ($error): ?>
        <div class="flash flash-error"><?= h($error) ?></div>
    <?php endif; ?>
    <form method="post">
        <label>Nom d'utilisateur</label>
        <input type="text" name="username" value="<?= h($_POST['username'] ?? '') ?>" required>
        <label>Mot de passe</label>
        <input type="password" name="password" required>
        <button type="submit">Se connecter</button>
    </form>
</div>
<?php require_once __DIR__ . '/footer.php'; ?>
