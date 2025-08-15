<?php

class Ajustes extends Controller
{
    public $Views;

    public function inicio()
    {
        $this->Views->getViews($this, "Ajustes");
    }
}

?>