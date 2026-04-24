<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subscription_id')->constrained()->onDelete('cascade');
            $table->integer('days_before');               // e.g., 3 days before next billing
            $table->enum('type', ['email', 'push', 'both'])->default('email'); // adjust as needed
            $table->boolean('is_sent')->default(false);
            $table->timestamps();

            // Optional indexes
            $table->index(['subscription_id', 'is_sent']);
            $table->index('days_before');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reminders');
    }
};
