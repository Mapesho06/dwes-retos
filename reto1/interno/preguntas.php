<?php
// Datos del quiz: 30 preguntas del temario de DWES y sus respuestas correctas.
// No se abre desde el navegador: lo cargan quiz.php y resultado.php.

// Array de preguntas. Cada pregunta es un array asociativo con:
// id, enunciado y opciones (letra => texto).
$preguntas = [
    // --- Básicas del reto ---
    [
        'id'        => 'q1',
        'enunciado' => '¿Dónde se ejecuta el código PHP?',
        'opciones'  => [
            'a' => 'En el servidor, antes de enviar la página',
            'b' => 'En el navegador del usuario',
            'c' => 'En la base de datos',
        ],
    ],
    [
        'id'        => 'q2',
        'enunciado' => '¿Qué función hay que llamar antes de usar $_SESSION?',
        'opciones'  => [
            'a' => 'setcookie()',
            'b' => 'session_destroy()',
            'c' => 'session_start()',
        ],
    ],
    [
        'id'        => 'q3',
        'enunciado' => '¿Qué método HTTP es preferible para enviar respuestas?',
        'opciones'  => [
            'a' => 'GET, porque se ven en la URL',
            'b' => 'POST, porque van en el cuerpo de la petición',
            'c' => 'Da igual, son iguales',
        ],
    ],
    [
        'id'        => 'q4',
        'enunciado' => '¿Dónde se guarda una cookie?',
        'opciones'  => [
            'a' => 'En el servidor',
            'b' => 'En el navegador del usuario',
            'c' => 'En el archivo php.ini',
        ],
    ],
    [
        'id'        => 'q5',
        'enunciado' => '¿Qué función evita un ataque XSS al mostrar datos?',
        'opciones'  => [
            'a' => 'htmlspecialchars()',
            'b' => 'password_hash()',
            'c' => 'isset()',
        ],
    ],
    // --- Cliente-servidor y XAMPP ---
    [
        'id'        => 'q6',
        'enunciado' => '¿En qué carpeta de XAMPP hay que guardar los proyectos para abrirlos con http://localhost?',
        'opciones'  => [
            'a' => 'C:\\xampp\\php',
            'b' => 'C:\\xampp\\mysql',
            'c' => 'C:\\xampp\\htdocs',
        ],
    ],
    [
        'id'        => 'q7',
        'enunciado' => 'Si el navegador muestra "404 Not Found", ¿qué significa?',
        'opciones'  => [
            'a' => 'Apache no está arrancado',
            'b' => 'Apache responde, pero no encuentra el archivo en esa ruta',
            'c' => 'Hay un error de sintaxis en el código PHP',
        ],
    ],
    [
        'id'        => 'q8',
        'enunciado' => '¿Qué hace que Apache pase un archivo al intérprete de PHP?',
        'opciones'  => [
            'a' => 'Que su extensión sea .php',
            'b' => 'Que contenga etiquetas HTML',
            'c' => 'Que esté dentro de la carpeta interno',
        ],
    ],
    // --- Estructura de un .php, require y cabeceras ---
    [
        'id'        => 'q9',
        'enunciado' => 'Si falta el archivo, ¿qué diferencia hay entre require e include?',
        'opciones'  => [
            'a' => 'include da un error fatal y para; require sigue',
            'b' => 'Ninguna, se comportan igual',
            'c' => 'require da un error fatal y para; include da un Warning y sigue',
        ],
    ],
    [
        'id'        => 'q10',
        'enunciado' => '¿Qué añade "_once" en require_once?',
        'opciones'  => [
            'a' => 'Que no vuelve a cargar el archivo si ya se cargó antes',
            'b' => 'Que el archivo solo se puede usar una vez al día',
            'c' => 'Que carga el archivo dos veces para asegurarse',
        ],
    ],
    [
        'id'        => 'q11',
        'enunciado' => '¿Por qué setcookie() y header() deben ir antes de cualquier HTML?',
        'opciones'  => [
            'a' => 'Por estilo, para que el código quede ordenado',
            'b' => 'Porque envían cabeceras HTTP, que salen antes que el contenido',
            'c' => 'Porque PHP lee el archivo de abajo hacia arriba',
        ],
    ],
    [
        'id'        => 'q12',
        'enunciado' => '¿Por qué se pone exit después de header(\'Location: ...\')?',
        'opciones'  => [
            'a' => 'Porque si no, la redirección no se envía',
            'b' => 'Porque header() solo avisa al navegador y el script seguiría ejecutándose',
            'c' => 'No hace falta, es solo por costumbre',
        ],
    ],
    // --- Arrays ---
    [
        'id'        => 'q13',
        'enunciado' => '¿En qué posición empieza un array indexado en PHP?',
        'opciones'  => [
            'a' => '1',
            'b' => '-1',
            'c' => '0',
        ],
    ],
    [
        'id'        => 'q14',
        'enunciado' => 'En foreach ($array as $clave => $valor), ¿qué contiene $clave?',
        'opciones'  => [
            'a' => 'La clave de cada elemento (por ejemplo, \'q1\')',
            'b' => 'El valor de cada elemento',
            'c' => 'Siempre un número de posición',
        ],
    ],
    [
        'id'        => 'q15',
        'enunciado' => '¿Qué función comprueba si una clave existe en un array?',
        'opciones'  => [
            'a' => 'array_key_exists()',
            'b' => 'in_array()',
            'c' => 'array_search()',
        ],
    ],
    // --- Formularios y validación ---
    [
        'id'        => 'q16',
        'enunciado' => '¿Qué superglobal contiene los datos enviados con method="get"?',
        'opciones'  => [
            'a' => '$_POST',
            'b' => '$_SESSION',
            'c' => '$_GET',
        ],
    ],
    [
        'id'        => 'q17',
        'enunciado' => '¿Cómo sé en PHP que se ha enviado un formulario por POST?',
        'opciones'  => [
            'a' => 'isset($_GET)',
            'b' => '$_SERVER[\'REQUEST_METHOD\'] === \'POST\'',
            'c' => '$_COOKIE[\'POST\'] === true',
        ],
    ],
    [
        'id'        => 'q18',
        'enunciado' => '¿Qué hace el operador ?? en $_POST[\'nombre\'] ?? \'\'?',
        'opciones'  => [
            'a' => 'Compara si los dos valores son iguales',
            'b' => 'Concatena los dos textos',
            'c' => 'Usa \'\' si $_POST[\'nombre\'] no existe o es null, sin dar Warning',
        ],
    ],
    [
        'id'        => 'q19',
        'enunciado' => '¿Qué diferencia hay entre == y ===?',
        'opciones'  => [
            'a' => '=== compara valor y tipo; == solo el valor, convirtiendo tipos',
            'b' => 'Ninguna, son iguales',
            'c' => '== es más estricto que ===',
        ],
    ],
    [
        'id'        => 'q20',
        'enunciado' => '¿Basta con required en el HTML para validar un formulario?',
        'opciones'  => [
            'a' => 'Sí, el navegador nunca deja enviarlo vacío',
            'b' => 'No: se puede saltar con F12, hay que validar también en el servidor',
            'c' => 'Sí, porque PHP lo comprueba automáticamente',
        ],
    ],
    // --- Sesiones y cookies ---
    [
        'id'        => 'q21',
        'enunciado' => '¿Dónde se guardan los datos de $_SESSION?',
        'opciones'  => [
            'a' => 'En el navegador del usuario',
            'b' => 'En el servidor',
            'c' => 'En la URL de la página',
        ],
    ],
    [
        'id'        => 'q22',
        'enunciado' => '¿Cómo se llama por defecto la cookie con la que PHP identifica la sesión?',
        'opciones'  => [
            'a' => 'PHPSESSID',
            'b' => 'SESSIONID',
            'c' => 'nombre',
        ],
    ],
    [
        'id'        => 'q23',
        'enunciado' => '¿Qué hace session_destroy()?',
        'opciones'  => [
            'a' => 'Borra todas las cookies del navegador',
            'b' => 'Reinicia Apache',
            'c' => 'Borra los datos de la sesión en el servidor',
        ],
    ],
    [
        'id'        => 'q24',
        'enunciado' => 'Para que una cookie dure 24 horas, ¿qué valor se pone en expires?',
        'opciones'  => [
            'a' => 'time() + 86400',
            'b' => '24',
            'c' => '86400',
        ],
    ],
    [
        'id'        => 'q25',
        'enunciado' => '¿Cuándo aparece en $_COOKIE una cookie recién creada con setcookie()?',
        'opciones'  => [
            'a' => 'Inmediatamente, en la misma línea',
            'b' => 'Nunca, hay que leerla con $_SESSION',
            'c' => 'En la siguiente petición del navegador',
        ],
    ],
    [
        'id'        => 'q26',
        'enunciado' => '¿Qué opción de setcookie() impide que JavaScript lea la cookie?',
        'opciones'  => [
            'a' => 'secure',
            'b' => 'httponly',
            'c' => 'expires',
        ],
    ],
    // --- Seguridad ---
    [
        'id'        => 'q27',
        'enunciado' => '¿Para qué sirve session_regenerate_id(true) al hacer login?',
        'opciones'  => [
            'a' => 'Para cerrar la sesión',
            'b' => 'Para evitar la fijación de sesión (session fixation)',
            'c' => 'Para borrar la cookie del nombre',
        ],
    ],
    [
        'id'        => 'q28',
        'enunciado' => '¿Qué es un ataque CSRF?',
        'opciones'  => [
            'a' => 'Meter código JavaScript en un campo de texto',
            'b' => 'Adivinar la contraseña probando muchas',
            'c' => 'Otra web envía peticiones a la mía usando la sesión del usuario',
        ],
    ],
    [
        'id'        => 'q29',
        'enunciado' => '¿Qué función se usa hoy para guardar contraseñas de forma segura?',
        'opciones'  => [
            'a' => 'password_hash()',
            'b' => 'md5()',
            'c' => 'base64_encode()',
        ],
    ],
    [
        'id'        => 'q30',
        'enunciado' => '¿Cómo se evita la inyección SQL al usar PDO?',
        'opciones'  => [
            'a' => 'Concatenando las variables entre comillas',
            'b' => 'Pasando los datos por htmlspecialchars()',
            'c' => 'Con consultas preparadas y parámetros',
        ],
    ],
];

// Respuestas correctas (id => letra).
// Solo existen en el servidor: el usuario nunca las ve.
$respuestas_correctas = [
    'q1' => 'a',
    'q2' => 'c',
    'q3' => 'b',
    'q4' => 'b',
    'q5' => 'a',
    'q6' => 'c',
    'q7' => 'b',
    'q8' => 'a',
    'q9' => 'c',
    'q10' => 'a',
    'q11' => 'b',
    'q12' => 'b',
    'q13' => 'c',
    'q14' => 'a',
    'q15' => 'a',
    'q16' => 'c',
    'q17' => 'b',
    'q18' => 'c',
    'q19' => 'a',
    'q20' => 'b',
    'q21' => 'b',
    'q22' => 'a',
    'q23' => 'c',
    'q24' => 'a',
    'q25' => 'c',
    'q26' => 'b',
    'q27' => 'b',
    'q28' => 'c',
    'q29' => 'a',
    'q30' => 'c',
];
