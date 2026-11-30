<?php

/**
 * Clase Cuenta - Ejercicios 2 y 3 del taller de POO.
 *
 * Atributos: número de cuenta, nombre del titular, saldo y tipo de cuenta.
 * Incluye operaciones de ingreso, retiro, pago de factura y transferencia.
 */
class Cuenta
{
    private $numero_cuenta;
    private $nombre_titular;
    private $saldo;
    private $tipo_cuenta;

    public function __construct($numero_cuenta, $nombre_titular, $saldo, $tipo_cuenta)
    {
        $this->numero_cuenta = $numero_cuenta;
        $this->nombre_titular = $nombre_titular;
        $this->saldo = (float) $saldo;
        $this->tipo_cuenta = $tipo_cuenta;
    }

    public function getNumeroCuenta()
    {
        return $this->numero_cuenta;
    }

    public function getNombreTitular()
    {
        return $this->nombre_titular;
    }

    public function getSaldo()
    {
        return $this->saldo;
    }

    public function getTipoCuenta()
    {
        return $this->tipo_cuenta;
    }

    /**
     * Ingresa dinero a la cuenta.
     */
    public function ingresar($monto)
    {
        $monto = (float) $monto;

        if ($monto <= 0) {
            return [
                'exito' => false,
                'mensaje' => 'El monto a ingresar debe ser mayor que cero.',
            ];
        }

        $this->saldo += $monto;

        return [
            'exito' => true,
            'mensaje' => 'Ingreso exitoso de ' . self::formatear($monto)
                . '. Saldo actual: ' . self::formatear($this->saldo) . '.',
        ];
    }

    /**
     * Retira dinero de la cuenta validando el saldo disponible.
     */
    public function retirar($monto)
    {
        $monto = (float) $monto;

        if ($monto <= 0) {
            return [
                'exito' => false,
                'mensaje' => 'El monto a retirar debe ser mayor que cero.',
            ];
        }

        if ($monto > $this->saldo) {
            return [
                'exito' => false,
                'mensaje' => 'Saldo insuficiente. Saldo disponible: '
                    . self::formatear($this->saldo) . '.',
            ];
        }

        $this->saldo -= $monto;

        return [
            'exito' => true,
            'mensaje' => 'Retiro exitoso de ' . self::formatear($monto)
                . '. Saldo actual: ' . self::formatear($this->saldo) . '.',
        ];
    }

    /**
     * Paga una factura descontando el valor del saldo.
     */
    public function pagarFactura($monto)
    {
        $monto = (float) $monto;

        if ($monto <= 0) {
            return [
                'exito' => false,
                'mensaje' => 'El valor de la factura debe ser mayor que cero.',
            ];
        }

        if ($monto > $this->saldo) {
            return [
                'exito' => false,
                'mensaje' => 'Saldo insuficiente para pagar la factura. Saldo disponible: '
                    . self::formatear($this->saldo) . '.',
            ];
        }

        $this->saldo -= $monto;

        return [
            'exito' => true,
            'mensaje' => 'Factura pagada por ' . self::formatear($monto)
                . '. Saldo actual: ' . self::formatear($this->saldo) . '.',
        ];
    }

    /**
     * Transfiere saldo a otra cuenta.
     */
    public function transferir(Cuenta $destino, $monto)
    {
        $monto = (float) $monto;

        if ($destino === $this) {
            return [
                'exito' => false,
                'mensaje' => 'No puedes transferir a la misma cuenta.',
            ];
        }

        if ($monto <= 0) {
            return [
                'exito' => false,
                'mensaje' => 'El monto a transferir debe ser mayor que cero.',
            ];
        }

        if ($monto > $this->saldo) {
            return [
                'exito' => false,
                'mensaje' => 'Saldo insuficiente para la transferencia. Saldo disponible: '
                    . self::formatear($this->saldo) . '.',
            ];
        }

        $this->saldo -= $monto;
        $destino->ingresar($monto);

        return [
            'exito' => true,
            'mensaje' => 'Transferencia exitosa de ' . self::formatear($monto)
                . ' a la cuenta ' . $destino->getNumeroCuenta()
                . '. Saldo actual: ' . self::formatear($this->saldo) . '.',
        ];
    }

    private static function formatear($valor)
    {
        return '$' . number_format((float) $valor, 0, ',', '.');
    }
}
