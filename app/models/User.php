<?php

class User
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connexion();
    }

    public function trouverParId($id)
    {
        $req = $this->db->prepare('SELECT id, username FROM users WHERE id = ?');
        $req->execute([$id]);
        return $req->fetch() ?: null;
    }

    public function trouverParNom($username)
    {
        $req = $this->db->prepare('SELECT * FROM users WHERE username = ?');
        $req->execute([$username]);
        return $req->fetch() ?: null;
    }

    public function creer($username, $motDePasse)
    {
        $req = $this->db->prepare('INSERT INTO users (username, password_hash) VALUES (?, ?)');
        $req->execute([$username, password_hash($motDePasse, PASSWORD_DEFAULT)]);
        return $this->db->lastInsertId();
    }

    public function verifierIdentifiants($username, $motDePasse)
    {
        $u = $this->trouverParNom($username);
        if ($u && password_verify($motDePasse, $u['password_hash'])) {
            return $u;
        }
        return null;
    }
}
