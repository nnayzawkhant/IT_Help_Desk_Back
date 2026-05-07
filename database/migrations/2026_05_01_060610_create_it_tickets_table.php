<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('it_tickets', function (Blueprint $table) {
            $table->id();

            // Category
            $table->foreignId('category_id')->constrained('it_issue_categories')->cascadeOnDelete();
            $table->foreignId('subcategory_id')->constrained('it_issue_subcategories')->cascadeOnDelete();

            // Users
            $table->unsignedBigInteger('created_by');

            // Ticket Info
            $table->string('ticket_no')->unique();
            $table->string('title');
            $table->text('description')->nullable();

            // Status
            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'assigned',
                'in_progress',
                'testing',
                'resolved',
                'cancelled'
            ])->default('pending');

            // Approval
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->unsignedBigInteger('final_approved_by')->nullable();

            // Time Tracking
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('testing_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('it_tickets');
    }
};
