{{-- Campos de endereço. $prefixo = '' (CRUD) ou 'novo_' (finalização do pedido). $valores = endereço em edição. --}}
@php
    $prefixo = $prefixo ?? '';
    $campos = [
        'apelido'     => ['Apelido (ex.: Casa):', 'Casa, Trabalho...', 50],
        'cep'         => ['CEP:', '00000-000', 9],
        'rua'         => ['Rua:', 'Digite o nome da rua', 150],
        'numero'      => ['Número:', 'Digite o número', 20],
        'complemento' => ['Complemento:', 'Apto, bloco... (opcional)', 100],
        'bairro'      => ['Bairro:', 'Digite seu bairro', 100],
        'cidade'      => ['Cidade:', 'Digite sua cidade', 100],
        'estado'      => ['Estado (UF):', 'SP', 2],
        'referencia'  => ['Ponto de referência:', 'Opcional', 150],
    ];
@endphp
@foreach ($campos as $nome => [$rotulo, $dica, $max])
    <label for="{{ $prefixo.$nome }}">{{ $rotulo }}</label>
    <input type="text" id="{{ $prefixo.$nome }}" name="{{ $prefixo.$nome }}"
           value="{{ old($prefixo.$nome, data_get($valores ?? null, $nome)) }}"
           placeholder="{{ $dica }}" maxlength="{{ $max }}">
@endforeach
