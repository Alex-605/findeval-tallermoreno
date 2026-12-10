<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../../tarifas.php';

class TarifasTest extends TestCase
{
    public function testTarifasBase()
    {
        $this->assertEquals(45.00, tarifa_por_tipo('revision'));
        $this->assertEquals(90.00, tarifa_por_tipo('frenos'));
        $this->assertEquals(35.00, tarifa_por_tipo('emision'));
        $this->assertEquals(55.00, tarifa_por_tipo('diagnostico'));
    }

    public function testTipoDesconocido()
    {
        $this->assertEquals(0.00, tarifa_por_tipo('otro'));
    }

    public function testPrecioConManoDeObra()
    {
        $this->assertEquals(73.00, calcular_precio('revision', 60));
    }

    public function testDescuentoFidelidad()
    {
        $this->assertEquals(65.70, calcular_precio('revision', 60, 3));
    }

    public function testSinDescuento()
    {
        $this->assertEquals(73.00, calcular_precio('revision', 60, 2));
    }

    public function testMinutosNegativos()
    {
        $this->assertEquals(45.00, calcular_precio('revision', -30));
    }

    public function testSinManoDeObra()
    {
        $this->assertEquals(90.00, calcular_precio('frenos', 0));
    }

    public function testRedondeo()
    {
        $this->assertEquals(45.47, calcular_precio('revision', 1));
    }
}
