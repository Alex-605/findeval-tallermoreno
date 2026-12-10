<?php

use PHPUnit\Framework\TestCase;

class DatabaseTest extends TestCase
{
    private $conn;

    protected function setUp(): void
    {
        require __DIR__ . '/../../db.php';
        $this->conn = $conn;
    }

    public function testConexion()
    {
        $this->assertTrue($this->conn->ping());
    }

    public function testConsultaClientes()
    {
        $res = $this->conn->query(
            "SELECT id, nombre, email FROM clientes LIMIT 1"
        );

        $this->assertInstanceOf(mysqli_result::class, $res);
    }

    public function testConsultaCitas()
    {
        $res = $this->conn->query(
            "SELECT c.id, cl.nombre
             FROM citas c
             JOIN clientes cl ON c.cliente_id = cl.id"
        );

        $this->assertInstanceOf(mysqli_result::class, $res);
    }

    protected function tearDown(): void
    {
        $this->conn->close();
    }
}
