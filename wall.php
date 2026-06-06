<?php
require_once __DIR__ . '/header.php';
Auth::requireLogin();
$user = Auth::user();
$courses = Course::getAll();
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$user->hasRole(Role::TEACHER, Role::ASSISTANT)) {
        $error = 'Vous n’avez pas le droit de publier sur le mur pédagogique.';
    } else {
        $subject = trim($_POST['subject'] ?? '');
        $body = trim($_POST['body'] ?? '');
        $courseId = isset($_POST['course_id']) ? (int) $_POST['course_id'] : null;

        if ($subject === '' || $body === '' || !$courseId) {
            $error = 'Tous les champs sont requis pour publier sur le mur pédagogique.';
        } else {
            $attachmentPath = null;
            if (!empty($_FILES['attachment']['name'])) {
                $validation = FileHandler::validateFile($_FILES['attachment']);
                if ($validation) {
                    $error = $validation;
                } else {
                    $attachmentPath = FileHandler::saveUploadedFile($_FILES['attachment']);
                    if (!$attachmentPath) {
                        $error = 'Impossible d’enregistrer la pièce jointe.';
                    }
                }
            }
        }

        if (!$error) {
            Message::send(
                $user->getId(),
                null,
                $courseId,
                true,
                true,
                false,
                $subject,
                $body,
                $attachmentPath
            );
            flash('Publication sur le mur pédagogique réalisée.', 'info');
            header('Location: wall.php');
            exit;
        }
    }
}

$wallMessages = Message::getWall($user);
?>
<div class="card">
    <h2>Mur pédagogique</h2>
    <?php if ($error): ?>
        <div class="flash flash-error"><?= h($error) ?></div>
    <?php endif; ?>
    <?php if ($user->hasRole(Role::TEACHER, Role::ASSISTANT)): ?>
        <form method="post" enctype="multipart/form-data">
            <label>Intitulé</label>
            <input type="text" name="subject" value="<?= h($_POST['subject'] ?? '') ?>" required>
            <label>Message</label>
            <textarea name="body" rows="5" required><?= h($_POST['body'] ?? '') ?></textarea>
            <label>Cours</label>
            <select name="course_id" required>
                <option value="">Choisir un cours</option>
                <?php foreach ($courses as $course): ?>
                    <option value="<?= $course['id'] ?>" <?= isset($_POST['course_id']) && $_POST['course_id'] == $course['id'] ? 'selected' : '' ?>>
                        <?= h($course['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <label>Fichier joint (optionnel)</label>
            <input type="file" name="attachment">
            <button type="submit">Publier sur le mur</button>
        </form>
    <?php else: ?>
        <p>Les publications du mur pédagogique sont réservées aux enseignants et assistants.</p>
    <?php endif; ?>
</div>
<div class="card">
    <h3>Publications du mur</h3>
    <?php if (empty($wallMessages)): ?>
        <p>Aucune publication disponible.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr><th>Date</th><th>Auteur</th><th>Sujet</th><th>Message</th><th>Fichier</th></tr>
            </thead>
            <tbody>
                <?php foreach ($wallMessages as $item): ?>
                    <tr>
                        <td><?= h($item['created_at']) ?></td>
                        <td><?= h($item['sender_username']) ?></td>
                        <td><?= h($item['subject']) ?></td>
                        <td><?= h($item['body']) ?></td>
                        <td><?= $item['attachment_path'] ? '<a href="uploads/' . h($item['attachment_path']) . '" target="_blank">Télécharger</a>' : '—' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/footer.php'; ?>
