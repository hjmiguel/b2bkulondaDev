<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Adiciona campos de aprovação para sistema B2B
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Status de aprovação
            $table->string('approval_status', 20)
                  ->default('approved')
                  ->after('user_type')
                  ->comment('pending, approved, rejected, suspended');
            
            // Quem aprovou
            $table->unsignedBigInteger('approved_by')
                  ->nullable()
                  ->after('approval_status')
                  ->comment('ID do admin que aprovou');
            
            // Quando foi aprovado
            $table->timestamp('approved_at')
                  ->nullable()
                  ->after('approved_by');
            
            // Motivo de rejeição (se aplicável)
            $table->text('rejection_reason')
                  ->nullable()
                  ->after('approved_at');
            
            // Índice para buscar pendentes rapidamente
            $table->index(['user_type', 'approval_status'], 'idx_user_approval');
            
            // Foreign key para approved_by
            $table->foreign('approved_by')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Remover foreign key primeiro
            $table->dropForeign(['approved_by']);
            
            // Remover índice
            $table->dropIndex('idx_user_approval');
            
            // Remover colunas
            $table->dropColumn([
                'approval_status',
                'approved_by',
                'approved_at',
                'rejection_reason'
            ]);
        });
    }
};
