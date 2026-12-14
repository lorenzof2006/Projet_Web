<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Réseau d'infos</title>
  <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
  <nav>
    <a href="index.php" class="logo">▲ Réseau d'infos</a>
    <span class="espace"></span>
    <?php if ($moi): ?>
      <a href="index.php?page=publier" class="bouton">+ Publier</a>
      <a href="index.php?user=<?= urlencode($moi['username']) ?>">Mes publications</a>
      <span class="moi"><?= e($moi['username']) ?></span>
      <form class="inline" method="post" action="index.php?page=deconnexion">
        <?= champ_csrf() ?><button type="submit" class="lien">Déconnexion</button>
      </form>
    <?php else: ?>
      <a href="index.php?page=connexion">Connexion</a>
      <a href="index.php?page=inscription" class="bouton">Inscription</a>
    <?php endif; ?>
  </nav>

  <main>
  <?php if (!empty($_SESSION['message'])): ?>
    <p class="message"><?= e($_SESSION['message']) ?></p>
    <?php unset($_SESSION['message']); ?>
  <?php endif; ?>
