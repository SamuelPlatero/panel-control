<?php 

session_start();
if(!isset($_SESSION['usuario'])){
    $_SESSION['mensaje']="No has iniciado sesión";
    header('Location: index.php');
    exit;
}