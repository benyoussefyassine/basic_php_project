<?php
ob_start(); ?>
<form action="../controller/update.php?id=<?= $Produit[0] ?>" method="post">
    <div class="mb-3">
        <input type="text" name="libelle" value="<?= $Produit[1] ?>" placeholder="Libellé du produit" class="form-control">
    </div>
    <div class="mb-3">
        <input type="text" name="prix" value="<?= $Produit[2] ?>" placeholder="prix du produit" class="form-control">
    </div>
    <div class="mb-3">
        <input type="text" name="image" value="<?= $Produit[3] ?>" placeholder="https://picsum.photos/" class="form-control">
    </div>
    <div class="mb-3">
        Date d'Ajout:
        <input type="date" name="date_ajout" value="<?= $Produit[4] ?>" class="form-control">
    </div>
    <div class="mb-3">
        <input type="submit" name="ok" value="Modifier" class="btn btn-primary">
    </div>

</form>

<?php
$titre = "Modification d'un produit";
$contenu = ob_get_clean();
include "layout.php";

?>