<?php

//namespace modelo;

//use modelo\PdoConexion;

require_once __DIR__ . '/PdoConexion.php';

class Usuario
{
    public function __construct(
        public string $nombreUsuario,
        public string $password,
        public int    $idProte,
        public int    $idPerfil
    ) {}

    /**
     * Guarda un nuevo usuario en la base de datos.
     */
    public function alta(): bool //true si el alta ha ido bien
    {
        $db = (new PdoConexion())->getConexion();

        $sql = "INSERT INTO tbusuarioprote 
                    (nombcusuapp, passusuapp, idprote, idperfil)
                VALUES (?, ?, ?, ?)";

        $stmt = $db->prepare($sql);

        $passwordcodif = password_hash($this->password, PASSWORD_ARGON2ID);

        return $stmt->execute([
            $this->nombreUsuario,
            $passwordcodif,
            $this->idProte,
            $this->idPerfil
        ]);
    }

    /**
     * Obtiene todos los usuarios como array de objetos Usuario.
     */
    public static function todos(): array
    {
        $db = (new PdoConexion())->getConexion();

        $stmt = $db->prepare("SELECT * FROM tbusuarioprote");
        $stmt->execute();

        $lista = [];

        while ($fila = $stmt->fetch()) {
            $lista[] = new Usuario(
                $fila["nombcusuapp"],
                $fila["passusuapp"],
                (int)$fila["idprote"],
                (int)$fila["idperfil"]
            );
        }

        return $lista;
    }

    /**
     * Obtiene un usuario como objeto Usuario o null si no existe.
     */
    public static function getUsuario(String $nombreusu): ?Usuario
    {
        try {
            $db = (new PdoConexion())->getConexion();

            $stmt = $db->prepare("SELECT nombcusuapp, passusuapp, idprote, idperfil 
                                  FROM tbusuarioprote 
                                  WHERE nombcusuapp = ?");
            
            $stmt->bindParam(1, $nombreusu);
            $stmt->execute();

            $fila = $stmt->fetch(PDO::FETCH_ASSOC);

            // Si no hay resultados, devolver null
            if (!$fila) {
                return null;
            }

            // Crear y devolver el objeto Usuario
            return new Usuario(
                $fila["nombcusuapp"],
                $fila["passusuapp"],
                (int)$fila["idprote"],
                (int)$fila["idperfil"]
            );
            
        } catch (Exception $e) {
            // Log del error (opcional)
            error_log("Error en getUsuario: " . $e->getMessage());
            return null;
        }
    }
}
?>