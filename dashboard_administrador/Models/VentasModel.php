<?php

class VentasModel extends Query{

    public function __construct() 
    {
        parent::__construct(); 
    }

    //Funcion para llamar los datos que hay en la tabla metodo_pago y hacer que aparezcan en el option de ordenes.
    public function getmetodopago() {
        $sql = "SELECT id_metodo_pago, metodo_pago FROM metodo_pago";
        $data = $this->selectAll($sql);
        return $data;
    }

    //Funcion para llamar productos existentes para generar una venta o compra
    public function buscarProductos($term)
    {
        $sql = "SELECT id_prod, nom_prod, precio_prod FROM productos WHERE nom_prod LIKE '%$term%'";
        $data = $this->selectAll($sql);
        return $data;
    }
    public function getPronombre(string $nom_prod)
    {
        $sql = "SELECT * FROM productos WHERE nom_prod = '$nom_prod'";
        $data = $this->select($sql);
        return $data;
    }

//Funcion para permitir que se guarde y modifique un producto que se llamo en el formulario en la tabla y la base de datos
    //Funcion para traer el id de la tabla productos para permitir que un producto se guarde con el id.
    public function getProductos(int $id_prod)
    {
        $sql = "SELECT *, estado FROM productos WHERE id_prod = $id_prod";
        $data = $this->select($sql);
        return $data;
    }
    //Funcion para permitir que se guarde un producto que se llamo en el formulario en la tabla y la base de datos
    public function registrarventas(int $id_prod, string $nom_prod, int $cantidad, float $precio_prod, string $descuento, float $sub_total)
    {
        $sql = "INSERT INTO detalles (id_prod, nom_prod, cantidad, precio_prod, descuento, sub_total) VALUES (?, ?, ?, ?, ?, ?)";
        $datos = array($id_prod, $nom_prod, $cantidad, $precio_prod, $descuento, $sub_total);
        $result = $this->save($sql, $datos);
    
        if ($result == 1) {
            $res = "ok";
        } else {
            $res = "error";
        }
        return $res;
    }
    //Funcion para verificar si un producto existe por medio del id si no existe el producto se guardara caso contrario 
    //se mostrara una alerta y no se guardara el producto
    public function consultarventa(int $id_prod)
    {
        $sql = "SELECT * FROM detalles WHERE id_prod = $id_prod";
        $data = $this->select($sql);
        return $data;
    }
    //Funcion para permitir que se modifique un producto que ya se ingreso
    public function actualizarventa(float $precio_prod, int $total_cantidad, $descuento, float $sub_total, int $id_prod)
    {
        $sql = "UPDATE detalles SET cantidad = ?, precio_prod = ?, descuento = ?, sub_total = ? WHERE id_prod = ?";
        $datos = array($total_cantidad, $precio_prod, $descuento, $sub_total, $id_prod);
        $result = $this->save($sql, $datos);
    
        if ($result == 1) {
            $res = "modificado";
        } else {
            $res = "error";
        }
        return $res;
    }

    //Funcion para traer los productos agregados a la tabla 
    public function getlistar()
    {
        $sql = "SELECT * FROM detalles";
        $data = $this->selectAll($sql);

        // Formatear los precios y subtotales para la visualización
        foreach ($data as &$item) {
            $item['precio_prod'] = number_format($item['precio_prod'], 0, ',', '.');
            $item['sub_total'] = number_format($item['sub_total'], 0, ',', '.');
        }

        return $data;
    }

    //Funcion para eliminar un producto agregado a la tabla 
    public function deleteventa(int $id_prod)
    {
        $sql = "DELETE FROM detalles WHERE id_prod = ?";
        $datos = array($id_prod);
        $data = $this->save($sql, $datos);
        if ($data == 1) {
            $res = "ok";
        } else {
            $res = "error";
        }
        return $res;
    }

//Funcion para calcular el total final y guardarlo en la base de datos
    //Funcion para calcular el total final
    public function calcularventa()
    {
        $sql = "SELECT sub_total, SUM(sub_total) AS TOTAL FROM detalles";
        $data = $this->select($sql);
        return $data;
    }

    //Funcion para guardar la informacion del div calculartotalypdf
    public function registrarcompra(string $total_formateado, $precio_pagado, $devuelta, $cliente, $identificacion, $telefono, $correo, $tipo_venta, $id_metodo_pago, $id_compra) 
    {
        try {
            $sql = "INSERT INTO venta (id_venta, total, precio_pagado, devuelta, cliente, identificacion, telefono, correo, tipo_venta, id_metodo_pago) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $datos = array($id_compra, $total_formateado, $precio_pagado, $devuelta, $cliente, $identificacion, $telefono, $correo, $tipo_venta, $id_metodo_pago);
            $data = $this->save($sql, $datos);
            return $data == 1 ? "ok" : "error";
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return 'error';
        }
    }    

    public function id_prod() {
        $sql = "SELECT MAX(id_prod) AS id_prod FROM detalles";
        $data = $this->select($sql);
        return $data;
    }

    public function obtenerProximoIdCompra() {
        $sql = "SELECT IFNULL(MAX(id_compra), 0) AS id_compra FROM compras";
        $data = $this->select($sql);
        return $data['id_compra'] + 1;
    }    

    public function registrardetallecompra(int $id_compra, int $id_prod, string $nom_prod, string $precio_prod, int $cantidad, int $descuento, string $sub_total) {
        $sql = "INSERT INTO compras (id_compra, id_prod, nom_prod, precio_prod, cantidad, descuento, sub_total) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $datos = array($id_compra, $id_prod, $nom_prod, $precio_prod, $cantidad, $descuento, $sub_total);
        $data = $this->save($sql, $datos);
        if ($data == 1) {
            $res = "ok";
        } else {
            $res = "error";
        }
        return $res;
    }

    public function getEmpresa()
    {
        $sql = "SELECT * FROM configuracion";
        $data = $this->select($sql);
        return $data;
    }

    public function vaciarDetalle() {
        $sql = "DELETE FROM detalles";
        $data = $this->save($sql, []);
        if ($data == 1) {
            $res = "ok";
        } else {
            $res = "error";
        }
        return $res;
    }

    public function getVentaById($id_venta)
    {
        $sql = "SELECT * FROM venta WHERE id_venta = ?";
        $params = array($id_venta);
        $data = $this->select($sql, $params);
        return $data;
    }

    public function getmetodopagos($id_metodo_pago)
    {
        $sql = "SELECT * FROM metodo_pago WHERE id_metodo_pago = ?";
        $params = array($id_metodo_pago);
        $data = $this->select($sql, $params);
        return $data;
    }

    public function getproductoscompra(int $id_compra)
    {
        $sql = "SELECT c.*, p.id_prod, p.precio_prod 
                FROM compras c 
                INNER JOIN productos p ON p.id_prod = c.id_prod 
                WHERE c.id_compra = $id_compra";
        $data = $this->selectAll($sql);
        return $data;
    }

    public function actualizarCantidad(int $cantidad, int $id_prod) {
        // Si la cantidad es 0, actualizar también el estado a 'no_disponible'
        $estado = ($cantidad == 0) ? 'No disponible' : 'disponible';
        $sql = "UPDATE productos SET cantidad = ?, estado = ? WHERE id_prod = ?";
        $datos = array($cantidad, $estado, $id_prod);
        $data = $this->save($sql, $datos);
        return $data;
    }
}
?>