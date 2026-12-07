<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Entregador;
use App\Models\Produto;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Dados iniciais. Pode ser executado várias vezes sem duplicar nada
 * (usa firstOrCreate / updateOrCreate pelas chaves naturais).
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Administrador: só é criado aqui (o cadastro público sempre cria cliente).
        $admin = User::firstOrNew(['email' => 'admin@restaurante.com']);
        if (! $admin->exists) {
            $admin->fill(['name' => 'Administrador', 'password' => '    ', 'telefone' => null]);
        }
        $admin->tipo = User::TIPO_ADMIN;
        $admin->save();

        // Cliente de teste com 1 endereço.
        $cliente = User::firstOrNew(['email' => 'cliente@teste.com']);
        if (! $cliente->exists) {
            $cliente->fill(['name' => 'Cliente Teste', 'password' => '123456', 'telefone' => '(11) 90000-0000']);
        }
        $cliente->tipo = User::TIPO_CLIENTE;
        $cliente->save();

        if (! $cliente->enderecos()->exists()) {
            $cliente->enderecos()->create([
                'apelido' => 'Casa', 'cep' => '13010-000', 'rua' => 'Rua Azul', 'numero' => '45',
                'complemento' => 'Apto 12', 'bairro' => 'Centro', 'cidade' => 'Campinas',
                'estado' => 'SP', 'referencia' => 'Portão preto',
            ]);
        }

        // Cardápio. Categorias e textos vêm da página inicial original do Bella Vitta;
        // os 3 produtos de Entradas vêm do dados.php original.
        $cardapio = [
            ['Entradas', 'Pequenas delícias para começar sua experiência.', [
                ['Bruschetta', 'Pão italiano com tomate e manjericão.', '25.00'],
                ['Salada Caprese', 'Salada com tomate e mussarela.', '30.00'],
                ['Batata Frita', 'Porção de batatas fritas.', '20.00'],
            ]],
            ['Pratos Principais', 'Massas e receitas preparadas com carinho.', [
                ['Lasanha à Bolonhesa', 'Massa fresca em camadas com molho bolonhesa e queijo gratinado.', '48.90'],
                ['Spaghetti à Carbonara', 'Spaghetti com bacon, ovos, queijo parmesão e pimenta-do-reino.', '44.90'],
                ['Risoto de Funghi', 'Arroz arbóreo cremoso com cogumelos funghi secchi.', '52.00'],
            ]],
            ['Bebidas', 'Opções refrescantes para acompanhar.', [
                ['Refrigerante Lata', 'Lata de 350 ml.', '7.00'],
                ['Suco Natural de Laranja', 'Copo de 400 ml.', '12.00'],
                ['Água Mineral', 'Garrafa de 500 ml, com ou sem gás.', '5.00'],
            ]],
            ['Sobremesas', 'Um toque doce para finalizar sua refeição.', [
                ['Tiramisù', 'Clássico italiano com café, mascarpone e cacau.', '22.00'],
                ['Panna Cotta', 'Creme italiano com calda de frutas vermelhas.', '19.00'],
                ['Pudim de Leite', 'Pudim de leite condensado com calda de caramelo.', '15.00'],
            ]],
        ];

        foreach ($cardapio as [$nomeCategoria, $descricao, $produtos]) {
            $categoria = Categoria::firstOrCreate(['nome' => $nomeCategoria], ['descricao' => $descricao]);
            foreach ($produtos as [$nome, $desc, $preco]) {
                Produto::firstOrCreate(
                    ['categoria_id' => $categoria->id, 'nome' => $nome],
                    ['descricao' => $desc, 'preco' => $preco, 'disponivel' => true],
                );
            }
        }

        foreach ([['Carlos Souza', '(11) 97777-0000'], ['Marcos Lima', '(11) 98888-0000']] as [$nome, $telefone]) {
            Entregador::firstOrCreate(['nome' => $nome], ['telefone' => $telefone, 'ativo' => true]);
        }
    }
}
