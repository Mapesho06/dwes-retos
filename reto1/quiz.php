<?php
session_start();
require 'interno/preguntas.php';
require 'interno/funciones.php';

// si no ha hecho login, lo mandamos al index
if (!isset($_SESSION['nombre'])) {
    header('Location: index.php');
    exit;
}

// cuántas preguntas hay y por cuál va el usuario
$totalPreguntas = count($preguntas);
$indiceActual   = $_SESSION['current_question'];

// si ya las ha contestado todas, va al resultado
if ($indiceActual >= $totalPreguntas) {
    header('Location: resultado.php');
    exit;
}

$pregunta = $preguntas[$indiceActual];   // la pregunta que toca ahora

// procesamos la respuesta (solo si se ha enviado una)
if (isset($_POST['respuesta'])) {
    $respuesta = $_POST['respuesta'];

    // validamos en el servidor y sumamos el punto si acierta
    if (validarRespuesta($pregunta['id'], $respuesta, $respuestas_correctas)) {
        $_SESSION['score']++;
    }
    $_SESSION['respuestas'][$pregunta['id']] = $respuesta;   // la guardamos
    $_SESSION['current_question']++;                         // siguiente pregunta

    // Recargamos la página para mostrar la siguiente pregunta
    header('Location: quiz.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Quiz DWES · Pregunta <?php echo $indiceActual + 1; ?></title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <main class="tarjeta">
        <!-- En la barra superior esta el jugador, la puntuación y salir -->
        <header class="barra">
            <span>Jugando: <strong><?php echo escapar($_SESSION['nombre']); ?></strong></span>
            <span>Puntuación: <strong><?php echo $_SESSION['score']; ?></strong></span>
            <a href="logout.php">Salir</a>
        </header>

        <!-- el progreso -->
        <p class="progreso">Pregunta <?php echo $indiceActual + 1; ?> de <?php echo $totalPreguntas; ?></p>

        <h1><?php echo escapar($pregunta['enunciado']); ?></h1>

        <!-- Formulario de respuesta -->
        <form method="POST">
            <?php // un radio por opción: $letra es la clave (a, b, c) y $texto el valor 
            ?>
            <?php foreach ($pregunta['opciones'] as $letra => $texto) { ?>
                <label class="opcion">
                    <input type="radio" name="respuesta" value="<?php echo $letra; ?>" required>
                    <?php echo $letra; ?>) <?php echo escapar($texto); ?>
                </label>
            <?php } ?>

            <button type="submit">Responder</button>
        </form>
    </main>
</body>

</html>