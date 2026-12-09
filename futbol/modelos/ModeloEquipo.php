<?php
class ModeloEquipo{
    function obtenerEquipos(){
        $resultado = array();
        try {
            //Recuperar equpos de la BD y meterlo en el array como objetos
            $consulta = ConexionBD::$conexion->query('SELECT * from equipos');
            //Recuperar registros
            while($fila=$consulta->fetch()){
                $resultado[]=new Equipo($fila['id'],$fila['nombre'],$fila['cp']);
            }
        } catch (\Throwable $th) {
            throw $th;
        }
        return $resultado;
    }
    function obtenerEquipo($id){
        $resultado = null;
        try {
            //Recuperar equpos de la BD y meterlo en el array como objetos
            $consulta = ConexionBD::$conexion->prepare('SELECT * from equipos where id = ?');
            if($consulta->execute(array($id))){
                //Recuperar registros
                if($fila=$consulta->fetch()){
                    $resultado=new Equipo($fila['id'],$fila['nombre'],$fila['cp']);
                }
            }            
        } catch (\Throwable $th) {
            throw $th;
        }
        return $resultado;
    }

    function obtenerEstadisticaEquipo($id){
        $resultado = array();
        try {
            $consulta = ConexionBD::$conexion->prepare('CALL estadisticaJugador(?)');
            if($consulta->execute(array($id))){
                if($fila=$consulta->fetch()){
                    $resultado = $fila;
                }
            }
        } catch (\Throwable $th) {
            throw $th;
        }
        return $resultado;
    }
    function crearEquipo($nombre,$cp){
        $resultado = -1;
        try {
            //Ejecutar función almacenada en la BD
            $consulta = ConexionBD::$conexion->prepare('SELECT crearEquipo(?,?)');
            if($consulta->execute(array($nombre,$cp))){
                if($fila=$consulta->fetch()){
                    $resultado = $fila[0];
                }
            }
        } catch (\Throwable $th) {
            throw $th;
        }
        return $resultado;
    }
}
?>