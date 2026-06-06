<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Session::requireLogin();
$annonces = Valve::lister();
?>
<?php require __DIR__ . '/../includes/header.php'; ?>
<h1>📌 Valve — Annonces officielles</h1>
<?php if (!$annonces): ?>
  <p>Aucune annonce pour le moment.</p>
<?php else: foreach ($annonces as $a): ?>
  <div class="card">
    <h3><?= e($a['titre']) ?></h3>
    <p style="white-space:pre-wrap;"><?= e($a['contenu']) ?></p>
    <p style="font-size:.8rem;color:#888;margin-top:.8rem;">
      Publié le <?= e($a['date_publication']) ?> par <?= e($a['prenom'].' '.$a['nom']) ?>
      <?php if ($a['date_expiration']): ?>— expire le <?= e($a['date_expiration']) ?><?php endif; ?>
    </p>
  </div>
<?php endforeach; endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
