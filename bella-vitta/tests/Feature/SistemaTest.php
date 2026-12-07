<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Endereco;
use App\Models\Entregador;
use App\Models\Pedido;
use App\Models\Produto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Testes dos fluxos principais. Usam SQLite em memória (phpunit.xml):
 * NÃO mexem no banco MySQL do Laragon.
 */
class SistemaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function cliente(): User
    {
        return User::where('email', 'cliente@teste.com')->first();
    }

    private function admin(): User
    {
        return User::where('email', 'admin@restaurante.com')->first();
    }

    private function produto(string $nome): Produto
    {
        return Produto::where('nome', $nome)->first();
    }

    /** Coloca itens no carrinho, abre a finalização e envia o pedido. */
    private function finalizar(User $cliente, array $itens, string $valorPago, ?int $enderecoId = null)
    {
        foreach ($itens as $nome => $qtd) {
            $this->actingAs($cliente)->post('/carrinho/adicionar', ['produto_id' => $this->produto($nome)->id, 'quantidade' => $qtd]);
        }
        $this->actingAs($cliente)->get('/finalizar-pedido')->assertOk();

        return $this->actingAs($cliente)->post('/finalizar-pedido', [
            'checkout_token' => session('checkout_token'),
            'endereco_opcao' => $enderecoId ?? $cliente->enderecos()->first()->id,
            'valor_pago' => $valorPago,
        ]);
    }

    public function test_seeder_pode_rodar_de_novo_sem_duplicar(): void
    {
        $this->seed();
        $this->assertSame(2, User::count());
        $this->assertSame(4, Categoria::count());
        $this->assertSame(12, Produto::count());
    }

    public function test_cardapio_mostra_so_produtos_disponiveis(): void
    {
        $this->produto('Batata Frita')->update(['disponivel' => false]);
        $entradas = Categoria::where('nome', 'Entradas')->first();

        $this->get('/cardapio/'.$entradas->id)
            ->assertOk()
            ->assertSee('Bruschetta')
            ->assertSee('R$ 25,00')
            ->assertDontSee('Batata Frita');
    }

    public function test_cadastro_publico_sempre_cria_cliente(): void
    {
        $this->post('/cadastro', [
            'name' => 'Ana', 'email' => 'ana@email.com', 'password' => 'segredo123', 'tipo' => 'admin',
        ])->assertRedirect('/');

        $this->assertSame('cliente', User::where('email', 'ana@email.com')->value('tipo'));
        $this->assertAuthenticated();
    }

    public function test_logins_separados_para_cliente_e_admin(): void
    {
        $this->post('/login', ['email' => 'admin@restaurante.com', 'password' => 'admin123'])->assertSessionHasErrors('email');
        $this->post('/admin/login', ['email' => 'cliente@teste.com', 'password' => '123456'])->assertSessionHasErrors('email');
        $this->post('/admin/login', ['email' => 'admin@restaurante.com', 'password' => 'admin123'])->assertRedirect('/admin');
    }

    public function test_cliente_nao_acessa_o_painel(): void
    {
        $this->actingAs($this->cliente())->get('/admin/pedidos')->assertRedirect('/admin/login');
        auth()->logout();
        $this->get('/finalizar-pedido')->assertRedirect('/login');
    }

    public function test_pedido_calcula_total_e_troco_no_servidor(): void
    {
        // 2 x Bruschetta (25,00) + 1 x Suco (12,00) = 62,00 ; paga 100 => troco 38
        $resposta = $this->finalizar($this->cliente(), ['Bruschetta' => 2, 'Suco Natural de Laranja' => 1], '100,00');

        $pedido = Pedido::with('itens')->first();
        $resposta->assertRedirect('/pedido-concluido/'.$pedido->id);
        $this->assertSame('62.00', $pedido->total);
        $this->assertSame('38.00', $pedido->troco);
        $this->assertSame('pendente', $pedido->status);
        $this->assertSame(['Bruschetta', 'Suco Natural de Laranja'], $pedido->itens->pluck('produto_nome')->all());
        $this->assertSame('Rua Azul', $pedido->entrega_rua);
        $this->assertSame([], session('carrinho', []));
    }

    public function test_valor_pago_menor_que_o_total_e_bloqueado(): void
    {
        $this->finalizar($this->cliente(), ['Bruschetta' => 1], '10,00')->assertSessionHasErrors('valor_pago');
        $this->assertSame(0, Pedido::count());
    }

    public function test_reenvio_do_formulario_nao_duplica_pedido(): void
    {
        $cliente = $this->cliente();
        $this->actingAs($cliente)->post('/carrinho/adicionar', ['produto_id' => $this->produto('Bruschetta')->id, 'quantidade' => 1]);
        $this->actingAs($cliente)->get('/finalizar-pedido');
        $dados = ['checkout_token' => session('checkout_token'), 'endereco_opcao' => $cliente->enderecos()->first()->id, 'valor_pago' => '50'];

        $this->actingAs($cliente)->post('/finalizar-pedido', $dados);
        $this->actingAs($cliente)->post('/finalizar-pedido', $dados)->assertRedirect('/meus-pedidos');

        $this->assertSame(1, Pedido::count());
    }

    public function test_cliente_nao_ve_pedido_nem_endereco_de_outro(): void
    {
        $this->finalizar($this->cliente(), ['Bruschetta' => 1], '50');
        $intruso = new User(['name' => 'Intruso', 'email' => 'x@x.com', 'password' => 'segredo123']);
        $intruso->tipo = 'cliente';
        $intruso->save();

        $this->actingAs($intruso)->get('/meus-pedidos/'.Pedido::first()->id)->assertNotFound();
        $this->actingAs($intruso)->get('/enderecos/'.Endereco::first()->id.'/editar')->assertNotFound();
    }

    public function test_fluxo_completo_do_pedido_no_admin(): void
    {
        $this->finalizar($this->cliente(), ['Bruschetta' => 1], '50');
        $pedido = Pedido::first();
        $admin = $this->admin();
        $url = '/admin/pedidos/'.$pedido->id;

        $this->actingAs($admin)->patch("$url/status", ['status' => 'entregue'])->assertSessionHasErrors('status');
        $this->actingAs($admin)->patch("$url/status", ['status' => 'confirmado'])->assertSessionHasNoErrors();
        $this->actingAs($admin)->patch("$url/status", ['status' => 'em_preparo'])->assertSessionHasNoErrors();
        $this->actingAs($admin)->patch("$url/status", ['status' => 'saiu_para_entrega'])->assertSessionHasErrors('status');
        $this->actingAs($admin)->patch("$url/pagamento")->assertSessionHasErrors('pagamento');

        $inativo = Entregador::create(['nome' => 'Inativo', 'telefone' => '1', 'ativo' => false]);
        $this->actingAs($admin)->patch("$url/entregador", ['entregador_id' => $inativo->id])->assertSessionHasErrors('entregador_id');
        $this->actingAs($admin)->patch("$url/entregador", ['entregador_id' => Entregador::where('ativo', true)->first()->id])->assertSessionHasNoErrors();

        $this->actingAs($admin)->patch("$url/status", ['status' => 'saiu_para_entrega'])->assertSessionHasNoErrors();
        $this->actingAs($admin)->patch("$url/pagamento")->assertSessionHasNoErrors();
        $this->actingAs($admin)->patch("$url/pagamento")->assertSessionHasErrors('pagamento');
        $this->actingAs($admin)->patch("$url/status", ['status' => 'cancelado'])->assertSessionHasErrors('status');
        $this->actingAs($admin)->patch("$url/status", ['status' => 'entregue'])->assertSessionHasNoErrors();

        $this->assertSame('entregue', $pedido->fresh()->status);
        $this->assertTrue($pedido->fresh()->pagamento_confirmado);
    }

    public function test_regras_de_exclusao_do_admin(): void
    {
        $admin = $this->admin();
        $entradas = Categoria::where('nome', 'Entradas')->first();
        $this->actingAs($admin)->delete('/admin/categorias/'.$entradas->id)->assertSessionHas('erro');
        $this->assertNotNull($entradas->fresh());

        $this->finalizar($this->cliente(), ['Bruschetta' => 1], '50');
        $pedido = Pedido::first();
        $ent = Entregador::first();
        $this->actingAs($admin)->patch("/admin/pedidos/{$pedido->id}/status", ['status' => 'confirmado']);
        $this->actingAs($admin)->patch("/admin/pedidos/{$pedido->id}/entregador", ['entregador_id' => $ent->id]);
        $this->actingAs($admin)->delete('/admin/entregadores/'.$ent->id)->assertSessionHas('erro');
        $this->assertNotNull($ent->fresh());

        // Excluir produto não apaga o histórico do pedido.
        $this->actingAs($admin)->delete('/admin/produtos/'.$this->produto('Bruschetta')->id);
        $this->assertSame('Bruschetta', $pedido->itens()->first()->produto_nome);
    }
}
