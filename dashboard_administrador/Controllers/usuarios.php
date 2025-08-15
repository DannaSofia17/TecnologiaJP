<?php

Class Usuarios extends Controller
{
    public $Views;

    public function inicio()
    {
        $this->Views->getViews($this, "usuarios");    
    }

    public function listarusuarios() {
        $id_rol = isset($_GET['id_rol']) ? $_GET['id_rol'] : 0;
        $data = $this->model->getUsuarios($id_rol);
    
        for ($i = 0; $i < count($data); $i++) {
            // Aplica estilos a la columna de estado
            if ($data[$i]['estado'] == 'Activo') {
                $data[$i]['estado'] = '<span class="badge badge-success">Activo</span>';
            } elseif ($data[$i]['estado'] == 'Inactivo') {
                $data[$i]['estado'] = '<span class="badge badge-danger">Inactivo</span>';
            }

            $data[$i]["acciones"] = '<div>
                <button id="btn" class="bi bi-pencil-square" type="button" onclick="btnEditarRol('.$data[$i]['id_u'].');"></button>
                <button id="btn" class="bi bi-dash-circle" type="button" onclick="btndesactivarusuario('.$data[$i]['id_u'].');" style="border: ##f12b2b; background: #f12b2b;"></button>
                <button id="btn" class="bi bi-arrow-repeat" type="button" onclick="btnReingresarusuario('.$data[$i]['id_u'].');" style="background: #28a745;"></button>
                <button id="btn" class="bi bi-trash" type="button" onclick="btnEliminarusuario('.$data[$i]['id_u'].');" style="background: #dc3545;"></button>  
            </div>';

        }
    
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }
    
    public function actualizarRol(int $id_u)
    {
        if (isset($_POST['id_rol'])) {
            $id_rol = $_POST['id_rol'];
            $data = $this->model->actualizarRol($id_u, $id_rol);
            if ($data == 1) {
                $msg = "ok";
            } else {
                $msg = "Error al actualizar el rol del usuario";
            }
            echo json_encode($msg, JSON_UNESCAPED_UNICODE);
            die();
        }
    }    

    public function desactivar(int $id_u)
    {
        $data = $this->model->accionusuario("Inactivo",$id_u);
        if ($data == 1) {
            $msg = "ok";
        }else{
            $msg = "Error al desactivar el usuario";
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function reingresar(int $id_u)
    {
        $data = $this->model->accionusuario("Activo",$id_u);
        if ($data == 1) {
            $msg = "ok";
        }else{
            $msg = "Error al activar el usuario";
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function eliminar(int $id_u)
    {
        $data = $this->model->eliminarUsuario($id_u);
        if ($data == 1) {
            $msg = "ok";
        } else {
            $msg = "Error al eliminar el usuario";
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function obtenerEstado(int $id_u)
    {
        $data = $this->model->getEstadoUsuario($id_u);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }

}

?>