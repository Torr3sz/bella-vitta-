{{-- Mensagens de sucesso/erro/informação (flash) e erros de validação. --}}
@foreach (['erro' => 'aviso-erro', 'ok' => 'aviso-ok', 'info' => 'aviso-info'] as $tipo => $classe)
    @if (session($tipo))
        <div class="conteudo-aviso"><div class="aviso {{ $classe }}"><p>{{ session($tipo) }}</p></div></div>
    @endif
@endforeach

@if ($errors->any())
    <div class="conteudo-aviso"><div class="aviso aviso-erro">
        @foreach ($errors->all() as $mensagem)
            <p>{{ $mensagem }}</p>
        @endforeach
    </div></div>
@endif
