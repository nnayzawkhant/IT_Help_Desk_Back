<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('it_issue_subcategories', function (Blueprint $table) {
            $table->id();

            // 🔗 Foreign key to category
            $table->foreignId('category_id')
                  ->constrained('it_issue_categories')
                  ->cascadeOnDelete();

            $table->string('title');
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('it_issue_subcategories');
    }
};
