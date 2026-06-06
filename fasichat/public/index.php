<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$u = Session::requireLogin();
?>
<?php require __DIR__ . '/../includes/header.php'; ?>
<h1>Bienvenue, <?= e($u->getNomComplet()) ?></h1>
<p>Vous êtes connecté en tant que <span class="role-badge"><?= e($u->getRoleLabel()) ?></span></p>

<div class="card">
  <h2>Vos accès</h2>
  <ul style="margin-left:1.2rem;line-height:2;">
    <li><a href="valve.php">📌 Consulter le Valve</a> (officielles)</li>
    <?php if ($u instanceof Etudiant): ?>
      <li><a href="messages.php">💬 Messagerie privée et publique</a></li>
    <?php endif; ?>
    <?php if ($u instanceof Enseignant): ?>
      <li><a href="dashboard_enseignant.php">🎓 Tableau de bord enseignant</a></li>
      <li><a href="convocations.php">📨 Mes convocations reçues</a></li>
    <?php endif; ?>
    <?php if ($u instanceof Convocable): ?>
      <li><a href="convoquer.php">📅 Convoquer une réunion</a></li>
    <?php endif; ?>
    <?php if ($u instanceof Apparitaire): ?>
      <li><a href="valve_admin.php">✏️ Gérer les annonces du Valve</a></li>
    <?php endif; ?>
  </ul>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
