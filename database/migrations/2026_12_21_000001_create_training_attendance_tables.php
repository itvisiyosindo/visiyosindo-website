<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('training_attendance_sessions')) {
            Schema::create('training_attendance_sessions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('training_class_id')->constrained('training_classes')->cascadeOnDelete();
                $table->date('session_date');
                $table->string('label', 120)->nullable();
                $table->timestamps();

                $table->unique(['training_class_id', 'session_date'], 'tas_class_date_unique');
            });
        }

        if (!Schema::hasTable('training_attendances')) {
            Schema::create('training_attendances', function (Blueprint $table) {
                $table->id();
                $table->foreignId('training_attendance_session_id')
                    ->constrained('training_attendance_sessions')
                    ->cascadeOnDelete();
                $table->foreignId('training_class_id')->constrained('training_classes')->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('training_enrollment_id')->nullable()->constrained('training_enrollments')->nullOnDelete();
                $table->string('participant_key', 191);
                $table->string('participant_name', 255);
                $table->string('participant_institution', 255)->nullable();
                $table->string('status', 20)->default('hadir');
                $table->timestamp('checked_in_at')->nullable();
                $table->string('source', 20)->default('student');
                $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->unique(['training_attendance_session_id', 'participant_key'], 'ta_session_participant_unique');
                $table->index(['training_class_id', 'user_id'], 'ta_class_user_index');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('training_attendances');
        Schema::dropIfExists('training_attendance_sessions');
    }
};
