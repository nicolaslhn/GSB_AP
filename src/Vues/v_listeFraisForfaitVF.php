<?php

/**
 * Vue Liste des frais au forfait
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
<?php if (!empty($ficheCorrigee)) { ?>
    <div class="alert alert-success" role="alert">
        Eléments forfaitisés bien corrigée
    </div>
<?php } ?>
<div class="row">    
    
    <h3>Eléments forfaitisés</h3>
    <div class="col-md-4">
        <form method="post" 
              action="index.php?uc=gererFraisComptable&action=validerMajFraisForfait" 
              role="form">
              <input type="hidden" name="lstVisiteurs"
                value="<?php echo htmlspecialchars($idVisiteur) ?>">
              <input type="hidden" name="lstMois"
                value="<?php echo htmlspecialchars($moisASelectionner) ?>">
            <fieldset>       
                <?php
                foreach ($lesFraisForfait as $unFrais) {
                    $idFrais = $unFrais['idfrais'];
                    $libelle = htmlspecialchars($unFrais['libelle']);
                    $quantite = $unFrais['quantite']; ?>
                    <div class="mb-3">
                        <label for="<?php echo $idFrais ?>" class="form-label"><?php echo $libelle ?></label>
                        <input type="text" id="<?php echo $idFrais ?>" 
                               name="lesFrais[<?php echo $idFrais ?>]"
                               size="10" maxlength="5" 
                               value="<?php echo $quantite ?>" 
                               class="form-control">
                    </div>
                    <?php
                }
                ?>
                <button class="btn btn-success" type="submit">Corriger</button>
            </fieldset>
        </form>
    </div>
</div>