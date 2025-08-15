<?php

class enviosModel extends Query{

    public function __construct() 
    {
        parent::__construct(); 
    }

    public function getEnviosDetallesCompletos()
    {
        $sql = "SELECT 
                    u.id_u, u.nombre_u, u.correo_u, u.num_contacto_u, u.tipo_documento, u.num_doc,

                    e.id_envio,e.tipo_entrega, e.municipio, e.departamento, e.tipo_via, e.numero_via_prefijo, e.numero_via_generadora_prefijo,
                    e.numero_placa, e.complemento_direccion, e.notas_envio, e.estado_envio, e.fecha_envio,  

                    dc.id_metodo_pago, dc.fecha_compra, dc.total, dc.id_envio,

                    c.id_prod, c.nom_prod, c.precio_prod, c.cantidad, c.descuento, c.sub_total

                FROM detalle_carrito dc
                INNER JOIN envios e ON dc.id_envio = e.id_envio
                INNER JOIN usuarios u ON u.id_u = e.id_u 
                INNER JOIN compras c ON dc.id_compra = c.id_compra
                WHERE u.id_rol = 3";
        return $this->selectAll($sql);
    }

    public function cambiarEstadoEnvio($id_envio, $estado_envio) {
        $sql = "UPDATE envios SET estado_envio = ? WHERE id_envio = ?";
        $params = [$estado_envio, $id_envio];
        
        $result = $this->save($sql, $params);
    
        if ($result) {
            return true;
        } else {
            error_log("Error al actualizar el estado del envío ID: $id_envio");
            return false;
        }
    }  

    public function eliminarCompraPorEnvio($id_envio) {
        $sql = "
            DELETE dc, c, e
            FROM detalle_carrito dc
            INNER JOIN compras c ON dc.id_compra = c.id_compra
            INNER JOIN envios e ON dc.id_envio = e.id_envio
            WHERE dc.id_envio = ?
        ";
        return $this->save($sql, [$id_envio]);
    }    
    
}

?>