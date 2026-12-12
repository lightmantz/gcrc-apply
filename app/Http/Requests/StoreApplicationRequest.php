<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // public form
    }

    public function rules(): array
    {
        return [
            // ── Section 1 ────────────────────────────────────────────
            'services_requested'      => 'required|array|min:1',
            'services_requested.*'    => 'string|max:100',
            'attendance_mode'         => 'nullable|in:Kutwa,Bweni,Miadi,Sijajua bado',
            'preferred_start'         => 'nullable|string|max:100',
            'referral_source'         => 'nullable|string|max:255',

            // ── Section 2 ────────────────────────────────────────────
            'child_full_name'         => 'required|string|max:255',
            'child_preferred_name'    => 'nullable|string|max:255',
            'child_dob'               => 'required|date|before:today',
            'child_gender'            => 'required|in:Mvulana,Msichana',
            'birth_certificate_status'=> 'nullable|string|max:50',
            'birth_certificate_number'=> 'nullable|string|max:50',
            'child_address'           => 'nullable|string|max:500',
            'home_language'           => 'nullable|string|max:100',
            'school_status'           => 'nullable|string|max:100',
            'last_school_class'       => 'nullable|string|max:100',
            'application_type'        => 'nullable|string|max:100',

            // ── Section 3 ────────────────────────────────────────────
            'guardian_name'           => 'required|string|max:255',
            'guardian_relationship'   => 'nullable|string|max:100',
            'guardian_phone'          => 'required|string|max:20',
            'guardian_whatsapp'       => 'nullable|string|max:20',
            'guardian_email'          => 'nullable|email|max:255',
            'guardian_occupation'     => 'nullable|string|max:100',
            'guardian_address'        => 'nullable|string|max:500',
            'guardian_preferred_language' => 'nullable|string|max:50',
            'guardian_id_type'        => 'nullable|string|max:50',
            'guardian_id_number'      => 'nullable|string|max:50',
            'guardian_health_impact'  => 'nullable|in:Hapana,Ndiyo,Napendelea kujadili kwa siri',

            'second_guardian'         => 'nullable|array',
            'second_guardian.name'    => 'nullable|string|max:255',
            'second_guardian.relationship' => 'nullable|string|max:100',
            'second_guardian.phone'   => 'nullable|string|max:20',
            'second_guardian.lives_with_child' => 'nullable|string|max:10',
            'second_guardian.location'=> 'nullable|string|max:255',

            'emergency_contact'       => 'nullable|array',
            'emergency_contact.name'  => 'nullable|string|max:255',
            'emergency_contact.relationship' => 'nullable|string|max:100',
            'emergency_contact.phone' => 'nullable|string|max:20',
            'emergency_contact.phone_alt' => 'nullable|string|max:20',

            'authorized_pickup'       => 'nullable|array',
            'authorized_pickup.person_1_name' => 'nullable|string|max:255',
            'authorized_pickup.person_1_relationship' => 'nullable|string|max:100',
            'authorized_pickup.person_1_phone' => 'nullable|string|max:20',
            'authorized_pickup.person_2_name' => 'nullable|string|max:255',
            'authorized_pickup.person_2_relationship' => 'nullable|string|max:100',
            'authorized_pickup.person_2_phone' => 'nullable|string|max:20',

            'notification_preference' => 'nullable|in:Kupigiwa simu,SMS,WhatsApp,Barua pepe,Barua ya kawaida',
            'family_situation'        => 'nullable|array',
            'family_situation.*'      => 'string|max:50',
            'family_support_needs'    => 'nullable|string|max:2000',

            // ── Section 4 ────────────────────────────────────────────
            'known_conditions'        => 'nullable|array',
            'known_conditions.*'      => 'string|max:100',
            'other_conditions'        => 'nullable|string|max:2000',
            'condition_onset_age'     => 'nullable|string|max:50',
            'previous_assessments'    => 'nullable|string|max:2000',
            'health_safety_flags'     => 'nullable|array',
            'health_safety_flags.*'   => 'string|max:100',
            'other_health_condition'  => 'nullable|string|max:2000',
            'current_medications'     => 'nullable|string|max:2000',
            'allergies_emergency'     => 'nullable|string|max:2000',
            'hospital_provider'       => 'nullable|string|max:255',
            'assistive_devices'       => 'nullable|string|max:1000',
            'health_precautions'      => 'nullable|string|max:2000',
            'has_health_plan'         => 'nullable|boolean',
            'regular_hospital_followup' => 'nullable|boolean',
            'clinic_name'             => 'nullable|string|max:255',
            'clinic_frequency'        => 'nullable|in:Wiki,Mwezi,Miezi',
            'next_appointment'        => 'nullable|date',

            // ── Section 5 ────────────────────────────────────────────
            'communication_methods'   => 'nullable|array',
            'communication_methods.*' => 'string|max:100',
            'communication_notes'     => 'nullable|string|max:2000',
            'current_abilities'       => 'nullable|array',
            'current_abilities.*'     => 'string|max:100',
            'strengths_interests'     => 'nullable|string|max:2000',
            'calming_strategies'      => 'nullable|string|max:2000',
            'behavior_flags'          => 'nullable|array',
            'behavior_flags.*'        => 'string|max:100',
            'behavior_triggers'       => 'nullable|string|max:2000',
            'has_behavior_assessment' => 'nullable|boolean',
            'child_expression'        => 'nullable|string|max:2000',
            'child_wishes'            => 'nullable|string|max:2000',

            // ── Section 6 (ADL) ─────────────────────────────────────
            'adl_scores'              => 'nullable|array',
            'adl_scores.*'            => 'nullable|string|in:0,1,2,3,4,H',
            'adl_notes'               => 'nullable|array',
            'adl_notes.*'             => 'nullable|string|max:500',
            'adl_learning_goals'      => 'nullable|string|max:2000',
            'needs_assistive_device'  => 'nullable|boolean',
            'device_needed'           => 'nullable|string|max:1000',

            // ── Section 7 ────────────────────────────────────────────
            'current_learning_level'  => 'nullable|string|max:100',
            'school_support_areas'    => 'nullable|array',
            'school_support_areas.*'  => 'string|max:100',
            'effective_teaching_methods' => 'nullable|string|max:2000',
            'rehab_areas'             => 'nullable|array',
            'rehab_areas.*'           => 'string|max:100',
            'rehab_schedule_constraints' => 'nullable|string|max:1000',
            'vocational_skills'       => 'nullable|array',
            'vocational_skills.*'     => 'string|max:100',
            'vocational_learned'      => 'nullable|string|max:2000',
            'vocational_desired'      => 'nullable|string|max:2000',
            'vocational_support_needs' => 'nullable|array',
            'vocational_support_needs.*' => 'string|max:100',
            'family_goals'            => 'nullable|array|max:3',
            'family_goals.*.priority' => 'nullable|integer|between:1,3',
            'family_goals.*.goal'     => 'nullable|string|max:500',
            'family_goals.*.why_where'=> 'nullable|string|max:500',
            'guardian_can_participate'=> 'nullable|in:Ndiyo,Wakati mwingine,Tunahitaji mpango mwingine wa msaada',
            'home_practice_helper'    => 'nullable|string|max:255',
            'challenges_to_discuss'   => 'nullable|string|max:2000',

            // ── Section 8 (documents) ───────────────────────────────
            'documents_provided'      => 'nullable|array',
            'documents_provided.*'    => 'string|max:100',

            // ── Section 10 (consent) ────────────────────────────────
            'consent_assessment'      => 'accepted',
            'consent_data_processing' => 'accepted',
            'consent_emergency_contact'=> 'accepted',
            'external_agency_consent' => 'nullable|in:Ninaruhusu,Siruhusu,Tuongee kila inapohitajika',
            'external_agency_name'    => 'nullable|string|max:255',
            'media_contact_preference'=> 'nullable|in:Ndiyo,Hapana',
            'guardian_signature_name' => 'required|string|max:255',
            'youth_signature_name'    => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'child_full_name.required'     => 'Jina kamili la mtoto linahitajika.',
            'child_dob.required'           => 'Tarehe ya kuzaliwa inahitajika.',
            'child_dob.before'             => 'Tarehe ya kuzaliwa lazima iwe kabla ya leo.',
            'child_gender.required'        => 'Tafadhali chagua jinsia ya mtoto.',
            'guardian_name.required'       => 'Jina la mzazi/mlezi linahitajika.',
            'guardian_phone.required'      => 'Namba ya simu ya mzazi/mlezi inahitajika.',
            'services_requested.required'  => 'Tafadhali chagua huduma moja au zaidi.',
            'consent_assessment.accepted'  => 'Lazima ukubali tathmini ya awali.',
            'consent_data_processing.accepted' => 'Lazima ukubali usindikaji wa taarifa.',
            'consent_emergency_contact.accepted' => 'Lazima ukubali mawasiliano ya dharura.',
            'guardian_signature_name.required' => 'Jina la mzazi/mlezi linahitajika kama sahihi.',
        ];
    }
}