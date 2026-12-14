<h1>Connexion</h1>

<?php if ($erreur): ?><p class="erreur"><?= e($erreur) ?></p><?php endif; ?>

<form method="post" action="index.php?page=connexion" class="carte formulaire">
  <?= champ_csrf() ?>
  <label>Nom d'utilisateur <input name="username" value="<?= e($username) ?>" required></label>
  <label>Mot de passe <input type="password" name="password" required></label>
  <p><button type="submit" class="bouton">Se connecter</button></p>
</form>
<p>Pas de compte ? <a href="index.php?page=inscription">Inscris-toi</a>.</p>
