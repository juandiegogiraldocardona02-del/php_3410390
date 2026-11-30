<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 1 - Registro de empleado</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <main class="container">
        <div class="enlaces">
            <a href="../index.php">&larr; Volver al taller</a>
        </div>

        <div class="card">
            <h1>Registro de empleado</h1>
            <p class="ayuda">
                Completa los datos del empleado. Al enviar el formulario se calculará
                si debe pagar impuestos y si puede votar.
            </p>

            <form action="procesardatos.php" method="post">
                <div class="fila">
                    <div class="campo">
                        <label for="nombre">Nombre completo</label>
                        <input type="text" id="nombre" name="nombre" required
                               placeholder="Ej: Fernando Gaitán">
                    </div>

                    <div class="campo">
                        <label for="email">Correo electrónico</label>
                        <input type="email" id="email" name="email" required
                               placeholder="correo@ejemplo.com">
                    </div>
                </div>

                <div class="fila">
                    <div class="campo">
                        <label for="sueldo">Sueldo ($)</label>
                        <input type="number" id="sueldo" name="sueldo" min="0" step="0.01"
                               required placeholder="2000000">
                    </div>

                    <div class="campo">
                        <label for="fecha_nacimiento">Fecha de nacimiento</label>
                        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required>
                    </div>
                </div>

                <div class="fila">
                    <div class="campo">
                        <label for="peso">Peso (kg)</label>
                        <input type="number" id="peso" name="peso" min="0" step="0.1"
                               required placeholder="70">
                    </div>

                    <div class="campo">
                        <label for="altura">Altura (m)</label>
                        <input type="number" id="altura" name="altura" min="0" step="0.01"
                               required placeholder="1.75">
                    </div>
                </div>

                <button type="submit">Registrar empleado</button>
            </form>
        </div>
    </main>
</body>
</html>
