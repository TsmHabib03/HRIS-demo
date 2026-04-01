<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\AuditLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $records = AttendanceRecord::query()
            ->when($request->filled('employee_id'), fn ($q) => $q->where('employee_id', $request->integer('employee_id')))
            ->when($request->filled('date'), fn ($q) => $q->whereDate('attendance_date', $request->date('date')))
            ->orderByDesc('attendance_date')
            ->paginate((int) $request->integer('per_page', 20));

        return response()->json($records);
    }

    public function checkIn(Request $request): JsonResponse
    {
        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'shift_id' => ['nullable', 'exists:shifts,id'],
            'attendance_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $attendanceDate = $data['attendance_date'] ?? now()->toDateString();

        $record = AttendanceRecord::query()->firstOrCreate(
            [
                'employee_id' => $data['employee_id'],
                'attendance_date' => $attendanceDate,
            ],
            [
                'shift_id' => $data['shift_id'] ?? null,
                'check_in_at' => now(),
                'status' => 'present',
                'notes' => $data['notes'] ?? null,
            ]
        );

        if (! $record->check_in_at) {
            $record->check_in_at = now();
            $record->save();
        }

        AuditLog::record('attendance_check_in', $record, [], $record->toArray());

        return response()->json([
            'message' => 'Check-in recorded.',
            'data' => $record,
        ], 201);
    }

    public function checkOut(Request $request): JsonResponse
    {
        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'attendance_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $attendanceDate = $data['attendance_date'] ?? now()->toDateString();

        $record = AttendanceRecord::query()
            ->where('employee_id', $data['employee_id'])
            ->whereDate('attendance_date', $attendanceDate)
            ->firstOrFail();

        $before = $record->toArray();

        $record->update([
            'check_out_at' => now(),
            'notes' => $data['notes'] ?? $record->notes,
        ]);

        AuditLog::record('attendance_check_out', $record, $before, $record->fresh()->toArray());

        return response()->json([
            'message' => 'Check-out recorded.',
            'data' => $record->fresh(),
        ]);
    }
}
