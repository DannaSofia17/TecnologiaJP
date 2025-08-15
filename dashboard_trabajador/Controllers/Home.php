<?php

Class Home extends Controller
{

    public $Views;

    public function inicio()
    {
        $this->Views->getViews($this, "inicio");
    }
}

?> 