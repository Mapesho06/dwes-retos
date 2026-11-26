<?php
// Cierra la sesión y vuelve al login.
// la cookie "nombre" no se borra a propósito: así sale "Welcome back".

session_start();  // hay que iniciarla para poder destruirla
session_unset();  // vacía las variables de $_SESSION
session_destroy();  // borra la sesión en el servidor

header('Location: index.php'); // indicamos al navegador que vaya al login
exit; // paramos el script: header() solo avisa, no detiene PHP, sin exit se seguiría procesando.
