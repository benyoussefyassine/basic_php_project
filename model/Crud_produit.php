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
    function find($id){
        $sql = "SELECT * from produit where id=$id";
        $res = $this->pdo->query($sql);
        return $res->fetch(PDO::FETCH_NUM);
    }
    function delete($id){
        $sql = "DELETE  from produit where id=$id";
        return $this->pdo->exec($sql);
    }
    function update(Produits $p,$id){
           $sql= "UPDATE produit set 
           libelle='{$p->__get('libelle')}',
           prix='{$p->__get('prix')}',
           image='{$p->__get('image')}',
           date_ajout='{$p->__get('date_ajout')}'
           where id=$id
           ";
        $res = $this->pdo->exec($sql); //execute la requête 
        return $res;

    }
    function add(Produits $p){
        $sql="INSERT INTO produit VALUES(NULL,'{$p->__get('libelle')}','{$p->__get('prix')}','{$p->__get('image')}','{$p->__get('date_ajout')}')";
        $res = $this->pdo->exec($sql); //execute la requête 
        return $res;
    }
} 
?>