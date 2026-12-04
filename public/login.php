<?php 
session_start();

if($_POST['usuario']=='Samuel' && $_POST['password']=='1234'){
    //Guardamos la usuario en la sesión
    $_SESSION['usuario']=$_POST['usuario'];
    //Guardamos la hora de login en la sesión
    date_default_timezone_set('Europe/Madrid');
    $_SESSION['ultimo_login']=date('H:i');
    //Reenviamos a principal.php
    header('Location: principal.php');
}else{
    $_SESSION['mensaje']='El usuario y/o la contraseña no son correctos';
    header('Location: index.php');
}