<?php
//appel au modéle 
require_once "../model/Crud_produit.php";
$crud=new Crud_produit();
$id=$_GET['id'] ?? null;
$Produit=$crud->find($id);
include "../view/detail.php";



?>