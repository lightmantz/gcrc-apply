<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Spatie\Activitylog\Models\Activity;

class DashboardController extends Controller
{
    

    public function index()
    {
        $stats = [
            'total'       => Application::count(),
            'today'       => Application::whereDate('created_at', today())->count(),
            'received'    => Application::where('status', 'received')->count(),
            'pending'     => Application::where('status', 'pending')->count(),
            'approved'    => Application::where('status', 'approved')->count(),
            'rejected'    => Application::where('status', 'rejected')->count(),
        ];

        // Last 14 days chart data
        $chartLabels = [];
        $chartData   = [];
        for ($i = 13; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $chartLabels[] = $date->format('d M');
            $chartData[]   = Application::whereDate('created_at', $date)->count();
        }

        $recent = Application::latest()->take(8)->get();
        $recentActivities = Activity::latest()->take(8)->get();

        return view('admin.dashboard', compact(
            'stats', 'recent', 'recentActivities', 'chartLabels', 'chartData'
        ));
    }
}