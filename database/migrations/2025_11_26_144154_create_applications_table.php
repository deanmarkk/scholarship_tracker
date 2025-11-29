<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Ensure scholarships table exists first
        if (!Schema::hasTable('scholarships')) {
            return; // Skip if scholarships doesn't exist
        }

        if (!Schema::hasTable('applications')) {
            Schema::create('applications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->foreignId('scholarship_id')->constrained()->onDelete('cascade');
                $table->enum('status',['applied','accepted','rejected'])->default('applied');
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->unique(['user_id','scholarship_id']); // one application per user per scholarship
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
