<?php

/**
 * Vue Liste des mois (comptable)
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
    <div class="col-md-4">
        <form action="index.php?uc=gererFraisComptable&action=afficherFiche"
              method="post" role="form">
            <input type="hidden" name="lstVisiteurs"
                   value="<?php echo htmlspecialchars($visiteurASelectionner ?? '') ?>">
            <div class="mb-3">
                <label for="lstMois" class="form-label">Mois : </label>
                <select id="lstMois" name="lstMois" class="form-select"
                        onchange="this.form.submit()">
                    <option value="" disabled selected>Choisir un mois</option>
                    <?php
                    foreach ($lesMois as $unMois) {
                        $mois = $unMois['mois'];
                        $numAnnee = $unMois['numAnnee'];
                        $numMois = $unMois['numMois'];
                        $selected = ($mois == $moisASelectionner) ? 'selected' : '';
                        ?>
                        <option <?php echo $selected ?> value="<?php echo $mois ?>">
                            <?php echo $numMois . '/' . $numAnnee ?>
                        </option>
                        <?php
                    }
                    ?>
                </select>
            </div>
        </form>
    </div>
</div>