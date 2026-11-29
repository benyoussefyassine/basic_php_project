<?php
//appel au modéle 
require_once "../model/Crud_produit.php";
$crud=new Crud_produit();
$id=$_GET['id'];
if (isset($_POST['ok'])) {
    $p=new produits();
    $lib=htmlspecialchars($_POST['libelle']);
    $prix=htmlspecialchars($_POST['prix']);
    $image=htmlspecialchars($_POST['image']);
    $date_ajout=htmlspecialchars($_POST['date_ajout']);
    $p->__set("libelle",$lib)->__set("prix",$prix)->__set("image",$image)->__set("date_ajout",$date_ajout);
    $res=$crud->add($p);
    if($res){
        header('Location:../controller/findAll_produit.php');
        exit;
    }
}


header( 'Location:../view/add.php');



?>