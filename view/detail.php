<?php ob_start(); ?>
<div class="row ">
    <div class="col-5">
        <img src="<?= $Produit[3] ?>" alt="image">
    </div>
    <div class="col-7  ">
        <h3 ><?= $Produit[1] ?> <?= $Produit[2] ?> DT</h3>
        <p>Date d'ajout dans le stock<?= $Produit[4] ?></p>

    </div>
</div>
<?php
$contenu = ob_get_clean();
$titre = "detail des produits";
include "layout.php"; ?>