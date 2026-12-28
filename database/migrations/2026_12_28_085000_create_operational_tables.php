<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnUpdate();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnUpdate();
            $table->foreignId('class_id')->constrained()->cascadeOnUpdate();
            $table->foreignId('section_id')->constrained()->cascadeOnUpdate();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('attendance_date');
            $table->string('status', 20);
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique([
                'student_id',
                'academic_year_id',
                'class_id',
                'section_id',
                'attendance_date',
            ], 'student_daily_attendance_unique');
            $table->index(
                ['academic_year_id', 'class_id', 'section_id', 'attendance_date'],
                'attendance_lookup_index',
            );
        });

        Schema::create('examinations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnUpdate();
            $table->string('name');
            $table->date('starts_at');
            $table->date('ends_at');
            $table->boolean('is_published')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('examination_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('examination_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnUpdate();
            $table->decimal('total_marks', 8, 2);
            $table->decimal('passing_marks', 8, 2);
            $table->date('scheduled_at')->nullable();
            $table->timestamps();

            $table->unique(['examination_id', 'subject_id']);
        });

        Schema::create('grading_scales', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('minimum_percentage', 5, 2);
            $table->decimal('maximum_percentage', 5, 2);
            $table->string('grade', 10);
            $table->decimal('grade_point', 4, 2);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(
                ['name', 'minimum_percentage', 'maximum_percentage', 'grade'],
                'grading_scale_range_unique',
            );
        });

        Schema::create('marks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('examination_id')->constrained()->cascadeOnUpdate();
            $table->foreignId('examination_subject_id')->constrained()->cascadeOnUpdate();
            $table->foreignId('student_id')->constrained()->cascadeOnUpdate();
            $table->decimal('obtained_marks', 8, 2);
            $table->string('grade', 10)->nullable();
            $table->decimal('grade_point', 4, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['examination_id', 'examination_subject_id', 'student_id'], 'student_exam_subject_mark_unique');
        });

        Schema::create('fee_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('fee_structures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnUpdate();
            $table->foreignId('class_id')->constrained()->cascadeOnUpdate();
            $table->foreignId('fee_category_id')->constrained()->cascadeOnUpdate();
            $table->decimal('amount', 12, 2);
            $table->date('due_date')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['academic_year_id', 'class_id', 'fee_category_id'], 'fee_structure_unique');
        });

        Schema::create('student_fees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnUpdate();
            $table->foreignId('fee_structure_id')->constrained()->cascadeOnUpdate();
            $table->decimal('assigned_amount', 12, 2);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->string('status', 20)->default('pending');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['student_id', 'fee_structure_id']);
            $table->index(['student_id', 'status']);
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->uuid('payment_reference')->unique();
            $table->foreignId('student_fee_id')->constrained()->cascadeOnUpdate();
            $table->foreignId('recorded_by')->constrained('users');
            $table->decimal('amount', 12, 2);
            $table->string('method', 30);
            $table->string('reference')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('paid_at');
            $table->timestamps();

            $table->index(['student_fee_id', 'paid_at']);
        });

        Schema::create('notices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users');
            $table->string('title');
            $table->text('body');
            $table->timestamp('published_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['published_at', 'expires_at']);
        });

        Schema::create('notice_roles', function (Blueprint $table) {
            $table->foreignId('notice_id')->constrained()->cascadeOnDelete();
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->primary(['notice_id', 'role_id']);
        });

        Schema::create('notice_classes', function (Blueprint $table) {
            $table->foreignId('notice_id')->constrained()->cascadeOnDelete();
            $table->foreignId('class_id')->constrained()->cascadeOnDelete();
            $table->primary(['notice_id', 'class_id']);
        });

        Schema::create('notice_sections', function (Blueprint $table) {
            $table->foreignId('notice_id')->constrained()->cascadeOnDelete();
            $table->foreignId('section_id')->constrained()->cascadeOnDelete();
            $table->primary(['notice_id', 'section_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notice_sections');
        Schema::dropIfExists('notice_classes');
        Schema::dropIfExists('notice_roles');
        Schema::dropIfExists('notices');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('student_fees');
        Schema::dropIfExists('fee_structures');
        Schema::dropIfExists('fee_categories');
        Schema::dropIfExists('marks');
        Schema::dropIfExists('grading_scales');
        Schema::dropIfExists('examination_subjects');
        Schema::dropIfExists('examinations');
        Schema::dropIfExists('attendance');
    }
};
