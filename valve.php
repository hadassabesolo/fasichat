<?php
require_once __DIR__ . '/header.php';
Auth::requireLogin();
$user = Auth::user();
$db = Database::getInstance();
$error = null;
$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : null;
$announcement = null;

if ($editId) {
    $stmt = $db->prepare('SELECT * FROM announcements WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $editId]);
    $announcement = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user->hasRole(Role::APPARITOR)) {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $expires = trim($_POST['expires_at'] ?? '') ?: null;
    $id = isset($_POST['id']) ? (int) $_POST['id'] : null;

    if ($title === '' || $content === '') {
        $error = 'Le titre et le contenu sont obligatoires.';
    } else {
        if ($id) {
            Announcement::update($id, $title, $content, $expires);
            flash('Annonce mise à jour.', 'info');
        } else {
            Announcement::create($title, $content, $expires);
            flash('Annonce créée.', 'info');
        }
        header('Location: valve.php');
        exit;
    }
}

if (isset($_GET['delete']) && $user->hasRole(Role::APPARITOR)) {
    Announcement::delete((int) $_GET['delete']);
    flash('Annonce supprimée.', 'info');
    header('Location: valve.php');
    exit;
}

$announcements = Announcement::getActive();
?>
<div class="card">
    <h2>Valve</h2>
    <?php if ($user->hasRole(Role::APPARITOR)): ?>
        <form method="post">
            <?php if ($error): ?>
                <div class="flash flash-error"><?= h($error) ?></div>
            <?php endif; ?>
            <input type="hidden" name="id" value="<?= $announcement['id'] ?? '' ?>">
            <label>Titre</label>
            <input type="text" name="title" value="<?= h($announcement['title'] ?? '') ?>" required>
            <label>Contenu</label>
            <textarea name="content" rows="5" required><?= h($announcement['content'] ?? '') ?></textarea>
            <label>Date d'expiration (optionnelle)</label>
            <input type="date" name="expires_at" value="<?= h($announcement['expires_at'] ?? '') ?>">
            <button type="submit"><?= $announcement ? 'Mettre à jour' : 'Publier l’annonce' ?></button>
        </form>
    <?php else: ?>
        <p>L’onglet Valve est en lecture seule pour votre rôle.</p>
    <?php endif; ?>
</div>
<div class="card">
    <h3>Annonces officielles</h3>
    <?php if (empty($announcements)): ?>
        <p>Aucune annonce disponible.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr><th>Publié le</th><th>Titre</th><th>Contenu</th><th>Expiration</th><?php if ($user->hasRole(Role::APPARITOR)): ?><th>Actions</th><?php endif; ?></tr>
            </thead>
            <tbody>
                <?php foreach ($announcements as $item): ?>
                    <tr>
                        <td><?= h($item['created_at']) ?></td>
                        <td><?= h($item['title']) ?></td>
                        <td><?= h($item['content']) ?></td>
                        <td><?= h($item['expires_at'] ?? 'Aucune') ?></td>
                        <?php if ($user->hasRole(Role::APPARITOR)): ?>
                            <td>
                                <a href="valve.php?edit=<?= $item['id'] ?>">Modifier</a> |
                                <a href="valve.php?delete=<?= $item['id'] ?>" onclick="return confirm('Supprimer cette annonce ?')">Supprimer</a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/footer.php'; ?>
