<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$u = Session::requireLogin();

$contacts = [];
if ($u instanceof Etudiant) {
    $contacts = $u->camarades();
}

$peerId = isset($_GET['peer']) ? (int)$_GET['peer'] : 0;
$peer = $peerId ? Utilisateur::findById($peerId) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $peer) {
    $contenu = trim($_POST['contenu'] ?? '');
    if ($contenu !== '') {
        MessagePrive::envoyer($u->getId(), $peer->getId(), $contenu);
        header("Location: messages.php?peer={$peer->getId()}"); exit;
    }
}

$conv = $peer ? MessagePrive::conversation($u->getId(), $peer->getId()) : [];
?>
<?php require __DIR__ . '/../includes/header.php'; ?>
<h1>💬 Messagerie</h1>
<div style="display:grid;grid-template-columns:240px 1fr;gap:1rem;">
  <div class="card">
    <h3>Contacts</h3>
    <?php foreach ($contacts as $c): ?>
      <p><a href="?peer=<?= $c->getId() ?>"><?= e($c->getNomComplet()) ?></a></p>
    <?php endforeach; ?>
    <?php if (!$contacts): ?><p style="font-size:.85rem;color:#888;">Aucun contact.</p><?php endif; ?>
  </div>
  <div>
    <?php if ($peer): ?>
      <div class="card">
        <h3>Conversation avec <?= e($peer->getNomComplet()) ?></h3>
        <?php foreach ($conv as $m): ?>
          <div class="msg <?= $m['expediteur_id'] == $u->getId() ? 'mine' : '' ?>">
            <div class="meta"><?= e($m['prenom'].' '.$m['nom']) ?> — <?= e($m['created_at']) ?></div>
            <?= nl2br(e($m['contenu'])) ?>
          </div>
        <?php endforeach; ?>
        <form method="post">
          <textarea name="contenu" placeholder="Votre message..." required></textarea>
          <button type="submit">Envoyer</button>
        </form>
      </div>
    <?php else: ?>
      <p>Sélectionnez un contact pour commencer une conversation.</p>
    <?php endif; ?>
  </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
