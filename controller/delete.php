<?php
//appel au modéle 
require_once "../model/Crud_produit.php";
$crud=new Crud_produit();
$id=$_GET['id'] ?? null;
$res=$crud->delete($id);
if($res){
    header('Location:../controller/findAll_produit.php');
    exit;
}

include "../view/delete.php";



?>