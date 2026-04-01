<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'employees' => Schema::hasTable('employees') ? DB::table('employees')->count() : 0,
            'departments' => Schema::hasTable('departments') ? DB::table('departments')->count() : 0,
            'pending_leave_requests' => Schema::hasTable('leave_requests')
                ? DB::table('leave_requests')->where('status', 'pending')->count()
                : 0,
            'today_attendance' => Schema::hasTable('attendance_records')
                ? DB::table('attendance_records')->whereDate('attendance_date', now()->toDateString())->count()
                : 0,
        ];

        return view('dashboard', [
            'stats' => $stats,
        ]);
    }
}
