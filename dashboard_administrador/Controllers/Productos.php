<?php

Class Productos extends Controller
{
    public $Views;

    public function inicio()
    {
        $data['proveedor'] = $this->model->getproveedor();
        $data['categoria'] = $this->model->getcategoria();
        $this->Views->getViews($this, "existencias", $data);    
    }

    public function listar()
    {
        $data = $this->model->getProductos();
        for ($i=0; $i < count($data); $i++) {
            $data[$i]['imagen'] = '<img class="img-thumbnail" src="'. base_url. "../assets/images/img/". $data[$i]['foto'].'" width="65">';
            if ($data[$i]["estado"] == 'disponible') {
                $data[$i]["estado"] = '<span class="badge badge-success">Disponible</span>';
            }else{
                $data[$i]["estado"] = '<span class="badge badge-danger">No disponible</span>';
            }

            if ($data[$i]['cantidad'] < 1) {
                $data[$i]["estado"] = '<span class="badge badge-danger">No disponible</span>';
                $data[$i]['cantidad'] = 0;
            }
            
            $data[$i]["acciones"] = '<div>
            <button id="btn" class="bi bi-pencil-square" type="button" onclick="btnEditarproducto('.$data[$i]['id_prod'].');"></button>
            <button id="btn" class="bi bi-dash-circle" type="button" onclick="btndesactivarproducto('.$data[$i]['id_prod'].');" style="border: ##f12b2b; background: #f12b2b;"></button>
            <button id="btn" class="bi bi-arrow-repeat" type="button" onclick="btnReingresarproducto('.$data[$i]['id_prod'].');" style="background: #28a745;"></button>  
            <button id="btn" class="bi bi-trash" type="button" onclick="btnEliminarProducto('.$data[$i]['id_prod'].');" style="background: #dc3545;"></button> 
            </div>';
        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function registrar()
    {
        $nom_prod = $_POST['nombre'];
        $marca_prod = $_POST['marca'];
        $estado = $_POST['estado'];
        $cantidad = $_POST['cantidad'];
        $precio_prod = $_POST['precio'];
        $precio_compra = $_POST['precio_compra'];
        $color = $_POST['color'];
        $descripcion = $_POST['descripcion'];
        $id_prov = $_POST['id_prov'];
        $id_categoria = $_POST['id_categoria'];
        $id_prod = isset($_POST['id_prod']) ? $_POST['id_prod'] : "";
    
        $img = isset($_FILES['imagen']) ? $_FILES['imagen'] : null;
        $name = $img ? $img['name'] : "";
        $tmpname = $img ? $img['tmp_name'] : "";
        $fecha = date("YmdHis");
    
        $imagen_a_eliminar = isset($_POST['imagen_a_eliminar']) ? $_POST['imagen_a_eliminar'] : "";
    
        // Si la cantidad es menor a 1, cambia el estado a "No disponible"
        if ($cantidad < 1) {
            $estado = 'No disponible';
        }
        $estadoProveedor = $this->model->verificarProveedorActivo($id_prov);

        if ($estadoProveedor != 'Activo') {
            $msg = "El proveedor está inactivo. Por favor, elija otro.";
        } else if (empty($nom_prod) || empty($marca_prod) || empty($estado) || empty($cantidad) || empty($precio_prod) || empty($precio_compra) || empty($color) || empty($descripcion) || empty($id_prov) || empty($id_categoria)) {
            $msg = "Todos los campos deben estar completos";
        } else {
            if (!empty($name)) {
                $imgNombre = $name;
                $destino = "../assets/images/img/" . $imgNombre;
            } else if (!empty($_POST['foto_actual']) && empty($name)) {
                $imgNombre = $_POST['foto_actual'];
            } else {
                $imgNombre = "default.png";
            }
    
            if ($id_prod == "") {
                $data = $this->model->registrarproducto($nom_prod, $marca_prod, $estado, $cantidad, $precio_prod, $color, 
                $descripcion, $id_prov, $id_categoria, $imgNombre);
    
                if ($data == "ok") {
                    // Si se ha subido una imagen, moverla al destino
                    if (!empty($name)) {
                        move_uploaded_file($tmpname, $destino);
                    }
                
                    // Registrar en la tabla entradas
                    try {
                        $dataEntrada = $this->model->registrarEntrada($id_prov, $nom_prod, $cantidad, $precio_compra);
                        if ($dataEntrada == "ok") {
                            $msg = "si"; // Todo ha sido registrado correctamente
                        } else {
                            $msg = "Error al registrar la entrada"; // Error en la tabla entradas
                        }
                    } catch (Exception $e) {
                        $msg = "Error: " . $e->getMessage();
                    }                    
                } else if ($data == "existe") {
                    $msg = "¡El producto ya existe! Por favor, intenta con otro.";
                } else {
                    $msg = "Error al registrar el Producto";
                }
                
            } else {
                $data = $this->model->modificarproducto($nom_prod, $marca_prod, $estado, $precio_prod, $color, 
                $descripcion, $id_prov, $id_categoria, $imgNombre, $id_prod);
    
                if ($data == "modificado") {
                    if (!empty($name)) {
                        if (!empty($imagen_a_eliminar) && $imagen_a_eliminar !== "default.png") {
                            $imgAnterior = "../assets/images/img/" . $imagen_a_eliminar;
                            if (file_exists($imgAnterior)) {
                                unlink($imgAnterior);
                            }
                        }
                        move_uploaded_file($tmpname, $destino);
                    } else if (!empty($imagen_a_eliminar) && $imagen_a_eliminar !== "default.png") {
                        $imgAnterior = "../assets/images/img/" . $imagen_a_eliminar;
                        if (file_exists($imgAnterior)) {
                            unlink($imgAnterior);
                        }
                    }
                    $msg = "modificado";
                } else {
                    $msg = "Error al modificar el Producto";
                }
            }
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }             

    public function editar(int $id_prod)
    {
        $data = $this->model->editarproducto($id_prod);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function desactivar(int $id_prod)
    {
        $data = $this->model->accionproducto("No disponible",$id_prod);
        if ($data == 1) {
            $msg = "ok";
        }else{
            $msg = "Error al desactivar el producto";
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function reingresar(int $id_prod)
    {
        $data = $this->model->accionproducto("disponible",$id_prod);
        if ($data == 1) {
            $msg = "ok";
        }else{
            $msg = "Error al activar el producto";
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function eliminar(int $id_prod)
    {
        try {
            $data = $this->model->eliminarProducto($id_prod);
            if ($data == 1) {
                $msg = "ok";
            } else {
                $msg = "Error al eliminar el producto";
            }
        } catch (Exception $e) {
            $msg = "Error interno: " . $e->getMessage();
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }
}

?> 