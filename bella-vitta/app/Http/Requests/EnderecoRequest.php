<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validação de endereço, usada no CRUD de endereços.
 * As mesmas regras são reaproveitadas na finalização do pedido (campos com prefixo "novo_").
 */
class EnderecoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(self::normalizar($this->all()));
    }

    public function rules(): array
    {
        return self::regras();
    }

    public function attributes(): array
    {
        return self::atributos();
    }

    public static function regras(string $prefixo = ''): array
    {
        return [
            $prefixo.'apelido' => ['nullable', 'string', 'max:50'],
            $prefixo.'cep' => ['required', 'regex:/^\d{5}-?\d{3}$/'],
            $prefixo.'rua' => ['required', 'string', 'max:150'],
            $prefixo.'numero' => ['required', 'string', 'max:20'],
            $prefixo.'complemento' => ['nullable', 'string', 'max:100'],
            $prefixo.'bairro' => ['required', 'string', 'max:100'],
            $prefixo.'cidade' => ['required', 'string', 'max:100'],
            $prefixo.'estado' => ['required', 'alpha', 'size:2'],
            $prefixo.'referencia' => ['nullable', 'string', 'max:150'],
        ];
    }

    public static function atributos(string $prefixo = ''): array
    {
        return [
            $prefixo.'apelido' => 'apelido', $prefixo.'cep' => 'CEP', $prefixo.'rua' => 'rua',
            $prefixo.'numero' => 'número', $prefixo.'complemento' => 'complemento',
            $prefixo.'bairro' => 'bairro', $prefixo.'cidade' => 'cidade',
            $prefixo.'estado' => 'estado (UF)', $prefixo.'referencia' => 'ponto de referência',
        ];
    }

    /** UF em maiúsculas e CEP no formato 00000-000. */
    public static function normalizar(array $dados, string $prefixo = ''): array
    {
        $saida = [];
        if (isset($dados[$prefixo.'estado']) && is_string($dados[$prefixo.'estado'])) {
            $saida[$prefixo.'estado'] = strtoupper(trim($dados[$prefixo.'estado']));
        }
        if (isset($dados[$prefixo.'cep']) && is_string($dados[$prefixo.'cep'])
            && preg_match('/^(\d{5})-?(\d{3})$/', trim($dados[$prefixo.'cep']), $m)) {
            $saida[$prefixo.'cep'] = $m[1].'-'.$m[2];
        }
        return $saida;
    }

    /** Tira o prefixo das chaves validadas ("novo_rua" => "rua"). */
    public static function semPrefixo(array $validados, string $prefixo): array
    {
        $saida = [];
        foreach ($validados as $chave => $valor) {
            if (str_starts_with($chave, $prefixo)) {
                $saida[substr($chave, strlen($prefixo))] = $valor;
            }
        }
        return $saida;
    }
}
