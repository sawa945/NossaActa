<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('meeting_minutes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meeting_id')->constrained('meetings')->onDelete('cascade');
            $table->string('meeting_number'); // Número da ata
            $table->date('meeting_date');
            $table->time('start_time');
            $table->time('end_time')->nullable();
            $table->string('president_name');
            $table->string('secretary_name')->nullable();
            $table->text('attendees_list')->nullable(); // Lista de participantes
            $table->text('absentees_list')->nullable(); // Lista de ausentes
            $table->text('agenda_items')->nullable(); // Pontos da agenda
            $table->text('discussions')->nullable(); // Discussões realizadas
            $table->text('decisions')->nullable(); // Decisões tomadas
            $table->text('action_items')->nullable(); // Itens de ação
            $table->text('next_meeting')->nullable(); // Próxima reunião
            $table->text('additional_notes')->nullable(); // Notas adicionais
            $table->enum('generation_method', ['manual', 'ai_audio', 'ai_transcript', 'hybrid'])->default('manual');
            $table->text('ai_generated_content')->nullable(); // Conteúdo gerado pela IA
            $table->text('manual_content')->nullable(); // Conteúdo manual
            $table->string('pdf_file_path')->nullable(); // Caminho para o PDF da ata
            $table->enum('status', ['draft', 'review', 'approved', 'finalized'])->default('draft');
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meeting_minutes');
    }
};
