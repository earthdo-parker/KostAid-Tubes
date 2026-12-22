<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user');
            $table->string('phone')->nullable();
            $table->string('blood_type', 5)->nullable();
            $table->text('medical_history')->nullable();
            $table->string('bpjs_number')->nullable();
            $table->string('emergency_contact_phone')->nullable();
            $table->string('avatar_path')->nullable();
            $table->boolean('is_available')->default(false);
        });

        Schema::create('emergency_signals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('volunteer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status')->default('active');
            $table->string('location_url')->nullable();
            $table->timestamps();
        });

        Schema::create('medication_reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('medicine_name');
            $table->time('schedule_time');
            $table->date('expired_date')->nullable();
            $table->string('prescription_image')->nullable();
            $table->boolean('is_taken')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medication_reminders');
        Schema::dropIfExists('emergency_signals');
    }
};
