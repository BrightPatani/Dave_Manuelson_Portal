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
        Schema::create('scratch_cards', function (Blueprint $table) {
            $table->id();
            $table->string('serial', 20)->unique();
            $table->string('pin');
            $table->string('batch', 30)->nullable()->index();
            $table->foreignId('session_term_id')->constrained()->restrictOnDelete();
            $table->foreignId('bound_student_id')->nullable()->constrained('students')->nullOnDelete();
            $table->unsignedTinyInteger('uses_count')->default(0);
            $table->unsignedTinyInteger('max_uses')->default(5);
            $table->string('status', 20)->default('unused');
            $table->timestamp('first_used_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scratch_cards');
    }
};
