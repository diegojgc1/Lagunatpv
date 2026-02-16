<?php

//namespace modelo;

//use modelo\PdoConexion;

require_once __DIR__ . '/PdoConexion.php';

class Perfil
{
    public function __construct(
        public int $idPerfil,
        public string       $descPerfil
    ) {}

    /**
     * Guarda un nuevo perfil en la base de datos.
     */
    public function alta(): bool //true si el alta ha ido bien
    {
        $db = (new PdoConexion())->getConexion();

        $sql = "INSERT INTO tbperfil 
                    (descperfil)
                VALUES (?)";

        $stmt = $db->prepare($sql);

        return $stmt->execute([
            $this->descPerfil
        ]);
    }

    /**
     * Obtiene todos los perfiles como array de objetos Perfil.
     */
    public static function todos(): array
    {
        $db = (new PdoConexion())->getConexion();

        $stmt = $db->prepare("SELECT * FROM tbperfil");
        $stmt->execute();

        $lista = [];

        while ($fila = $stmt->fetch()) {
            $lista[] = new Perfil(
                (int)$fila["idperfil"],
                $fila["descperfil"]
            );
        }

        return $lista;
    }

    /**
     * Obtiene todos los perfiles como array asociativo de objetos Perfil.
     */
    public static function todosAsoc(): array
    {
        $db = (new PdoConexion())->getConexion();

        $stmt = $db->prepare("SELECT * FROM tbperfil");
        $stmt->execute();

        $lista = [];

        while ($fila = $stmt->fetch()) {
            $lista[$fila["descperfil"]] = new Perfil(
                (int)$fila["idperfil"],
                $fila["descperfil"]
            );
        }

        return $lista;
    }

}
?>