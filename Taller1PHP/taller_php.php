<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>taller php</title>

    <link rel="stylesheet" href="Estilos/Style.css">
</head>
<body>

    <header>
        <h1>Taller 1 PHP</h1>
        <p>Ejercicios de fechas, tipos de datos y variables.</p>
    </header>

    <main>

        <nav class="indice">
            <h2>Índice</h2>
            <ol>
                <li><a href="#punto-1">Fecha y hora en diferentes formatos</a></li>
                <li><a href="#punto-2">Tipos de datos con gettype()</a></li>
                <li><a href="#punto-3">isset()</a></li>
                <li><a href="#punto-4">unset() e isset()</a></li>
                <li><a href="#punto-5">empty()</a></li>
                <li><a href="#punto-6">Arreglo escalar: sort() y rsort()</a></li>
                <li><a href="#punto-7">Arreglo asociativo: ksort() y krsort()</a></li>
                <li><a href="#punto-8">substr() — extraer "definida por los parámetros"</a></li>
                <li><a href="#punto-9">strlen() — cantidad de caracteres</a></li>
                <li><a href="#punto-10">explode() — convertir string en arreglo</a></li>
                <li><a href="#punto-11">str_replace() — vocales a mayúsculas</a></li>
                <li><a href="#punto-12">ucfirst() / ucwords() — mayúscula inicial</a></li>
                <li><a href="#punto-13">strtolower() — email en minúscula</a></li>
                <li><a href="#punto-14">strlen() — letras del nombre</a></li>
                <li><a href="#punto-15">strstr() — nombre del correo sin @ ni dominio</a></li>
                <li><a href="#punto-16">str_replace() — a→@, e→3, i→1</a></li>
                <li><a href="#punto-17">strpos() — posición de "@"</a></li>
                <li><a href="#punto-18">sqrt() — raíz cuadrada del peso</a></li>
                <li><a href="#punto-19">substr() — últimos 4 caracteres</a></li>
                <li><a href="#punto-20">in_array() — verificar si un nombre existe</a></li>
            </ol>
        </nav>

        <!-- Punto 1 -->
        <section class="ejercicio" id="punto-1">
            <h2>Punto 1: Fecha y hora en diferentes formatos</h2>
            <div class="resultado">
                <p>La función <strong>date()</strong> entrega la fecha y hora actuales aplicando el formato que se le indique. Antes de usarla conviene fijar la zona horaria con <strong>date_default_timezone_set()</strong> para que el resultado corresponda al lugar correcto. Aquí se presenta el mismo instante desde varias perspectivas: <code>d/m/y</code> en formato cotidiano, <code>F</code> con el mes escrito, <code>H:i:s</code> en horario de 24 horas, <code>Y-m-d</code> como estándar y <code>h:i A</code> con AM/PM. Además, el mes que llega en inglés se traduce al español mediante un arreglo asociativo.</p>
                <?php
                    date_default_timezone_set("America/Bogota");

                    $meses = ["January" => "Enero", "February" => "Febrero", "March" => "Marzo", "April" => "Abril", "May" => "Mayo", "June" => "Junio", "July" => "Julio", "August" => "Agosto", "September" => "Septiembre", "October" => "Octubre", "November" => "Noviembre", "December" => "Diciembre" ];

                    echo date ("d/m/y");

                    echo "<hr>";

                    $mesIngles  = date("F");        // "November"
                    $mesEspanol = $meses[$mesIngles]; // "Noviembre"

                    echo $mesEspanol;

                    echo "<hr>";

                    echo date("H:i:s");

                    echo "<hr>";

                    echo date("Y-m-d");

                    echo "<hr>";

                    $numDiaMes = date('j');
                    $ano = date('Y');
                    $hora12 = date('h:i:s A');

                    echo ("hoy es $numDiaMes de $mesEspanol del $ano, y son las $hora12");

                    echo "<hr>";

                    echo date("h:i A");

                    echo "<hr>";

                    echo ":3";
                ?>
            </div>
        </section>

        <!-- Punto 2 -->
        <section class="ejercicio" id="punto-2">
            <h2>Punto 2: Tipos de datos con gettype()</h2>
            <div class="resultado">
                <p><strong>gettype()</strong> permite inspeccionar el tipo de dato que almacena una variable, algo muy útil para depurar y validar información. Devuelve <code>integer</code> cuando el valor es un número entero, <code>string</code> cuando es texto, <code>double</code> (o float) cuando contiene decimales y <code>boolean</code> para los valores verdadero/falso. Observa que PHP decide el tipo automáticamente según el valor asignado, sin que sea necesario declararlo a mano.</p>
                <?php
                    $a = 67;
                    $b = "ola";
                    $c = 1.3;
                    $d = true;

                    echo "$a = " . $a . " tipo = " . gettype($a) . "<br>";
                    echo "$b = " . $b . " tipo = " . gettype($b) . "<br>";
                    echo "$c = " . $c . " tipo = " . gettype($c) . "<br>";
                    echo "$d = " . $d . " tipo = " . gettype($d) . "<br>";
                ?>
            </div>
        </section>

        <!-- Punto 3 -->
        <section class="ejercicio" id="punto-3">
            <h2>Punto 3: isset()</h2>
            <div class="resultado">
                <p>La función <strong>isset()</strong> comprueba si una variable ha sido declarada y además contiene un valor distinto de <code>null</code>. Se emplea mucho para evitar errores con datos que podrían no existir, por ejemplo cuando llegan desde un formulario. En este caso <code>$b</code> está definida, por eso la función confirma su existencia con <code>bool(true)</code>. Se usa <code>var_dump()</code> en lugar de <code>echo</code> porque muestra el valor booleano de forma explícita, incluso cuando es falso.</p>
                <?php
                    $b = "ola ola";
                    // uso var_dump en vez de echo, para evitar que en el caso de que sea false no se muestre nada
                    var_dump(isset($b));
                ?>
            </div>
        </section>

        <!-- Punto 4 -->
        <section class="ejercicio" id="punto-4">
            <h2>Punto 4: unset() e isset()</h2>
            <div class="resultado">
                <p><strong>unset()</strong> destruye la variable indicada y libera la memoria que ocupaba. La secuencia muestra el contraste: <em>antes</em> de eliminarla, <code>isset()</code> responde <code>bool(true)</code> porque aún existe; <em>después</em> de aplicar <code>unset()</code>, responde <code>bool(false)</code> porque la variable dejó de estar definida. Este patrón sirve para verificar que el dato se eliminó realmente.</p>
                <?php
                    $b = "ola ola";

                    echo "Antes: ";
                    //Suelta bool(true)
                    var_dump(isset($b));

                    unset($b);

                    echo "<br>Después: ";
                    //Suelta bool(false), osea desaparecio de la fucking existencia :D
                    var_dump(isset($b));
                ?>
            </div>
        </section>

        <!-- Punto 5 -->
        <section class="ejercicio" id="punto-5">
            <h2>Punto 5: empty()</h2>
            <div class="resultado">
                <p><strong>empty()</strong> detecta si una variable carece de contenido útil. Devuelve <code>true</code> cuando el valor es <code>""</code>, <code>0</code>, <code>"0"</code>, <code>null</code>, <code>false</code> o un arreglo vacío, y <code>false</code> cuando posee contenido real. En el ejemplo, <code>$c</code> vale <code>1.3</code> y por eso no está vacía, mientras que <code>$asdaksd</code> fue marcada como <code>null</code>, así que se considera vacía.</p>
                <?php
                    $c = 1.3;
                    $asdaksd = null;

                    echo "1. variable 1 (tiene contenido): ";
                    var_dump(empty($c));

                    echo "<br> 2. variable 2 (no tiene nada, esta marcada como null): ";
                    var_dump(empty($asdaksd));
                ?>
            </div>
        </section>

        <!-- Punto 6 -->
        <section class="ejercicio" id="punto-6">
            <h2>Punto 6: Arreglo escalar: sort() y rsort()</h2>
            <div class="resultado">
                <p>En un arreglo escalar los elementos se identifican por posiciones numéricas. <strong>sort()</strong> ordena los valores de menor a mayor siguiendo el orden alfabético (A→Z) y <strong>rsort()</strong> lo hace al revés (Z→A). Ambas funciones modifican el arreglo original y reindexan las claves desde 0, por lo que el arreglo queda reorganizado por completo.</p>
                <?php
                    $nombres = ["Ana", "Juan", "Pedro", "Maria", "Esteban", "Luis", "Jose", "Alejandro"];

                     echo "aqui mostramos el arreglo tal como esta<br>";

                     print_r ($nombres);

                     echo "<br>Aqui mostramos el arreglo en orden ascendente (de A a la Z) <br>";

                     sort($nombres);
                     print_r ($nombres);

                     echo "<br>por ultimo, aqui lo mostramos en orden descendente (de Z a A) <br>";

                     rsort($nombres);
                     print_r($nombres);
                ?>
            </div>
        </section>

        <!-- Punto 7 -->
        <section class="ejercicio" id="punto-7">
            <h2>Punto 7: Arreglo asociativo: ksort() y krsort()</h2>
            <div class="resultado">
                <p>En un arreglo asociativo cada valor va ligado a una clave con nombre o número. <strong>ksort()</strong> ordena el arreglo según sus claves de menor a mayor, mientras que <strong>krsort()</strong> las ordena de mayor a menor. La diferencia frente a <code>sort()</code> es que aquí se conserva intacta la pareja clave → valor, es decir, cada prenda sigue asociada a su código original.</p>
                <?php
                    $prendas = [
                        48 => "Camisa",
                        75 => "Pantalon",
                        26 => "Chaqueta",
                        35 => "Gorra",
                        45 => "Camiseta",
                        22 => "Medias",
                        17 => "Correa",
                        15 => "Zapatos",
                    ];

                    echo "<pre>";
                    echo "Original:\n";
                    print_r($prendas);

                    ksort($prendas);
                    echo "\nDespués de ksort():\n";
                    print_r($prendas);

                    krsort($prendas);
                    echo "\nDespués de krsort():\n";
                    print_r($prendas);
                    echo "</pre>";
                ?>
            </div>
        </section>

        <!-- Punto 8 -->
        <section class="ejercicio" id="punto-8">
            <h2>Punto 8: substr() — extraer "definida por los parámetros"</h2>
            <div class="resultado">
                <p>Para extraer un fragmento concreto primero se localizan sus límites. <strong>strpos()</strong> devuelve la posición donde comienza <code>"definida"</code> y también donde comienza <code>" start"</code>; luego <strong>substr()</strong> toma la cadena desde la primera posición y extrae la cantidad de caracteres equivalente a la diferencia entre ambos puntos. Así se obtiene exactamente el texto comprendido entre las dos palabras.</p>
                <?php
                    $cadena = "Devuelve una parte del string definida por los parametros start y length.";

                    $inicio = strpos($cadena, "definida");   // 30
                    $fin    = strpos($cadena, " start");     // 57

                    $subcadena = substr($cadena, $inicio, $fin - $inicio); // 27

                    echo $subcadena;
                ?>
            </div>
        </section>

        <!-- Punto 9 -->
        <section class="ejercicio" id="punto-9">
            <h2>Punto 9: strlen() — cantidad de caracteres</h2>
            <div class="resultado">
                <p>Existen dos maneras de medir la longitud de un texto. <strong>strlen()</strong> cuenta bytes, por lo que una tilde o una letra acentuada ocupa más de una unidad; en cambio <strong>mb_strlen()</strong> (multibyte) cuenta caracteres reales respetando la codificación UTF-8. Por eso la misma frase arroja 100 con <code>strlen()</code> y 96 con <code>mb_strlen()</code>, ya que las tildes alteran el conteo de bytes.</p>
                <?php
                    echo "Tenemos 2 opciones<br>";

                    $frase = "El formulario de inscripción podrá imprimirse descargándose de la página institucional del SENA.";

                    echo "strlen() Cuenta la cantidad de Bytes: " . strlen($frase) . " caracteres<br>";
                    echo "mb_strlen() cuenta los caracteres reales: " . mb_strlen($frase, "UTF-8") . " caracteres reales";
                ?>
            </div>
        </section>

        <!-- Punto 10 -->
        <section class="ejercicio" id="punto-10">
            <h2>Punto 10: explode() — convertir string en arreglo</h2>
            <div class="resultado">
                <p><strong>explode()</strong> divide una cadena en varias partes usando un separador como referencia y devuelve un arreglo con los fragmentos resultantes. En este ejemplo el separador es el asterisco <code>*</code>, así que la cadena se rompe justo en cada asterisco. Después, <strong>count()</strong> permite saber cuántos elementos se generaron.</p>
                <p>Cadena original: <code>Rosa*Juan*Pedro*Jose</code></p>
                <?php
                    $cadena = "Rosa*Juan*Pedro*Jose";
                    $nombres = explode("*", $cadena);

                    echo "<pre>";
                    print_r($nombres);
                    echo "</pre>";

                    echo "<p>El arreglo tiene " . count($nombres) . " elementos, con claves de 0 a " . (count($nombres) - 1) . ".</p>";
                ?>
            </div>
        </section>

        <!-- Punto 11 -->
        <section class="ejercicio" id="punto-11">
            <h2>Punto 11: str_replace() — vocales a mayúsculas</h2>
            <div class="resultado">
                <p><strong>str_replace()</strong> localiza un texto dentro de otro y lo sustituye por uno nuevo. Una de sus grandes ventajas es que acepta <strong>arreglos</strong>: al pasarle una lista de vocales minúsculas y su equivalente en mayúsculas, el reemplazo se aplica de forma ordenada a cada coincidencia. Así la frase completa termina con todas sus vocales convertidas, incluidas las acentuadas.</p>
                <p>Frase original: <em>PHP es un lenguaje de programación interpretado, diseñado originalmente para la creación de páginas web dinámicas.</em></p>
                <?php
                    $frase = "PHP es un lenguaje de programación interpretado, diseñado originalmente para la creación de páginas web dinámicas.";

                    $minusculas = ["a", "e", "i", "o", "u", "á", "é", "í", "ó", "ú"];
                    $mayusculas = ["A", "E", "I", "O", "U", "Á", "É", "Í", "Ó", "Ú"];

                    $resultado = str_replace($minusculas, $mayusculas, $frase);

                    echo "<p>Frase con las vocales en mayúscula:</p>";
                    echo "<p>$resultado</p>";
                ?>
            </div>
        </section>

        <!-- Punto 12 -->
        <section class="ejercicio" id="punto-12">
            <h2>Punto 12: ucfirst() / ucwords() — mayúscula inicial</h2>
            <div class="resultado">
                <p>Estas dos funciones modifican las mayúsculas iniciales del texto. <strong>ucfirst()</strong> solo transforma la primera letra de toda la cadena, mientras que <strong>ucwords()</strong> lo hace con la primera letra de cada palabra. Son ideales para presentar nombres o títulos con una apariencia más prolija sin tener que escribir todo manualmente.</p>
                <?php
                    $nombre = "tomas turbado";

                    echo "<p>Nombre original: $nombre</p>";
                    echo "<p>Con ucfirst(): " . ucfirst($nombre) . "</p>";
                    echo "<p>Con ucwords(): " . ucwords($nombre) . "</p>";
                ?>
            </div>
        </section>

        <!-- Punto 13 -->
        <section class="ejercicio" id="punto-13">
            <h2>Punto 13: strtolower() — email en minúscula</h2>
            <div class="resultado">
                <p><strong>strtolower()</strong> convierte todos los caracteres de una cadena a minúsculas. Se utiliza mucho para normalizar correos electrónicos, ya que estos no distinguen entre mayúsculas y minúsculas y conviene guardarlos siempre con el mismo formato. De este modo se evitan duplicados y comparaciones inconsistentes en una base de datos.</p>
                <?php
                    $email = "ElTumbaAbuelas.xxxPROxxx@Gmail.COM";

                    echo "<p>Email original: $email</p>";
                    echo "<p>Email en minúscula: " . strtolower($email) . "</p>";
                ?>
            </div>
        </section>

        <!-- Punto 14 -->
        <section class="ejercicio" id="punto-14">
            <h2>Punto 14: strlen() — letras del nombre</h2>
            <div class="resultado">
                <p>Para contar las letras de un nombre con precisión se combinan varias funciones. <strong>mb_strlen()</strong> entrega la cantidad real de caracteres respetando tildes y símbolos; luego <strong>str_replace()</strong> elimina los espacios en blanco y se vuelve a medir. El resultado muestra la diferencia entre el total de caracteres (con espacios) y el número de letras propiamente dichas.</p>
                <?php
                    $nombre = "Tomas Turbado";

                    $conEspacios = mb_strlen($nombre, "UTF-8");
                    $sinEspacios = mb_strlen(str_replace(" ", "", $nombre), "UTF-8");

                    echo "<p>Nombre: $nombre</p>";
                    echo "<p>Total de caracteres (incluyendo espacios): $conEspacios</p>";
                    echo "<p>Letras sin contar espacios: $sinEspacios</p>";
                ?>
            </div>
        </section>

        <!-- Punto 15 -->
        <section class="ejercicio" id="punto-15">
            <h2>Punto 15: strstr() — nombre del correo sin @ ni dominio</h2>
            <div class="resultado">
                <p><strong>strstr()</strong> busca una porción de texto dentro de otra y devuelve la parte que va desde esa coincidencia hasta el final. Cuando se le añade el tercer parámetro con valor <code>true</code>, su comportamiento cambia y devuelve únicamente lo que aparece <strong>antes</strong> de la coincidencia. Aprovechando esto, al buscar el <code>@</code> se obtiene solo el nombre de usuario del correo, sin el arroba ni el dominio.</p>
                <?php
                    $email = "tomas.turbado@gmail.com";

                    $nombre = strstr($email, "@", true);

                    echo "<p>Email: $email</p>";
                    echo "<p>Solo el nombre (sin @ ni dominio): $nombre</p>";
                ?>
            </div>
        </section>

        <!-- Punto 16 -->
        <section class="ejercicio" id="punto-16">
            <h2>Punto 16: str_replace() — a→@, e→3, i→1</h2>
            <div class="resultado">
                <p><strong>str_replace()</strong> también trabaja con dos arreglos del mismo tamaño: recorre cada elemento del primer arreglo y lo reemplaza por el que ocupa la misma posición en el segundo. Al aplicar esto se sustituye la <code>a</code> por <code>@</code>, la <code>e</code> por <code>3</code> y la <code>i</code> por <code>1</code>, imitando el estilo del conocido lenguaje "leet" o de los apodos de internet.</p>
                <?php
                    $nombre = "Tres Tristes Tigres Comieron Trigo en un Trigan, uno se murio porque el trigo tenia tendinitis";

                    $buscar     = ["a", "e", "i"];
                    $reemplazar = ["@", "3", "1"];

                    $resultado = str_replace($buscar, $reemplazar, $nombre);

                    echo "<p>Original: $nombre</p>";
                    echo "<p>Transformado: $resultado</p>";
                ?>
            </div>
        </section>

        <!-- Punto 17 -->
        <section class="ejercicio" id="punto-17">
            <h2>Punto 17: strpos() — posición de "@"</h2>
            <div class="resultado">
                <p><strong>strpos()</strong> devuelve la posición exacta donde aparece por primera vez un fragmento dentro de una cadena. Es importante recordar que la numeración empieza en <strong>0</strong>, por lo que la primera letra ocupa la posición 0 y no la 1. Si el texto no se encuentra, la función devuelve <code>false</code>; por eso conviene sumar 1 cuando se quiere mostrar la posición como la contaría una persona.</p>
                <?php
                    $email = "tomasturbado@gmail.com";

                    $posicion = strpos($email, "@");

                    echo "<p>Email: $email</p>";
                    echo "<p>La @ está en la posición $posicion (contando desde 0)</p>";
                    echo "<p>Para contar desde 1 (como un humano): " . ($posicion + 1) . "</p>";
                ?>
            </div>
        </section>

        <!-- Punto 18 -->
        <section class="ejercicio" id="punto-18">
            <h2>Punto 18: sqrt() — raíz cuadrada del peso</h2>
            <div class="resultado">
                <p><strong>sqrt()</strong> calcula la raíz cuadrada del número que recibe y siempre devuelve un valor de tipo <code>float</code>, incluso cuando el resultado parece entero. Para presentar el valor de forma más legible se puede usar <strong>round()</strong>, que redondea la cantidad de decimales indicada. En el ejemplo se obtiene la raíz del peso y luego se muestra redondeada a dos cifras.</p>
                <?php
                    $peso = 72.25;

                    $raiz = sqrt($peso);

                    echo "<p>Peso: $peso</p>";
                    echo "<p>Raíz cuadrada: $raiz</p>";
                    echo "<p>Redondeada a 2 decimales: " . round($raiz, 2) . "</p>";
                ?>
            </div>
        </section>

        <!-- Punto 19 -->
        <section class="ejercicio" id="punto-19">
            <h2>Punto 19: substr() — últimos 4 caracteres</h2>
            <div class="resultado">
                <p><strong>substr()</strong> extrae una parte de la cadena a partir de una posición inicial y una longitud opcional. Cuando el inicio es un número negativo, la cuenta comienza desde el final del texto: con <code>-4</code> se toman los cuatro últimos caracteres. Esta técnica es útil, por ejemplo, para leer extensiones de archivo o los últimos dígitos de un identificador.</p>
                <?php
                    $nombre = "asjbdhahjsdhhola";

                    $ultimos = substr($nombre, -4);

                    echo "<p>Nombre: $nombre</p>";
                    echo "<p>Últimos 4 caracteres: $ultimos</p>";
                ?>
            </div>
        </section>

        <!-- Punto 20 -->
        <section class="ejercicio" id="punto-20">
            <h2>Punto 20: in_array() — verificar si un nombre existe</h2>
            <div class="resultado">
                <p><strong>in_array()</strong> comprueba si un valor existe dentro de un arreglo y devuelve <code>true</code> o <code>false</code> según el caso. Además de detectar duplicados, permite tomar decisiones condicionales, como avisar si un nombre ya está registrado. Aquí se verifica si <code>"Pedro"</code> pertenece a la lista y se muestra un mensaje acorde al resultado.</p>
                <?php
                    $nombres = ["Ana", "Juan", "Pedro", "Maria", "Esteban", "Luis", "Jose", "Alejandro"];
                    $nombreBuscado = "Pedro";

                    echo "<p>Nombres: " . implode(", ", $nombres) . "</p>";

                    if (in_array($nombreBuscado, $nombres)) {
                        echo "<p>El nombre \"$nombreBuscado\" ya existe en el arreglo.</p>";
                    } else {
                        echo "<p>El nombre \"$nombreBuscado\" no existe en el arreglo.</p>";
                    }
                ?>
            </div>
        </section>

    </main>

    <footer>
        <p>Taller 1 PHP</p>
    </footer>

</body>
</html>
