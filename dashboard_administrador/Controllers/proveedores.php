<?php

Class Proveedores extends Controller
{
    public $Views;

    public function inicio()
    {
        $this->Views->getViews($this, "proveedores");    
    }

    public function listarProveedores()
    {
        $data = $this->model->getProveedores();
        for ($i = 0; $i < count($data); $i++) {
            if ($data[$i]['estado'] == 'Activo') {
                $data[$i]['estado'] = '<span class="badge badge-success">Activo</span>';
            }else{
                $data[$i]['estado'] = '<span class="badge badge-danger">Inactivo</span>';
            }

            $data[$i]["acciones"] = '<div>
                <button id="btn" class="bi bi-pencil-square" type="button" onclick="btnEditarproveedor('.$data[$i]['id_prov'].');"></button>
                <button id="btn" class="bi bi-dash-circle" type="button" onclick="btndesactivarproveedor('.$data[$i]['id_prov'].');" style="border: ##f12b2b; background: #f12b2b;"></button>
                <button id="btn" class="bi bi-arrow-repeat" type="button" onclick="btnReingresarproveedor('.$data[$i]['id_prov'].');" style="background: #28a745;"></button>
                <button id="btn" class="bi bi-trash" type="button" onclick="btnEliminarproveedor('.$data[$i]['id_prov'].');" style="background: #dc3545;"></button>
            </div>';
        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function registrar()
    {
        $nom_prov = isset($_POST['nombre_prov']) ? $_POST['nombre_prov'] : null;
        $telefono_prov = isset($_POST['telefono_prov']) ? $_POST['telefono_prov'] : null;
        $correo_prov = isset($_POST['correo_prov']) ? $_POST['correo_prov'] : null;
        $direccion_prov = isset($_POST['direccion_prov']) ? $_POST['direccion_prov'] : null;
        $estado = isset($_POST['estado']) ? $_POST['estado'] : null;
        $id_prov = isset($_POST['id_prov']) ? $_POST['id_prov'] : "";
    
        if (empty($nom_prov) || empty($telefono_prov) || empty($correo_prov) || empty($direccion_prov) || empty($estado)) {
            $msg = "Todos los campos deben estar completos";
        } else {
            if ($id_prov == "") {
                $data = $this->model->registrarproveedor($nom_prov, $telefono_prov, $correo_prov, $direccion_prov, $estado);
        
                if ($data == "ok") {
                    $msg = "si";
                } else if ($data == "existe") {
                    $msg = "¡El proveedor ya existe! Por favor, intenta con otro.";
                } else {
                    $msg = "Error al registrar el proveedor";
                }
            } else {
                $data = $this->model->modificarproveedor($nom_prov, $telefono_prov, $correo_prov, $direccion_prov, $estado, $id_prov);
        
                if ($data == "modificado") {
                    $msg = "modificado";
                } else {
                    $msg = "Error al modificar el proveedor";
                }
            }
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }    

    public function editar(int $id_prov)
    {
        $data = $this->model->editarproveedor($id_prov);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function desactivar(int $id_prov)
    {
        $data = $this->model->accionproveedor("Inactivo",$id_prov);
        if ($data == 1) {
            $msg = "ok";
        }else{
            $msg = "Error al desactivar el proveedor";
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function reingresar(int $id_prov)
    {
        $data = $this->model->accionproveedor("Activo",$id_prov);
        if ($data == 1) {
            $msg = "ok";
        }else{
            $msg = "Error al activar el proveedor";
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function eliminar($id_prov)
    {
        $id_prov = intval($id_prov); // Convertir a entero
        $data = $this->model->eliminarproveedor($id_prov);
        if ($data == 1) {
            $msg = "ok";
        } else {
            $msg = "Error al eliminar el proveedor";
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }
}


?> 