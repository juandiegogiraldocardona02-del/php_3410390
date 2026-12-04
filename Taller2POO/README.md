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
└── Ejercicio2/
    ├── Cuenta.php         Clase Cuenta (ingresar, retirar, pagar, transferir)
    ├── index.php          Formulario para crear la cuenta
    └── procesar.php       Interfaz de operaciones y resultado
```

## Cómo ejecutar

Inicia XAMPP (Apache) y abre:

- Índice: <http://localhost/ProyectosPHP/POO/>
- Ejercicio 1: <http://localhost/ProyectosPHP/POO/Ejercicio1/>
- Ejercicio 2: <http://localhost/ProyectosPHP/POO/Ejercicio2/>

## Notas de implementación

- **Ejercicio 1:** los atributos son `private` y se cargan con `inicializar()`.
  `imprimir()` llama al método privado `debePagarImpuestos()`, que devuelve `true`
  cuando el sueldo supera `$2.000.000`. La edad se calcula con `DateTime::diff()`.
- **Ejercicio 2:** al no usar sesiones, el estado de la cuenta se transporta entre
  peticiones mediante campos ocultos del formulario.
