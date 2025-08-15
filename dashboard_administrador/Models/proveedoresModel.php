<?php

class proveedoresModel extends Query{

    private $id_prov, $nom_prov, $telefono_prov, $correo_prov, $direccion_prov, $estado;

    public function __construct() 
    {
        parent::__construct(); 
    }

    public function getProveedores()
    {
        $sql = "SELECT * FROM proveedor";
        $data = $this->selectAll($sql);
        return $data;
    }

    public function registrarproveedor(string $nom_prov, string $telefono_prov, string $correo_prov, string $direccion_prov, string $estado)
    {
        $this->nom_prov = $nom_prov;
        $this->telefono_prov = $telefono_prov;
        $this->correo_prov = $correo_prov;
        $this->direccion_prov = $direccion_prov;
        $this->estado = $estado;

        $verificar = "SELECT * FROM proveedor WHERE nom_prov = '$this->nom_prov'";
        $existe = $this->select($verificar);        
        if (empty($existe)) {
        
        $sql = "INSERT INTO proveedor(nom_prov, telefono_prov, correo_prov, direccion_prov, estado) VALUES (?,?,?,?,?)";
        $datos = array($this->nom_prov, $this->telefono_prov, $this->correo_prov, $this->direccion_prov, $this->estado);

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

    public function modificarproveedor(string $nom_prov, string $telefono_prov, string $correo_prov, string $direccion_prov, string $estado, int $id_prov)
    {
        $this->nom_prov = $nom_prov;
        $this->telefono_prov = $telefono_prov;
        $this->correo_prov = $correo_prov;
        $this->direccion_prov = $direccion_prov;
        $this->estado = $estado;
        $this->id_prov = $id_prov;

        $sql = "UPDATE proveedor SET nom_prov = ?, telefono_prov = ?, correo_prov = ?, direccion_prov = ?, estado = ? WHERE id_prov = ?";

        $datos = array($this->nom_prov, $this->telefono_prov, $this->correo_prov, $this->direccion_prov, $this->estado, $this->id_prov);

        $data = $this->save($sql, $datos);
        if ($data == 1) {
            $res = "modificado";
        }else {
            $res = "error";
        }
        return $res;
    } 

    public function editarproveedor(int $id_prov)
    {
        $sql = "SELECT * FROM proveedor WHERE id_prov = $id_prov";
        $data = $this->select($sql);
        return $data;
    }

    public function accionproveedor(string $estado, int $id_prov)
    {
        $this->id_prov = $id_prov;
        $this->estado = $estado;
        $sql = "UPDATE proveedor SET estado = ? WHERE id_prov = ?";
        $datos = array($this->estado, $this->id_prov);
        $data = $this->save($sql, $datos);
        return $data;
    }

    public function eliminarproveedor(int $id_prov)
    {
        $sql = "DELETE FROM proveedor WHERE id_prov = ?";
        $datos = array($id_prov);
        $data = $this->save($sql, $datos);
        return $data;
    }
}
?>