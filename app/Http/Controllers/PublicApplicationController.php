<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreApplicationRequest;
use App\Models\Application;
use Illuminate\Http\Request;

class PublicApplicationController extends Controller
{
    /**
     * Show the application form.
     */
    public function create()
    {
        return view('public.apply');
    }

    /**
     * Store a new application.
     */
    public function store(StoreApplicationRequest $request)
    {
        $data = $request->validated();

        // Flatten primary-guardian identity into searchable columns
        $data['applicant_name']  = $data['guardian_name'];
        $data['applicant_email'] = $data['guardian_email'] ?? null;

        // Booleans coming from HTML checkboxes (missing key = false)
        foreach ([
            'has_health_plan', 'regular_hospital_followup',
            'has_behavior_assessment', 'needs_assistive_device',
        ] as $flag) {
            $data[$flag] = $request->boolean($flag);
        }

        $data['consent_assessment']       = $request->boolean('consent_assessment');
        $data['consent_data_processing']  = $request->boolean('consent_data_processing');
        $data['consent_emergency_contact']= $request->boolean('consent_emergency_contact');

        // Status flow: received → pending once it hits the review queue
        $data['status']         = 'received';
        $data['tracking_code']  = Application::generateTrackingCode();

        $application = Application::create($data);

        // Log it
        activity()
            ->performedOn($application)
            ->withProperties(['tracking_code' => $application->tracking_code])
            ->log('Application submitted by applicant');

        return redirect()
            ->route('apply.success', ['code' => $application->tracking_code])
            ->with('success', 'Maombi yamewasilishwa kwa mafanikio.');
    }

    /**
     * Success page — shows the tracking code to the applicant.
     */
    public function success(string $code)
    {
        $application = Application::where('tracking_code', $code)->firstOrFail();
        return view('public.apply-success', compact('application'));
    }

    /**
     * Tracking form.
     */
    public function trackForm()
    {
        return view('public.track');
    }

    /**
     * Look up a status by tracking code.
     */
    public function trackStatus(Request $request)
    {
        $request->validate([
            'tracking_code' => 'required|string|max:12',
        ]);

        $application = Application::where('tracking_code', strtoupper(trim($request->tracking_code)))->first();

        if (! $application) {
            return back()
                ->withInput()
                ->withErrors(['tracking_code' => 'Namba ya ufuatiliaji haipo. Tafadhali angalia tena.']);
        }

        return view('public.track', [
            'application' => $application,
            'searched'    => true,
        ]);
    }
}