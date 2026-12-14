<?php

class PostController extends Controller
{
    public function index()
    {
        $tri  = ($_GET['tri'] ?? 'top') === 'new' ? 'new' : 'top';
        $tag  = trim($_GET['tag'] ?? '');
        $user = trim($_GET['user'] ?? '');

        $titre = 'Publications';
        if ($tag !== '') {
            $titre = 'Tag : ' . $tag;
        }
        if ($user !== '') {
            $titre = 'Publications de ' . $user;
        }

        $posts = (new Post())->lister($tri, $tag, $user);
        $modeleTag = new Tag();

        $moi = $this->utilisateur();

        $this->afficher('posts/liste', [
            'titre'        => $titre,
            'tri'          => $tri,
            'tag'          => $tag,
            'user'         => $user,
            'posts'        => $posts,
            'tagsParPost'  => $modeleTag->pourPublications(array_column($posts, 'id')),
            'tousLesTags'  => $modeleTag->tousAvecCompte(),
            'mesVotes'     => $moi ? (new Vote())->idsVotesPar($moi['id']) : [],
        ]);
    }

    public function create()
    {
        $moi = $this->exigerConnexion();

        $erreurs = [];
        $form = ['title' => '', 'url' => '', 'description' => '', 'tags' => ''];

        if ($this->estPost()) {
            $this->verifierCsrf();
            foreach ($form as $champ => $_) {
                $form[$champ] = trim($_POST[$champ] ?? '');
            }

            if ($form['title'] === '' || mb_strlen($form['title']) > 200) {
                $erreurs[] = 'Le titre est obligatoire (200 caractères max).';
            }
            
            if (!filter_var($form['url'], FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $form['url'])) {
                $erreurs[] = 'Le lien doit être une adresse valide commençant par http:// ou https://';
            }

            if (!$erreurs) {
                $db = Database::connexion();
                $db->beginTransaction();
                $postId = (new Post())->creer($moi['id'], $form['title'], $form['url'], $form['description']);
                (new Tag())->associer($postId, $form['tags']);
                $db->commit();

                message('Publication ajoutée !');
                $this->rediriger('index.php');
            }
        }

        $this->afficher('posts/nouveau', ['erreurs' => $erreurs, 'form' => $form]);
    }

    public function delete()
    {
        $moi = $this->exigerConnexion();
        if ($this->estPost()) {
            $this->verifierCsrf();
            if ((new Post())->supprimer((int) ($_POST['post_id'] ?? 0), $moi['id'])) {
                message('Publication supprimée.');
            }
        }
        $this->rediriger('index.php');
    }
}
