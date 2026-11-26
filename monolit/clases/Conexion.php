<?php
// Clase que se encarga SOLO de conectarse a la base de datos.
class Conexion
{
    // "static" permite usarla sin crear un objeto: Conexion::conectar()
    public static function conectar()
    {
        $host    = 'localhost';
        $bd      = 'registro_retro_db';
        $usuario = 'root';
        $clave   = '';          // en XAMPP normalmente va vacío

        $pdo = new PDO("mysql:host=$host;dbname=$bd;charset=utf8mb4", $usuario, $clave);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    }
}
