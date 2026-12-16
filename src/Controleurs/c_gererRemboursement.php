<?php

/**
 * Gestion de l'accueil
 *
 * PHP Version 8
 *
 * @category  PPE
 * @package   GSB
 * @author    Réseau CERTA <contact@reseaucerta.org>
 * @author    José GIL <jgil@ac-nice.fr>
 * @copyright 2026 Réseau CERTA
 * @license   Réseau CERTA
 * @version   GIT: <0>
 * @link      http://www.reseaucerta.org Contexte « Laboratoire GSB »
 */

use Outils\Utilitaires;

if ($estConnecteComptable) {
    $action = filter_input(INPUT_GET, 'action', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    include_once PATH_VIEWS . 'v_enteteComptable.php';
    switch ($action) {
        case 'listerFichesValidees':
            $recherche = trim(filter_input(INPUT_GET, 'recherche', FILTER_DEFAULT) ?? '');
            $lesFichesValidees = $pdo->getFichesValidees($recherche);
            include PATH_VIEWS . 'v_listeFichesValidees.php';
            break;

        case 'rembourserFiche':
            $idVisiteur = filter_input(INPUT_POST, 'lstVisiteurs', FILTER_SANITIZE_SPECIAL_CHARS);
            $mois = filter_input(INPUT_POST, 'lstMois', FILTER_SANITIZE_SPECIAL_CHARS);
            $recherche = trim(filter_input(INPUT_POST, 'recherche', FILTER_DEFAULT) ?? '');
            $pdo->majEtatFicheFrais($idVisiteur, $mois, 'RB');
            $typeMessage = 'success';
            $message = 'Fiche remboursée';
            include PATH_VIEWS . 'v_message.php';
            $lesFichesValidees = $pdo->getFichesValidees($recherche);
            include PATH_VIEWS . 'v_listeFichesValidees.php';
            break;
    }
} else {
    include PATH_VIEWS . 'v_connexion.php';
}