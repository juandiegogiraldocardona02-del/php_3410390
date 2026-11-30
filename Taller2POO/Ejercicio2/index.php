<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 2 - Cuenta bancaria</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <main class="container">
        <div class="enlaces">
            <a href="../index.php">&larr; Volver al taller</a>
        </div>

        <div class="card">
            <h1>Crear cuenta</h1>
            <p class="ayuda">
                En este ejercicio la cuenta vive solo durante la petición actual.
                El Ejercicio 3 guarda las cuentas en una variable de sesión.
            </p>

            <form action="procesar.php" method="post">
                <input type="hidden" name="accion" value="crear">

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
