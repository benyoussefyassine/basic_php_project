<?php
require_once "../config.php";
include "Produits.php";
class Crud_produit{
    private $pdo;
    function __construct()
    {
          $obj = new config();
           $this->pdo = $obj->getConnexion(); // objet de la classe PDO
    }
    public function findAll(){
        
        // 2 formuler la requete
        $sql = "SELECT * FROM produit";
        //3 envou de la requete
        $res = $this->pdo->query($sql);//le type de $res est PDOStatement
        //var_dump($res);
        $LesProduits= $res->fetchAll(PDO::FETCH_NUM);//tableau numérique
        return $LesProduits;
    }
    function find($id){}
    function delete(){}
    function update(Produits $p){}
    function add(Produits $p){}
    

} 
?>