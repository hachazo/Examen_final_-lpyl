<?php

/**
 * Conexión con la base de datos y utilidades para consultas preparadas.
 *
 * Se usa la extensión mysqli en su interfaz orientada a objetos (OOP).
 * Todas las consultas de la aplicación pasan por prepare() + bind_param(),
 * de modo que ningún dato del usuario se concatena dentro del SQL.
 */
class Conexion
{
    /** Conexión única compartida por toda la aplicación. */
    private static ?mysqli $conexion = null;

    /** Se oculta el constructor: la clase se usa solo de forma estática. */
    private function __construct()
    {
    }

    /**
     * conecta con la base de datos y devuelve el objeto mysqli.
     */
    public static function db(): mysqli
    {
        if (self::$conexion === null) {
            try {
                $conexion = new mysqli(
                    DB_HOST,
                    DB_USER,
                    DB_PASS,
                    DB_NAME,
                    DB_PUERTO
                );
                $conexion->set_charset(DB_CHARSET);
                $conexion->query("SET time_zone = '-03:00'");
                self::$conexion = $conexion;
            } catch (mysqli_sql_exception $e) {
                throw new RuntimeException(
                    'No se pudo conectar con la base de datos. '
                    . 'Verifique que MySQL esté iniciado y que la base adivine_williams exista.',
                    0,
                    $e
                );
            }
        }

        return self::$conexion;
    }

    /**
     * Prepara una consulta antes de enviarla
     */
    public static function consultar(string $sql, string $tipos = '', array $params = []): mysqli_stmt
    {
        try {
            $sentencia = self::db()->prepare($sql);

            if ($tipos !== '' && !empty($params)) {
                $enlaces = [&$tipos];
                foreach ($params as &$valor) {
                    $enlaces[] = &$valor;
                }
                unset($valor);
                call_user_func_array([$sentencia, 'bind_param'], $enlaces);
            }

            $sentencia->execute();

            return $sentencia;
        } catch (mysqli_sql_exception $e) {
            throw new RuntimeException('Error al ejecutar la consulta: ' . $e->getMessage(), 0, $e);
        }
    }
 
    public static function fila(string $sql, string $tipos = '', array $params = []): ?array
    {
        $sentencia = self::consultar($sql, $tipos, $params);
        $resultado = $sentencia->get_result();
        $fila = ($resultado instanceof mysqli_result) ? $resultado->fetch_assoc() : null;

        if ($resultado instanceof mysqli_result) {
            $resultado->free();
        }
        $sentencia->close();

        return $fila === null ? null : $fila;
    }

    /**
     * Se usa en el ranking, lista de partidas y en la lista de países.
     */
    public static function todas(string $sql, string $tipos = '', array $params = []): array
    {
        $sentencia = self::consultar($sql, $tipos, $params);
        $resultado = $sentencia->get_result();
        $filas = ($resultado instanceof mysqli_result) ? $resultado->fetch_all(MYSQLI_ASSOC) : [];

        if ($resultado instanceof mysqli_result) {
            $resultado->free();
        }
        $sentencia->close();

        return $filas;
    }

    /**
     * Devuelve el primer valor de la primera fila (o null si no hay filas).
     * se usa para contar la cantidad de intentos en una partida, o para contar la cantidad de usuarios en un país, etc.
     */
    public static function valor(string $sql, string $tipos = '', array $params = []): mixed
    {
        $fila = self::fila($sql, $tipos, $params);

        if ($fila === null) {
            return null;
        }

        return reset($fila);
    }

    /**
     * Ejecuta una consulta de escritura (INSERT, UPDATE, DELETE).
     */
    public static function ejecutar(string $sql, string $tipos = '', array $params = []): bool
    {
        $sentencia = self::consultar($sql, $tipos, $params);
        $ok = $sentencia->affected_rows >= 0;
        $sentencia->close();

        return $ok;
    }

    /**
     * Identificador del último registro insertado.
     * para crear una partida y despues obtener su id 
     */
    public static function ultimoId(): int
    {
        return (int) self::db()->insert_id;
    }
}
