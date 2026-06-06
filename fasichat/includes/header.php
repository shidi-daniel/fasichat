<?php $u = Session::user(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>FasiChat Classroom</title>
<link rel="stylesheet" href="/fasichat/public/assets/css/style.css">
</head>
<body>
<header class="topbar">
  <div class="brand"><a href="/fasichat/public/index.php">FasiChat Classroom</a></div>
  <?php if ($u): ?>
    <nav>
      <a href="/fasichat/public/index.php">Accueil</a>
      <a href="/fasichat/public/valve.php">Valve</a>
      <?php if ($u instanceof Etudiant): ?>
        <a href="/fasichat/public/messages.php">Messages</a>
      <?php endif; ?>
      <?php if ($u instanceof Enseignant): ?>
        <a href="/fasichat/public/dashboard_enseignant.php">Tableau de bord</a>
        <a href="/fasichat/public/convocations.php">Convocations</a>
      <?php endif; ?>
      <?php if ($u instanceof Convocable): ?>
        <a href="/fasichat/public/convoquer.php">Convoquer une réunion</a>
      <?php endif; ?>
      <span class="user">👤 <?= e($u->getNomComplet()) ?> (<?= e($u->getRoleLabel()) ?>)</span>
      <a href="/fasichat/public/logout.php" class="logout">Déconnexion</a>
    </nav>
  <?php endif; ?>
</header>
<main class="container">
