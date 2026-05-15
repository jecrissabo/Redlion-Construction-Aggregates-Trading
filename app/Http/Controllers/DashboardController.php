<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Staff;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $currentYear = now()->year;

        // ===============================
        // TOP CARD COUNTS
        // ===============================
        $totalProjects = Project::count();
        $totalStaff    = Staff::count();

        // Case-insensitive status counts
        $activeProjects = Project::whereRaw('LOWER(status) = ?', ['ongoing'])->count();
        $completedProjects = Project::whereRaw('LOWER(status) = ?', ['completed'])->count();
        $pendingProjects = Project::whereRaw('LOWER(status) = ?', ['pending'])->count();
        $cancelledProjects = Project::whereRaw('LOWER(status) = ?', ['cancelled'])->count();

        // ===============================
        // RECENT PROJECTS TABLE
        // ===============================
        $recentProjects = Project::latest()->paginate(8);

        // ===============================
        // MONTHLY CHART DATA
        // ===============================
        $monthlyLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        $completedMonthly = array_fill(0, 12, 0);
        $ongoingMonthly   = array_fill(0, 12, 0);
        $pendingMonthly   = array_fill(0, 12, 0);
        $cancelledMonthly = array_fill(0, 12, 0);

        $yearProjects = Project::whereYear('created_at', $currentYear)
            ->select('status', 'created_at')
            ->get();

        foreach ($yearProjects as $project) {
            if (!$project->created_at) {
                continue;
            }

            $monthIndex = Carbon::parse($project->created_at)->month - 1;
            $status = strtolower(trim((string) $project->status));

            if ($status === 'completed') {
                $completedMonthly[$monthIndex]++;
            } elseif ($status === 'ongoing') {
                $ongoingMonthly[$monthIndex]++;
            } elseif ($status === 'pending') {
                $pendingMonthly[$monthIndex]++;
            } elseif ($status === 'cancelled') {
                $cancelledMonthly[$monthIndex]++;
            }
        }

        // ===============================
        // STATUS BREAKDOWN FOR DONUT
        // ===============================
        $statusChart = [
            'Completed' => $completedProjects,
            'Ongoing'   => $activeProjects,
            'Pending'   => $pendingProjects,
            'Cancelled' => $cancelledProjects,
        ];

        return view('dashboard', compact(
            'currentYear',
            'totalProjects',
            'totalStaff',
            'activeProjects',
            'completedProjects',
            'pendingProjects',
            'cancelledProjects',
            'recentProjects',
            'monthlyLabels',
            'completedMonthly',
            'ongoingMonthly',
            'pendingMonthly',
            'cancelledMonthly',
            'statusChart'
        ));
    }
}