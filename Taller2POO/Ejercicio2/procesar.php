<?php

require_once __DIR__ . '/Cuenta.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

function limpiar($valor)
{
    return trim((string) $valor);
}

function oculto($nombre, $valor)
{
    return '<input type="hidden" name="' . $nombre . '" value="'
        . htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8') . '">';
}

function camposCuenta(Cuenta $cuenta)
{
    return oculto('numero_cuenta', $cuenta->getNumeroCuenta())
        . oculto('nombre_titular', $cuenta->getNombreTitular())
        . oculto('saldo', $cuenta->getSaldo())
        . oculto('tipo_cuenta', $cuenta->getTipoCuenta());
}

function dinero($valor)
{
    return '$' . number_format((float) $valor, 0, ',', '.');
}

$accion = $_POST['accion'] ?? 'crear';
$numero = limpiar($_POST['numero_cuenta'] ?? '');
$titular = limpiar($_POST['nombre_titular'] ?? '');
$saldo = trim((string) ($_POST['saldo'] ?? '0'));
$tipo = limpiar($_POST['tipo_cuenta'] ?? '');

$errores = [];

if ($numero === '') {
    $errores[] = 'El número de cuenta es obligatorio.';
}

if ($titular === '') {
    $errores[] = 'El nombre del titular es obligatorio.';
}

if (!is_numeric($saldo) || (float) $saldo < 0) {
    $errores[] = 'El saldo debe ser un número mayor o igual a cero.';
}

if (!in_array($tipo, ['Ahorros', 'Corriente'], true)) {
    $errores[] = 'El tipo de cuenta no es válido.';
}

$cuenta = null;
$resultado = null;

if (empty($errores)) {
    $cuenta = new Cuenta($numero, $titular, (float) $saldo, $tipo);

    switch ($accion) {
        case 'crear':
            $resultado = [
                'exito' => true,
                'mensaje' => 'Cuenta creada correctamente. Ya puedes realizar operaciones.',
            ];
            break;

        case 'ingresar':
            $resultado = $cuenta->ingresar($_POST['monto'] ?? 0);
            break;

        case 'retirar':
            $resultado = $cuenta->retirar($_POST['monto'] ?? 0);
            break;

        case 'pagar':
            $resultado = $cuenta->pagarFactura($_POST['monto'] ?? 0);
            break;

        case 'transferir':
            $destinoNumero = limpiar($_POST['numero_destino'] ?? '');

            if ($destinoNumero === '' || $destinoNumero === $cuenta->getNumeroCuenta()) {
                $resultado = [
                    'exito' => false,
                    'mensaje' => 'Debes indicar una cuenta destino diferente a la cuenta de origen.',
                ];
            } else {
                $destino = new Cuenta($destinoNumero, 'Titular destino', 0, 'Ahorros');
                $resultado = $cuenta->transferir($destino, $_POST['monto'] ?? 0);
            }
            break;

        default:
            $resultado = ['exito' => false, 'mensaje' => 'Acción no reconocida.'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 2 - Operaciones</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <main class="container">
        <div class="enlaces">
            <a href="index.php">&larr; Crear otra cuenta</a>
            <a href="../index.php">Volver al taller</a>
        </div>

        <?php if (!empty($errores)): ?>
            <div class="card">
                <h1>No se pudo procesar la solicitud</h1>
                <div class="alerta alerta-error">
                    <ul>
                        <?php foreach ($errores as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <a class="btn btn-secundario" href="index.php">Volver al formulario</a>
            </div>
        <?php else: ?>
            <div class="card">
                <h1>Cuenta <?php echo htmlspecialchars($cuenta->getNumeroCuenta()); ?></h1>

                <div class="alerta <?php echo $resultado['exito'] ? 'alerta-ok' : 'alerta-error'; ?>">
                    <?php echo htmlspecialchars($resultado['mensaje']); ?>
                </div>

                <div class="saldo-caja">
                    <p class="dato">
                        <strong>Saldo actual</strong>
                        <span class="saldo"><?php echo dinero($cuenta->getSaldo()); ?></span>
                    </p>
                </div>

                <div class="tarjetas">
                    <p class="dato">
                        <strong>Titular</strong>
                        <?php echo htmlspecialchars($cuenta->getNombreTitular()); ?>
                    </p>
                    <p class="dato">
                        <strong>Tipo de cuenta</strong>
                        <span class="etiqueta"><?php echo htmlspecialchars($cuenta->getTipoCuenta()); ?></span>
                    </p>
                    <p class="dato">
                        <strong>Número de cuenta</strong>
                        <?php echo htmlspecialchars($cuenta->getNumeroCuenta()); ?>
                    </p>
                </div>
            </div>

            <h2>Operaciones</h2>

            <div class="acciones">
                <div class="card">
                    <h3>Ingresar dinero</h3>
                    <form action="procesar.php" method="post">
                        <?php echo camposCuenta($cuenta); ?>
                        <input type="hidden" name="accion" value="ingresar">
                        <div class="campo">
                            <label for="monto_ingresar">Monto ($)</label>
                            <input type="number" id="monto_ingresar" name="monto"
                                   min="1" step="0.01" required>
                        </div>
                        <button type="submit">Ingresar</button>
                    </form>
                </div>

                <div class="card">
                    <h3>Retirar dinero</h3>
                    <form action="procesar.php" method="post">
                        <?php echo camposCuenta($cuenta); ?>
                        <input type="hidden" name="accion" value="retirar">
                        <div class="campo">
                            <label for="monto_retirar">Monto ($)</label>
                            <input type="number" id="monto_retirar" name="monto"
                                   min="1" step="0.01" required>
                        </div>
                        <button type="submit">Retirar</button>
                    </form>
                </div>

                <div class="card">
                    <h3>Pagar factura</h3>
                    <form action="procesar.php" method="post">
                        <?php echo camposCuenta($cuenta); ?>
                        <input type="hidden" name="accion" value="pagar">
                        <div class="campo">
                            <label for="monto_factura">Valor de la factura ($)</label>
                            <input type="number" id="monto_factura" name="monto"
                                   min="1" step="0.01" required>
                        </div>
                        <button type="submit">Pagar factura</button>
                    </form>
                </div>

                <div class="card">
                    <h3>Transferir saldo</h3>
                    <form action="procesar.php" method="post">
                        <?php echo camposCuenta($cuenta); ?>
                        <input type="hidden" name="accion" value="transferir">
                        <div class="campo">
                            <label for="numero_destino">Cuenta destino</label>
                            <input type="text" id="numero_destino" name="numero_destino"
                                   required placeholder="Ej: 005678">
                        </div>
                        <div class="campo">
                            <label for="monto_transferir">Monto ($)</label>
                            <input type="number" id="monto_transferir" name="monto"
                                   min="1" step="0.01" required>
                        </div>
                        <button type="submit">Transferir</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
