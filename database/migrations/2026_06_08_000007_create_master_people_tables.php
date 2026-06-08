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
        if (! Schema::hasTable('students')) {
            Schema::create('students', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('code');
                $table->string('name');
                $table->enum('gender', ['male', 'female']);
                $table->date('birth_date')->nullable();
                $table->string('phone')->nullable();
                $table->text('address')->nullable();
                $table->string('school_origin')->nullable();
                $table->string('grade_level')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->unique(['tenant_id', 'code']);
            });
        }

        if (! Schema::hasTable('parent_profiles')) {
            Schema::create('parent_profiles', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('name');
                $table->string('phone')->nullable();
                $table->string('email')->nullable();
                $table->text('address')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('tutors')) {
            Schema::create('tutors', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('code');
                $table->string('name');
                $table->string('phone')->nullable();
                $table->text('address')->nullable();
                $table->string('education')->nullable();
                $table->string('specialization')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->unique(['tenant_id', 'code']);
            });
        }

        if (! Schema::hasTable('student_parent_profile')) {
            Schema::create('student_parent_profile', function (Blueprint $table): void {
                $table->foreignId('student_id')->constrained()->cascadeOnDelete();
                $table->foreignId('parent_profile_id')->constrained()->cascadeOnDelete();
                $table->string('relationship')->nullable();
                $table->timestamps();

                $table->primary(['student_id', 'parent_profile_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_parent_profile');
        Schema::dropIfExists('tutors');
        Schema::dropIfExists('parent_profiles');
        Schema::dropIfExists('students');
    }
};
