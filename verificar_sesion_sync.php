<?php
// Script para limpiar sesiones huérfanas

include("conexion.php");

// Limpiar tokens de admins inactivos por más de 3 horas
$sql_admin = "UPDATE usuarios 
              SET token_sesion = NULL, 
                  ultimo_acceso = NULL, 
                  ip_sesion = NULL 
              WHERE token_sesion IS NOT NULL 
              AND rol_id = 1
              AND TIMESTAMPDIFF(MINUTE, ultimo_acceso, NOW()) > 180";

mysqli_query($conn, $sql_admin);

// Limpiar tokens de jurados inactivos por más de 8 horas
$sql_jurado = "UPDATE usuarios 
               SET token_sesion = NULL, 
                   ultimo_acceso = NULL, 
                   ip_sesion = NULL 
               WHERE token_sesion IS NOT NULL 
               AND rol_id = 2
               AND TIMESTAMPDIFF(MINUTE, ultimo_acceso, NOW()) > 480";

mysqli_query($conn, $sql_jurado);
?>