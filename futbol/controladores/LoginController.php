<?php
require_once RAIZ.'/modelos/ModeloLogin.php';

class LoginController{
    public $modelo;
    
    function __construct()
    {
        $this->modelo = new ModeloLogin();
    }
    function login(){ 
        //Si hay un usuario logueado, en función del perfil
        //redirige a su controlador
        if(isset($_SESSION['usuario'])){
            //Comprobar perfil
            if($_SESSION['usuario']->getPerfil()=='F'){
                //Cargar el controlador de Federación
                header('location:index.php?controlador=federacion&accion=cargar');
            }
            elseif($_SESSION['usuario']->getPerfil()=='A'){
                //Cargar el controlador de Federación
                header('location:index.php?controlador=arbitro&accion=cargar');
            }
            elseif($_SESSION['usuario']->getPerfil()=='J'){
                //Cargar el controlador de Federación
                header('location:index.php?controlador=futbolista&accion=cargar');
            }
        }       
        //Cargar la vista
        require RAIZ.'/vistas/vista_login.php';
    }

    function loguear(){ 
        try {
            if(empty($_POST['dni']) || empty($_POST['ps'])){
                throw new Exception('Debes rellenar dni y contraseña');               
            }
            else{
                //Validar si el dni y la contraseña son correctos
                $u=$this->modelo->loguear($_POST['dni'],$_POST['ps']);
                if($u==null){
                    //Login incoreccto
                    throw new Exception('Datos incorrectos'); 
                }
                else{
                    //Guardar en una variable de sesión los datos del usuario logueado
                    $_SESSION['usuario'] = $u;
                    //REcargar index, para que se actualice el aray $_SESSION
                    header('location:index.php');
                }
            }
        } catch (\Throwable $th) {
           $_SESSION['error'][]=$th->getMessage();
        }  
        require RAIZ.'/vistas/vista_login.php';           
    }
    function salir(){
        //Cerrar sesión y redirigir a index
        session_destroy();
        header('location:futbol.html');
    }
    function crearU(){
        try {
            //Chequear que se rellenand los datos
            if(empty($_POST['dni']) || empty($_POST['nombre']) || empty($_POST['perfil'])){
                throw new Exception('Rellena dni, nombre y perfil');
            }
            if($_POST['perfil']=='J' && empty($_POST['equipo'])){
                throw new Exception('Rellena equipo para los jugadores');
            }
            //Insert de usuario
            $u=new Usuario(null, $_POST['dni'],$_POST['nombre'],
                $_POST['perfil'],($_POST['perfil']=='J'?$_POST['equipo']:null));
            if(!$this->modelo->crearUsuario($u)){
                throw new Exception('Error al crear el usuario');
            }
        } catch (\Throwable $th) {
           $_SESSION['error'][]=$th->getMessage();
        }
        //Redirigimos a la página federación/usuarios
        header('location:index.php?controlador=federacion&accion=usuarios');        
    }
    function borrarU(){
        try {
            //Delete de usuario
            if(!$this->modelo->borrarUsuario($_POST['borrar'])){
                throw new Exception('Error al borrar el usuario');
            }
        } catch (\Throwable $th) {
           $_SESSION['error'][]=$th->getMessage();
        }
        //Redirigimos a la página federación/usuarios
        header('location:index.php?controlador=federacion&accion=usuarios'); 
    }
    function guardarU(){
        try {
            //Chequear que se rellenan los datos
            if(empty($_POST['nombre']) || empty($_POST['perfil'])){
                throw new Exception('Rellena nombre y perfil');
            }
            if($_POST['perfil']=='J' && empty($_POST['equipo'])){
                throw new Exception('Rellena equipo para los jugadores');
            }
            //Update de usuario
            $u=new Usuario(null,$_POST['guardar'],$_POST['nombre'],
                $_POST['perfil'],($_POST['perfil']=='J'?$_POST['equipo']:null));
            if(!$this->modelo->modificarUsuario($u)){
                throw new Exception('Error al modificar el usuario');
            }
        } catch (\Throwable $th) {
           $_SESSION['error'][]=$th->getMessage();
        }
        //Redirigimos a la página federación/usuarios
        header('location:index.php?controlador=federacion&accion=usuarios');     
    }
    
}
?>