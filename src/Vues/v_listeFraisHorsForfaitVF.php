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
<hr>
<div class="row">
    <div class="col-12">
        <div class="card border-primary mb-3">
            <div class="card-header bg-info text-white">Descriptif des éléments hors forfait</div>
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead>
                        <tr>
                            <th class="date">Date</th>
                            <th class="libelle">Libellé</th>  
                            <th class="montant">Montant</th>  
                            <th class="action">&nbsp;</th> 
                        </tr>
                    </thead>  
                    <tbody>
                    <?php
                    foreach ($lesFraisHorsForfait as $unFraisHorsForfait) {
                        $libelle = htmlspecialchars($unFraisHorsForfait['libelle']);
                        $date = $unFraisHorsForfait['date'];
                        $montant = $unFraisHorsForfait['montant'];
                        $id = $unFraisHorsForfait['id']; ?>           
                        <tr>
                            <td> <?php echo $date ?></td>
                            <td> <?php echo $libelle ?></td>
                            <td><?php echo $montant ?></td>
                            <td>
                                <a class="btn btn-danger btn-sm"
                                    href="index.php?uc=gererFraisComptable&action=refuserFrais&idFrais=<?php echo $id ?>&lstVisiteurs=<?php echo urlencode($idVisiteur) ?>&lstMois=<?php echo urlencode($moisASelectionner) ?>"
                                    onclick="return confirm('Voulez-vous vraiment refuser ce frais ?');">
                                    Refuser ce frais
                                </a>

                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                    </tbody>  
                </table>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <h3>Nouvel élément hors forfait</h3>
    </div>
    <div class="col-md-4">
        <form action="index.php?uc=gererFraisComptable&action=validerCreationFrais" 
              method="post" role="form">
              <input type="hidden" name="lstVisiteurs" value="<?php echo htmlspecialchars($idVisiteur) ?>">
              <input type="hidden" name="lstMois" value="<?php echo htmlspecialchars($moisASelectionner) ?>">
            <div class="mb-3">
                <label for="txtDateHF" class="form-label">Date (jj/mm/aaaa): </label>
                <input type="date" id="txtDateHF" name="dateFrais" 
                       class="form-control">
            </div>
            <div class="mb-3">
                <label for="txtLibelleHF" class="form-label">Libellé</label>             
                <input type="text" id="txtLibelleHF" name="libelle" class="form-control">
            </div> 
            <div class="mb-3">
                <label for="txtMontantHF" class="form-label">Montant : </label>
                <div class="input-group">
                    <span class="input-group-text">€</span>
                    <input type="text" id="txtMontantHF" name="montant" class="form-control" value="">
                </div>
            </div>
            <button class="btn btn-success" type="submit">Ajouter</button>
        </form>
    </div>
</div>
<hr>
<div class="row">
    <div class="col-md-4">
        <?php if (!empty($ficheValidee)) { ?>
            <div class="alert alert-success" role="alert">
                Fiche validée et mise en paiement
            </div>
        <?php } ?>
        <form action="index.php?uc=gererFraisComptable&action=validerFiche"
              method="post" role="form">
            <input type="hidden" name="lstVisiteurs" value="<?php echo htmlspecialchars($idVisiteur) ?>">
            <input type="hidden" name="lstMois" value="<?php echo htmlspecialchars($moisASelectionner) ?>">
            <button class="btn btn-primary" type="submit"
                    onclick="return confirm('Valider cette fiche de frais ?');">
                Valider la fiche
            </button>
        </form>
    </div>
</div>