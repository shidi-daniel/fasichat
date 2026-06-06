<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$u = Session::requireRole('enseignant', 'assistant');
$convs = Convocation::recuesPar($u->getId());
?>
<?php require __DIR__ . '/../includes/header.php'; ?>
<h1>📨 Convocations reçues</h1>
<?php if (!$convs): ?>
  <p>Aucune convocation pour le moment.</p>
<?php else: foreach ($convs as $c): ?>
  <div class="msg convocation">
    <div class="meta">
      Émis par <?= e($c['prenom'].' '.$c['nom']) ?>
      (<?= e(ucfirst(str_replace('_',' ', $c['emetteur_role']))) ?>)
      le <?= e($c['created_at']) ?>
    </div>
    <h3><?= e($c['objet']) ?></h3>
    <p><strong>Date :</strong> <?= e($c['date_reunion']) ?></p>
    <p><strong>Lieu :</strong> <?= e($c['lieu']) ?></p>
    <?php if ($c['message']): ?>
      <p style="margin-top:.6rem;white-space:pre-wrap;"><?= e($c['message']) ?></p>
    <?php endif; ?>
  </div>
<?php endforeach; endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
