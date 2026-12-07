<?php

/*
 * Funções de apoio usadas nas views Blade (carregadas pelo composer.json -> autoload.files).
 */

use App\Support\Dinheiro;

if (! function_exists('moeda')) {
    function moeda(string|int|float|null $valor): string
    {
        return Dinheiro::formatar($valor);
    }
}

if (! function_exists('centavos_moeda')) {
    function centavos_moeda(int $centavos): string
    {
        return Dinheiro::formatar($centavos / 100);
    }
}

if (! function_exists('status_rotulo')) {
    function status_rotulo(?string $status): string
    {
        return [
            'pendente' => 'Pendente',
            'confirmado' => 'Confirmado',
            'em_preparo' => 'Em preparo',
            'saiu_para_entrega' => 'Saiu para entrega',
            'entregue' => 'Entregue',
            'cancelado' => 'Cancelado',
        ][$status] ?? (string) $status;
    }
}

if (! function_exists('data_br')) {
    function data_br($data, bool $comHora = true): string
    {
        if (! $data) {
            return '-';
        }
        return \Illuminate\Support\Carbon::parse($data)
            ->setTimezone(config('app.timezone'))
            ->format($comHora ? 'd/m/Y H:i' : 'd/m/Y');
    }
}

if (! function_exists('endereco_texto')) {
    /** Endereço em uma linha. Aceita um Endereco ou um Pedido (campos entrega_*). */
    function endereco_texto($e, string $prefixo = ''): string
    {
        $c = fn ($campo) => data_get($e, $prefixo.$campo);
        $t = $c('rua').', '.$c('numero');
        if ($c('complemento')) {
            $t .= ' - '.$c('complemento');
        }
        $t .= ' - '.$c('bairro').', '.$c('cidade').'/'.$c('estado').' - CEP '.$c('cep');
        if ($prefixo !== '' && $c('referencia')) {
            $t .= ' (ref.: '.$c('referencia').')';
        }
        return $t;
    }
}

if (! function_exists('imagem_produto')) {
    /**
     * O banco não tem campo de imagem. A foto só aparece se existir o arquivo
     * public/imagen/<nome-do-produto-em-minusculas-com-hifen>.(jpg|jpeg|png|webp).
     * Ex.: "Pudim de Leite" => public/imagen/pudim-de-leite.jpg. Nada é inventado.
     */
    function imagem_produto(string $nome): ?string
    {
        $slug = \Illuminate\Support\Str::slug($nome);
        if ($slug === '') {
            return null;
        }
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            if (is_file(public_path("imagen/{$slug}.{$ext}"))) {
                return asset("imagen/{$slug}.{$ext}");
            }
        }
        return null;
    }
}
