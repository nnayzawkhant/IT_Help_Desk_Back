<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('it_ticket_assignments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ticket_id')->constrained('it_tickets')->cascadeOnDelete();
            $table->unsignedBigInteger('user_id');

            $table->boolean('is_primary')->default(false);
            $table->timestamp('assigned_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('it_ticket_assignments');
    }
};
