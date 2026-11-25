<?php
ob_start(); ?>
<form action="../controller/update.php" method="post">
    <div class="mb-3">
        <input readonly value="<?=$p  ?>" type="text" name="libelle" placeholder="Libellé du produit" class="form-control">
    </div>
    <div class="mb-3">
        <input type="text" readonly name="prix" placeholder="prix du produit" class="form-control">

    </div>
    <div class="mb-3">
        <input type="text" readonly name="image" placeholder="https://picsum.photos/" class="form-control">
    </div>
    <div class="mb-3">
        Date d'Ajout:
        <input type="date" readonly name="date_ajout" class="form-control">
    </div>
    <div class="mb-3">
        <input type="submit" readonly name="ok" value="update" class="btn btn-primary">
    </div>

</form>

<?php
$titre = "Ajout d'un produit";
$contenu = ob_get_clean();
include "layout.php";

?>