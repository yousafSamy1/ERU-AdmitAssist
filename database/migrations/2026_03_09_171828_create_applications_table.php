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
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Status & Admin
            $table->enum('status', ['pending', 'accepted', 'rejected', 'payment_pending', 'final_accepted'])->default('pending');
            $table->text('admin_message')->nullable();
            
            // Personal Information
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->date('dob');
            $table->enum('gender', ['Male', 'Female']);
            $table->string('nationality');
            $table->string('country_of_residence');
            $table->string('city');
            $table->text('address');
            $table->string('phone_number');
            $table->string('email_address');
            $table->string('emergency_contact_name');
            $table->string('emergency_contact_phone');

            // Identification Information
            $table->string('national_id_number')->nullable();
            $table->string('passport_number')->nullable();
            $table->date('passport_expiry_date')->nullable();
            $table->string('country_of_passport_issue')->nullable();

            // Academic Information
            $table->string('high_school_name');
            $table->string('high_school_country');
            $table->year('high_school_graduation_year');
            $table->string('high_school_certificate_type');
            $table->string('high_school_score');
            $table->string('major_applied_for');
            $table->string('preferred_faculty');

            // Uploaded Documents - Required
            $table->string('personal_photo')->nullable();
            $table->string('national_id_front')->nullable();
            $table->string('national_id_back')->nullable();
            $table->string('birth_certificate')->nullable();
            $table->string('high_school_certificate')->nullable();
            $table->string('high_school_transcript')->nullable();

            // International Student Documents
            $table->string('passport_copy')->nullable();
            $table->string('student_visa')->nullable();
            $table->string('translated_high_school_certificate')->nullable();
            $table->string('certificate_equivalency')->nullable();

            // Optional Documents
            $table->string('english_language_certificate')->nullable();
            $table->string('personal_statement')->nullable();
            $table->string('recommendation_letter')->nullable();
            $table->string('cv_resume')->nullable();
            $table->string('certificates_of_achievement')->nullable();
            $table->string('extracurricular_activities_certificates')->nullable();
            $table->string('sports_certificates')->nullable();

            // Medical & Military
            $table->string('medical_check_report')->nullable();
            $table->string('vaccination_record')->nullable();
            $table->text('any_medical_conditions')->nullable();
            $table->string('military_status_document')->nullable();

            // Payment
            $table->string('payment_receipt')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
