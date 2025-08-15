<?php

class ProductosModel extends Query{

    private $nom_prod, $marca_prod, $estado, $cantidad, $precio_prod, $precio_compra, $color, $descripcion, $id_prov, $id_categoria, 
    $id_prod, $img;

    public function __construct() 
    {
        parent::__construct(); 
    }

    public function getProductos()
    {
        $sql = "SELECT * FROM Productos";
        $data = $this->selectAll($sql);
        return $data;
    }

    public function getproveedor()
    {
        $sql = "SELECT id_prov, nom_prov FROM Proveedor"; 
        $data = $this->selectAll($sql);
        return $data;
    }

    public function verificarProveedorActivo($id_prov) {
        $sql = "SELECT estado FROM Proveedor WHERE id_prov = ?";
        $data = $this->select($sql, [$id_prov]);
        return $data ? $data['estado'] : null;
    }


    public function getcategoria()
    {
        $sql = "SELECT id_categoria, nom_categoria FROM Categoria"; 
        $data = $this->selectAll($sql);
        return $data;
    }

    public function registrarproducto(string $nom_prod, string $marca_prod, string $estado, int $cantidad, 
    string $precio_prod, string $color, string $descripcion, int $id_prov, int $id_categoria, string $img)
    {
        $this->nom_prod = $nom_prod;
        $this->marca_prod = $marca_prod;
        $this->estado = $estado;
        $this->cantidad = $cantidad;
        $this->precio_prod = $precio_prod;
        $this->color = $color;
        $this->descripcion = $descripcion;
        $this->id_prov = $id_prov;
        $this->id_categoria = $id_categoria;
        $this->img = $img;

        $verificar = "SELECT * FROM Productos WHERE nom_prod = '$this->nom_prod'";
        $existe = $this->select($verificar);
        if (empty($existe)) {
        
        $sql = "INSERT INTO Productos(nom_prod, marca_prod, estado, cantidad, precio_prod, color, descripcion, id_prov,
        id_categoria, foto) VALUES (?,?,?,?,?,?,?,?,?,?)";

        $datos = array($this->nom_prod, $this->marca_prod, $this->estado, $this->cantidad, $this->precio_prod, $this->color,
        $this->descripcion, $this->id_prov, $this->id_categoria, $this->img);

        $data = $this->save($sql, $datos);
        if ($data == 1) {
            $res = "ok";
        }else {
            $res = "error";
        }
        }else {
            $res = "existe";
        }
        return $res;
    }

    public function registrarEntrada(int $id_prov, string $nom_prod, int $cantidad, string $precio_compra)
    {
        // Obtener el nombre del proveedor usando su ID
        $sqlProveedor = "SELECT nom_prov FROM Proveedor WHERE id_prov = ?";
        $nombreProveedor = $this->select($sqlProveedor, [$id_prov]);

        if ($nombreProveedor) {
            $nom_prov = $nombreProveedor['nom_prov'];

            $sql = "INSERT INTO entradas(nom_prov, nom_prod, cantidad, precio_compra) VALUES (?,?,?,?)";
            $datos = array($nom_prov, $nom_prod, $cantidad, $precio_compra);
            $data = $this->save($sql, $datos);
            return $data == 1 ? "ok" : "error";
        } else {
            return "error";
        }
    }

    public function modificarproducto(string $nom_prod, string $marca_prod, string $estado, string $precio_prod, 
    string $color, string $descripcion, int $id_prov, int $id_categoria, string $img, int $id_prod)
    {
        $this->nom_prod = $nom_prod;
        $this->marca_prod = $marca_prod;
        $this->estado = $estado;
        $this->precio_prod = $precio_prod;
        $this->color = $color;
        $this->descripcion = $descripcion;
        $this->id_prov = $id_prov;
        $this->id_categoria = $id_categoria;
        $this->img = $img;
        $this->id_prod = $id_prod;

        if (empty($this->img)) {
            $sql = "UPDATE Productos SET nom_prod = ?, marca_prod = ?, estado = ?, precio_prod = ?, color = ?,
            descripcion = ?, id_prov = ?, id_categoria = ? WHERE id_prod = ?";
    
            $datos = array($this->nom_prod, $this->marca_prod, $this->estado, $this->precio_prod, $this->color,
            $this->descripcion, $this->id_prov, $this->id_categoria, $this->id_prod);
        } else {
            $sql = "UPDATE Productos SET nom_prod = ?, marca_prod = ?, estado = ?, precio_prod = ?, color = ?,
            descripcion = ?, id_prov = ?, id_categoria = ?, foto = ? WHERE id_prod = ?";
    
            $datos = array($this->nom_prod, $this->marca_prod, $this->estado, $this->precio_prod, $this->color,
            $this->descripcion, $this->id_prov, $this->id_categoria, $this->img, $this->id_prod);
        }

        $data = $this->save($sql, $datos);
        if ($data == 1) {
            $res = "modificado";
        }else {
            $res = "error";
        }
        return $res;
    } 

    public function editarproducto(int $id_prod)
    {
        $sql = "SELECT * FROM Productos WHERE id_prod = $id_prod";
        $data = $this->select($sql);
        return $data;
    }

    public function accionproducto(string $estado, int $id_prod)
    {
        $this->id_prod = $id_prod;
        $this->estado = $estado;
        $sql = "UPDATE Productos SET estado = ? WHERE id_prod = ?";
        $datos = array($this->estado, $this->id_prod);
        $data = $this->save($sql, $datos);
        return $data;
    }

    public function eliminarProducto(int $id_prod)
    {
        $sql = "DELETE FROM productos WHERE id_prod = ?";
        $datos = array($id_prod);
        $data = $this->save($sql, $datos);
        return $data;
    } 
}

?>