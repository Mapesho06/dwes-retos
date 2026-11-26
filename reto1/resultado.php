<?php
session_start();
require 'interno/preguntas.php';
require 'interno/funciones.php';

// si no ha hecho login, lo mandamos al index
if (!isset($_SESSION['nombre'])) {
    header('Location: index.php');
    exit;
}

$totalPreguntas = count($preguntas);

// si no ha terminado vuelve al quiz
if ($_SESSION['current_question'] < $totalPreguntas) {
    header('Location: quiz.php');
    exit;
}

// botón "Repetir el quiz" para volver a empezar
if (isset($_POST['repetir'])) {
    reiniciarQuiz();
    header('Location: quiz.php');
    exit;
}

// aciertos recorriendo todas las respuestas con foreach 
$aciertos = calcularPuntuacion($_SESSION['respuestas'], $respuestas_correctas);

// nota sobre 10 con un decimal
$nota = round($aciertos / $totalPreguntas * 10, 1);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Quiz DWES · Resultado</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <main class="tarjeta">
        <h1>¡Has terminado, <?php echo escapar($_SESSION['nombre']); ?>!</h1>

        <!-- resumen de la nota -->
        <p class="nota">Aciertos: <?php echo $aciertos; ?> de <?php echo $totalPreguntas; ?> · Nota: <?php echo $nota; ?></p>

        <!-- detalle pregunta a pregunta -->
        <ol class="detalle">
            <?php foreach ($preguntas as $p) {
                // lo que contestó, la correcta y si acertó
                $suya     = $_SESSION['respuestas'][$p['id']] ?? '';
                $correcta = $respuestas_correctas[$p['id']];
                $acierto  = validarRespuesta($p['id'], $suya, $respuestas_correctas);

                // la clase CSS cambia según si acertó (verde) o falló (terracota)
                if ($acierto) {
                    $clase = 'bien';
                } else {
                    $clase = 'mal';
                }
            ?>
                <li class="<?php echo $clase; ?>">
                    <?php echo escapar($p['enunciado']); ?><br>
                    <?php if ($acierto) { ?>
                        Correcto.
                    <?php } else { ?>
                        Fallo. La correcta era: <?php echo escapar($p['opciones'][$correcta]); ?>.
                    <?php } ?>
                </li>
            <?php } ?>
        </ol>

        <!-- va por POST porque cambia datos -->
        <form method="POST">
            <button type="submit" name="repetir">Repetir el quiz</button>
        </form>
        <p><a href="logout.php">Salir</a></p>
    </main>
</body>

</html>