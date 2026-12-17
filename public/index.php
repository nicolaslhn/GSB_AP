<?php

/**
 * Index du projet GSB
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

use Modeles\PdoGsb;
use Outils\Utilitaires;

require '../vendor/autoload.php';
require '../config/define.php';

session_start();


$pdo = PdoGsb::getPdoGsb();
$estConnecte = Utilitaires::estConnecte();
$estConnecteComptable = Utilitaires::estConnecteComptable();



$uc = filter_input(INPUT_GET, 'uc', FILTER_SANITIZE_FULL_SPECIAL_CHARS);


if ((empty($uc)) && (!$estConnecte && !$estConnecteComptable)) {
    require PATH_VIEWS . 'v_entete.php';
    $uc = 'connexion';
} elseif ($uc && (!$estConnecte && !$estConnecteComptable)) {
    $uc = 'connexion';
} elseif ((empty($uc)) && $estConnecte ) {
    require PATH_VIEWS . 'v_entete.php';
    $uc = 'accueil';
} elseif ((empty($uc)) && $estConnecteComptable ) {
    require PATH_VIEWS . 'v_enteteComptable.php';
    $uc = 'accueilComptable';
} elseif ($uc && ($estConnecte && !$estConnecteComptable)) {
    require PATH_VIEWS . 'v_entete.php';
} elseif ($uc && ($estConnecteComptable && !$estConnecte)) {
    require PATH_VIEWS . 'v_enteteComptable.php';
}else{
    require PATH_VIEWS . 'v_entete.php';
}

switch ($uc) {
    case 'connexion':
        include PATH_CTRLS . 'c_connexion.php';
        break;
    case 'accueil':
        include PATH_CTRLS . 'c_accueil.php';
        break;
    case 'accueilComptable':
        include PATH_CTRLS . 'c_accueilComptable.php';
        break;
    case 'gererFrais':
        include PATH_CTRLS . 'c_gererFrais.php';
        break;
    case 'etatFrais':
        include PATH_CTRLS . 'c_etatFrais.php';
        break;
    case 'validationFrais':
        include PATH_CTRLS . 'c_validationFrais.php';
        break;
    case 'gererFraisComptable':
        include PATH_CTRLS . 'c_gererFraisComptable.php';
        break;
    case 'gererRemboursement':
        include PATH_CTRLS . 'c_gererRemboursement.php';
        break;
    case 'suivreFrais':
        include PATH_CTRLS . 'c_suivreFrais.php';
        break;
    case 'deconnexion':
        include PATH_CTRLS . 'c_deconnexion.php';
        break;
    case 'deconnexionComptable':
        include PATH_CTRLS . 'c_deconnexionComptable.php';
        break;
    default:
        Utilitaires::ajouterErreur('Page non trouvée, veuillez vérifier votre lien...');
        include PATH_VIEWS . 'v_erreurs.php';
        break;
}
require PATH_VIEWS . 'v_pied.php';
