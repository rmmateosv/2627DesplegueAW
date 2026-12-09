<?php
require_once RAIZ.'/modelos/ModeloEquipo.php';

class FutbolistaController{
    private $modeloE;

    function __construct()
    {
        //Comprobar el perfil del usuario
        if(!isset($_SESSION['usuario']) || $_SESSION['usuario']->getPerfil()!='J'){
            header('location:futbol.html');
        }
        try {
            $this->modeloE = new ModeloEquipo();
        } catch (\Throwable $th) {
            throw $th;
        }
    }
    function cargar(){
        //Datos del equipo del jugador
        $equipo = $this->modeloE->obtenerEquipo($_SESSION['usuario']->getEquipo());
        //estadistisca de equipo
        $estadistica = $this->modeloE->obtenerEstadisticaEquipo($_SESSION['usuario']->getId());
        require RAIZ.'/vistas/vista_futbolista.php';
    }
}
?>