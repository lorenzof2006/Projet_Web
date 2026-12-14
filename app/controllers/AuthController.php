<?php

class AuthController extends Controller
{
    public function signup()
    {
        $erreurs = [];
        $username = '';

        if ($this->estPost()) {
            $this->verifierCsrf();
            $username = trim($_POST['username'] ?? '');
            $mdp = $_POST['password'] ?? '';
            $mdp2 = $_POST['password2'] ?? '';
            $users = new User();

            if (!preg_match('/^[A-Za-z0-9_-]{3,30}$/', $username)) {
                $erreurs[] = "Le nom d'utilisateur doit faire 3 à 30 caractères (lettres, chiffres, _ ou -).";
            }
            if (strlen($mdp) < 8) {
                $erreurs[] = 'Le mot de passe doit faire au moins 8 caractères.';
            }
            if ($mdp !== $mdp2) {
                $erreurs[] = 'Les deux mots de passe ne sont pas identiques.';
            }
            if (!$erreurs && $users->trouverParNom($username)) {
                $erreurs[] = "Ce nom d'utilisateur est déjà pris.";
            }

            if (!$erreurs) {
                $id = $users->creer($username, $mdp);
                session_regenerate_id(true);
                $_SESSION['user_id'] = $id;
                message("Bienvenue $username !");
                $this->rediriger('index.php');
            }
        }

        $this->afficher('auth/inscription', ['erreurs' => $erreurs, 'username' => $username]);
    }

    public function login()
    {
        $erreur = '';
        $username = '';

        if ($this->estPost()) {
            $this->verifierCsrf();
            $username = trim($_POST['username'] ?? '');
            $u = (new User())->verifierIdentifiants($username, $_POST['password'] ?? '');

            if ($u) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $u['id'];
                message('Tu es connecté.');
                $this->rediriger('index.php');
            }
            $erreur = "Nom d'utilisateur ou mot de passe incorrect.";
        }

        $this->afficher('auth/connexion', ['erreur' => $erreur, 'username' => $username]);
    }

    public function logout()
    {
        if ($this->estPost()) {
            $this->verifierCsrf();
            $_SESSION = [];
            session_regenerate_id(true);
            message('Tu es déconnecté.');
        }
        $this->rediriger('index.php');
    }
}
