<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('type', 30);
            $table->string('name', 150);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['type', 'name']);
            $table->index(['type', 'is_active']);
        });

        Schema::create('training_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('title', 200);
            $table->string('venue', 200);
            $table->date('start_date');
            $table->date('end_date');
            $table->string('nature', 20);
            $table->string('scope', 20);
            $table->string('record_type', 20);
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'start_date']);
            $table->index('record_type');
        });

        Schema::create('training_record_roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_record_id')->constrained('training_records')->cascadeOnDelete();
            $table->string('role', 40);

            $table->unique(['training_record_id', 'role']);
        });

        Schema::create('training_record_tags', function (Blueprint $table) {
            $table->foreignId('training_record_id')->constrained('training_records')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();

            $table->primary(['training_record_id', 'category_id']);
        });

        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assigned_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('title', 200);
            $table->text('description');
            $table->date('deadline');
            $table->string('nature', 20);
            $table->string('scope', 20);
            $table->string('venue', 200);
            $table->timestamps();
            $table->softDeletes();

            $table->index('deadline');
        });

        Schema::create('assignment_assignees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained('assignments')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('role', 40)->default('Participant');
            $table->string('status', 30)->default('pending');
            $table->timestamp('status_updated_at')->nullable();
            $table->timestamps();

            $table->unique(['assignment_id', 'user_id']);
            $table->index(['user_id', 'status']);
        });

        Schema::create('assignment_competencies', function (Blueprint $table) {
            $table->foreignId('assignment_id')->constrained('assignments')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();

            $table->primary(['assignment_id', 'category_id']);
        });

        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_record_id')->nullable()->constrained('training_records')->cascadeOnDelete();
            $table->foreignId('assignment_assignee_id')->nullable()->constrained('assignment_assignees')->cascadeOnDelete();
            $table->string('file_name', 255);
            $table->string('file_reference', 500);
            $table->unsignedBigInteger('file_size')->nullable();
            $table->text('note')->nullable();
            $table->timestamp('uploaded_at')->nullable();

            $table->index('training_record_id');
            $table->index('assignment_assignee_id');
        });

        Schema::create('training_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_record_id')->unique()->constrained('training_records')->cascadeOnDelete();
            $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
            $table->unsignedInteger('participants_responded')->default(0);
            $table->text('feedback_summary');
            $table->text('role_feedback')->nullable();
            $table->unsignedTinyInteger('overall_rating')->nullable();
            $table->timestamps();
        });

        Schema::create('partner_institutions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_office_id')->constrained('offices')->restrictOnDelete();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->string('name', 200);
            $table->string('type', 60);
            $table->string('contact_person', 150);
            $table->string('email', 150);
            $table->string('phone', 50)->nullable();
            $table->date('expiry_date')->nullable();
            $table->string('signed_by', 150)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('lead_office_id');
            $table->index('expiry_date');
        });

        Schema::create('partner_agreements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_id')->constrained('partner_institutions')->cascadeOnDelete();
            $table->string('file_name', 255);
            $table->string('file_reference', 500);
            $table->timestamp('uploaded_at')->nullable();
        });

        Schema::create('partner_contributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_id')->constrained('partner_institutions')->cascadeOnDelete();
            $table->string('period_type', 30);
            $table->string('period_label', 80);
            $table->unsignedInteger('training_count')->default(0);
            $table->unsignedInteger('staff_reached')->default(0);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type', 40)->default('announcement');
            $table->string('title', 100);
            $table->string('message', 1000);
            $table->string('recipient_scope', 40);
            $table->foreignId('recipient_user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('recipient_office_id')->nullable()->constrained('offices')->cascadeOnDelete();
            $table->timestamps();

            $table->index(['recipient_scope', 'recipient_user_id', 'recipient_office_id']);
            $table->index('created_at');
        });

        Schema::create('action_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action_type', 60);
            $table->text('summary');
            $table->timestamp('created_at')->useCurrent();
            $table->softDeletes();

            $table->index(['user_id', 'created_at']);
            $table->index('action_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('action_history');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('partner_contributions');
        Schema::dropIfExists('partner_agreements');
        Schema::dropIfExists('partner_institutions');
        Schema::dropIfExists('training_evaluations');
        Schema::dropIfExists('certificates');
        Schema::dropIfExists('assignment_competencies');
        Schema::dropIfExists('assignment_assignees');
        Schema::dropIfExists('assignments');
        Schema::dropIfExists('training_record_tags');
        Schema::dropIfExists('training_record_roles');
        Schema::dropIfExists('training_records');
        Schema::dropIfExists('categories');
    }
};
