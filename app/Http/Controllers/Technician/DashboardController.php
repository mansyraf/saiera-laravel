<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\Repair;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        return view('technician.dashboard', [
            'totalRepairs'     => Repair::where('user_id', $userId)->count(),
            'ongoingRepairs'   => Repair::where('user_id', $userId)->where('status', 'active')->count(),
            'completedRepairs' => Repair::where('user_id', $userId)->where('status', 'completed')->count(),
        ]);
    }
}
