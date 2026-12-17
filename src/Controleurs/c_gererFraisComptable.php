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
        case 'selectionnerVisiteur':
            $lesVisiteurs = $pdo->getVisiteurs();
            $lesCles = array_keys($lesVisiteurs);
            $visiteurASelectionner = $lesCles[0];
            include PATH_VIEWS . 'v_listeVisiteur.php';
            include PATH_VIEWS . 'v_listeMoisVF.php';
            break;
        case 'selectionnerMois':
            $lesVisiteurs = $pdo->getVisiteurs();
            $idVisiteur = filter_input(INPUT_POST, 'lstVisiteurs', FILTER_SANITIZE_SPECIAL_CHARS);
            $visiteurASelectionner = $idVisiteur;
            include PATH_VIEWS . 'v_listeVisiteur.php';
            $lesMois = $pdo->getLesMoisDisponibles($idVisiteur, true);
            $lesCles = array_keys($lesMois);
            $moisASelectionner = $lesCles[0];
            include PATH_VIEWS . 'v_listeMoisVF.php';
            break;
        case 'afficherFiche':
            $lesVisiteurs = $pdo->getVisiteurs();
            $idVisiteur = filter_input(INPUT_POST, 'lstVisiteurs', FILTER_SANITIZE_SPECIAL_CHARS);
            $visiteurASelectionner = $idVisiteur;
            include PATH_VIEWS . 'v_listeVisiteur.php';
            $lesMois = $pdo->getLesMoisDisponibles($idVisiteur, true);
            $mois = filter_input(INPUT_POST, 'lstMois', FILTER_SANITIZE_SPECIAL_CHARS);
            $moisASelectionner = $mois;
            include PATH_VIEWS . 'v_listeMoisVF.php';
            $lesFraisHorsForfait = $pdo->getLesFraisHorsForfait($idVisiteur, $moisASelectionner);
            $lesFraisForfait = $pdo->getLesFraisForfait($idVisiteur, $moisASelectionner);
            include PATH_VIEWS . 'v_listeFraisForfaitVF.php';
            include PATH_VIEWS . 'v_listeFraisHorsForfaitVF.php';
            break;
        case 'validerMajFraisForfait':
            $idVisiteur = filter_input(INPUT_POST, 'lstVisiteurs', FILTER_SANITIZE_SPECIAL_CHARS);
            $mois = filter_input(INPUT_POST, 'lstMois', FILTER_SANITIZE_SPECIAL_CHARS);
            $lesFrais = filter_input(INPUT_POST, 'lesFrais', FILTER_DEFAULT, FILTER_FORCE_ARRAY);
            $ficheCorrigee = false;

            if (Utilitaires::lesQteFraisValides($lesFrais)) {
                $pdo->majFraisForfait($idVisiteur, $mois, $lesFrais);
                $pdo->majMontantValide($idVisiteur, $mois);
                $ficheCorrigee = true;
            } else {
                Utilitaires::ajouterErreur('Les valeurs des frais doivent être numériques');
                include PATH_VIEWS . 'v_erreurs.php';
            }
            $lesVisiteurs = $pdo->getVisiteurs();
            $visiteurASelectionner = $idVisiteur;
            include PATH_VIEWS . 'v_listeVisiteur.php';
            $lesMois = $pdo->getLesMoisDisponibles($idVisiteur, true);
            $moisASelectionner = $mois;
            include PATH_VIEWS . 'v_listeMoisVF.php';
            $lesFraisHorsForfait = $pdo->getLesFraisHorsForfait($idVisiteur, $moisASelectionner);
            $lesFraisForfait = $pdo->getLesFraisForfait($idVisiteur, $moisASelectionner);            
            include PATH_VIEWS . 'v_listeFraisForfaitVF.php';
            include PATH_VIEWS . 'v_listeFraisHorsForfaitVF.php';
            break;
        case 'validerCreationFrais':
            $idVisiteur = filter_input(INPUT_POST, 'lstVisiteurs', FILTER_SANITIZE_SPECIAL_CHARS);
            $mois = filter_input(INPUT_POST, 'lstMois', FILTER_SANITIZE_SPECIAL_CHARS);
            $dateFrais = Utilitaires::dateAnglaisVersFrancais(
                filter_input(INPUT_POST, 'dateFrais', FILTER_SANITIZE_FULL_SPECIAL_CHARS)
            );
            $libelle = filter_input(INPUT_POST, 'libelle', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $montant = filter_input(INPUT_POST, 'montant', FILTER_VALIDATE_FLOAT);
            Utilitaires::valideInfosFrais($dateFrais, $libelle, $montant);
            if (Utilitaires::nbErreurs() != 0) {
                include PATH_VIEWS . 'v_erreurs.php';
            } else {
                $pdo->creeNouveauFraisHorsForfait($idVisiteur, $mois, $libelle, $dateFrais, $montant);
                $pdo->majMontantValide($idVisiteur, $mois);
            }
            $lesVisiteurs = $pdo->getVisiteurs();
            $visiteurASelectionner = $idVisiteur;
            include PATH_VIEWS . 'v_listeVisiteur.php';
            $lesMois = $pdo->getLesMoisDisponibles($idVisiteur, true);
            $moisASelectionner = $mois;
            include PATH_VIEWS . 'v_listeMoisVF.php';
            $lesFraisHorsForfait = $pdo->getLesFraisHorsForfait($idVisiteur, $moisASelectionner);
            $lesFraisForfait = $pdo->getLesFraisForfait($idVisiteur, $moisASelectionner);
            include PATH_VIEWS . 'v_listeFraisForfaitVF.php';
            include PATH_VIEWS . 'v_listeFraisHorsForfaitVF.php';
            break;

        case 'refuserFrais':
            $idFrais = filter_input(INPUT_GET, 'idFrais', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $idVisiteur = filter_input(INPUT_GET, 'lstVisiteurs', FILTER_SANITIZE_SPECIAL_CHARS);
            $mois = filter_input(INPUT_GET, 'lstMois', FILTER_SANITIZE_SPECIAL_CHARS);
            $moisSuivant = Utilitaires::getMoisSuivant($mois);
            $pdo->reporterFraisHorsForfait($idFrais, $idVisiteur, $mois, $moisSuivant);
            $pdo->majMontantValide($idVisiteur, $mois);
            $pdo->majMontantValide($idVisiteur, $moisSuivant);
            $lesVisiteurs = $pdo->getVisiteurs();
            $visiteurASelectionner = $idVisiteur;
            include PATH_VIEWS . 'v_listeVisiteur.php';
            $lesMois = $pdo->getLesMoisDisponibles($idVisiteur, true);
            $moisASelectionner = $mois;
            include PATH_VIEWS . 'v_listeMoisVF.php';
            $lesFraisHorsForfait = $pdo->getLesFraisHorsForfait($idVisiteur, $moisASelectionner);
            $lesFraisForfait = $pdo->getLesFraisForfait($idVisiteur, $moisASelectionner);
            include PATH_VIEWS . 'v_listeFraisForfaitVF.php';
            include PATH_VIEWS . 'v_listeFraisHorsForfaitVF.php';
            break;
        case 'validerFiche':
            $idVisiteur = filter_input(INPUT_POST, 'lstVisiteurs', FILTER_SANITIZE_SPECIAL_CHARS);
            $mois = filter_input(INPUT_POST, 'lstMois', FILTER_SANITIZE_SPECIAL_CHARS);
            $pdo->majMontantValide($idVisiteur, $mois);
            $pdo->majEtatFicheFrais($idVisiteur, $mois, 'VA');
            $ficheValidee = true;
            $lesVisiteurs = $pdo->getVisiteurs();
            $visiteurASelectionner = $idVisiteur;
            include PATH_VIEWS . 'v_listeVisiteur.php';
            $lesMois = $pdo->getLesMoisDisponibles($idVisiteur, true);
            $moisASelectionner = $mois;
            include PATH_VIEWS . 'v_listeMoisVF.php';
            $lesFraisHorsForfait = $pdo->getLesFraisHorsForfait($idVisiteur, $moisASelectionner);
            $lesFraisForfait = $pdo->getLesFraisForfait($idVisiteur, $moisASelectionner);
            include PATH_VIEWS . 'v_listeFraisForfaitVF.php';
            include PATH_VIEWS . 'v_listeFraisHorsForfaitVF.php';
            break;
            }

} else {
    include PATH_VIEWS . 'v_connexion.php';
}
