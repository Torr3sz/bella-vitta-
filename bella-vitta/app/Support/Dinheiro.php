<?php

namespace App\Support;

/**
 * Cálculos de dinheiro em centavos (inteiros) para evitar erros de arredondamento
 * de ponto flutuante. Ex.: 0.1 + 0.2 != 0.3 em float, mas 10 + 20 == 30 em centavos.
 */
class Dinheiro
{
    public static function paraCentavos(string|int|float $valor): int
    {
        return (int) round(((float) $valor) * 100);
    }

    /** 9300 -> "93.00" (formato gravado no banco). */
    public static function deCentavos(int $centavos): string
    {
        return number_format($centavos / 100, 2, '.', '');
    }

    /**
     * Converte o que a pessoa digitou no formulário para o formato do banco.
     * "1.234,50" / "50,5" / "50.00" / "R$ 10" => "1234.50" / "50.50" / "50.00" / "10.00".
     * Retorna null se não for um valor válido.
     */
    public static function normalizarEntrada(mixed $texto): ?string
    {
        if (! is_scalar($texto)) {
            return null;
        }
        $t = trim(str_replace(['R$', ' '], '', (string) $texto));
        if ($t === '') {
            return null;
        }
        if (str_contains($t, ',')) {
            $t = str_replace(',', '.', str_replace('.', '', $t));
        }
        if (! preg_match('/^\d{1,7}(\.\d{1,2})?$/', $t)) {
            return null;
        }
        return number_format((float) $t, 2, '.', '');
    }

    /** "R$ 1.234,50" para exibição. */
    public static function formatar(string|int|float|null $valor): string
    {
        return 'R$ '.number_format((float) $valor, 2, ',', '.');
    }
}
