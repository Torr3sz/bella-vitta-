<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CardapioController;
use App\Http\Controllers\CarrinhoController;
use App\Http\Controllers\EnderecoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PedidoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| SITE DO CLIENTE
|--------------------------------------------------------------------------
*/

// Público
Route::get('/', [HomeController::class, 'index'])->name('inicio');
Route::get('/cardapio/{categoria}', [CardapioController::class, 'show'])->name('cardapio');

Route::get('/cadastro', [AuthController::class, 'formCadastro'])->name('cadastro');
Route::post('/cadastro', [AuthController::class, 'cadastrar'])->middleware('throttle:login');
Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Carrinho (na sessão; funciona mesmo sem login)
Route::get('/carrinho', [CarrinhoController::class, 'index'])->name('carrinho');
Route::post('/carrinho/adicionar', [CarrinhoController::class, 'adicionar'])->name('carrinho.adicionar');
Route::post('/carrinho', [CarrinhoController::class, 'atualizar'])->name('carrinho.atualizar');

// Somente cliente logado
Route::middleware('tipo:cliente')->group(function () {
    Route::get('/enderecos', [EnderecoController::class, 'index'])->name('enderecos.index');
    Route::post('/enderecos', [EnderecoController::class, 'store'])->name('enderecos.store');
    Route::get('/enderecos/{endereco}/editar', [EnderecoController::class, 'edit'])->name('enderecos.edit');
    Route::put('/enderecos/{endereco}', [EnderecoController::class, 'update'])->name('enderecos.update');
    Route::delete('/enderecos/{endereco}', [EnderecoController::class, 'destroy'])->name('enderecos.destroy');

    Route::get('/finalizar-pedido', [PedidoController::class, 'checkout'])->name('pedido.checkout');
    Route::post('/finalizar-pedido', [PedidoController::class, 'store'])->name('pedido.store');
    Route::get('/pedido-concluido/{pedido}', [PedidoController::class, 'concluido'])->name('pedido.concluido');

    Route::get('/meus-pedidos', [PedidoController::class, 'index'])->name('pedidos.index');
    Route::get('/meus-pedidos/{pedido}', [PedidoController::class, 'show'])->name('pedidos.show');
});

/*
|--------------------------------------------------------------------------
| PAINEL ADMINISTRATIVO
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [Admin\AuthController::class, 'formLogin'])->name('login');
    Route::post('/login', [Admin\AuthController::class, 'login'])->middleware('throttle:login')->name('login.enviar');

    Route::middleware('tipo:admin')->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('categorias', Admin\CategoriaController::class)
            ->except(['create', 'show'])
            ->parameters(['categorias' => 'categoria']);

        Route::resource('produtos', Admin\ProdutoController::class)->except(['create', 'show']);
        Route::patch('/produtos/{produto}/disponibilidade', [Admin\ProdutoController::class, 'disponibilidade'])
            ->name('produtos.disponibilidade');

        Route::get('/clientes', [Admin\ClienteController::class, 'index'])->name('clientes.index');
        Route::get('/clientes/{cliente}', [Admin\ClienteController::class, 'show'])->name('clientes.show');

        Route::resource('entregadores', Admin\EntregadorController::class)
            ->except(['create', 'show'])
            ->parameters(['entregadores' => 'entregador']);
        Route::patch('/entregadores/{entregador}/ativo', [Admin\EntregadorController::class, 'ativo'])
            ->name('entregadores.ativo');

        Route::get('/pedidos', [Admin\PedidoController::class, 'index'])->name('pedidos.index');
        Route::get('/pedidos/{pedido}', [Admin\PedidoController::class, 'show'])->name('pedidos.show');
        Route::patch('/pedidos/{pedido}/status', [Admin\PedidoController::class, 'status'])->name('pedidos.status');
        Route::patch('/pedidos/{pedido}/entregador', [Admin\PedidoController::class, 'entregador'])->name('pedidos.entregador');
        Route::patch('/pedidos/{pedido}/pagamento', [Admin\PedidoController::class, 'pagamento'])->name('pedidos.pagamento');
    });
});
