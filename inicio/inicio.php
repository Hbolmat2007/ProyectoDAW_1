
<?php


$host = getenv("FIREBIRD_HOST");
$puerto = getenv("FIREBIRD_PORT");
$baseDatos = getenv("FIREBIRD_DB_PATH");
$usuario = getenv("FIREBIRD_USER");
$password = getenv("FIREBIRD_PASSWORD");

$conexion = null;

// Esperar a que Firebird esté disponible.
for ($i = 0; $i < 30; $i++) {
    try {
        $conexion = new PDO(
            "firebird:dbname=$host/$puerto:$baseDatos;charset=UTF8",
            $usuario,
            $password
        );

        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        break;

    } catch (PDOException $e) {
        sleep(2);
    }
}

if (!$conexion) {
    die("No se pudo conectar con Firebird.\n");
}

// Comprobar cuántas de nuestras tablas existen.
$consulta = $conexion->query(<<<'SQL'
    SELECT COUNT(*)
    FROM RDB$RELATIONS
    WHERE RDB$SYSTEM_FLAG = 0
    AND TRIM(RDB$RELATION_NAME) IN (
        'USUARIOS', 'LIBROS', 'BIBLIOTECA', 'RESENAS'
    )
SQL);

$tablas = (int) $consulta->fetchColumn();

// Si el número de tablas es de 4, muy probablemente sean NUESTRAS tablas
if ($tablas === 4) {
    echo "La base de datos ya está inicializada";
    exit(0);
}

// Si no, y además existe alguna tabla, es que algo raro ha pasado
if ($tablas !== 0) {
    die("La base de datos tiene una inicialización incompleta.\n");
}

// Ejecutar los archivos SQL.
$archivos = [
    "/database/database.sql",
    "/database/Datos_iniciales.sql"
];

foreach ($archivos as $archivo) {

    $contenido = file_get_contents($archivo);

    if ($contenido === false) {
        die("No se pudo leer $archivo.\n");
    }

    $sentencias = explode(";", $contenido);

    foreach ($sentencias as $sentencia) {
        $sentencia = trim($sentencia);

        if ($sentencia !== "") {
            $conexion->exec($sentencia);
        }
    }
}

