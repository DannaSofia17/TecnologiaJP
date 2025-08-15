<?php

Class reportes extends Controller
{
    public $Views;

    public function inicio()
    {
        $this->Views->getViews($this, "historialventas");    
    }

    public function listarreportes()
    {
        $data = $this->model->gethistorialcompras();
        for ($i=0; $i < count($data); $i++) {
            $data[$i]["acciones"] = '<div>
            <a id="btnreportes" class="btn btn-danger" href="'.base_url."ventas/generarPdf/".$data[$i]['id_venta'].'" target="_blank"><i class="bi bi-file-pdf"></i></a>
            </div>';
        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }
}

?>