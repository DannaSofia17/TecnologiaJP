<?php

Class envios extends Controller
{
    public $Views;

    public function inicio()
    {
        $this->Views->getViews($this, "envios");    
    }

    public function listar() {
        $EnviosCompletos = $this->model->getEnviosDetallesCompletos();
        
        $enviosAgrupados = [];
        
        foreach ($EnviosCompletos as $envio) {
            $id_envio = $envio['id_envio'];
            
            // Si no existe el envio en el arreglo agrupado, crearlo
            if (!isset($enviosAgrupados[$id_envio])) {
                $enviosAgrupados[$id_envio] = [
                    'id_u' => $envio['id_u'],
                    'estado_envio' => $envio['estado_envio'], // Devuelve el estado como texto plano
                    'nombre_u' => $envio['nombre_u'],
                    'correo_u' => $envio['correo_u'],
                    'num_contacto_u' => $envio['num_contacto_u'],
                    'tipo_documento' => $envio['tipo_documento'],
                    'num_doc' => $envio['num_doc'],
                    'id_envio' => $envio['id_envio'],
                    'tipo_entrega' => $envio['tipo_entrega'],
                    'municipio' => $envio['municipio'],
                    'departamento' => $envio['departamento'],
                    'tipo_via' => $envio['tipo_via'],
                    'numero_via_prefijo' => $envio['numero_via_prefijo'],
                    'numero_via_generadora_prefijo' => $envio['numero_via_generadora_prefijo'],
                    'numero_placa' => $envio['numero_placa'],
                    'complemento_direccion' => $envio['complemento_direccion'],
                    'notas_envio' => $envio['notas_envio'],
                    'fecha_compra' => $envio['fecha_compra'],
                    'total' => $envio['total'],
                    'id_metodo_pago' => $envio['id_metodo_pago'],
                    'productos' => [],  // Crear un arreglo para los productos
                    'acciones' => '<div> 
                    <button id="btn" class="bi bi-eye-fill" type="button" onclick="frmEnvios(' . $envio['id_envio'] . ')" style="background: #6f42c1;"></button>
                    <button id="btn" class="bi bi-pencil-square" type="button" onclick="btnEditarestado(' . $envio['id_envio'] . ')"></button>
                    <button id="btn" class="bi bi-trash" type="button" onclick="btnEliminarProducto('.$envio['id_envio'].');" style="background: #dc3545;"></button> 
                    </div>'
                ];
            }
            
            // Agregar los productos al arreglo del envío correspondiente
            $enviosAgrupados[$id_envio]['productos'][] = [
                'id_prod' => $envio['id_prod'],
                'nom_prod' => $envio['nom_prod'],
                'precio_prod' => $envio['precio_prod'],
                'cantidad' => $envio['cantidad'],
                'sub_total' => $envio['sub_total']
            ];
        }
        
        // Convertir el array en el formato adecuado para DataTables
        $data = array_values($enviosAgrupados);
    
        header('Content-Type: application/json');
        echo json_encode(['data' => $data], JSON_UNESCAPED_UNICODE);
        exit;
    }    
    
    public function actualizarEstado() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id_envio = $_POST['id_envio'] ?? null;
            $estado_envio = $_POST['estado_envio'] ?? null;
    
            if (!$id_envio || !$estado_envio) {
                echo json_encode(['success' => false, 'message' => 'Datos incompletos.']);
                exit;
            }
    
            $resultado = $this->model->cambiarEstadoEnvio($id_envio, $estado_envio);
    
            if ($resultado) {
                echo json_encode(['success' => true, 'message' => 'Estado actualizado.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error en la base de datos.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
        }
        exit;
    } 
    
    public function eliminarCompra() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id_envio = $_POST['id_envio'] ?? null;

            if (!$id_envio) {
                echo json_encode(['success' => false, 'message' => 'ID de envío no proporcionado.']);
                exit;
            }

            // Llamar al modelo para eliminar el envío y los registros relacionados
            $resultado = $this->model->eliminarCompraPorEnvio($id_envio);

            if ($resultado) {
                echo json_encode(['success' => true, 'message' => 'Envío eliminado con éxito.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al eliminar el envío.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
        }
        exit;
    }
    
}

?>