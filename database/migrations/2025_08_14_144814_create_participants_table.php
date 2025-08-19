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
        Schema::create('participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meeting_id')->constrained('meetings')->onDelete('cascade');
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('role')->nullable(); // Cargo/função do participante
            $table->string('organization')->nullable(); // Organização/empresa
            $table->enum('participation_type', ['attendee', 'presenter', 'observer'])->default('attendee');
            $table->enum('status', ['invited', 'confirmed', 'attended', 'absent', 'declined'])->default('invited');
            $table->dateTime('joined_at')->nullable(); // Quando entrou na reunião
            $table->dateTime('left_at')->nullable(); // Quando saiu da reunião
            $table->text('notes')->nullable(); // Notas sobre o participante
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participants');
    }
};
