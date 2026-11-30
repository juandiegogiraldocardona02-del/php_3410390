<?php

/**
 * Clase Empleado - Ejercicio 1 del taller de POO.
 *
 * Atributos: nombre, sueldo, email, fecha de nacimiento, peso y altura.
 * La encapsulación se aplica dejando los atributos como privados.
 */
class Empleado
{
    private $nombre;
    private $sueldo;
    private $email;
    private $fecha_nacimiento;
    private $peso;
    private $altura;

    /**
     * Inicializa todos los atributos del empleado.
     */
    public function inicializar($nombre, $sueldo, $email, $fecha_nacimiento, $peso, $altura)
    {
        $this->nombre = $nombre;
        $this->sueldo = (float) $sueldo;
        $this->email = $email;
        $this->fecha_nacimiento = $fecha_nacimiento;
        $this->peso = (float) $peso;
        $this->altura = (float) $altura;
    }

    /**
     * Imprime el nombre del empleado y si debe o no pagar impuestos.
     * Para decidirlo llama al método privado debePagarImpuestos().
     */
    public function imprimir()
    {
        $mensajeImpuestos = $this->debePagarImpuestos($this->sueldo)
            ? 'Sí debe pagar impuestos.'
            : 'No debe pagar impuestos.';

        return '<p><strong>Nombre:</strong> ' . htmlspecialchars($this->nombre) . '</p>'
            . '<p><strong>Sueldo:</strong> ' . $this->formatearDinero($this->sueldo)
            . ' &mdash; ' . $mensajeImpuestos . '</p>';
    }

    /**
     * Método privado: devuelve TRUE si el sueldo supera los $2.000.000.
     */
    private function debePagarImpuestos($sueldo)
    {
        return (float) $sueldo > 2000000;
    }

    /**
     * Calcula la edad a partir de la fecha de nacimiento.
     */
    public function calcularEdad()
    {
        $nacimiento = new DateTime($this->fecha_nacimiento);
        $hoy = new DateTime();

        return $hoy->diff($nacimiento)->y;
    }

    /**
     * Devuelve un mensaje indicando si la persona puede o no votar.
     */
    public function mensajeVotacion()
    {
        $edad = $this->calcularEdad();

        if ($edad >= 18) {
            return 'Con ' . $edad . ' años, puede votar.';
        }

        return 'Con ' . $edad . ' años, todavía no puede votar.';
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function getSueldo()
    {
        return $this->sueldo;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getFechaNacimiento()
    {
        return $this->fecha_nacimiento;
    }

    public function getPeso()
    {
        return $this->peso;
    }

    public function getAltura()
    {
        return $this->altura;
    }

    private function formatearDinero($valor)
    {
        return '$' . number_format((float) $valor, 0, ',', '.');
    }
}
