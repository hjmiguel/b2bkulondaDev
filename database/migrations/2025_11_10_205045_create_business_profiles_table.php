<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabela para perfis de empresas B2B
     */
    public function up(): void
    {
        Schema::create('business_profiles', function (Blueprint $table) {
            $table->id();
            
            // Relação com usuário
            $table->unsignedBigInteger('user_id')->unique();
            
            // Dados da Empresa
            $table->string('company_name');
            $table->string('tax_id', 50)->unique()->comment('NIF Angola');
            $table->enum('business_type', [
                'retalhista_pequeno', 
                'retalhista_medio', 
                'horeca', 
                'institucional'
            ])->default('retalhista_pequeno');
            $table->enum('business_size', ['pequeno', 'medio', 'grande'])->default('pequeno');
            
            // Informações Financeiras
            $table->decimal('monthly_revenue', 15, 2)->nullable()->comment('Faturamento mensal estimado');
            $table->integer('years_operating')->nullable()->comment('Anos de operação');
            $table->integer('employees_count')->nullable()->comment('Número de funcionários');
            
            // Documentos KYC (caminhos para arquivos)
            $table->string('certidao_comercial')->nullable()->comment('Certidão Comercial PDF');
            $table->string('nif_document')->nullable()->comment('NIF escaneado PDF');
            $table->string('proof_address')->nullable()->comment('Comprovante de morada');
            $table->string('bank_statement')->nullable()->comment('Extrato bancário');
            
            // Endereço Comercial
            $table->text('business_address')->nullable();
            $table->string('business_phone', 20)->nullable();
            $table->text('delivery_instructions')->nullable()->comment('Instruções especiais de entrega');
            
            // Referências Comerciais (JSON)
            $table->json('references')->nullable()->comment('Fornecedores/referências comerciais');
            
            // Sistema de Crédito
            $table->decimal('credit_limit', 12, 2)->default(0)->comment('Limite total de crédito em Kz');
            $table->decimal('credit_available', 12, 2)->default(0)->comment('Crédito disponível em Kz');
            $table->decimal('credit_used', 12, 2)->default(0)->comment('Crédito utilizado em Kz');
            $table->integer('payment_terms')->default(0)->comment('Prazo pagamento em dias: 15/30/60');
            $table->integer('credit_score')->default(50)->comment('Score de crédito 0-100');
            
            // Account Manager
            $table->unsignedBigInteger('account_manager_id')->nullable()->comment('ID do gerente de conta');
            
            // Observações Internas
            $table->text('admin_notes')->nullable()->comment('Notas internas do admin');
            
            // Timestamps
            $table->timestamps();
            
            // Foreign Keys
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
                  
            $table->foreign('account_manager_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');
            
            // Índices
            $table->index('business_type');
            $table->index(['credit_limit', 'credit_available']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_profiles');
    }
};
