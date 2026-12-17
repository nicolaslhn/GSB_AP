<?php

/**
 * Vue État de Frais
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
 * @link      https://getbootstrap.com/docs/3.3/ Documentation Bootstrap v3
 */

?>
<h2>Détail de la fiche de <?php echo htmlspecialchars(($leVisiteur['nom'] ?? '') . ' ' . ($leVisiteur['prenom'] ?? '')) ?></h2>

<?php include PATH_VIEWS . 'v_etatFrais.php'; ?>

<a class="btn btn-secondary"
   href="index.php?uc=gererRemboursement&action=listerFichesValidees&recherche=<?php echo urlencode($recherche) ?>">
    Retour à la liste
</a>

<?php if ($lesInfosFicheFrais['idEtat'] === 'VA') { ?>
    <form action="index.php?uc=gererRemboursement&action=mettreEnPaiement"
          method="post" class="d-inline">
        <input type="hidden" name="lstVisiteurs" value="<?php echo htmlspecialchars($idVisiteur) ?>">
        <input type="hidden" name="lstMois" value="<?php echo htmlspecialchars($leMois) ?>">
        <input type="hidden" name="recherche" value="<?php echo htmlspecialchars($recherche) ?>">
        <button type="submit" class="btn btn-success"
                onclick="return confirm('Marquer cette fiche comme mettre en paiement ?');">
            Mettre en paiement
        </button>
    </form>
<?php } ?>