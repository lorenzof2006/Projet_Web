<?php
class VoteController extends Controller
{
    public function toggle()
    {
        $moi = $this->exigerConnexion();

        if ($this->estPost()) {
            $this->verifierCsrf();
            $postId = (int) ($_POST['post_id'] ?? 0);
            if ((new Post())->existe($postId)) {
                (new Vote())->basculer($moi['id'], $postId);
            }
        }

        $this->rediriger($_POST['retour'] ?? 'index.php');
    }
}
