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

if ($estConnecteComptable) {
    $action = filter_input(INPUT_GET, 'action', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    include_once PATH_VIEWS . 'v_enteteComptable.php';
    switch ($action) {
        case 'selectionnerVisiteur':
            $lesVisiteurs = $pdo->getVisiteurs();
            include PATH_VIEWS . 'v_listeVisiteur.php';

        case 'voirEtatFrais':

    }

} else {
    include PATH_VIEWS . 'v_connexion.php';
}
