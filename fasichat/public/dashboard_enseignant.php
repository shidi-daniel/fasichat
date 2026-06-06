<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$u = Session::requireRole('enseignant', 'assistant');

$cours     = $u->mesCours();
$etudiants = $u->mesEtudiants();

$msg = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        MurPedagogique::publier($u, (int)$_POST['cours_id'], trim($_POST['contenu']));
        $msg = "Publication ajoutée au mur.";
    } catch (Throwable $ex) { $msg = $ex->getMessage(); }
}
?>
<?php require __DIR__ . '/../includes/header.php'; ?>
<h1>🎓 Tableau de bord</h1>
<?php if ($msg): ?><div class="alert alert-ok"><?= e($msg) ?></div><?php endif; ?>

<div class="card">
  <h2>Mes cours</h2>
  <?php if (!$cours): ?>
    <p>Aucun cours affecté.</p>
  <?php else: ?>
    <table>
      <tr><th>Code</th><th>Intitulé</th><th>Mur</th></tr>
      <?php foreach ($cours as $c): ?>
        <tr>
          <td><?= e($c['code']) ?></td>
          <td><?= e($c['intitule']) ?></td>
          <td>
            <details>
              <summary>Voir le mur (<?= count(MurPedagogique::pourCours((int)$c['id'])) ?>)</summary>
              <?php foreach (MurPedagogique::pourCours((int)$c['id']) as $m): ?>
                <div class="msg">
                  <div class="meta"><?= e($m['prenom'].' '.$m['nom']) ?> — <?= e($m['created_at']) ?></div>
                  <?= nl2br(e($m['contenu'])) ?>
                </div>
              <?php endforeach; ?>
            </details>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
</div>

<?php if ($cours): ?>
<div class="card">
  <h2>Publier sur un mur pédagogique</h2>
  <form method="post">
    <label>Cours</label>
    <select name="cours_id" required>
      <?php foreach ($cours as $c): ?>
        <option value="<?= (int)$c['id'] ?>"><?= e($c['code'].' — '.$c['intitule']) ?></option>
      <?php endforeach; ?>
    </select>
    <label>Question / annonce</label>
    <textarea name="contenu" required></textarea>
    <button type="submit">Publier</button>
  </form>
</div>
<?php endif; ?>

<div class="card">
  <h2>Mes étudiants</h2>
  <?php if (!$etudiants): ?>
    <p>Aucun étudiant affilié à vos cours.</p>
  <?php else: ?>
    <table>
      <tr><th>Nom complet</th><th>Email</th></tr>
      <?php foreach ($etudiants as $etu): ?>
        <tr>
          <td><?= e($etu->getNomComplet()) ?></td>
          <td><?= e($etu->getEmail()) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
