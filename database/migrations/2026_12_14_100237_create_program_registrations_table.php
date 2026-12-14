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
        Schema::create('program_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained()->cascadeOnDelete();
            $table->string('registration_reference', 40)->unique();
            $table->string('full_name', 120);
            $table->string('email', 190);
            $table->string('phone', 30);
            $table->string('whatsapp_number', 30);
            $table->string('professional_role', 120);
            $table->string('institution', 160);
            $table->string('state', 100);
            $table->string('teaching_experience', 80);
            $table->text('motivation');
            $table->text('additional_information')->nullable();
            $table->timestamp('consent_at');
            $table->string('status', 30)->default('new');
            $table->text('admin_notes')->nullable();
            $table->timestamps();

            $table->unique(['program_id', 'email']);
            $table->index(['program_id', 'status', 'created_at'], 'program_registration_admin_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_registrations');
    }
};
