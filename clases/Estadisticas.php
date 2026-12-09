<?php

class Estadisticas
{
    public const NIVELES = ['bajo', 'medio', 'alto'];

    /**
     * Devuelve las estadísticas del jugador.
     *
     * @return array<string, array{
     *     nivel: string,
     *     texto: string,
     *     rango: string,
     *     partidas_jugadas: int,
     *     partidas_ganadas: int,
     *     tiempo_minimo: int|null,
     *     tiempo_maximo: int|null
     * }>
     */
    public static function porUsuario(int $idUsuario): array
    {
        $filas = Conexion::todas(
            "SELECT nivel,
                    COUNT(*) AS partidas_jugadas,
                    SUM(CASE WHEN resultado = 'acerto' THEN 1 ELSE 0 END) AS partidas_ganadas,
                    MIN(CASE WHEN resultado = 'acerto' THEN tiempo_segundos END) AS tiempo_minimo,
                    MAX(CASE WHEN resultado = 'acerto' THEN tiempo_segundos END) AS tiempo_maximo
             FROM partidas
             WHERE id_usuario = ? AND estado IN ('finalizada', 'perdida')
             GROUP BY nivel",
            'i',
            [$idUsuario]
        );

		//Le agrega como indice el nivel para poder buscarlo mas rapido
		//Ejemplo: " ['nivel' => 'bajo',  'partidas_jugadas' => '3', ...]," ==> 'bajo'  => ['nivel' => 'bajo',  'partidas_jugadas' => '3', ...],
        $porNivel = [];
        foreach ($filas as $fila) {
            $porNivel[(string) $fila['nivel']] = $fila;
        }

        $estadisticas = [];

        foreach (self::NIVELES as $nivel) {
            $nivelDatos = Partida::NIVELES[$nivel];
            $datos = $porNivel[$nivel] ?? null;

            $estadisticas[$nivel] = [
                'nivel'            => $nivel,
                'texto'            => $nivelDatos['texto'],
                'rango'            => $nivelDatos['minimo'] . ' - ' . $nivelDatos['maximo'],
                'partidas_jugadas' => $datos !== null ? (int) $datos['partidas_jugadas'] : 0,
                'partidas_ganadas' => $datos !== null ? (int) $datos['partidas_ganadas'] : 0,
                'tiempo_minimo'    => ($datos !== null && $datos['tiempo_minimo'] !== null)
                    ? (int) $datos['tiempo_minimo']
                    : null,
                'tiempo_maximo'    => ($datos !== null && $datos['tiempo_maximo'] !== null)
                    ? (int) $datos['tiempo_maximo']
                    : null,
            ];
        }

        return $estadisticas;
    }
}
