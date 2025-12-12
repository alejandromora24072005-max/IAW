<?php include("Cabecera.html") ?>
<?php
session_start();
include("recoge.php");
$usuario=recoge("usuario");
$password=recoge("password");
$desconectar=recoge("desconectar");
$_SESSION["conectado"]=false;
if($usuario=="" || $password==""){
    $_SESSION["conectado"]=false;
    header("Location:login.php");
} elseif($usuario!="admin" || $password!="P4ssw0rd"){
    $_SESSION["conectado"]=false;
    header("Location:login.php");
} else {
    $_SESSION["conectado"]=true;
    header("Location:index.php");
}
if($desconectar=="Si"){
    session_destroy();
} elseif($desconectar=="No"){
     $_SESSION["conectado"]=true;
    header("Location:index.php");
}
?>
<?php include("footer.html") ?>