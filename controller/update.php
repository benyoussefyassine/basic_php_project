<?php
//appel au modéle 
require_once "../model/Crud_produit.php";

$crud=new Crud_produit();

if ($_POST['ok']) {
    $p=new produits();
    $lib=htmlspecialchars($_POST['libelle']);
    $prix=htmlspecialchars($_POST['prix']);
    $image=htmlspecialchars($_POST['image']);
    $date_ajout=htmlspecialchars($_POST['date_ajout']);
    $p->__set("libelle",$lib)->__set("prix",$prix)->__set("image",$image)->__set("date_ajout",$date_ajout);
    $res=$crud->update($p,$p->__get('id'));
    if($res){
        header('Location:../controller/findAll_produit.php');
        exit;
    }
}


header( "Location:../view/update.php?lib=$lib;prix=$prix;image=$image;$date_ajout=$date_ajout");



?>