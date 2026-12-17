<?php

/**
 * Vue Liste des frais hors forfait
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
<h2>Fiches validées à mettre en paiement</h2>

<form method="get" action="index.php" class="row g-2 mb-3">
    <input type="hidden" name="uc" value="gererRemboursement">
    <input type="hidden" name="action" value="listerFichesValidees">
    <div class="col-md-4">
        <input type="text" name="recherche" class="form-control"
               placeholder="Nom ou prénom"
               value="<?php echo htmlspecialchars($recherche) ?>">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary">Rechercher</button>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Visiteur</th>
                <th>Mois</th>
                <th>Montant</th>
                <th>Validée le</th>
                <th>&nbsp;</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($lesFichesValidees)) { ?>
            <tr>
                <td colspan="5" class="text-center">Aucune fiche mettre en paiement.</td>
            </tr>
        <?php } ?>
        <?php foreach ($lesFichesValidees as $uneFiche) { ?>
            <tr>
                <td><?php echo htmlspecialchars($uneFiche['nom'] . ' ' . $uneFiche['prenom']) ?></td>
                <td><?php echo substr($uneFiche['mois'], 4, 2) . '/' . substr($uneFiche['mois'], 0, 4) ?></td>
                <td><?php echo number_format($uneFiche['montanttotal'], 2, ',', ' ') ?> €</td>
                <td><?php echo \Outils\Utilitaires::dateAnglaisVersFrancais($uneFiche['datemodif']) ?></td>
                <td>
                    <form action="index.php?uc=gererRemboursement&action=mettreEnPaiement"
                          method="post" class="d-inline">
                        <input type="hidden" name="lstVisiteurs" value="<?php echo htmlspecialchars($uneFiche['idvisiteur']) ?>">
                        <input type="hidden" name="lstMois" value="<?php echo htmlspecialchars($uneFiche['mois']) ?>">
                        <input type="hidden" name="recherche" value="<?php echo htmlspecialchars($recherche) ?>">
                        <a class="btn btn-info btn-sm"
                        href="index.php?uc=gererRemboursement&action=detailFiche&lstVisiteurs=<?php echo urlencode($uneFiche['idvisiteur']) ?>&lstMois=<?php echo urlencode($uneFiche['mois']) ?>&recherche=<?php echo urlencode($recherche) ?>">
                            Détail
                        </a>
                        <button type="submit" class="btn btn-success btn-sm"
                                onclick="return confirm('Marquer cette fiche comme mettre en paiement ?');">
                            Mettre en paiement
                        </button>
                    </form>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>