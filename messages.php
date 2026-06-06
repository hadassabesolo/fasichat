<?php
require_once __DIR__ . '/header.php';
Auth::requireLogin();
$user = Auth::user();
$db = Database::getInstance();

$allowedRoles = [];
if ($user->hasRole(Role::STUDENT)) {
    $allowedRoles = [Role::STUDENT, Role::TEACHER];
} elseif ($user->hasRole(Role::TEACHER, Role::ASSISTANT)) {
    $allowedRoles = [Role::STUDENT, Role::TEACHER, Role::ASSISTANT];
} elseif ($user->hasRole(Role::DEAN, Role::VICE_DEAN)) {
    $allowedRoles = [Role::DEAN, Role::VICE_DEAN];
}

$recipientsStmt = $db->prepare(
    'SELECT id, username, first_name, last_name, role FROM users WHERE id != :self AND role IN (' . implode(',', array_fill(0, count($allowedRoles), '?')) . ') ORDER BY role, first_name'
);
$params = array_merge([$user->getId()], $allowedRoles);
$recipientsStmt->execute($params);
$recipients = $recipientsStmt->fetchAll();
$courses = Course::getAll();
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $receiverId = isset($_POST['receiver_id']) ? (int) $_POST['receiver_id'] : null;
    $subject = trim($_POST['subject'] ?? '');
    $body = trim($_POST['body'] ?? '');
    $courseId = isset($_POST['course_id']) ? (int) $_POST['course_id'] : null;

    if (!$receiverId || $subject === '' || $body === '') {
        $error = 'Tous les champs obligatoires doivent être remplis.';
    } else {
        $receiverStmt = $db->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $receiverStmt->execute(['id' => $receiverId]);
        $receiverRow = $receiverStmt->fetch();

        if (!$receiverRow) {
            $error = 'Destinataire invalide.';
        } else {
            $receiverRole = $receiverRow['role'];
            $isPublic = false;
            $isConfidential = false;

            if ($user->hasRole(Role::STUDENT) && $receiverRole === Role::TEACHER) {
                $isPublic = true;
            }
            if ($user->hasRole(Role::TEACHER, Role::ASSISTANT) && $receiverRole === Role::STUDENT) {
                $isPublic = true;
            }
            if ($user->hasRole(Role::DEAN, Role::VICE_DEAN) && in_array($receiverRole, [Role::DEAN, Role::VICE_DEAN], true)) {
                $isConfidential = true;
            }

            if ($isPublic && !$courseId) {
                $error = 'Veuillez sélectionner un cours pour les messages publics.';
            }
        }
    }

    if (!$error) {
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
            $receiverId,
            $isPublic ? $courseId : null,
            $isPublic,
            false,
            $isConfidential,
            $subject,
            $body,
            $attachmentPath
        );
        flash('Message envoyé avec succès.', 'info');
        header('Location: messages.php');
        exit;
    }
}

$inbox = Message::getInbox($user);
?>
<div class="card">
    <h2>Messagerie interne</h2>
    <?php if ($user->hasRole(Role::APPARITOR)): ?>
        <p>L’Apparitaire n’utilise pas la messagerie interne.</p>
    <?php else: ?>
        <form method="post" enctype="multipart/form-data">
            <?php if ($error): ?>
                <div class="flash flash-error"><?= h($error) ?></div>
            <?php endif; ?>
            <label>Destinataire</label>
            <select name="receiver_id" required>
                <option value="">Sélectionnez un destinataire</option>
                <?php foreach ($recipients as $recipient): ?>
                    <option value="<?= $recipient['id'] ?>" <?= isset($_POST['receiver_id']) && $_POST['receiver_id'] == $recipient['id'] ? 'selected' : '' ?>>
                        <?= h($recipient['first_name'] . ' ' . $recipient['last_name']) ?> (<?= h(Role::getLabels()[$recipient['role']]) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <label>Objet</label>
            <input type="text" name="subject" value="<?= h($_POST['subject'] ?? '') ?>" required>
            <label>Message</label>
            <textarea name="body" rows="5" required><?= h($_POST['body'] ?? '') ?></textarea>
            <label>Fichier (optionnel)</label>
            <input type="file" name="attachment">
            <label>Cours (requis pour les messages publics)</label>
            <select name="course_id">
                <option value="">-- Choisir un cours --</option>
                <?php foreach ($courses as $course): ?>
                    <option value="<?= $course['id'] ?>" <?= isset($_POST['course_id']) && $_POST['course_id'] == $course['id'] ? 'selected' : '' ?>>
                        <?= h($course['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Envoyer</button>
        </form>
    <?php endif; ?>
</div>
<div class="card">
    <h3>Boîte de réception</h3>
    <?php if (empty($inbox)): ?>
        <p>Aucun message trouvé.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr><th>Date</th><th>Expéditeur</th><th>Destinataire</th><th>Objet</th><th>Type</th><th>Pièce jointe</th></tr>
            </thead>
            <tbody>
                <?php foreach ($inbox as $message): ?>
                    <tr>
                        <td><?= h($message['created_at']) ?></td>
                        <td><?= h($message['sender_username'] ?: 'Système') ?></td>
                        <td><?= h($message['receiver_username'] ?: 'Public') ?></td>
                        <td><?= h($message['subject']) ?></td>
                        <td>
                            <?php if ($message['is_wall']): ?>Mur<?php elseif ($message['is_public']): ?>Public<?php elseif ($message['is_confidential']): ?>Confidentiel<?php else: ?>Privé<?php endif; ?>
                        </td>
                        <td><?= $message['attachment_path'] ? '<a href="uploads/' . h($message['attachment_path']) . '" target="_blank">Télécharger</a>' : '—' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/footer.php'; ?>
