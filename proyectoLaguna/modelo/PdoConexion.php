<?php

class PdoConexion
{
    private PDO $conexion;

    public function __construct(       
        string $servidor = "localhost",
        string $nombrebd = "proyectolaguna",
        string $usuario = "prote25bd",
        string $password = "Pr0t325DB!Seqr"
    ) {
        // incluímos el charset recomendado en MySQL
        $dsn = "mysql:host={$servidor};dbname={$nombrebd};charset=utf8mb4";

        try {
            $this->conexion = new PDO($dsn, $usuario, $password, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Excepciones
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // Arrays asociativos
                PDO::ATTR_EMULATE_PREPARES   => false,                   // Prepared reales
                PDO::ATTR_PERSISTENT         => false                    // Evitar problemas en clase
            ]);
        } catch (PDOException $e) {
            // Mensaje orientado al usuario
            echo "<label>Error al conectar a la base de datos.</label>";

            // Mensaje técnico para depurar 
            echo "<pre>" . $e->getMessage() . "</pre>";
        }
    }

    /**
     * Devuelve la conexión PDO para realizar consultas.
     */
    public function getConexion(): PDO
    {
        return $this->conexion;
    }
}
