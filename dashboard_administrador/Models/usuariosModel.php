<?php

class usuariosModel extends Query{

    private $id_u, $estado;

    public function __construct() 
    {
        parent::__construct(); 
    }

    public function getUsuarios($id_rol = 0) {
        if ($id_rol == 0) {
            $sql = "SELECT * FROM usuarios";
        } else {
            $sql = "SELECT * FROM usuarios WHERE id_rol = $id_rol";
        }
        $data = $this->selectAll($sql);
        return $data;
    }

    public function actualizarRol(int $id_u, int $id_rol)
    {
        $sql = "UPDATE usuarios SET id_rol = ? WHERE id_u = ?";
        $datos = array($id_rol, $id_u);
        $data = $this->save($sql, $datos);
        return $data;
    }
    
    public function accionusuario(string $estado, int $id_u)
    {
        $this->id_u = $id_u;
        $this->estado = $estado;
        $sql = "UPDATE usuarios SET estado = ? WHERE id_u = ?";
        $datos = array($this->estado, $this->id_u);
        $data = $this->save($sql, $datos);
        return $data;
    }

    public function eliminarUsuario(int $id_u)
    {
        $sql = "DELETE FROM usuarios WHERE id_u = ?";
        $datos = array($id_u);
        $data = $this->save($sql, $datos);
        return $data;
    }

    public function getEstadoUsuario(int $id_u)
    {
        $sql = "SELECT estado FROM usuarios WHERE id_u = ?";
        $data = $this->select($sql, [$id_u]);
        return $data;
    }
}

?>