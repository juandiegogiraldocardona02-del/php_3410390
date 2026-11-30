<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taller POO en PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <div class="card">
            <h1>Taller: Guía PHP - POO 01</h1>
            <p class="subtitulo">
                Ejercicios de programación orientada a objetos y sesiones en PHP.
            </p>
        </div>

        <div class="acciones">
            <div class="card">
                <h3>Ejercicio 1: Empleado</h3>
                <p class="ayuda">
                    Clase con atributos, método <code>inicializar()</code>,
                    cálculo de impuestos con un método privado y cálculo de edad/votación.
                </p>
                <a class="btn" href="Ejercicio1/index.php">Abrir ejercicio</a>
            </div>

            <div class="card">
                <h3>Ejercicio 2: Cuenta</h3>
                <p class="ayuda">
                    Clase <code>Cuenta</code> con ingresos, retiros, pago de facturas
                    y transferencias, con su interfaz de operaciones.
                </p>
                <a class="btn" href="Ejercicio2/index.php">Abrir ejercicio</a>
            </div>

            <div class="card">
                <h3>Ejercicio 3: Cuentas en sesión</h3>
                <p class="ayuda">
                    Igual al ejercicio anterior, pero las cuentas se guardan como objetos
                    dentro de <code>$_SESSION['cuentas']</code> y conservan su saldo.
                </p>
                <a class="btn" href="Ejercicio3/index.php">Abrir ejercicio</a>
            </div>
        </div>
    </main>
</body>
</html>
