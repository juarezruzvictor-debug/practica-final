<?php
if($_POST){
    $nombre = $_POST["nombre"];
    $email = $_POST["email"];
    $mensaje = $_POST["mensaje"];

    echo "Gracias " . $nombre . "<br>";
    echo "Email: " . $email . "<br>";
    echo "Mensaje: " . $mensaje;
}
else{
    echo "No se ha enviado nada";
}
?>
