<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$u = Session::requireLogin();

if (!($u instanceof Convocable)) {
    http_response_code(403); exit("Accès refusé : réservé au Doyen et au Vice-Doyen.");
}

$msg = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $u->convoquer(
            trim($_POST['objet']),
            $_POST['date_reunion'],
            trim($_POST['lieu']),
            trim($_POST['message']) ?: null
        );
        $msg = "Convocation envoyée à tous les enseignants et assistants.";
    } catch (Throwable $e) { $msg = "Erreur : " . $e->getMessage(); }
}
?>
<?php require __DIR__ . '/../includes/header.php'; ?>
<h1>📅 Convoquer une réunion</h1>
<?php if ($msg): ?><div class="alert alert-ok"><?= e($msg) ?></div><?php endif; ?>
<div class="card">
  <form method="post">
    <label>Objet de la réunion *</label>
    <input name="objet" required maxlength="200">
    <label>Date et heure *</label>
    <input type="datetime-local" name="date_reunion" required>
    <label>Lieu / lien en ligne *</label>
    <input name="lieu" required>
    <label>Message explicatif (facultatif)</label>
    <textarea name="message"></textarea>
    <button type="submit">Envoyer la convocation</button>
  </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
