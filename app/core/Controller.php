<?php

class Controller
{
    protected function afficher($vue, $donnees = [])
    {
        $donnees['moi'] = $this->utilisateur();
        extract($donnees);
        require __DIR__ . '/../views/layout/haut.php';
        require __DIR__ . "/../views/$vue.php";
        require __DIR__ . '/../views/layout/bas.php';
    }

    protected function utilisateur()
    {
        if (empty($_SESSION['user_id'])) {
            return null;
        }
        return (new User())->trouverParId($_SESSION['user_id']);
    }

    protected function exigerConnexion()
    {
        $moi = $this->utilisateur();
        if (!$moi) {
            $this->rediriger('index.php?page=connexion');
        }
        return $moi;
    }

    protected function estPost()
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function verifierCsrf()
    {
        if (($_POST['csrf'] ?? '') !== jeton_csrf()) {
            http_response_code(400);
            exit('Requête invalide (jeton CSRF).');
        }
    }

    protected function rediriger($cible = 'index.php')
    {
        if (!preg_match('#^index\.php(\?\S*)?$#', $cible)) {
            $cible = 'index.php';
        }
        header('Location: ' . $cible);
        exit;
    }
}
