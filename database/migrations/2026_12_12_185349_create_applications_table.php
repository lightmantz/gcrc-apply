<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_code', 12)->unique();
            $table->enum('status', ['received', 'pending', 'approved', 'rejected'])->default('received');

            // Section 1 — Services requested
            $table->json('services_requested')->nullable();
            $table->string('attendance_mode')->nullable();
            $table->string('preferred_start')->nullable();
            $table->string('referral_source')->nullable();

            // Section 2 — Child / youth information
            $table->string('child_full_name');
            $table->string('child_preferred_name')->nullable();
            $table->date('child_dob')->nullable();
            $table->string('child_gender')->nullable();
            $table->string('birth_certificate_status')->nullable();
            $table->string('birth_certificate_number')->nullable();
            $table->text('child_address')->nullable();
            $table->string('home_language')->nullable();
            $table->string('school_status')->nullable();
            $table->string('last_school_class')->nullable();
            $table->string('application_type')->nullable();

            // Section 3 — Parent / Guardian (primary)
            $table->string('guardian_name');
            $table->string('guardian_relationship')->nullable();
            $table->string('guardian_phone');
            $table->string('guardian_whatsapp')->nullable();
            $table->string('guardian_email')->nullable();
            $table->string('guardian_occupation')->nullable();
            $table->text('guardian_address')->nullable();
            $table->string('guardian_preferred_language')->nullable();
            $table->string('guardian_id_type')->nullable();
            $table->string('guardian_id_number')->nullable();
            $table->string('guardian_health_impact')->nullable();

            // Section 3 — Second guardian & emergency contact (JSON blobs)
            $table->json('second_guardian')->nullable();
            $table->json('emergency_contact')->nullable();

            // Section 3 — Pickup authorization, notification preference, family situation
            $table->json('authorized_pickup')->nullable();
            $table->string('notification_preference')->nullable();
            $table->json('family_situation')->nullable();
            $table->text('family_support_needs')->nullable();

            // Section 4 — Growth, disability and health
            $table->json('known_conditions')->nullable();
            $table->text('other_conditions')->nullable();
            $table->string('condition_onset_age')->nullable();
            $table->text('previous_assessments')->nullable();
            $table->json('health_safety_flags')->nullable();
            $table->text('other_health_condition')->nullable();
            $table->text('current_medications')->nullable();
            $table->text('allergies_emergency')->nullable();
            $table->string('hospital_provider')->nullable();
            $table->text('assistive_devices')->nullable();
            $table->text('health_precautions')->nullable();
            $table->boolean('has_health_plan')->nullable();
            $table->boolean('regular_hospital_followup')->nullable();
            $table->string('clinic_name')->nullable();
            $table->string('clinic_frequency')->nullable();
            $table->date('next_appointment')->nullable();

            // Section 5 — Communication, learning, emotions, behaviour
            $table->json('communication_methods')->nullable();
            $table->text('communication_notes')->nullable();
            $table->json('current_abilities')->nullable();
            $table->text('strengths_interests')->nullable();
            $table->text('calming_strategies')->nullable();
            $table->json('behavior_flags')->nullable();
            $table->text('behavior_triggers')->nullable();
            $table->boolean('has_behavior_assessment')->nullable();
            $table->text('child_expression')->nullable();
            $table->text('child_wishes')->nullable();

            // Section 6 — ADL assessment (12 items × score)
            $table->json('adl_scores')->nullable();
            $table->text('adl_notes')->nullable();
            $table->text('adl_learning_goals')->nullable();
            $table->boolean('needs_assistive_device')->nullable();
            $table->text('device_needed')->nullable();

            // Section 7 — Goals, teaching, vocational, family
            $table->string('current_learning_level')->nullable();
            $table->json('school_support_areas')->nullable();
            $table->text('effective_teaching_methods')->nullable();
            $table->json('rehab_areas')->nullable();
            $table->text('rehab_schedule_constraints')->nullable();
            $table->json('vocational_skills')->nullable();
            $table->text('vocational_learned')->nullable();
            $table->text('vocational_desired')->nullable();
            $table->json('vocational_support_needs')->nullable();
            $table->json('family_goals')->nullable(); // [{priority, goal, why_where}, …]
            $table->string('guardian_can_participate')->nullable();
            $table->string('home_practice_helper')->nullable();
            $table->text('challenges_to_discuss')->nullable();

            // Section 8 — Documents checklist (booleans)
            $table->json('documents_provided')->nullable();

            // Section 10 — Consent and privacy
            $table->boolean('consent_assessment')->default(false);
            $table->boolean('consent_data_processing')->default(false);
            $table->boolean('consent_emergency_contact')->default(false);
            $table->string('external_agency_consent')->nullable();
            $table->string('external_agency_name')->nullable();
            $table->string('media_contact_preference')->nullable();
            $table->string('guardian_signature_name')->nullable();
            $table->string('youth_signature_name')->nullable();

            // Internal admin fields
            $table->text('admin_notes')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};