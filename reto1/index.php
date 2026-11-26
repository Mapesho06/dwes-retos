<?php
session_start();   // iniciamos sesión (obligatorio antes de usar $_SESSION)
require 'interno/funciones.php'; // carpeta donde he puesto las funciones y preguntas.

$error = '';   // inicializada: evita Warning en la primera carga

// Procesamos el formulario solo si se ha enviado (existe $_POST['nombre'])
if (isset($_POST['nombre'])) {
    $nombre = limpiarNombre($_POST['nombre']);

    if ($nombre === '') {
        $error = 'Escribe tu nombre.';
    } else {
        // guardamos el nombre en la sesión y ponemos el quiz a cero
        $_SESSION['nombre'] = $nombre;
        reiniciarQuiz();

        // cookie con el nombre durante 24 h (86400 segundos)
        setcookie('nombre', $nombre, time() + 86400);

        header('Location: quiz.php');  // redirigimos al quiz
        exit;
    }
}

// Nombre recordado por la cookie ('' si no hay)
$nombreRecordado = $_COOKIE['nombre'] ?? '';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Quiz DWES · Entrar</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <!-- Tarjeta central del login -->
    <main class="tarjeta">
        <h1>Quiz de Desarrollo en Servidor</h1>

        <?php // Saludo si existe la cookie (escapado: la cookie la puede editar el usuario) 
        ?>
        <?php if ($nombreRecordado !== '') { ?>
            <p class="saludo">Welcome back, <?php echo escapar($nombreRecordado); ?>!</p>
        <?php } ?>

        <?php // Si ya hay sesión abierta, ofrecemos seguir donde lo dejó 
        ?>
        <?php if (isset($_SESSION['nombre'])) { ?>
            <p>Tienes una partida abierta. <a href="quiz.php">Continuar</a></p>
        <?php } ?>

        <?php // mensaje de error (solo si lo hay) 
        ?>
        <?php if ($error !== '') { ?>
            <p class="error"><?php echo $error; ?></p>
        <?php } ?>

        <!-- el formulario de login se envía por POST a esta misma página -->
        <form method="POST">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" maxlength="30" required
                value="<?php echo escapar($nombreRecordado); ?>">
            <button type="submit">Empezar quiz</button>
        </form>
    </main>
</body>

</html>