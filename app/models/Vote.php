<?php

class Vote
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connexion();
    }

    public function basculer($userId, $postId)
    {
        $req = $this->db->prepare('SELECT 1 FROM votes WHERE user_id = ? AND post_id = ?');
        $req->execute([$userId, $postId]);

        if ($req->fetch()) {
            $this->db->prepare('DELETE FROM votes WHERE user_id = ? AND post_id = ?')
                     ->execute([$userId, $postId]);
        } else {
            $this->db->prepare('INSERT IGNORE INTO votes (user_id, post_id) VALUES (?, ?)')
                     ->execute([$userId, $postId]);
        }
    }

    public function idsVotesPar($userId)
    {
        $req = $this->db->prepare('SELECT post_id FROM votes WHERE user_id = ?');
        $req->execute([$userId]);
        return array_fill_keys($req->fetchAll(PDO::FETCH_COLUMN), true);
    }
}
