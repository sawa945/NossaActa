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
        Schema::create('meetings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->dateTime('start_time');
            $table->dateTime('end_time')->nullable();
            $table->string('location')->nullable();
            $table->enum('meeting_type', ['presential', 'online', 'hybrid']);
            $table->string('platform')->nullable(); // Zoom, Google Meet, Teams, etc.
            $table->string('meeting_link')->nullable();
            $table->string('meeting_id')->nullable(); // ID da reunião na plataforma
            $table->string('president_name'); // Quem presidiu a reunião
            $table->string('secretary_name')->nullable(); // Secretário da reunião
            $table->integer('expected_participants')->default(0);
            $table->integer('actual_participants')->default(0);
            $table->text('agenda')->nullable(); // Pontos da agenda
            $table->text('objectives')->nullable(); // Objetivos da reunião
            $table->enum('status', ['scheduled', 'in_progress', 'completed', 'cancelled'])->default('scheduled');
            $table->string('audio_file_path')->nullable(); // Caminho para o arquivo de áudio
            $table->string('transcript_file_path')->nullable(); // Caminho para a transcrição
            $table->json('meeting_settings')->nullable(); // Configurações específicas da reunião
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meetings');
    }
};
