<?php

//  Base de datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'adivine_williams');
define('DB_PUERTO', 3306);
define('DB_CHARSET', 'utf8mb4');

//  Aplicación
define('NOMBRE_APP', 'Adivine el número');

define('RUTA_BASE', '/adivine2');

define('ZONA_HORARIA', 'America/Argentina/Buenos_Aires');
date_default_timezone_set(ZONA_HORARIA);

//  Cookie de "recordar usuario"
define('COOKIE_USUARIO', 'adivine_usuario');
define('COOKIE_USUARIO_DIAS', 30);
