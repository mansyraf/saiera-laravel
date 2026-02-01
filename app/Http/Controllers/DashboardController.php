<?php

namespace App\Http\Controllers;

use App\Models\Repair;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // ADMIN DASHBOARD
        if ($user->role === 'admin') {
            return view('dashboard.admin', [
                'totalRepairs'     => Repair::count(),
                'ongoingRepairs'   => Repair::where('status', 'active')->count(),
                'completedRepairs' => Repair::where('status', 'completed')->count(),
            ]);
        }

        // TECHNICIAN DASHBOARD
        if ($user->role === 'technician') {

            $totalRepairs = Repair::where('user_id', $user->id)->count();

            $data = [
        'totalRepairs' => Repair::where('user_id', $user->id)->count(),
        'ongoingRepairs' => Repair::where('user_id', $user->id)
            ->where('status', 'active')
            ->count(),
        'completedRepairs' => Repair::where('user_id', $user->id)
            ->where('status', 'completed')
            ->count(),
        'failedRepairs' => Repair::where('user_id', $user->id)
            ->where('status', 'abandoned')
            ->count(),
        'recentRepairs' => Repair::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get(),
        'lastRepairedDevice' => Repair::where('user_id', $user->id)
            ->where('status', 'completed')
            ->latest()
            ->first(),
        // Risk level distribution
        'riskDistribution' => [
            [
                'level' => 'high',
                'count' => Repair::where('user_id', $user->id)
                    ->where('risk_level', 'high')
                    ->count(),
                'percentage' => Repair::where('user_id', $user->id)->count() > 0 
                    ? (Repair::where('user_id', $user->id)->where('risk_level', 'high')->count() / Repair::where('user_id', $user->id)->count()) * 100 
                    : 0,
                'color' => 'bg-danger'
            ],
            [
                'level' => 'medium',
                'count' => Repair::where('user_id', $user->id)
                    ->where('risk_level', 'medium')
                    ->count(),
                'percentage' => Repair::where('user_id', $user->id)->count() > 0 
                    ? (Repair::where('user_id', $user->id)->where('risk_level', 'medium')->count() / Repair::where('user_id', $user->id)->count()) * 100 
                    : 0,
                'color' => 'bg-warning'
            ],
            [
                'level' => 'low',
                'count' => Repair::where('user_id', $user->id)
                    ->where('risk_level', 'low')
                    ->count(),
                'percentage' => Repair::where('user_id', $user->id)->count() > 0 
                    ? (Repair::where('user_id', $user->id)->where('risk_level', 'low')->count() / Repair::where('user_id', $user->id)->count()) * 100 
                    : 0,
                'color' => 'bg-success'
            ]
        ],
        // Individual risk counts for quick access
        'highRiskCount' => Repair::where('user_id', $user->id)
            ->where('risk_level', 'high')
            ->count(),
        'mediumRiskCount' => Repair::where('user_id', $user->id)
            ->where('risk_level', 'medium')
            ->count(),
        'lowRiskCount' => Repair::where('user_id', $user->id)
            ->where('risk_level', 'low')
            ->count(),
    ];


            return view('dashboard.technician', $data);
        }


        abort(403);
    }
}
