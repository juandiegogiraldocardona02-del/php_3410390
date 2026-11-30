<?php

require_once __DIR__ . '/../Ejercicio2/Cuenta.php';

session_start();

if (!isset($_SESSION['cuentas']) || !is_array($_SESSION['cuentas'])) {
    $_SESSION['cuentas'] = [];
}

function e($valor)
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function dinero($valor)
{
    return '$' . number_format((float) $valor, 0, ',', '.');
}

$numero = trim((string) ($_GET['numero'] ?? ''));
$cuenta = $_SESSION['cuentas'][$numero] ?? null;

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

if (!$cuenta instanceof Cuenta) {
    $_SESSION['flash'] = [
        'mensaje' => 'La cuenta solicitada no existe.',
        'exito' => false,
    ];
    header('Location: index.php');
    exit;
}

$cuentasDestino = [];

foreach ($_SESSION['cuentas'] as $numeroDestino => $cuentaDestino) {
    if ($numeroDestino !== $cuenta->getNumeroCuenta()) {
        $cuentasDestino[$numeroDestino] = $cuentaDestino;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 3 - Cuenta <?php echo e($cuenta->getNumeroCuenta()); ?></title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <main class="container">
        <div class="enlaces">
            <a href="index.php">&larr; Volver a las cuentas</a>
            <a href="../index.php">Volver al taller</a>
        </div>

        <div class="card">
            <h1>Cuenta <?php echo e($cuenta->getNumeroCuenta()); ?></h1>

            <?php if ($flash): ?>
                <div class="alerta <?php echo $flash['exito'] ? 'alerta-ok' : 'alerta-error'; ?>">
                    <?php echo e($flash['mensaje']); ?>
                </div>
            <?php endif; ?>

            <div class="saldo-caja">
                <p class="dato">
                    <strong>Saldo actual</strong>
                    <span class="saldo"><?php echo dinero($cuenta->getSaldo()); ?></span>
                </p>
            </div>

            <div class="tarjetas">
                <p class="dato">
                    <strong>Titular</strong>
                    <?php echo e($cuenta->getNombreTitular()); ?>
                </p>
                <p class="dato">
                    <strong>Tipo de cuenta</strong>
                    <span class="etiqueta"><?php echo e($cuenta->getTipoCuenta()); ?></span>
                </p>
                <p class="dato">
                    <strong>Número de cuenta</strong>
                    <?php echo e($cuenta->getNumeroCuenta()); ?>
                </p>
            </div>
        </div>

        <h2>Operaciones</h2>

        <div class="acciones">
            <div class="card">
                <h3>Ingresar dinero</h3>
                <form action="procesar.php" method="post">
                    <input type="hidden" name="accion" value="ingresar">
                    <input type="hidden" name="numero_cuenta" value="<?php echo e($cuenta->getNumeroCuenta()); ?>">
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
                    <input type="hidden" name="accion" value="retirar">
                    <input type="hidden" name="numero_cuenta" value="<?php echo e($cuenta->getNumeroCuenta()); ?>">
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
                    <input type="hidden" name="accion" value="pagar">
                    <input type="hidden" name="numero_cuenta" value="<?php echo e($cuenta->getNumeroCuenta()); ?>">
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
                    <input type="hidden" name="accion" value="transferir">
                    <input type="hidden" name="numero_cuenta" value="<?php echo e($cuenta->getNumeroCuenta()); ?>">

                    <div class="campo">
                        <label for="numero_destino">Cuenta destino</label>
                        <?php if (empty($cuentasDestino)): ?>
                            <select id="numero_destino" disabled>
                                <option value="">No hay otras cuentas registradas</option>
                            </select>
                        <?php else: ?>
                            <select id="numero_destino" name="numero_destino" required>
                                <option value="">Seleccione una cuenta</option>
                                <?php foreach ($cuentasDestino as $numeroDestino => $cuentaDestino): ?>
                                    <option value="<?php echo e($numeroDestino); ?>">
                                        <?php echo e($numeroDestino . ' - ' . $cuentaDestino->getNombreTitular()); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        <?php endif; ?>
                    </div>

                    <div class="campo">
                        <label for="monto_transferir">Monto ($)</label>
                        <input type="number" id="monto_transferir" name="monto"
                               min="1" step="0.01" required>
                    </div>

                    <button type="submit" <?php echo empty($cuentasDestino) ? 'disabled' : ''; ?>>
                        Transferir
                    </button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
