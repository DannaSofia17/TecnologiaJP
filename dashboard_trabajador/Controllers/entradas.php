<?php

Class Entradas extends Controller
{
    public $Views;

    public function inicio()
    {
        $this->Views->getViews($this, "entradas");    
    }

    public function listarentradas()
    {
        $data = $this->model->getEntradas();
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }
    
    public function buscarProductos()
    {
        if(isset($_POST['query'])){
            $query = $_POST['query'];
            $data = $this->model->buscarProductos($query);
            $output = '';
            if(!empty($data)){
                foreach($data as $row){
                    $output .= '<div class="sugerencia">'.$row['nom_prod'].'</div>';
                }
            } else {
                $output .= '<div>No se encontraron productos</div>';
            }
            echo $output;
        }
    }

    public function getProveedores()
    {
        $data = $this->model->getProveedores();
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function registrar()
    {
        $nom_prov = $_POST['proveedor'];
        $nom_prod = $_POST['producto'];
        $cantidad = $_POST['cantidad'];
        $precio_compra = $_POST['precio_entrada'];
    
        if (empty($nom_prov) || empty($nom_prod) || empty($cantidad) || empty($precio_compra)) {
            $msg = "Todos los campos deben estar completos";
        } else {
            // Registrar la entrada
            $data = $this->model->registrarEntrada($nom_prov, $nom_prod, $cantidad, $precio_compra);
    
            // Verificar si la entrada se registró correctamente
            if ($data == "ok") {
                // Obtener el ID del producto usando el nombre del producto
                $producto = $this->model->getProductoPorNombre($nom_prod);
                if ($producto) {
                    $id_prod = $producto['id_prod'];
                    $cantidad_actual = $producto['cantidad'];
    
                    // Calcular la nueva cantidad
                    $cantidad_modificada = $cantidad_actual + $cantidad;
    
                    // Actualizar la cantidad y el estado del producto
                    $this->model->actualizarCantidad($cantidad_modificada, $id_prod);
    
                    $msg = "si";
                } else {
                    $msg = "Producto no encontrado";
                }
            } else {
                $msg = $data;
            }
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }
    
        
}

?> 