<?php

/**
 * Jugador registrado en la aplicación.
 *
 * La contraseña nunca se guarda en claro: se almacena el hash generado con
 * password_hash() y se compara con password_verify().
 */
class Usuario
{
    private int $id;
    private string $nombreUsuario;
    private string $email;
    private string $claveHash;
    private string $fechaNacimiento;
    private int $idPais;
    private string $fechaRegistro;

    private function __construct(
        int $id,
        string $nombreUsuario,
        string $email,
        string $claveHash,
        string $fechaNacimiento,
        int $idPais,
        string $fechaRegistro
    ) {
        $this->id = $id;
        $this->nombreUsuario = $nombreUsuario;
        $this->email = $email;
        $this->claveHash = $claveHash;
        $this->fechaNacimiento = $fechaNacimiento;
        $this->idPais = $idPais;
        $this->fechaRegistro = $fechaRegistro;
    }
}
