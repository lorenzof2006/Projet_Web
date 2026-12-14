<?php

$lienTri = function ($valeur) {
    $q = $_GET;
    $q['tri'] = $valeur;
    return 'index.php?' . http_build_query($q);
};
?>
<h1><?= e($titre) ?></h1>

<div class="onglets">
  <a href="<?= e($lienTri('top')) ?>" class="<?= $tri === 'top' ? 'actif' : '' ?>">Populaires</a>
  <a href="<?= e($lienTri('new')) ?>" class="<?= $tri === 'new' ? 'actif' : '' ?>">Récentes</a>
</div>

<div class="liste-tags">
  <?php if ($tousLesTags || $tag !== '' || $user !== ''): ?>
    <a href="index.php" class="tag <?= ($tag === '' && $user === '') ? 'actif' : '' ?>">Tous</a>
  <?php endif; ?>
  <?php foreach ($tousLesTags as $t): ?>
    <a href="index.php?tag=<?= urlencode($t['name']) ?>" class="tag <?= $t['name'] === $tag ? 'actif' : '' ?>">
      <?= e($t['name']) ?> <span class="nb"><?= (int) $t['nb'] ?></span>
    </a>
  <?php endforeach; ?>
</div>

<?php if (!$posts): ?>
  <p class="vide">Aucune publication pour l'instant.</p>
<?php endif; ?>

<?php foreach ($posts as $post): ?>
  <div class="post">
    <div class="vote">
      <?php if ($moi): ?>
        <form method="post" action="index.php?page=voter">
          <?= champ_csrf() ?>
          <input type="hidden" name="post_id" value="<?= (int) $post['id'] ?>">
          <input type="hidden" name="retour" value="<?= e('index.php?' . http_build_query($_GET)) ?>">
          <?php if (isset($mesVotes[$post['id']])): ?>
            <button type="submit" class="fleche deja" title="Retirer mon vote">▲</button>
          <?php else: ?>
            <button type="submit" class="fleche" title="Voter">▲</button>
          <?php endif; ?>
        </form>
      <?php else: ?>
        <a href="index.php?page=connexion" class="fleche" title="Connecte-toi pour voter">▲</a>
      <?php endif; ?>
      <span class="nb-votes"><?= (int) $post['nb_votes'] ?></span>
    </div>

    <div class="contenu">
      <a class="titre" href="<?= e($post['url']) ?>" target="_blank" rel="noopener"><?= e($post['title']) ?></a>
      <span class="domaine">(<?= e(parse_url($post['url'], PHP_URL_HOST)) ?>)</span>

      <?php if ($post['description'] !== ''): ?>
        <p class="description"><?= nl2br(e($post['description'])) ?></p>
      <?php endif; ?>

      <div class="infos">
        par <a href="index.php?user=<?= urlencode($post['username']) ?>"><?= e($post['username']) ?></a>
        · le <?= e(date('d/m/Y à H:i', strtotime($post['created_at']))) ?>
        <?php foreach ($tagsParPost[$post['id']] ?? [] as $nom): ?>
          <a href="index.php?tag=<?= urlencode($nom) ?>" class="tag petit-tag"><?= e($nom) ?></a>
        <?php endforeach; ?>

        <?php if ($moi && $moi['id'] == $post['user_id']): ?>
          <form class="inline supprimer" method="post" action="index.php?page=supprimer">
            <?= champ_csrf() ?>
            <input type="hidden" name="post_id" value="<?= (int) $post['id'] ?>">
            <button type="submit" class="lien-danger">supprimer</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
<?php endforeach; ?>

<?php if (!$moi): ?>
  <p class="vide"><a href="index.php?page=connexion">Connecte-toi</a> pour publier et voter.</p>
<?php endif; ?>
