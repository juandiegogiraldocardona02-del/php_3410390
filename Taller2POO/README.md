# Guía PHP - POO 01

Taller de Programación Orientada a Objetos en PHP (PHP 8.2 / XAMPP).

## Estructura

```
POO/
├── index.php              Índice del taller
├── style.css              Estilos compartidos
├── Ejercicio1/
│   ├── Empleado.class.php Clase Empleado
│   ├── index.php          Formulario de registro
│   └── procesardatos.php  Procesa el formulario y muestra el resultado
├── Ejercicio2/
│   ├── Cuenta.php         Clase Cuenta (ingresar, retirar, pagar, transferir)
│   ├── index.php          Formulario para crear la cuenta
│   └── procesar.php       Interfaz de operaciones y resultado
└── Ejercicio3/
    ├── Cuenta.php         Misma clase del ejercicio 2
    ├── index.php          Lista + creación de cuentas en sesión
    ├── cuenta.php         Operaciones de una cuenta concreta
    └── procesar.php       Procesa creación y operaciones
```

## Cómo ejecutar

Inicia XAMPP (Apache) y abre:

- Índice: <http://localhost/ProyectosPHP/POO/>
- Ejercicio 1: <http://localhost/ProyectosPHP/POO/Ejercicio1/>
- Ejercicio 2: <http://localhost/ProyectosPHP/POO/Ejercicio2/>
- Ejercicio 3: <http://localhost/ProyectosPHP/POO/Ejercicio3/>

## Notas de implementación

- **Ejercicio 1:** los atributos son `private` y se cargan con `inicializar()`.
  `imprimir()` llama al método privado `debePagarImpuestos()`, que devuelve `true`
  cuando el sueldo supera `$2.000.000`. La edad se calcula con `DateTime::diff()`.
- **Ejercicio 2:** al no usar sesiones, el estado de la cuenta se transporta entre
  peticiones mediante campos ocultos del formulario.
- **Ejercicio 3:** los objetos `Cuenta` se guardan en `$_SESSION['cuentas']`
  (indexado por número de cuenta), de modo que el saldo real se conserva entre
  transacciones. Las operaciones se redirigen con un mensaje *flash*.
