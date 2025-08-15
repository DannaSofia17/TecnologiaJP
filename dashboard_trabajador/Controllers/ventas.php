<?php

require_once 'C:/xampp/htdocs/TECNOLOGIAJP/dashboard_trabajador/Libraries/PHPMailer/src/Exception.php';
require_once 'C:/xampp/htdocs/TECNOLOGIAJP/dashboard_trabajador/Libraries/PHPMailer/src/PHPMailer.php';
require_once 'C:/xampp/htdocs/TECNOLOGIAJP/dashboard_trabajador/Libraries/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

Class Ventas extends Controller
{
    public $Views;

    public function inicio()
    {
        $this->Views->getViews($this, "ordenes");    
    }

    //Funcion para llamar los datos que hay en la tabla metodo_pago y hacer que aparezcan en el option de ordenes.
    public function getmetodopago() 
    {
        $data = $this->model->getmetodopago();
        echo json_encode($data);
    }

    //Funcion para llamar productos existentes para generar una venta o compra
    public function buscarProductos()
    {
        $term = $_GET['term'];
        $data = $this->model->buscarProductos($term);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }
    public function buscarproducto($nom_prod)
    {
        $data = $this->model->getPronombre($nom_prod);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function verificarCantidad() {
        // Asegurarse de que el id_prod exista en el POST
        if (!isset($_POST['id_prod']) || empty($_POST['id_prod'])) {
            echo json_encode("Error: Producto no especificado");
            die();
        }
    
        // Definir id_prod primero
        $id_prod = intval($_POST['id_prod']);  // Convertir a entero para evitar errores de tipo
    
        // Obtener cantidad de la tabla productos
        $producto = $this->model->getProductos($id_prod);
        
        // Asegurarse de que el producto fue encontrado en la base de datos
        if (!$producto) {
            echo json_encode("Error: Producto no encontrado");
            die();
        }
    
        $cantidadProducto = intval($producto['cantidad']);
    
        // Obtener cantidad de la tabla detalles
        $detalle = $this->model->consultarventa($id_prod);
        
        // Si no hay detalles, es un producto nuevo, se permite registrar
        if (!$detalle) {
            echo json_encode("ok");  // Permite registrar el producto
        } else {
            $cantidadDetalle = intval($detalle['cantidad']);
            
            // Si la cantidad de detalles es igual o mayor a la cantidad del producto, no se permite modificar
            if ($cantidadDetalle >= $cantidadProducto) {
                echo json_encode("no_modificable");
            } else {
                echo json_encode("ok");  // Permite modificar el producto si no alcanza la cantidad máxima
            }
        }
        die();
    }    

    //Funcion para permitir que se guarde y modifique un producto que se llamo en el formulario en la tabla y la base de datos
    public function ingresar() {
        $id_prod = $_POST['id_prod'];

        $datos = $this->model->getProductos($id_prod);
    
        if ($datos['estado'] != 'disponible') {
            echo json_encode("no_disponible");
            die();
        }
    
        $cantidad_solicitada = intval($_POST['cantidad']);
        $cantidad_disponible = intval($datos['cantidad']);

        if ($cantidad_solicitada > $cantidad_disponible) {
            echo json_encode(["status" => "cantidad_insuficiente", "disponible" => $cantidad_disponible]);
            die();
        }
    
        $id_prod = $datos['id_prod'];
        $nom_prod = $datos['nom_prod'];
        $precio_prod = floatval(str_replace(',', '.', str_replace('.', '', $_POST['precio'])));

        $descuento = floatval($_POST['descuento']);

        if ($descuento < 0) {
            echo json_encode("descuento_incorrecto");
            die();
        }

        $sub_total = floatval(str_replace(',', '.', str_replace('.', '', $_POST['Sub_total'])));
    
        $comprobar = $this->model->consultarventa($id_prod);
    
        if (empty($comprobar)) {
            $data = $this->model->registrarventas($id_prod, $nom_prod, $cantidad_solicitada, $precio_prod, $descuento, $sub_total);
    
            if ($data == "ok") {
                $msg = "ok";
            } else {
                $msg = "Error al ingresar el producto";
            }
        } else {
            $total_cantidad = $comprobar['cantidad'] + $cantidad_solicitada;
            $precio = $precio_prod;
            if ($descuento == 0) {
                $sub_total = ($precio * $total_cantidad);
            } else {
                $resultado = ($precio * $descuento) / 100;
                $total = ($precio - $resultado) * $total_cantidad;
                $sub_total = $total;
            }
    
            $data = $this->model->actualizarventa($precio_prod, $total_cantidad, $descuento, $sub_total, $id_prod);
            if ($data == "modificado") {
                $msg = "modificado";
            } else {
                $msg = "Error al modificar el producto";
            }
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }        

    //Funcion para traer los productos agregados a la tabla 
    public function listar()
    {
        $data['detalle'] = $this->model->getlistar();
        $data['total'] = $this->model->calcularventa();
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }

    //Funcion para eliminar un producto agregado a la tabla 
    public function delete($id_prod)
    {
        $data = $this->model->deleteventa($id_prod);
        if ($data == 'ok') {
            $msg = 'ok';
        }else{
            $msg = 'error';
        }
        echo json_encode($msg);
        die();
    }

    //Funcion para calcular el total final y guardarlo en la base de datos
    public function registrarcompra() {
        try {
            $precio_pagado = isset($_POST['Precio_pagado']) ? str_replace('.', '', $_POST['Precio_pagado']) : null;
            $devuelta = isset($_POST['devuelta']) ? str_replace('.', '', $_POST['devuelta']) : null;
            $cliente = $_POST['cliente'] ?? null;
            $cedula = $_POST['cedula'] ?? null;
            $telefono = $_POST['telefono'] ?? null;
            $correo = $_POST['correo'] ?? null;
            $tipo_venta = $_POST['tipo_venta'] ?? null;
            $id_metodo_pago = isset($_POST['id_metodo_pago']) ? (int)$_POST['id_metodo_pago'] : null;
    
            if (is_null($precio_pagado) || $precio_pagado === '') {
                echo json_encode(['error' => 'Error: Precio pagado es obligatorio.'], JSON_UNESCAPED_UNICODE);
                die();
            }
    
            if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                echo json_encode(['error' => 'Error: Correo no es válido.'], JSON_UNESCAPED_UNICODE);
                die();
            }
    
            $total = $this->model->calcularventa();
            $total_formatted = number_format($total['TOTAL'], 0, '', '.');
            $precio_pagado_formatted = number_format((float)str_replace('.', '', $precio_pagado), 0, '', '.');
            $devuelta_formatted = number_format((float)str_replace('.', '', $devuelta), 0, '', '.');
    
            // Obtener el próximo id_compra
            $id_compra = $this->model->obtenerProximoIdCompra();
    
            // Registrar la venta usando el id_compra como id_venta
            $data = $this->model->registrarcompra($total_formatted, $precio_pagado_formatted, $devuelta_formatted, $cliente, $cedula, $telefono, $correo, $tipo_venta, $id_metodo_pago, $id_compra);
    
            if ($data == 'ok') {
                $detalle = $this->model->getlistar();
                foreach ($detalle as $row) {
                    $id_prod = $row['id_prod'];
                    $nom_prod = $row['nom_prod'];
                    $precio_prod = str_replace('.', '', $row['precio_prod']);
                    $cantidad = (int)$row['cantidad'];
                    $descuento = (int)$row['descuento'];
    
                    $precio = (float)str_replace('.', '', $precio_prod);
                    $total_cantidad = $cantidad;
                    if ($descuento === 0) {
                        $sub_total = $precio * $total_cantidad;
                    } else {
                        $descuento_calculado = ($precio * $descuento) / 100;
                        $sub_total = ($precio - $descuento_calculado) * $total_cantidad;
                    }
    
                    // Formatear precio_prod y sub_total
                    $precio_prod_formatted = number_format($precio, 0, '', '.');
                    $sub_total_formatted = number_format($sub_total, 0, '', '.');
    
                    // Insertar el detalle de la compra
                    $this->model->registrardetallecompra($id_compra, $id_prod, $nom_prod, $precio_prod_formatted, $cantidad, $descuento, $sub_total_formatted);
    
                    $cantidad_actual = $this->model->getProductos($id_prod);
                    $cantidad_modificada = $cantidad_actual['cantidad'] - $cantidad;
                    $this->model->actualizarCantidad($cantidad_modificada, $id_prod);
                }
    
                // Vaciar los detalles de la compra
                $vaciar = $this->model->vaciarDetalle();
                if ($vaciar == 'ok') {
                    $msg = array('msg' => 'ok', 'id_compra' => $id_compra); // Aquí id_compra es igual a id_venta
                } else {
                    $msg = 'Error al vaciar el detalle de la compra';
                }
            } else {
                $msg = 'Error al realizar la venta';
            }
            echo json_encode(['message' => $msg], JSON_UNESCAPED_UNICODE);
            die();
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                echo json_encode(['error' => 'Error: Entrada duplicada. Verifique los datos ingresados.'], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode(['error' => 'Error inesperado: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
            }
            die();
        } catch (Exception $e) {
            echo json_encode(['error' => 'Error inesperado: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
            die();
        }
    }    

    public function generarPdf($id_compra)
    {
        $empresa = $this->model->getEmpresa();
        $venta = $this->model->getVentaById($id_compra);
        $productos = $this->model->getproductoscompra($id_compra);
    
        require(__DIR__ . '/../Libraries/fpdf/fpdf.php');
    
        $fecha = $venta['fecha'];
        $fecha_pago = explode(' ', $venta['fecha'])[0];
        $cliente = $venta['cliente'];
        $identificacion = $venta['identificacion'];
        $telefono = $venta['telefono'];
        $correo = $venta['correo'];
        $total = $venta['total'];
        $tipo_venta = $venta['tipo_venta'];
        $id_metodo_pago = $venta['id_metodo_pago'];
        $precio_pagado = $venta['precio_pagado'];
        $devuelta = $venta['devuelta'];
    
        $metodopagos = $this->model->getmetodopagos($id_metodo_pago);
        $metodo_pago = $metodopagos['metodo_pago'];
    
        $pdf = new FPDF('P', 'mm', array(96, 190));
        $pdf->AddPage();
        $pdf->SetAutoPageBreak(false);
        $pdf->SetTitle('Factura y reporte compra');
        $pdf->SetFont('Arial', 'B', 14);
    
        // Imprimir contenido
        $pdf->SetXY(20, 9);
        $pdf->Cell(60, 10, $empresa['nombre_emp'], 0, 0, 'L');
    
        $pdf->Image(base_url . '../assets/images/img/Logo.png', 64, 9, 8, 8);
    
        $pdf->Ln(14);
    
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetX(10);
        $pdf->Cell(10, 4, 'Fecha:', 0, 0, 'L');
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell(10, 4, $fecha, 0, 1, 'L');
    
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetX(10);
        $pdf->Cell(20, 4, utf8_decode('N° de Factura:'), 0, 0, 'L');
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell(20, 4, $id_compra, 0, 1, 'L');
    
        $pdf->SetFont('Arial', 'B', 6);
        $pdf->SetX(55);
        $pdf->Cell(21, -20, utf8_decode('Nit:'), 0, 0, 'R');
        $pdf->SetFont('Arial', '', 6);
        $pdf->Cell(11, -20, $empresa['nit'], 0, 1, 'R');
    
        $pdf->Ln(23);
    
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetX(10);
        $pdf->Cell(10, 5, 'Factura para:', 0, 1, 'L');
    
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetX(10);
        $pdf->Cell(12, 4, utf8_decode('Nombre:'), 0, 0, 'L');
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell(12, 4, $cliente, 0, 1, 'L');
    
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetX(10);
        $pdf->Cell(6, 4, utf8_decode('CC:'), 0, 0, 'L');
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell(6, 4, $identificacion, 0, 1, 'L');
    
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetX(10);
        $pdf->Cell(6, 4, utf8_decode('Tel:'), 0, 0, 'L');
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell(6, 4, $telefono, 0, 1, 'L');
    
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetX(10);
        $pdf->Cell(11, 4, utf8_decode('Correo:'), 0, 0, 'L');
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell(11, 4, $correo, 0, 1, 'L');
    
        $pdf->Ln(5);
    
        /* Encabezado de productos */
        $pdf->SetFillColor(0,0,0);
        $pdf->SetTextColor(255,255,255);
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->SetX(8);
        $pdf->Cell(20, 5, 'Productos', 1, 0, 'C', true); 
        $pdf->Cell(15, 5, 'Precio', 1, 0, 'C', true);
        $pdf->Cell(15, 5, 'Cantidad', 1, 0, 'C', true);
        $pdf->Cell(15, 5, 'Descuento', 1, 0, 'C', true);
        $pdf->Cell(15, 5, 'Sub Total', 1, 1, 'C', true);
    
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetX(8);
        $pdf->SetTextColor(0, 0, 0);
        foreach ($productos as $row) {
            $x = $pdf->GetX();
            $y = $pdf->GetY();
    
            $nombre_producto = $row['nom_prod'];
            $pdf->MultiCell(20, 4, $nombre_producto, 1, 'C');
            $height = $pdf->GetY() - $y;
    
            $pdf->SetXY($x + 20, $y);
    
            $pdf->Cell(15, $height, $row['precio_prod'], 1, 0, 'C');
            $pdf->Cell(15, $height, $row['cantidad'], 1, 0, 'C');
            $pdf->Cell(15, $height, $row['descuento'], 1, 0, 'C');
            $pdf->Cell(15, $height, $row['sub_total'], 1, 1, 'C');
            $pdf->SetX(8);
        }
    
        // Ajustar la altura final de la página
        $current_y = $pdf->GetY();
        $pdf->Ln(4);
    
        $pdf->SetX(-60);
        $pdf->SetY($current_y + 4);
        $pdf->SetFont('Arial', 'B', 8.5);
        $pdf->Cell(77, 5, 'Total a pagar:', 0, 1, 'R');
        $pdf->SetFont('Arial', '', 8.5);
        $pdf->Cell(76, 4, $total, 0, 1, 'R');
    
        $pdf->SetY($current_y + 4);
        $pdf->SetFont('Arial', 'B', 8.5);
        $pdf->Cell(77, 5, 'Tipo venta:', 0, 1, 'L');
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(73, 4, $tipo_venta, 0, 0, 'L');
    
        $pdf->Ln(8);
        $pdf->SetFont('Arial', 'B', 8.5);
        $pdf->Cell(77, 5, utf8_decode('Método de pago:'), 0, 1, 'L');
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(73, 4, $metodo_pago, 0, 0, 'L');
    
        $pdf->SetX(-60);
        $pdf->SetY($current_y + 15);
        $pdf->SetFont('Arial', 'B', 8.5);
        $pdf->Cell(66, 5, 'Pago:', 0, 1, 'R');
        $pdf->SetFont('Arial', '', 8.5);
        $pdf->Cell(76, 3, $precio_pagado, 0, 1, 'R');
    
        $pdf->SetX(-60);
        $pdf->SetY($current_y + 25);
        $pdf->SetFont('Arial', 'B', 8.5);
        $pdf->Cell(71, 5, 'Devuelta:', 0, 1, 'R');
        $pdf->SetFont('Arial', '', 8.5);
        $pdf->Cell(76, 2, $devuelta, 0, 1, 'R');
    
        // Mensaje de agradecimiento
        $pdf->SetY($current_y + 40); // Ajustar la posición para el mensaje
        $pdf->SetFont('Courier', 'BI', 12);
        $pdf->Cell(0, 10, utf8_decode('¡Gracias por su compra!'), 0, 1, 'C');
    
        // Ajustar la altura de la página según el contenido
        $alturaFinal = $pdf->GetY() + 10; // Agregar un margen adicional
        $pdf->PageSize[1] = min($alturaFinal, 500); // Ajustar la altura a la página inicial si es menor

        $ruta_pdf = dirname(__DIR__) . '/Facturas/factura_' . $id_compra . '.pdf';
        $pdf->Output('F', $ruta_pdf);
        $pdf->Output('I', 'Factura_' . $id_compra . '.pdf');

        return $ruta_pdf;
    }

    public function enviarCorreo() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['error' => 'Método no permitido']);
            return;
        }
    
        $id_compra = $_POST['id_compra'] ?? null;
        if (!$id_compra) {
            echo json_encode(['error' => 'ID de compra no proporcionado']);
            return;
        }
    
        $venta = $this->model->getVentaById($id_compra);
        if (!$venta) {
            echo json_encode(['error' => 'Venta no encontrada']);
            return;
        }
    
        $correo = $venta['correo'];
        $ruta_pdf = $this->generarPdf($id_compra);
    
        // Verificar que el PDF fue generado correctamente
        if (!file_exists($ruta_pdf) || filesize($ruta_pdf) == 0) {
            echo json_encode(['error' => 'El archivo PDF no se generó correctamente']);
            return;
        }
    
        // Configurar PHPMailer
        $mail = new PHPMailer(true);
    
        try {
            // Configuración del servidor de correo
            $mail->SMTPDebug = 0;
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'tecnologiajp26@gmail.com';
            $mail->Password = 'qwgs iolg lbmo fpss';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;
    
            // Configuración del correo
            $mail->setFrom('tecnologiajp26@gmail.com', 'TECNOLOGIA JP');
            $mail->addAddress($correo);
    
            // Adjuntar PDF con el tipo MIME correcto
            $mail->addAttachment($ruta_pdf, 'Factura_' . $id_compra . '.pdf', 'base64', 'application/pdf');
    
            // Contenido del correo
            $mail->isHTML(true);
            $mail->Subject = 'Factura de Compra ';
            $mail->Body = 'Hola, <br><br>Esta es tu factura de compra. Revisa los detalles de tu transacción y conserva el documento para futuras referencias. Si tienes alguna pregunta o inquietud, por favor contáctanos.<br><br>Gracias por elegirnos,<br>TECNOLOGIA JP.';
    
            // Enviar correo y eliminar archivo PDF después del envío
            if ($mail->send()) {
                unlink($ruta_pdf); // Eliminar solo si el correo se envió correctamente
                echo json_encode(['message' => 'Correo enviado con éxito']);
            } else {
                echo json_encode(['error' => 'El correo no pudo ser enviado.']);
            }
        } catch (Exception $e) {
            echo json_encode(['error' => "El correo no pudo ser enviado. Error: {$mail->ErrorInfo}"]);
        }
    }
}

?>