<?php

/**
 * Vue Liste des visiteurs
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
<h2>Sélectionner un visiteur</h2>
<div class="row">
    <div class="col-md-4">
        <form action="index.php?uc=gererFraisComptable&action=selectionnerMois"
              method="post" role="form">
            <div class="mb-3">
                <label for="lstVisiteurs" class="form-label">Visiteur : </label>
                <select id="lstVisiteurs" name="lstVisiteurs" class="form-select"
                        onchange="this.form.submit()">
                    <option value="" disabled selected>Choisir un visiteur</option>
                    <?php
                    foreach ($lesVisiteurs as $unVisiteur) {
                        $id = $unVisiteur['id'];
                        $nom = $unVisiteur['nom'];
                        $prenom = $unVisiteur['prenom'];
                        $selected = ($id == $visiteurASelectionner) ? 'selected' : '';
                        ?>
                        <option <?php echo $selected ?> value="<?php echo $id ?>">
                            <?php echo htmlspecialchars($nom . ' ' . $prenom) ?>
                        </option>
                        <?php
                    }
                    ?>
                </select>
            </div>
        </form>
    </div>