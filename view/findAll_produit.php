<?php
ob_start();
?>
<div class="text-end">
    <a href="../controller/add.php" class="mt-3 btn btn-primary ">ajouter un nouveau produit</a>
</div>
<table id="example" class="table  table-striped table-responsive">
    <thead>
        <tr>
            <th>Identifiant</th>
            <th>Libellé</th>
            <th>Prix (DT)</th>
            <th>date ajout</th>
            <th>image</th>
            <th colspan="3">Action</th>
           
        </tr>
    </thead>
    <tbody>
        <?php
        foreach (($LesProduits ?? []) as  $Produit) {
        ?>
            <tr>
                <td><?= $Produit[0] ?></td>
                <td><?= $Produit[1] ?></td>
                <td><?= $Produit[2] ?></td>
                <td><?= $Produit[4] ?></td>
                <td><?= $Produit[3]?></td>
                <td><a class="btn btn-primary" href="../controller/detail.php?id=<?= $Produit[0] ?>">voir détail..</a>.</td>
                <td><a class="btn btn-primary" href="../controller/delete.php?id= <?=  $Produit[0] ?>">supprimer</a></td>
                <td><a class="btn btn-primary" href="../controller/update.php?id=<?= $Produit[0] ?>;">Editer</a></td>
            </tr>
        <?php
        }
        ?>
    </tbody>
</table>
<?php
$contenu = ob_get_clean();
$titre = "Liste des produits";
include "layout.php";
?>