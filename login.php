<?php include("Cabecera.html") ?>
<?php
session_start();
?>
<form action="comprobacion.php" method="get">

    <h1>Escribe su nombre de usuario y contraseña:</h1>
    <p>Usuario<input type="text" name="usuario"></p>
    <p>Contraseña<input type="password" name="password"></p>
    <p><input type="submit" value="Identificar">
    <input type="reset" value="Borrar"></p>

</form>
<?php include("footer.html") ?>