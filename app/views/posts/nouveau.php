<h1>Publier un lien</h1>

<?php foreach ($erreurs as $err): ?>
  <p class="erreur"><?= e($err) ?></p>
<?php endforeach; ?>

<form method="post" action="index.php?page=publier" class="carte formulaire">
  <?= champ_csrf() ?>
  <label>Titre <input name="title" value="<?= e($form['title']) ?>" required></label>
  <label>Lien <input type="url" name="url" value="<?= e($form['url']) ?>" required></label>
  <label>Description (facultatif)
    <textarea name="description" rows="4"><?= e($form['description']) ?></textarea>
  </label>
  <label>Tags <input name="tags" value="<?= e($form['tags']) ?>"></label>
  <span class="petit">Séparés par des virgules, ex : php, web, outils</span>
  <p><button type="submit" class="bouton">Publier</button></p>
</form>
