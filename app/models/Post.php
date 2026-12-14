<?php

class Post
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connexion();
    }

    public function lister($tri, $tag = '', $username = '')
    {
        $where = [];
        $params = [];

        if ($tag !== '') {
            $where[] = 'p.id IN (SELECT pt.post_id FROM post_tags pt JOIN tags t ON t.id = pt.tag_id WHERE t.name = ?)';
            $params[] = $tag;
        }
        if ($username !== '') {
            $where[] = 'u.username = ?';
            $params[] = $username;
        }

        $sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';
        $sqlOrder = $tri === 'new'
            ? 'ORDER BY p.created_at DESC, p.id DESC'
            : 'ORDER BY nb_votes DESC, p.created_at DESC, p.id DESC';

        $req = $this->db->prepare("
            SELECT p.*, u.username,
                   (SELECT COUNT(*) FROM votes v WHERE v.post_id = p.id) AS nb_votes
            FROM posts p
            JOIN users u ON u.id = p.user_id
            $sqlWhere
            $sqlOrder
        ");
        $req->execute($params);
        return $req->fetchAll();
    }

    public function creer($userId, $titre, $url, $description)
    {
        $req = $this->db->prepare('INSERT INTO posts (user_id, title, url, description) VALUES (?, ?, ?, ?)');
        $req->execute([$userId, $titre, $url, $description]);
        return $this->db->lastInsertId();
    }

    public function existe($id)
    {
        $req = $this->db->prepare('SELECT 1 FROM posts WHERE id = ?');
        $req->execute([$id]);
        return (bool) $req->fetch();
    }

    public function supprimer($id, $userId)
    {
        $req = $this->db->prepare('DELETE FROM posts WHERE id = ? AND user_id = ?');
        $req->execute([$id, $userId]);
        return $req->rowCount() > 0;
    }
}
