<?php

class reportesModel extends Query{

    public function __construct() 
    {
        parent::__construct(); 
    }

    public function gethistorialcompras()
    {
        $sql = "SELECT * FROM venta";
        $data = $this->selectAll($sql);
        return $data;
    }
}

?>