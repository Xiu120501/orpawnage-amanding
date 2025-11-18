<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Transaction/Report details
            $table->string('type'); // 'adoption', 'surrender', 'missing', 'abuse'
            $table->unsignedBigInteger('record_id'); // ID of the application/report
            $table->string('transaction_number')->nullable();
            $table->string('status');
            $table->text('title');

            // Metadata
            $table->timestamp('record_updated_at'); // When the record was updated
            $table->boolean('read')->default(false);

            // Pet card info (for adoption applications)
            $table->boolean('pet_card_available')->default(false);
            $table->string('pet_card_url')->nullable();

            $table->timestamps();

            // Indexes for performance
            $table->index(['user_id', 'read', 'created_at']);
            $table->index(['user_id', 'type', 'record_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_notifications');
    }
};
