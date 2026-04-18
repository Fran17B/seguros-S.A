<?php
// Línea 1: No dejes espacios arriba de esta etiqueta.

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recibimos los datos de Seguros Pinolero
    $nombre = $_POST['nombre'];
    $cedula = $_POST['cedula'];
    $email  = $_POST['email'];
    $pass   = $_POST['password'];

    // --- AQUÍ GUARDARÍAS EN TU BASE DE DATOS ---
    // (Tu lógica de MySQL iría aquí)

    // ESTA LÍNEA ES LA QUE HACE LA MAGIA:
    // Redirige al usuario a inicio.html de inmediato.
    header("Location: inicio.html");
    
    // Matamos el proceso para que el navegador no intente cargar este archivo.
    exit(); 
}
?>