<?php

$host = "db";
$puerto = "3050";
$baseDatos = "/var/lib/firebird/data/biblioteca.fdb";
$usuario = "SYSDBA";
$password = "masterkey";

try {
    $conexion = new PDO(
        "firebird:dbname=$host/$puerto:$baseDatos;charset=UTF8",
        $usuario,
        $password
    );

    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}