<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$erreur = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pwd   = $_POST['password'] ?? '';
    try {
        $user = Utilisateur::authentifier($email, $pwd);
        if ($user) {
            Session::login($user);
            header('Location: index.php'); exit;
        }
        $erreur = "Identifiants invalides.";
    } catch (RuntimeException $exception) {
        $erreur = "Erreur de configuration de la base de données : " . $exception->getMessage();
    } catch (PDOException $exception) {
        $erreur = "Erreur de base de données : " . $exception->getMessage();
    }
}
?>
<?php require __DIR__ . '/../includes/header.php'; ?>
<div class="card" style="max-width:420px;margin:3rem auto;">
  <h1>Connexion</h1>
  <?php if ($erreur): ?><div class="alert alert-error"><?= e($erreur) ?></div><?php endif; ?>
  <form method="post">
    <label>Email</label>
    <input type="email" name="email" required>
    <label>Mot de passe</label>
    <input type="password" name="password" required>
    <button type="submit">Se connecter</button>
  </form>
  <p style="margin-top:1rem;font-size:.85rem;color:#666;">
    Comptes de test (mdp : <code>password</code>) :<br>
    doyen@fasichat.bf · vicedoyen@fasichat.bf · apparitaire@fasichat.bf<br>
    enseignant@fasichat.bf · assistant@fasichat.bf · etudiant@fasichat.bf
  </p>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
