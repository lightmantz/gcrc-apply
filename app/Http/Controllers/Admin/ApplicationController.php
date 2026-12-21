<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Notifications\ApplicationStatusNotification;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = Application::query()->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('child_full_name', 'like', "%{$q}%")
                    ->orWhere('guardian_name', 'like', "%{$q}%")
                    ->orWhere('guardian_phone', 'like', "%{$q}%")
                    ->orWhere('tracking_code', 'like', "%{$q}%");
            });
        }

        $applications = $query->paginate(15)->withQueryString();

        $stats = [
            'total'    => Application::count(),
            'received' => Application::where('status', 'received')->count(),
            'pending'  => Application::where('status', 'pending')->count(),
            'approved' => Application::where('status', 'approved')->count(),
            'rejected' => Application::where('status', 'rejected')->count(),
        ];

        return view('admin.applications.index', compact('applications', 'stats'));
    }

    public function show(Application $application)
    {
        return view('admin.applications.show', compact('application'));
    }

    public function approve(Request $request, Application $application)
    {
        $application->update([
            'status'      => 'approved',
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
            'admin_notes' => $request->input('admin_notes', $application->admin_notes),
        ]);

        activity()
            ->causedBy(auth()->user())
            ->performedOn($application)
            ->withProperties(['status' => 'approved'])
            ->log('Application approved');

        $this->notifyApplicant($application, 'approved');

        return back()->with('success', "Maombi ya {$application->child_full_name} yamekubaliwa. Taarifa imetumwa kwa mwombaji.");
    }

    public function reject(Request $request, Application $application)
    {
        $request->validate([
            'admin_notes' => 'nullable|string|max:2000',
        ]);

        $application->update([
            'status'      => 'rejected',
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
            'admin_notes' => $request->input('admin_notes', $application->admin_notes),
        ]);

        activity()
            ->causedBy(auth()->user())
            ->performedOn($application)
            ->withProperties(['status' => 'rejected'])
            ->log('Application rejected');

        $this->notifyApplicant($application, 'rejected');

        return back()->with('success', "Maombi ya {$application->child_full_name} yamekataliwa. Taarifa imetumwa kwa mwombaji.");
    }

    public function destroy(Application $application)
    {
        activity()
            ->causedBy(auth()->user())
            ->performedOn($application)
            ->withProperties(['tracking_code' => $application->tracking_code])
            ->log('Application deleted');

        $application->delete();

        return redirect()->route('admin.applications.index')
            ->with('success', 'Maombi yamefutwa.');
    }

    public function downloadPdf(Application $application)
    {
        $pdf = Pdf::loadView('admin.applications.pdf', compact('application'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("maombi-{$application->tracking_code}.pdf");
    }

    protected function notifyApplicant(Application $application, string $status): void
    {
        $channel = $application->notification_preference;

        try {
            // Only attempt to send if the email is present AND valid
            if ($application->guardian_email && filter_var($application->guardian_email, FILTER_VALIDATE_EMAIL)) {
                Notification::route('mail', $application->guardian_email)
                    ->notify(new ApplicationStatusNotification($application, $status));
            } elseif ($application->guardian_email) {
                \Log::warning("Skipped email notification for {$application->tracking_code}: Invalid email '{$application->guardian_email}'");
            }

            // Log the SMS/WhatsApp intent
            \Log::info("Notify applicant {$application->guardian_phone} via {$channel}: application {$application->tracking_code} was {$status}");

        } catch (\Throwable $e) {
            // Catch any mail/SMTP failure so approval never breaks
            \Log::warning("Failed to notify applicant for {$application->tracking_code}: {$e->getMessage()}");
        }
    }
}