<?php

require_once __DIR__ . '/Empleado.class.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

function limpiar($valor)
{
    return trim((string) $valor);
}

$nombre = limpiar($_POST['nombre'] ?? '');
$sueldo = trim((string) ($_POST['sueldo'] ?? ''));
$email = limpiar($_POST['email'] ?? '');
$fechaNacimiento = trim((string) ($_POST['fecha_nacimiento'] ?? ''));
$peso = trim((string) ($_POST['peso'] ?? ''));
$altura = trim((string) ($_POST['altura'] ?? ''));

$errores = [];

if ($nombre === '') {
    $errores[] = 'El nombre es obligatorio.';
}

if (!is_numeric($sueldo) || (float) $sueldo < 0) {
    $errores[] = 'El sueldo debe ser un número mayor o igual a cero.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = 'El correo electrónico no es válido.';
}

$fecha = DateTime::createFromFormat('Y-m-d', $fechaNacimiento);

if (!$fecha || $fecha->format('Y-m-d') !== $fechaNacimiento) {
    $errores[] = 'La fecha de nacimiento no es válida.';
} elseif ($fecha > new DateTime()) {
    $errores[] = 'La fecha de nacimiento no puede ser futura.';
}

if (!is_numeric($peso) || (float) $peso <= 0) {
    $errores[] = 'El peso debe ser un número mayor que cero.';
}

if (!is_numeric($altura) || (float) $altura <= 0) {
    $errores[] = 'La altura debe ser un número mayor que cero.';
}

$empleado = null;

if (empty($errores)) {
    $empleado = new Empleado();
    $empleado->inicializar($nombre, $sueldo, $email, $fechaNacimiento, $peso, $altura);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 1 - Resultado</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <main class="container">
        <div class="enlaces">
            <a href="index.php">&larr; Registrar otro empleado</a>
            <a href="../index.php">Volver al taller</a>
        </div>

        <?php if (!empty($errores)): ?>
            <div class="card">
                <h1>No se pudo registrar el empleado</h1>
                <div class="alerta alerta-error">
                    Revisa los siguientes puntos:
                    <ul>
                        <?php foreach ($errores as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <a class="btn btn-secundario" href="index.php">Corregir datos</a>
            </div>
        <?php else: ?>
            <div class="card">
                <h1>Resultado del registro</h1>
                <div class="alerta alerta-ok">
                    Empleado registrado correctamente.
                </div>

                <?php echo $empleado->imprimir(); ?>
                <p><strong>Votación:</strong> <?php echo $empleado->mensajeVotacion(); ?></p>

                <hr>

                <div class="tarjetas">
                    <p class="dato">
                        <strong>Correo</strong>
                        <?php echo htmlspecialchars($empleado->getEmail()); ?>
                    </p>
                    <p class="dato">
                        <strong>Fecha de nacimiento</strong>
                        <?php echo htmlspecialchars($empleado->getFechaNacimiento()); ?>
                    </p>
                    <p class="dato">
                        <strong>Peso</strong>
                        <?php echo number_format($empleado->getPeso(), 1, ',', '.'); ?> kg
                    </p>
                    <p class="dato">
                        <strong>Altura</strong>
                        <?php echo number_format($empleado->getAltura(), 2, ',', '.'); ?> m
                    </p>
                </div>

                <a class="btn btn-secundario" href="index.php">Registrar otro empleado</a>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
