<?php

require_once __DIR__ . '/../Ejercicio2/Cuenta.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!isset($_SESSION['cuentas']) || !is_array($_SESSION['cuentas'])) {
    $_SESSION['cuentas'] = [];
}

function guardarFlash($mensaje, $exito = true)
{
    $_SESSION['flash'] = [
        'mensaje' => $mensaje,
        'exito' => $exito,
    ];
}

function volver($numero = '')
{
    if ($numero !== '') {
        header('Location: cuenta.php?numero=' . urlencode($numero));
    } else {
        header('Location: index.php');
    }

    exit;
}

$accion = $_POST['accion'] ?? '';
$numero = trim((string) ($_POST['numero_cuenta'] ?? ''));

if ($accion === 'crear_cuenta') {
    $titular = trim((string) ($_POST['nombre_titular'] ?? ''));
    $saldo = (float) ($_POST['saldo'] ?? 0);
    $tipo = trim((string) ($_POST['tipo_cuenta'] ?? ''));

    if ($numero === '' || $titular === '') {
        guardarFlash('El número de cuenta y el nombre del titular son obligatorios.', false);
        volver();
    }

    if ($saldo < 0) {
        guardarFlash('El saldo inicial no puede ser negativo.', false);
        volver();
    }

    if (!in_array($tipo, ['Ahorros', 'Corriente'], true)) {
        guardarFlash('El tipo de cuenta no es válido.', false);
        volver();
    }

    if (isset($_SESSION['cuentas'][$numero])) {
        guardarFlash('Ya existe una cuenta con el número ' . $numero . '.', false);
        volver();
    }

    $_SESSION['cuentas'][$numero] = new Cuenta($numero, $titular, $saldo, $tipo);

    guardarFlash('Cuenta ' . $numero . ' creada correctamente.');
    volver($numero);
}

$cuenta = $_SESSION['cuentas'][$numero] ?? null;

if (!$cuenta instanceof Cuenta) {
    guardarFlash('La cuenta no existe.', false);
    volver();
}

$monto = $_POST['monto'] ?? 0;

switch ($accion) {
    case 'ingresar':
        $resultado = $cuenta->ingresar($monto);
        break;

    case 'retirar':
        $resultado = $cuenta->retirar($monto);
        break;

    case 'pagar':
        $resultado = $cuenta->pagarFactura($monto);
        break;

    case 'transferir':
        $destinoNumero = trim((string) ($_POST['numero_destino'] ?? ''));
        $destino = $_SESSION['cuentas'][$destinoNumero] ?? null;

        if (!$destino instanceof Cuenta) {
            $resultado = [
                'exito' => false,
                'mensaje' => 'La cuenta destino no existe.',
            ];
        } else {
            $resultado = $cuenta->transferir($destino, $monto);
        }
        break;

    default:
        $resultado = [
            'exito' => false,
            'mensaje' => 'Acción no reconocida.',
        ];
}

guardarFlash($resultado['mensaje'], $resultado['exito']);
volver($numero);
