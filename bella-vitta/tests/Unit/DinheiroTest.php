<?php

namespace Tests\Unit;

use App\Support\Dinheiro;
use PHPUnit\Framework\TestCase;

class DinheiroTest extends TestCase
{
    public function test_converte_entrada_do_formulario(): void
    {
        $this->assertSame('1234.50', Dinheiro::normalizarEntrada('1.234,50'));
        $this->assertSame('50.50', Dinheiro::normalizarEntrada('50,5'));
        $this->assertSame('10.00', Dinheiro::normalizarEntrada('R$ 10'));
        $this->assertNull(Dinheiro::normalizarEntrada('abc'));
        $this->assertNull(Dinheiro::normalizarEntrada(''));
    }

    public function test_calcula_em_centavos_sem_erro_de_arredondamento(): void
    {
        $this->assertSame(30, Dinheiro::paraCentavos('0.1') + Dinheiro::paraCentavos('0.2'));
        $this->assertSame('0.30', Dinheiro::deCentavos(30));
    }
}
