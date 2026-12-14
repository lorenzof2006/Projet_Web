<?php

class Tag
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connexion();
    }

    public function tousAvecCompte()
    {
        return $this->db->query('
            SELECT t.name, COUNT(pt.post_id) AS nb
            FROM tags t JOIN post_tags pt ON pt.tag_id = t.id
            GROUP BY t.id, t.name
            ORDER BY t.name
        ')->fetchAll();
    }

    public function pourPublications($postIds)
    {
        if (!$postIds) {
            return [];
        }
        $places = implode(',', array_fill(0, count($postIds), '?'));
        $req = $this->db->prepare("
            SELECT pt.post_id, t.name FROM post_tags pt JOIN tags t ON t.id = pt.tag_id
            WHERE pt.post_id IN ($places) ORDER BY t.name
        ");
        $req->execute($postIds);

        $resultat = [];
        foreach ($req->fetchAll() as $ligne) {
            $resultat[$ligne['post_id']][] = $ligne['name'];
        }
        return $resultat;
    }

    public function associer($postId, $texte)
    {
        $ajout = $this->db->prepare('INSERT IGNORE INTO tags (name) VALUES (?)');
        $cherche = $this->db->prepare('SELECT id FROM tags WHERE name = ?');
        $lien = $this->db->prepare('INSERT IGNORE INTO post_tags (post_id, tag_id) VALUES (?, ?)');

        foreach (explode(',', $texte) as $nom) {
            $nom = mb_substr(mb_strtolower(trim($nom)), 0, 50);
            if ($nom === '') {
                continue;
            }
            $ajout->execute([$nom]);
            $cherche->execute([$nom]);
            $lien->execute([$postId, $cherche->fetchColumn()]);
        }
    }
}
