<h1>Inscription</h1>

<?php foreach ($erreurs as $err): ?>
  <p class="erreur"><?= e($err) ?></p>
<?php endforeach; ?>

<form method="post" action="index.php?page=inscription" class="carte formulaire">
  <?= champ_csrf() ?>
  <label>Nom d'utilisateur <input name="username" value="<?= e($username) ?>" required></label>
  <label>Mot de passe <input type="password" name="password" required></label>
  <label>Confirmer le mot de passe <input type="password" name="password2" required></label>
  <p><button type="submit" class="bouton">Créer mon compte</button></p>
</form>
