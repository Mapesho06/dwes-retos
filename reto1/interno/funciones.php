<?php
// comprueba una respuesta: true si la letra coincide con la correcta.
function validarRespuesta($idPregunta, $respuesta, $correctas)
{
    // si la pregunta no existe en el array, no es correcta y evitamos un Warning.
    if (!isset($correctas[$idPregunta])) {
        return false;
    }
    // === compara valor y tipo.
    return $correctas[$idPregunta] === $respuesta;
}

// cuenta los aciertos con foreach.
function calcularPuntuacion($respuestasUsuario, $correctas)
{
    $puntos = 0;
    foreach ($correctas as $idPregunta => $letraCorrecta) {
        // si el usuario no contestó esa pregunta, usamos ''.
        $letraUsuario = $respuestasUsuario[$idPregunta] ?? '';
        if (validarRespuesta($idPregunta, $letraUsuario, $correctas)) {
            $puntos++;
        }
    }
    return $puntos;
}

function escapar($texto)
{
    return htmlspecialchars($texto);
}

// trim quita los espacios del principio y del final.
function limpiarNombre($nombre)
{
    return trim($nombre);
}

// pone el progreso del quiz a cero en la sesión.
function reiniciarQuiz()
{
    $_SESSION['score'] = 0;             // aciertos
    $_SESSION['current_question'] = 0;  // pregunta actual (empieza en 0)
    $_SESSION['respuestas'] = [];       // qué ha contestado en cada una
}
