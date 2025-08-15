<?php

class entradasModel extends Query{

    public function __construct() 
    {
        parent::__construct(); 
    }

    public function getEntradas()
    {
        $sql = "SELECT * FROM entradas";
        $data = $this->selectAll($sql);
        return $data;
    }   

    public function buscarProductos($query)
    {
        $sql = "SELECT nom_prod FROM productos WHERE nom_prod LIKE '%$query%' LIMIT 10";
        $data = $this->selectAll($sql);
        return $data;
    }

    public function getProveedores()
    {
        $sql = "SELECT id_prov, nom_prov FROM proveedor WHERE estado = 'Activo'";
        $data = $this->selectAll($sql);
        return $data;
    }

    public function registrarEntrada(string $nom_prov, string $nom_prod, int $cantidad, string $precio_entrada)
    {
        $sql = "INSERT INTO entradas(nom_prov, nom_prod, cantidad, precio_compra) VALUES (?,?,?,?)";
        $datos = array($nom_prov, $nom_prod, $cantidad, $precio_entrada);
        $data = $this->save($sql, $datos);
        if ($data == 1) {
            return "ok";
        } else {
            return "error";
        }
    }

    public function getProductoPorNombre(string $nom_prod)
    {
        $sql = "SELECT id_prod, cantidad, estado FROM productos WHERE nom_prod = ?";
        $datos = array($nom_prod);
        $data = $this->select($sql, $datos);
        return $data;
    }

    public function actualizarCantidad(int $cantidad, int $id_prod)
    {
        $estado = ($cantidad > 0) ? 'disponible' : 'No disponible';
        $sql = "UPDATE productos SET cantidad = ?, estado = ? WHERE id_prod = ?";
        $datos = array($cantidad, $estado, $id_prod);
        $data = $this->save($sql, $datos);
        return $data;
    }
}
?>