<?php
//appel au modéle 
require_once "../model/Crud_produit.php";
$crud=new Crud_produit();
$LesProduits=$crud->findAll();
include "../view/findAll_produit.php";



?>