<?php

require_once __DIR__ . '/../Ejercicio2/Cuenta.php';

session_start();

if (!isset($_SESSION['cuentas']) || !is_array($_SESSION['cuentas'])) {
    $_SESSION['cuentas'] = [];
}

$cuentas = $_SESSION['cuentas'];
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

function e($valor)
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function dinero($valor)
{
    return '$' . number_format((float) $valor, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 3 - Cuentas en sesión</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <main class="container">
        <div class="enlaces">
            <a href="../index.php">&larr; Volver al taller</a>
        </div>

        <div class="card">
            <h1>Cuentas guardadas en sesión</h1>
            <p class="ayuda">
                Las cuentas se almacenan como objetos dentro del vector
                <code>$_SESSION['cuentas']</code>, por lo que conservan su saldo
                entre peticiones.
            </p>

            <?php if ($flash): ?>
                <div class="alerta <?php echo $flash['exito'] ? 'alerta-ok' : 'alerta-error'; ?>">
                    <?php echo e($flash['mensaje']); ?>
                </div>
            <?php endif; ?>

            <?php if (empty($cuentas)): ?>
                <div class="alerta alerta-error">
                    Todavía no hay cuentas registradas. Crea la primera con el formulario de abajo.
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Número</th>
                            <th>Titular</th>
                            <th>Tipo</th>
                            <th>Saldo</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cuentas as $cuenta): ?>
                            <tr>
                                <td><?php echo e($cuenta->getNumeroCuenta()); ?></td>
                                <td><?php echo e($cuenta->getNombreTitular()); ?></td>
                                <td><span class="etiqueta"><?php echo e($cuenta->getTipoCuenta()); ?></span></td>
                                <td><?php echo dinero($cuenta->getSaldo()); ?></td>
                                <td>
                                    <a class="btn" href="cuenta.php?numero=<?php echo urlencode($cuenta->getNumeroCuenta()); ?>">
                                        Operar
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <div class="card">
            <h2>Crear una cuenta</h2>

            <form action="procesar.php" method="post">
                <input type="hidden" name="accion" value="crear_cuenta">

                <div class="fila">
                    <div class="campo">
                        <label for="numero_cuenta">Número de cuenta</label>
                        <input type="text" id="numero_cuenta" name="numero_cuenta"
                               required placeholder="Ej: 001234">
                    </div>

                    <div class="campo">
                        <label for="nombre_titular">Nombre del titular</label>
                        <input type="text" id="nombre_titular" name="nombre_titular"
                               required placeholder="Ej: Ana Pérez">
                    </div>
                </div>

                <div class="fila">
                    <div class="campo">
                        <label for="saldo">Saldo inicial ($)</label>
                        <input type="number" id="saldo" name="saldo" min="0" step="0.01"
                               required value="0">
                    </div>

                    <div class="campo">
                        <label for="tipo_cuenta">Tipo de cuenta</label>
                        <select id="tipo_cuenta" name="tipo_cuenta" required>
                            <option value="Ahorros">Ahorros</option>
                            <option value="Corriente">Corriente</option>
                        </select>
                    </div>
                </div>

                <button type="submit">Crear cuenta</button>
            </form>
        </div>
    </main>
</body>
</html>
