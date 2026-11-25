<?php
class Produits{
    private $id,$libelle,$prix,$image,$date_ajout;
    public function __get($name)
    {
        return $this->$name;
    }
    public function __set($name,$value){
        $this->$name=$value;
        return $this;
    }
}

?>