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

        case 'mettreEnPaiement':
            $idVisiteur = filter_input(INPUT_POST, 'lstVisiteurs', FILTER_SANITIZE_SPECIAL_CHARS);
            $mois = filter_input(INPUT_POST, 'lstMois', FILTER_SANITIZE_SPECIAL_CHARS);
            $recherche = trim(filter_input(INPUT_POST, 'recherche', FILTER_DEFAULT) ?? '');
            $pdo->majEtatFicheFrais($idVisiteur, $mois, 'MP');
            $lesFichesValidees = $pdo->getFichesValidees($recherche);
            include PATH_VIEWS . 'v_listeFichesValidees.php';
            break;
        case 'detailFiche':
            $idVisiteur = filter_input(INPUT_GET, 'lstVisiteurs', FILTER_SANITIZE_SPECIAL_CHARS);
            $leMois = filter_input(INPUT_GET, 'lstMois', FILTER_SANITIZE_SPECIAL_CHARS);
            $recherche = trim(filter_input(INPUT_GET, 'recherche', FILTER_DEFAULT) ?? '');
            $leVisiteur = $pdo->getNomPrenomVisiteur($idVisiteur);
            $lesFraisHorsForfait = $pdo->getLesFraisHorsForfait($idVisiteur, $leMois);
            $lesFraisForfait = $pdo->getLesFraisForfait($idVisiteur, $leMois);
            $lesInfosFicheFrais = $pdo->getLesInfosFicheFrais($idVisiteur, $leMois);
            $numAnnee = substr($leMois, 0, 4);
            $numMois = substr($leMois, 4, 2);
            $libEtat = $lesInfosFicheFrais['libEtat'];
            $montantValide = $lesInfosFicheFrais['montantValide'];
            $nbJustificatifs = $lesInfosFicheFrais['nbJustificatifs'];
            $dateModif = Utilitaires::dateAnglaisVersFrancais($lesInfosFicheFrais['dateModif']);
            include PATH_VIEWS . 'v_detailFiche.php';
            break;
    }
} else {
    include PATH_VIEWS . 'v_connexion.php';
}