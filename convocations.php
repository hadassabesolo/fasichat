<?php
require_once __DIR__ . '/header.php';
Auth::requireLogin();
$user = Auth::user();
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$user->hasRole(Role::DEAN, Role::VICE_DEAN)) {
        $error = 'Seul le Doyen ou le Vice-Doyen peut créer des convocations.';
    } else {
        $title = trim($_POST['title'] ?? '');
        $datetime = trim($_POST['event_datetime'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($title === '' || $datetime === '' || $location === '') {
            $error = 'Le titre, la date/heure et le lieu sont obligatoires.';
        } elseif (!Convocation::create($user->getId(), $title, $datetime, $location, $description)) {
            $error = 'Impossible de créer la convocation.';
        }
    }

    if (!$error) {
        flash('Convocation enregistrée.', 'info');
        header('Location: convocations.php');
        exit;
    }
}

$convocations = Convocation::getAll();
?>
<div class="card">
    <h2>Convocations</h2>
    <?php if ($user->hasRole(Role::DEAN, Role::VICE_DEAN)): ?>
        <form method="post">
            <?php if ($error): ?>
                <div class="flash flash-error"><?= h($error) ?></div>
            <?php endif; ?>
            <label>Objet</label>
            <input type="text" name="title" value="<?= h($_POST['title'] ?? '') ?>" required>
            <label>Date / Heure</label>
            <input type="datetime-local" name="event_datetime" value="<?= h($_POST['event_datetime'] ?? '') ?>" required>
            <label>Lieu ou lien en ligne</label>
            <input type="text" name="location" value="<?= h($_POST['location'] ?? '') ?>" required>
            <label>Message explicatif (optionnel)</label>
            <textarea name="description" rows="4"><?= h($_POST['description'] ?? '') ?></textarea>
            <button type="submit">Créer la convocation</button>
        </form>
    <?php else: ?>
        <p>Les convocations sont réservées aux enseignants et assistants ; vous pouvez consulter la liste ci-dessous.</p>
    <?php endif; ?>
</div>
<div class="card">
    <h3>Liste des convocations</h3>
    <?php if (empty($convocations)): ?>
        <p>Aucune convocation n’a encore été publiée.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr><th>Date</th><th>Objet</th><th>Lieu / lien</th><th>Publié par</th><th>Description</th></tr>
            </thead>
            <tbody>
                <?php foreach ($convocations as $convocation): ?>
                    <tr>
                        <td><?= h($convocation['event_datetime']) ?></td>
                        <td><?= h($convocation['title']) ?></td>
                        <td><?= h($convocation['location']) ?></td>
                        <td><?= h($convocation['author_username']) ?></td>
                        <td><?= h($convocation['description']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/footer.php'; ?>
