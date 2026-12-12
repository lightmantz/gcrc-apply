<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Application extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'tracking_code', 'status',
        // Section 1
        'services_requested', 'attendance_mode', 'preferred_start', 'referral_source',
        // Section 2
        'child_full_name', 'child_preferred_name', 'child_dob', 'child_gender',
        'birth_certificate_status', 'birth_certificate_number', 'child_address',
        'home_language', 'school_status', 'last_school_class', 'application_type',
        // Section 3
        'guardian_name', 'guardian_relationship', 'guardian_phone', 'guardian_whatsapp',
        'guardian_email', 'guardian_occupation', 'guardian_address',
        'guardian_preferred_language', 'guardian_id_type', 'guardian_id_number',
        'guardian_health_impact', 'second_guardian', 'emergency_contact',
        'authorized_pickup', 'notification_preference', 'family_situation',
        'family_support_needs',
        // Section 4
        'known_conditions', 'other_conditions', 'condition_onset_age',
        'previous_assessments', 'health_safety_flags', 'other_health_condition',
        'current_medications', 'allergies_emergency', 'hospital_provider',
        'assistive_devices', 'health_precautions', 'has_health_plan',
        'regular_hospital_followup', 'clinic_name', 'clinic_frequency', 'next_appointment',
        // Section 5
        'communication_methods', 'communication_notes', 'current_abilities',
        'strengths_interests', 'calming_strategies', 'behavior_flags',
        'behavior_triggers', 'has_behavior_assessment', 'child_expression', 'child_wishes',
        // Section 6
        'adl_scores', 'adl_notes', 'adl_learning_goals',
        'needs_assistive_device', 'device_needed',
        // Section 7
        'current_learning_level', 'school_support_areas', 'effective_teaching_methods',
        'rehab_areas', 'rehab_schedule_constraints', 'vocational_skills',
        'vocational_learned', 'vocational_desired', 'vocational_support_needs',
        'family_goals', 'guardian_can_participate', 'home_practice_helper',
        'challenges_to_discuss',
        // Section 8
        'documents_provided',
        // Section 10
        'consent_assessment', 'consent_data_processing', 'consent_emergency_contact',
        'external_agency_consent', 'external_agency_name', 'media_contact_preference',
        'guardian_signature_name', 'youth_signature_name',
        // Internal
        'admin_notes', 'reviewed_at', 'reviewed_by',
    ];

    protected $casts = [
        'services_requested'      => 'array',
        'second_guardian'         => 'array',
        'emergency_contact'       => 'array',
        'authorized_pickup'       => 'array',
        'family_situation'        => 'array',
        'known_conditions'        => 'array',
        'health_safety_flags'     => 'array',
        'communication_methods'   => 'array',
        'current_abilities'       => 'array',
        'behavior_flags'          => 'array',
        'adl_scores'              => 'array',
        'school_support_areas'    => 'array',
        'rehab_areas'             => 'array',
        'vocational_skills'       => 'array',
        'vocational_support_needs' => 'array',
        'family_goals'            => 'array',
        'documents_provided'      => 'array',
        'child_dob'               => 'date',
        'next_appointment'        => 'date',
        'reviewed_at'             => 'datetime',
        'has_health_plan'         => 'boolean',
        'regular_hospital_followup' => 'boolean',
        'has_behavior_assessment' => 'boolean',
        'needs_assistive_device'  => 'boolean',
        'consent_assessment'      => 'boolean',
        'consent_data_processing' => 'boolean',
        'consent_emergency_contact' => 'boolean',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['status', 'admin_notes']);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public static function generateTrackingCode(): string
    {
        do {
            $code = 'GCRC-' . strtoupper(\Illuminate\Support\Str::random(5));
        } while (self::where('tracking_code', $code)->exists());

        return $code;
    }
}