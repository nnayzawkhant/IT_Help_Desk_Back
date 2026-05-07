<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('it_sla_config', function (Blueprint $table) {
            $table->id();
            $table->enum('priority', ['Low','Medium','High','Critical']);
            $table->integer('response_hours')->default(0);
            $table->integer('resolution_hours')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('it_sla_config');
    }
};
