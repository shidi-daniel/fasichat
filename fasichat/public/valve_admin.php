<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$u = Session::requireRole('apparitaire');

$msg = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (($_POST['action'] ?? '') === 'creer') {
            Valve::publier($u, trim($_POST['titre']), trim($_POST['contenu']),
                $_POST['date_expiration'] ?: null);
            $msg = "Annonce publiée.";
        } elseif (($_POST['action'] ?? '') === 'supprimer') {
            Valve::supprimer($u, (int)$_POST['id']);
            $msg = "Annonce supprimée.";
        }
    } catch (Throwable $e) { $msg = $e->getMessage(); }
}
$annonces = Valve::lister();
?>
<?php require __DIR__ . '/../includes/header.php'; ?>
<h1>✏️ Gestion du Valve</h1>
<?php if ($msg): ?><div class="alert alert-ok"><?= e($msg) ?></div><?php endif; ?>

<div class="card">
  <h2>Nouvelle annonce</h2>
  <form method="post">
    <input type="hidden" name="action" value="creer">
    <label>Titre</label><input name="titre" required maxlength="200">
    <label>Contenu</label><textarea name="contenu" required></textarea>
    <label>Date d'expiration (optionnelle)</label>
    <input type="date" name="date_expiration">
    <button type="submit">Publier</button>
  </form>
</div>

<h2>Annonces actuelles</h2>
<?php foreach ($annonces as $a): ?>
  <div class="card">
    <h3><?= e($a['titre']) ?></h3>
    <p style="white-space:pre-wrap;"><?= e($a['contenu']) ?></p>
    <form method="post" style="display:inline">
      <input type="hidden" name="action" value="supprimer">
      <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
      <button class="btn-danger" onclick="return confirm('Supprimer ?')">Supprimer</button>
    </form>
  </div>
<?php endforeach; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
