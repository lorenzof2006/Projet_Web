<?php
// Petites fonctions utilisées un peu partout (surtout dans les vues).

// Échappe le texte avant de l'afficher (protection contre le XSS)
function e($texte) {
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

// Jeton anti-CSRF : chaque formulaire l'envoie, on vérifie qu'il correspond
function jeton_csrf() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function champ_csrf() {
    return '<input type="hidden" name="csrf" value="' . e(jeton_csrf()) . '">';
}

// Message affiché une seule fois sur la page suivante
function message($texte) {
    $_SESSION['message'] = $texte;
}
