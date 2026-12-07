<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            // Entregador que já fez entregas não pode ser excluído (só desativado).
            $table->foreignId('entregador_id')->nullable()->constrained('entregadores')->restrictOnDelete();
            $table->string('status', 30)->default('pendente')->index();
            $table->decimal('total', 10, 2);
            $table->decimal('valor_pago', 10, 2);
            $table->decimal('troco', 10, 2);
            $table->boolean('pagamento_confirmado')->default(false);
            $table->timestamp('pagamento_confirmado_em')->nullable();
            $table->string('observacao', 255)->nullable();
            // Cópia do endereço no momento da compra (histórico).
            $table->string('entrega_apelido', 50)->nullable();
            $table->string('entrega_cep', 9);
            $table->string('entrega_rua', 150);
            $table->string('entrega_numero', 20);
            $table->string('entrega_complemento', 100)->nullable();
            $table->string('entrega_bairro', 100);
            $table->string('entrega_cidade', 100);
            $table->char('entrega_estado', 2);
            $table->string('entrega_referencia', 150)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
