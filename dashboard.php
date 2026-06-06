<?php
require_once __DIR__ . '/header.php';
Auth::requireLogin();
$user = Auth::user();
?>
<div class="card">
    <h2>Tableau de bord</h2>
    <p>Bonjour <strong><?= h($user->getFullName()) ?></strong>, vous êtes connecté en tant que <strong><?= h($user->getTypeLabel()) ?></strong>.</p>
    <p>Utilisez la navigation pour accéder aux sections :</p>
    <ul>
        <li>Messagerie interne</li>
        <li>Mur pédagogique</li>
        <li>Convocations administratives</li>
        <li>Valve des annonces officielles</li>
    </ul>
</div>
<?php require_once __DIR__ . '/footer.php'; ?>
